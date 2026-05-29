<?php

namespace App\Http\Controllers\Api;

use App\Helper\ApiResponse;
use App\Helper\Times;
use App\Http\Controllers\PDFController;
use App\Mail\UserCreated;
use App\Mail\UserReactivated;
use App\Models\ApiClient;
use App\Models\Department;
use App\Models\EmployeCategory;
use App\Models\Employer;
use App\Models\Location;
use App\Models\Module;
use App\Models\Section;
use App\Models\Subdepartment;
use App\Models\Task;
use App\Models\Team;
use App\Models\Training;
use App\Models\User;
use App\Models\UsersRoles;
use App\Models\UserTraining;
use App\Models\Work;
use App\Services\LogService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Spatie\FlareClient\Api;

class AuthClientController
{
    /**
     * token
     */
    public function token(Request $request)
    {
        $request->validate([
            'client_id' => 'required',
            'client_secret' => 'required',
            'grant_type' => 'required|in:credentials',
            'scope' => 'nullable|string',
        ]);

        $client = ApiClient::where('client_id', $request->client_id)->first();
        
        if (!$client || !Hash::check($request->client_secret, $client->client_secret)) {
            return ApiResponse::error('Invalid credentials', null, 403);
        }
        
        $user = User::where('ref', 'technical-user-api')->first();

        $expiration_minutes = config('sanctum.expiration');
        $expires_at = $expiration_minutes ? now()->addMinutes($expiration_minutes) : null;

        $token = $user->createToken(
            $client->client_id,
            [$request->scope ?? 'api_access'],
            $expires_at
        );
        
        return response()->json([
            'token' => $token->plainTextToken,
            'token_type' => "Bearer",
            'expires' => $expires_at ? $expires_at->timestamp : null
        ], 200);
    }

    /**
     * user_create
     */
    public function user_create(Request $request)
    {
        if (!$this->is_valid_json($request))
        {
            return ApiResponse::error('Invalid JSON payload', json_last_error_msg(), 422);
        }

        $user_techical = $request->user();
        $token = $user_techical->currentAccessToken();
        $api_client = ApiClient::where('client_id', $token->name)->first();
        $company = $api_client->company;
        
        $sexes = ['Male' => 0, 'Female' => 1];
        $validator = Validator::make($request->all(), [
            'id' => 'required|string|max:64|unique:users', // uid
            'prenom' => 'required|string|max:60', // fname
            'nom' => 'required|string|max:60', // lname
            'courriel'  => 'nullable|email|required_without:courriel2', // email
            'courriel2' => 'nullable|email|required_without:courriel', // email2
            'date_naissance' => 'nullable|date|date_format:Y-m-d', // dateofbirth
            'nas' => 'nullable|string|digits:3', // nas
            'sex' => 'nullable|in:Male,Female', // sex
            'division' => 'nullable|string|max:64', // location_id
            'employer' => 'nullable|string|max:64', // employer_id
            'department' => 'nullable|string|max:64', // department_id
            'subdepartment' => 'nullable|string|max:64', // subdepartment_id
            'section' => 'nullable|string|max:64', // section_id
            'equipe' => 'nullable|string|max:255', // team_id
            'poste' => 'nullable|string|max:64', // work_id
            'date_debut' => 'nullable|date|date_format:Y-m-d', // datestart
            'employee_categorie' => 'nullable|string|max:64', // employe_category_id
            'status' => 'nullable|in:0,1', // status
        ]);
        if ($validator->fails()) 
        {
            return ApiResponse::error('Validation failed', $validator->errors(), 422);
        }
        $validated = $validator->validated();

        $data_user = [
            'uid' => $validated['id'] ?? null,
            'fname' => $validated['prenom'] ?? null,
            'lname' => $validated['nom'] ?? null,
            'email' => $validated['courriel'] ?? null,
            'email2' => $validated['courriel2'] ?? null,
            'dateofbirth' => $validated['date_naissance'] ?? null,
            'nas' => $validated['nas'] ?? null,
            'sex' => $sexes[$validated['sex'] ?? ''] ?? null,
            'location_id' => $this->get_or_create('division', $validated, $company->id),
            'employer_id' => $this->get_or_create('employer', $validated, $company->id),
            'department_id' => $this->get_or_create('department', $validated, $company->id),
            'subdepartment_id' => $this->get_or_create('subdepartment', $validated, $company->id),
            'section_id' => $this->get_or_create('section', $validated, $company->id),
            'team_id' => $this->get_or_create('equipe', $validated, $company->id),
            'work_id' => $this->get_or_create('poste', $validated, $company->id),
            'datestart' => $validated['date_debut'] ?? null,
            'employe_category_id' => $this->get_or_create('employee_categorie', $validated, $company->id),
            'status' => $validated['status'] ?? 1,
            'company_id' => $company->id,
        ];
        $data_user['username'] = $this->generate_unique_username($data_user['fname'], $data_user['lname'], $data_user['company_id']);
        $data_user['ref'] = hash('sha256', ($data_user['username'] ?? '') . '-' . ($data_user['company_id'] ?? ''));
        if ($data_user['uid'])
        {
            if (User::where('uid', $data_user['uid'])->where('company_id', $data_user['company_id'])->where('is_deleted', 0)->exists())
            {
                return ApiResponse::error('User creation failed', 'Matricule ID already exist', 422);
            }
        }

        DB::beginTransaction();
        try 
        {
            $user = new User($data_user);
            $password = Str::random(10);
            $user->password = Hash::make($password);
            $user->password_plain = $password;
            $user->save();
            
            if ($user)
            {
                $user_id = $user->id;
                $role_id = 4;
                UsersRoles::create([
                    'user_id' => $user_id,
                    'role_id' => $role_id
                ]);

                $email = $user->email ?: $user->email2;
                if ($user->status == 1 && $email)
                {
                    $email = $user->email ?: $user->email2;
                    $email2 = $user->email2 ?: $user->email;
                    $mailBuilder = Mail::to($email);
                    if ($email != $email2)
                    {
                        $mailBuilder->cc($email2);
                    }
                    $mailBuilder->send(new UserCreated($user, $request->password, $email));
                }

                LogService::logUserCreation($user, $user_techical->id);
            }

            DB::commit();
        } 
        catch (QueryException $e) 
        {
            DB::rollBack();
            $this->query_exception_log($e);
            return ApiResponse::error('User creation failed', 'Database operation failed', 422);
        }

        $data = ['username' => $data_user['username']];
        return ApiResponse::success($data, 'Success', 201);
    }

    /**
     * user_update
     */
    public function user_update(Request $request)
    {
        if (!$this->is_valid_json($request))
        {
            return ApiResponse::error('Invalid JSON payload', json_last_error_msg(), 422);
        }

        $user_techical = $request->user();
        $token = $user_techical->currentAccessToken();
        $api_client = ApiClient::where('client_id', $token->name)->first();
        $company = $api_client->company;
        $validator = Validator::make($request->all(), [
            'id' => 'required|string|max:64|unique:users', // uid
            'create_if_missing' => 'nullable|in:0,1'
        ]);
        if ($validator->fails()) 
        {
            return ApiResponse::error('Validation failed', $validator->errors(), 422);
        }
        $validated = $validator->validated();
        $uid = $validated['id'] ?? null;
        $create_if_missing = $validated['create_if_missing'] ?? 0;
        
        $user = User::where('uid', $uid)->where('company_id', $company->id)->where('is_deleted', 0)->first();
        if ($user)
        {
            $sexes = ['Male' => 0, 'Female' => 1];
            $validator = Validator::make($request->all(), [
                'id' => 'required|string|max:64|unique:users', // uid
                'prenom' => 'nullable|string|max:60', // fname
                'nom' => 'nullable|string|max:60', // lname
                'courriel'  => 'nullable|email', // email
                'courriel2' => 'nullable|email', // email2
                'date_naissance' => 'nullable|date|date_format:Y-m-d', // dateofbirth
                'nas' => 'nullable|string|digits:3', // nas
                'sex' => 'nullable|in:Male,Female', // sex
                'division' => 'nullable|string|max:64', // location_id
                'employer' => 'nullable|string|max:64', // employer_id
                'department' => 'nullable|string|max:64', // department_id
                'subdepartment' => 'nullable|string|max:64', // subdepartment_id
                'section' => 'nullable|string|max:64', // section_id
                'equipe' => 'nullable|string|max:255', // team_id
                'poste' => 'nullable|string|max:64', // work_id
                'date_debut' => 'nullable|date|date_format:Y-m-d', // datestart
                'employee_categorie' => 'nullable|string|max:64', // employe_category_id
                'status' => 'nullable|in:0,1', // status
            ]);
            if ($validator->fails()) 
            {
                return ApiResponse::error('Validation failed', $validator->errors(), 422);
            }
            $validated = $validator->validated();

            $data_user = [
                'fname' => $validated['prenom'] ?? $user->fname,
                'lname' => $validated['nom'] ?? $user->lname,
                'email' => $validated['courriel'] ?? $user->email,
                'email2' => $validated['courriel2'] ?? $user->email2,
                'dateofbirth' => $validated['date_naissance'] ?? $user->dateofbirth,
                'nas' => $validated['nas'] ?? $user->nas,
                'sex' => $sexes[$validated['sex'] ?? ''] ?? $user->sex,
                'location_id' => $this->get_or_create('division', $validated, $company->id, $user->location_id),
                'employer_id' => $this->get_or_create('employer', $validated, $company->id, $user->employer_id),
                'department_id' => $this->get_or_create('department', $validated, $company->id, $user->department_id),
                'subdepartment_id' => $this->get_or_create('subdepartment', $validated, $company->id, $user->subdepartment_id),
                'section_id' => $this->get_or_create('section', $validated, $company->id, $user->section_id),
                'team_id' => $this->get_or_create('equipe', $validated, $company->id, $user->team_id),
                'work_id' => $this->get_or_create('poste', $validated, $company->id, $user->work_id),
                'datestart' => $validated['date_debut'] ?? $user->datestart,
                'employe_category_id' => $this->get_or_create('employee_categorie', $validated, $company->id, $user->employe_category_id),
                'status' => $validated['status'] ?? $user->status
            ];
            foreach ($data_user as $key => $val)
            {
                if ($val == null)
                {
                    unset($data_user[$key]);
                }
            }
            $old_status = $user->status;
            DB::beginTransaction();
            try 
            {
                $user->update($data_user);
                DB::commit();
            } 
            catch (QueryException $e) 
            {
                DB::rollBack();
                $this->query_exception_log($e);
                return ApiResponse::error('User update failed', 'Database operation failed', 422);
            }
            $new_status = $user->status;

            if ($old_status == 0 && $new_status == 1)
            {
                $email = $user->email ?: $user->email2;
                $email2 = $user->email2 ?: $user->email;
                $mailBuilder = Mail::to($email);
                if ($email != $email2)
                {
                    $mailBuilder->cc($email2);
                }
                $mailBuilder->send(new UserReactivated($user));
            }

            $data = null;
            return ApiResponse::success($data, 'Success', 201);
        }
        else 
        {
            if ($create_if_missing)
            {
                return $this->user_create($request);
            }
            else 
            {
                return ApiResponse::error('User update failed', 'User Matricule ID does not exist', 422);
            }
        }
    }

    /**
     * user_info
     */
    public function user_info(Request $request)
    {
        $user_techical = $request->user();
        $token = $user_techical->currentAccessToken();
        $api_client = ApiClient::where('client_id', $token->name)->first();
        $company = $api_client->company;

        $sexes = [0 => 'Male', 1 => 'Female'];
        $route_name = $request->route()->getName();
        $users_qb = User::select('*')->where('company_id', $company->id);
        $uid = false;
        if ($route_name == 'api.users.info')
        {
            $validator = Validator::make($request->all(), [
                'id' => 'required|string|max:64', // uid
            ]);
            if ($validator->fails()) 
            {
                return ApiResponse::error('Validation failed', $validator->errors(), 422);
            }
            $validated = $validator->validated();
            $uid = $validated['id'] ?? null;
            $users_qb = $users_qb->where('uid', $uid);
        }
        $users = $users_qb->get();
        $data_users = [];
        foreach ($users as $user)
        {
            $data_user = [
                'id' => $user->uid,
                'prenom' => $user->fname,
                'nom' => $user->lname,
                'courriel' => $user->email,
                'courriel2' => $user->email2,
                'date_naissance' => $user->dateofbirth,
                'nas' => $user->nas,
                'sex' => $sexes[$user->uid] ?? null,
                'division' => $user->location->name ?? null,
                'employer' => $user->employer->name ?? null,
                'department' => $user->department->name ?? null,
                'subdepartment' => $user->subdepartment->name ?? null,
                'section' => $user->section->name ?? null,
                'equipe' => $user->team->name ?? null,
                'poste' => $user->work->name ?? null,
                'date_debut' => $user->datestart,
                'employee_categorie' => $user->employe_category->name ?? null,
                'status' => $user->datestart,
                'username' => $user->username
            ];
            if ($uid)
            {
                $data_users = $data_user;
                break;
            }
            $data_users[] = $data_user;
        }
        return ApiResponse::success($data_users, 'Success', 201);
    }

    /**
     * procedure_create
     */
    public function procedure_create(Request $request)
    {
        if (!$this->is_valid_json($request))
        {
            return ApiResponse::error('Invalid JSON payload', json_last_error_msg(), 422);
        }

        $user_techical = $request->user();
        $token = $user_techical->currentAccessToken();
        $api_client = ApiClient::where('client_id', $token->name)->first();
        $company = $api_client->company;

        $path_public = "public";
        $path_company = md5("PAELO*" . $company->id . "-Company/2024");
        $path_documents = "$path_public/documents/$path_company/";
        $path_images = "$path_public/images/$path_company/";
        $path_directories = "$path_public/directories/$path_company/";

        $validator = Validator::make($request->all(), [
            'name' => 'required|string', // name
            'prefix' => 'nullable|string', // prefix
            'revision' => 'nullable|string', // rev
            'description' => 'nullable|string', // details
            'department' => 'nullable|string', // department_id
            'subdepartment' => 'nullable|string', // subdepartment_id
            'file' => 'nullable|string', // task.data_path
        ]);
        if ($validator->fails()) 
        {
            return ApiResponse::error('Validation failed', $validator->errors(), 422);
        }
        $validated = $validator->validated();

        $data_training = [
            'name' => $validated['name'] ?? null,
            'prefix' => $validated['prefix'] ?? $this->generate_prefix($validated['name']),
            'rev' => $validated['revision'] ?? null,
            'details' => $validated['description'] ?? null,
            'department_id' => $this->get_or_create('department', $validated, $company->id, 0),
            'subdepartment_id' => $this->get_or_create('subdepartment', $validated, $company->id),
            'category_id' => 2,
            'company_id' => $company->id,
            'platform_id' => 1,
            'result' => 1,
            'creator_id' => $user_techical->id,
            'is_immutable' => 0
        ];

        if (Training::where('name', $data_training['name'])->where('company_id', $data_training['company_id'])->where('platform_id', $data_training['platform_id'])->exists())
        {
            return ApiResponse::error('Procedure creation failed', 'Procedure Name already exist', 422);
        }

        DB::beginTransaction();
        try 
        {
            $training = new Training($data_training);
            $training->save();
            
            if ($training)
            {
                $training_id = $training->id;
                $data_module = [
                    "name" => $training->name,
                    "type" => "Field does not apply",
                    "company_id" => $company->id,
                    "category_id" => $training->category_id,
                    "is_immutable" => $training->is_immutable
                ];
                $module = new Module($data_module);
                $module->save();

                if ($module)
                {
                    $module->trainings()->attach([$training_id]);

                    $data_task = [
                        'order' => 1,
                        'title' => $training->name,
                        'data_type' => 'media',
                        'data_path' => serialize([]),
                        'module_id' => $module->id,
                        'answer_type' => 1
                    ];
                    $task = new Task($data_task);
                    $task->save();
                    
                    $base64 = $validated['file'] ?? null;
                    if ($base64)
                    {
                        $base64 = preg_replace('/^data:application\/pdf;base64,/', '', $base64);
                        $pdf_content = base64_decode($base64, true);
                        if ($pdf_content === false)
                        {
                            return ApiResponse::error('Invalid base64 PDF content', null, 400);
                        }

                        $pdf_name = Str::lower(Str::slug($training->name, '-')) . '-' . $training->id;
                        $pdf_path = $path_documents . $pdf_name . '.pdf';
                        Storage::put($pdf_path, $pdf_content);
                        $path_directories .= $pdf_name . '/';
                        $data_path = [];
                        if (Storage::makeDirectory($path_directories))
                        {
                            $images_path = PDFController::pdf_to_images($pdf_path, $path_directories);
                            $data_path = $images_path;
                        }

                        if (Storage::exists($pdf_path) && Storage::fileExists($pdf_path))
                        {
                            Storage::delete($pdf_path);
                        }

                        $task->data_path = serialize($data_path);
                        $task->save();
                    }
                }
            }

            DB::commit();
        } 
        catch (QueryException $e) 
        {
            DB::rollBack();
            $this->query_exception_log($e);
            return ApiResponse::error('Creation procedure failed', 'Database operation failed', 422);
        }

        $data = ['id' => $training->id];
        return ApiResponse::success($data, 'Success', 201);
    }

    /**
     * procedure_update
     */
    public function procedure_update(Request $request)
    {
        if (!$this->is_valid_json($request))
        {
            return ApiResponse::error('Invalid JSON payload', json_last_error_msg(), 422);
        }

        $user_techical = $request->user();
        $token = $user_techical->currentAccessToken();
        $api_client = ApiClient::where('client_id', $token->name)->first();
        $company = $api_client->company;

        $path_public = "public";
        $path_company = md5("PAELO*" . $company->id . "-Company/2024");
        $path_documents = "$path_public/documents/$path_company/";
        $path_images = "$path_public/images/$path_company/";
        $path_directories = "$path_public/directories/$path_company/";

        $validator = Validator::make($request->all(), [
            'id' => 'required|int', // id
            'name' => 'nullable|string', // name
            'prefix' => 'nullable|string', // prefix
            'revision' => 'nullable|string', // rev
            'description' => 'nullable|string', // details
            'department' => 'nullable|string', // department_id
            'subdepartment' => 'nullable|string', // subdepartment_id
            'major_update' => 'nullable|int', // major_update
            'file' => 'nullable|string', // task.data_path
        ]);
        if ($validator->fails()) 
        {
            return ApiResponse::error('Validation failed', $validator->errors(), 422);
        }
        $validated = $validator->validated();

        $training_id = $validated['id'];
        $training = Training::find($training_id);
        if (!$training)
        {
            return ApiResponse::error('Update procedure failed', 'Procedure Id not found', 422);
        }

        $data_training = [
            'name' => $validated['name'] ?? $training->name,
            'prefix' => $validated['prefix'] ??  $training->prefix,
            'rev' => $validated['revision'] ??  $training->rev,
            'details' => $validated['description'] ??  $training->details,
            'department_id' => $this->get_or_create('department', $validated, $company->id,  $training->department_id),
            'subdepartment_id' => $this->get_or_create('subdepartment', $validated, $company->id,  $training->subdepartment_id),
            'major_update' => $validated['major_update'] ?? null,
        ];
        foreach ($data_training as $key => $val)
        {
            if ($val == null)
            {
                unset($data_training[$key]);
            }
        }
        
        DB::beginTransaction();
        try 
        {
            $training->update($data_training);
            
            foreach ($training->modules as $module)
            {
                foreach ($module->tasks as $task)
                {
                    $base64 = $validated['file'] ?? null;
                    if ($base64)
                    {
                        $base64 = preg_replace('/^data:application\/pdf;base64,/', '', $base64);
                        $pdf_content = base64_decode($base64, true);
                        if ($pdf_content === false)
                        {
                            return ApiResponse::error('Invalid base64 PDF content', null, 400);
                        }

                        $pdf_name = Str::lower(Str::slug($training->name, '-')) . '-' . $training->id;
                        $pdf_path = $path_documents . $pdf_name . '.pdf';
                        Storage::put($pdf_path, $pdf_content);
                        $path_directories .= $pdf_name . '/';
                        $data_path = [];
                        if (Storage::makeDirectory($path_directories))
                        {
                            $images_path = PDFController::pdf_to_images($pdf_path, $path_directories);
                            $data_path = $images_path;
                        }

                        /*
                        if (Storage::exists($pdf_path) && Storage::fileExists($pdf_path))
                        {
                            Storage::delete($pdf_path);
                        }
                        */
                        
                        $task->data_path = serialize($data_path);
                        $task->save();
                    }

                    break;
                }
            }

            DB::commit();
        } 
        catch (QueryException $e) 
        {
            DB::rollBack();
            $this->query_exception_log($e);
            return ApiResponse::error('Update procedure failed', 'Database operation failed', 422);
        }

        $data = null;
        return ApiResponse::success($data, 'Success', 201);
    }

    /**
     * training_index
     */
    public function training_index(Request $request)
    {
        $user_techical = $request->user();
        $token = $user_techical->currentAccessToken();
        $api_client = ApiClient::where('client_id', $token->name)->first();
        $company = $api_client->company;

        $trainings_qb = Training::select('*')->where('company_id', $company->id);
        $validator = Validator::make($request->all(), [
            'cat' => 'required|int|in:1,2,3,4,5,6', // category_id
        ]);
        if ($validator->fails()) 
        {
            return ApiResponse::error('Validation failed', $validator->errors(), 422);
        }
        $validated = $validator->validated();
        $category_id = $validated['cat'] ?? null;
        $trainings_qb = $trainings_qb->where('category_id', $category_id);
        $trainings = $trainings_qb->get();
        $data_trainings = [];
        foreach ($trainings as $training)
        {
            $data_training = [
                'id' => $training->id,
                'name' => $training->name,
                'prefix' => $training->prefix,
                'revision' => $training->rev,
                'description' => $training->details,
                'department' => $training->department->name ?? null,
                'subdepartment' => $training->subdepartment->name ?? null,
                'category' => $training->category->new_name ?? null,
                'platform' => $training->platform->type ?? null
            ];
            $data_trainings[] = $data_training;
        }
        return ApiResponse::success($data_trainings, 'Success', 201);
    }

    /**
     * usertraining_summary
     */
    public function usertraining_summary(Request $request)
    {
        $user_techical = $request->user();
        $token = $user_techical->currentAccessToken();
        $api_client = ApiClient::where('client_id', $token->name)->first();
        $company = $api_client->company;

        $user_trainings_qb = UserTraining::select('*')->where('company_id', $company->id);
        $validator = Validator::make($request->all(), [
            'since' => 'nullable|date|date_format:Y-m-d', // attest_date / cert_date
            'last_update' => 'nullable|date_format:Y-m-d\TH:i:s\Z', // updated_at
        ]);
        if ($validator->fails()) 
        {
            return ApiResponse::error('Validation failed', $validator->errors(), 422);
        }
        $validated = $validator->validated();
        $result_date = $validated['since'] ?? null;
        $updated_at = $validated['last_update'] ?? null;
        if ($result_date)
        {
            $user_trainings_qb = $user_trainings_qb->where(function ($query) use ($result_date) 
            {
                $query->where(function ($query_attest) use ($result_date) 
                {
                    $query_attest->where('attestation', 1)
                        ->where('attest_date', '>=', $result_date);
                })
                ->orWhere(function ($query_cert) use ($result_date) 
                {
                    $query_cert->where('certification', 2)
                        ->where('cert_date', '>=', $result_date);
                });
            });
        }
        if ($updated_at)
        {
            $date = Carbon::createFromFormat('Y-m-d\TH:i:s\Z', $updated_at, 'UTC');
            $local_date = $date->setTimezone(config('app.timezone'));
            $updated_at = $local_date->format('Y-m-d H:i:s');
            $user_trainings_qb = $user_trainings_qb->where('updated_at', '>=', $updated_at);
        }
        
        $user_trainings = $user_trainings_qb->get();
        $data_user_trainings = [];
        foreach ($user_trainings as $user_training)
        {
            $training = $user_training->training;
            $user = $user_training->user;
            $data_user_training = [
                'id' => $user_training->id,
                'name' => $training->name,
                'prefix' => $training->prefix,
                'revision' => $training->rev,
                'department' => $training->department->name ?? null,
                'subdepartment' => $training->subdepartment->name ?? null,
                'category' => $training->category->new_name ?? null,
                'platform' => $training->platform->type ?? null,
                'user_id' => $user->uid,
                'user_prenom' => $user->fname,
                'user_nom' => $user->lname,
                'assigned_date' => $user_training->assigned_date,
                'refresh_date' => $user_training->refresh_date,
                'due_date' => $user_training->due_date,
                'attestation' => $user_training->attestation,
                'attest_date' => $user_training->attest_date,
                'certification' => $user_training->certification,
                'cert_date' => $user_training->attest_date,
                'score' => $user_training->score(),
                'elapsed_time' => Times::sec_to_time_full($user_training->duration())
            ];
            $data_user_trainings[] = $data_user_training;
        }
        return ApiResponse::success($data_user_trainings, 'Success', 201);
    }

    /**
     * generate_unique_username
     */
    protected function generate_unique_username($fname, $lname, $company_id)
    {
        $base_username = Str::lower(Str::slug($fname . '.' . $lname, '.'));

        $username = $base_username;

        $counter = 1;
        while (User::where('username', $username)->where('company_id', $company_id)->exists()) 
        {
            $username = $base_username . $counter;
            $counter++;
        }

        return $username;
    }

    /**
     * get_or_create
     */
    protected function get_or_create($name, $validated, $company_id, $default_value = null)
    {
        $value = $validated[$name] ?? null;
        if (!$value)
        {
            return $default_value;
        }

        $id = null;
        switch ($name)
        {
            case 'division':
                $location = Location::where('company_id', $company_id)->where('name', $value)->first();
                if (!$location)
                {
                    $location = Location::create(['name' => $value, 'company_id' => $company_id]);
                }
                $id = $location->id;
                break;
            case 'employer':
                $employer = Employer::where('company_id', $company_id)->where('name', $value)->first();
                if (!$employer)
                {
                    $employer = Employer::create(['name' => $value, 'company_id' => $company_id]);
                }
                $id = $employer->id;
                break;
            case 'department':
                $department = Department::where('company_id', $company_id)->where('name', $value)->first();
                if (!$department)
                {
                    $department = Department::create(['name' => $value, 'company_id' => $company_id]);
                }
                $id = $department->id;
                break;
            case 'subdepartment':
                $subdepartment = Subdepartment::where('company_id', $company_id)->where('name', $value)->first();
                if (!$subdepartment)
                {
                    $subdepartment = Subdepartment::create(['name' => $value, 'company_id' => $company_id]);
                }
                $id = $subdepartment->id;
                break;
            case 'section':
                $section = Section::where('company_id', $company_id)->where('name', $value)->first();
                if (!$section)
                {
                    $section = Section::create(['name' => $value, 'company_id' => $company_id]);
                }
                $id = $section->id;
                break;
            case 'equipe':
                $team = Team::where('company_id', $company_id)->where('name', $value)->first();
                if (!$team)
                {
                    $team = Team::create(['name' => $value, 'company_id' => $company_id]);
                }
                $id = $team->id;
                break;
            case 'poste':
                $work = Work::where('company_id', $company_id)->where('name', $value)->first();
                if (!$work)
                {
                    $work = Work::create(['name' => $value, 'company_id' => $company_id]);
                }
                $id = $work->id;
                break;
            case 'employee_categorie':
                $employe_category = EmployeCategory::where('company_id', $company_id)->where('name', $value)->first();
                if (!$employe_category)
                {
                    $employe_category = EmployeCategory::create(['name' => $value, 'company_id' => $company_id]);
                }
                $id = $employe_category->id;
                break;
        }

        return $id;
    }

    /**
     * is_valid_json
     */
    protected function is_valid_json($request)
    {
        $payload = $request->getContent();

        json_decode($payload);

        return json_last_error() === JSON_ERROR_NONE;
    }

    /**
     * generate_prefix
     */
    protected function generate_prefix($name)
    {
        $name_without_accents = Str::ascii($name);

        $words = preg_split('/\s+/', $name_without_accents, -1, PREG_SPLIT_NO_EMPTY);

        if (count($words) === 1) 
        {
            return strtoupper(substr($words[0], 0, 4));
        } 
        else 
        {
            $first_two_chars = array_map(function($word) 
            {
                return strtoupper(substr($word, 0, 2));
            }, $words);

            return implode('', $first_two_chars);
        }
    }

    /**
     * query_exception_log
     */
    protected function query_exception_log($e)
    {
        \Log::error('Database error', [
            'sql_state' => $e->errorInfo[0] ?? null,
            'code' => $e->errorInfo[1] ?? null,
            'exception' => $e,
        ]);
    }
}