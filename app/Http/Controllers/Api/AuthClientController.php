<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Helper\ApiResponse;
use App\Helper\Times;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\Training\UserTrainingController;
use App\Mail\UserCreated;
use App\Mail\UserReactivated;
use App\Models\ApiClient;
use App\Models\TrainingGroup;
use App\Models\TrainingSelection;
use App\Models\Competency;
use App\Models\AdminView;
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
use App\Models\Trainer;
use App\Models\User;
use App\Models\UsersRoles;
use App\Models\UserTraining;
use App\Models\UserTrainingJob;
use App\Models\JobTrainingGroup;
use App\Models\JobTrainingSelection;
use App\Models\Work;
use App\Jobs\TrainingEmailJob;
use App\Jobs\GroupTrainingEmailJob;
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

class AuthClientController extends Controller
{
    /**
     * token
     */

    private const C_PCM = 15;
    private const C_ELDORADO = 21;
    private const C_NIOBEC = 64;


    private function authUser($token){
        if($token && $token != ''){
            $user = User::where('authkey', $token)->first();
            if(!$user){
                return [FALSE, NULL, ['code' => 403, 'content' => 'Token is invalid']];
            } else {
                return [TRUE, $user, []];
            }
        } else {
            return [FALSE, NULL, ['code' => 403, 'content' => 'No token found']];
        }
    }


    public function token(Request $request)
    {
        $validator = $this->validateRequest($request, [
            'client_id' => 'required',
            'client_secret' => 'required',
            'grant_type' => 'required|in:credentials',
            'scope' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return ApiResponse::error('Validation failed', $validator->errors(), 422);
        }
        $validated = $validator->validated();

        $client = ApiClient::where('client_id', $validated['client_id'])->first();
        // dd($client);
        if (!$client || !Hash::check($validated['client_secret'], $client->client_secret)) {
            return ApiResponse::error('Invalid credentials', null, 403);
        }
        
        $user = User::where('company_id', $client->company_id)->where('username', "strainer1")->first();
        // dd($user);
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
     * Resolve authenticated user and company based on API version prefix.
     *
     * @param Request $request
     * @return array [$user_techical, $company, $errorResponse]
     */
    private function getAuthUserAndCompany(Request $request): array
    {
        // Normaliser le préfixe : les endpoints sont exposés sous deux formes
        // ('api/v2' et 'v2', 'api/v1' et 'v1'). On ne garde que le segment de
        // version pour rendre la logique indépendante du préfixe 'api'.
        $prefix = trim((string) $request->route()?->getPrefix(), '/');
        $version = str_starts_with($prefix, 'api/') ? substr($prefix, strlen('api/')) : $prefix;

        if ($version === "v2") {
            $user_techical = $request->user();
            $token = $user_techical->currentAccessToken();
            $api_client = ApiClient::where('client_id', $token->name)->first();
            $company = $api_client?->company;

            return [$user_techical, $company, null];
        } elseif ($version === "v1") {
            [$success, $user_techical, $result] = $this->authUser($request->header('token'));
            if (!$success) {
                return [
                    null, 
                    null, 
                    ApiResponse::error($result['content'], $result['content'], $result['code'])
                ];
            }

            return [$user_techical, $user_techical->company ?? null, null];
        }

        return [null, null, ApiResponse::error('Unauthorized prefix', 'Unauthorized', 401)];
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

        [$user_techical, $company, $errorResponse] = $this->getAuthUserAndCompany($request);
        if ($errorResponse) {
            return $errorResponse;
        }

        $sexes = ['Male' => 0, 'Female' => 1];

        $validator = $this->validateRequest($request, [
            // Matricule (uid) : l'unicité par compagnie est vérifiée manuellement plus bas
            // (la colonne uid n'est pas la clé primaire 'id' de la table users).
            'id' => 'required|string|max:64', // uid
            'prenom' => 'nullable|string|max:60|required_without:fullname', // fname
            'nom' => 'nullable|string|max:60|required_without:fullname', // lname
            'fullname' => 'nullable|string|max:120',
            // Au moins un des deux courriels est OBLIGATOIRE : si l'un est absent/vide,
            // l'autre devient requis (required_without). Impossible de créer un
            // utilisateur sans aucun courriel.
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
            'inactive' => 'nullable|in:0,1', // inactive
            'shutdown' => 'nullable|in:0,1', // shutdown
            'access_contact_courriel' => 'nullable|email', // access_contact_courriel
            'access_demande_courriel' => 'nullable|email', // access_demande_courriel
            'lang' => 'nullable|in:1,2', // language
            'Profile_Keys' => 'nullable|string', // training profiles
        ], [
            // Messages explicites : au moins un courriel requis.
            'courriel.required_without'  => 'At least one email (courriel or courriel2) is required.',
            'courriel2.required_without' => 'At least one email (courriel or courriel2) is required.',
        ]);

        if ($validator->fails()) 
        {
            return ApiResponse::error('Validation failed', $validator->errors(), 422);
        }
        $validated = $validator->validated();

        // Garde-fou : on refuse la création si, après nettoyage, aucun courriel n'est
        // réellement renseigné (couvre les valeurs vides/espaces que la règle
        // required_without pourrait laisser passer selon le format du payload).
        $courriel  = trim((string) ($validated['courriel'] ?? ''));
        $courriel2 = trim((string) ($validated['courriel2'] ?? ''));
        if ($courriel === '' && $courriel2 === '') {
            return ApiResponse::error(
                'Validation failed',
                ['courriel' => ['At least one email (courriel or courriel2) is required.']],
                422
            );
        }
        
        $prenom = $validated['prenom'] ?? null;
        $nom = $validated['nom'] ?? null;
        if ((!$prenom || !$nom) && !empty($validated['fullname'])) {
            $name_parts = explode(' ', trim($validated['fullname']), 2);
            $prenom = $prenom ?: ($name_parts[0] ?? null);
            $nom = $nom ?: ($name_parts[1] ?? '');
        }

        $status = $validated['status'] ?? 3;
        $inactive = $validated['inactive'] ?? 0;
        $shutdown = $validated['shutdown'] ?? 0;
        
        if($inactive == 1){
            $status = 0;
        }

        $data_user = [
            'uid' => $validated['id'] ?? null,
            'fname' => $prenom,
            'lname' => $nom,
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
            'status' => $status,
            'company_id' => $company->id,
            'access_contact_courriel' => $validated['access_contact_courriel'] ?? null,
            'access_demande_courriel' => $validated['access_demande_courriel'] ?? null,
            'lang' => $validated['Employe_Langue'] ?? 3,
            'creator_id' => $user_techical->id
        ];
        if($company->id == 15){
            $data_user['person_id'] = $validated['id'] ?? null;
        }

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
                if ($user->status == 3 && $email && !$shutdown)
                {
                    $email = $user->email ?: $user->email2;
                    $email2 = $user->email2 ?: $user->email;
                    $mailBuilder = Mail::to($email);
                    if ($email != $email2)
                    {
                        $mailBuilder->cc($email2);
                    }
                    // $mailBuilder->send(new UserCreated($user, $request->password, $email));
                }

                LogService::logUserCreation($user, $user_techical->id);
            }
            
            DB::commit();
        } 
        catch (QueryException $e) 
        {
            DB::rollBack();
            $this->query_exception_log($e);
            return ApiResponse::error($e, 'Database operation failed', 422);
        }

        $training_profiles = $validated['Profile_Keys'] ?? null;
        
        // if($company->id == 24 && $user && $training_profiles && $user->status == 3 && !$shutdown){
        if($user && $training_profiles && $user->status == 3 && !$shutdown){
            $this->assignProfiles($user, $training_profiles);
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

        [$user_techical, $company, $errorResponse] = $this->getAuthUserAndCompany($request);
        if ($errorResponse) {
            return $errorResponse;
        }

        $validator = $this->validateRequest($request, [
            'id' => 'required|string|max:64', // uid (recherche de l'utilisateur existant)
            'create_if_missing' => 'nullable|in:0,1'
        ]);
        if ($validator->fails()) 
        {
            return ApiResponse::error('Validation failed', $validator->errors(), 422);
        }
        $validated = $validator->validated();
        $uid = $validated['id'] ?? null;
        $create_if_missing = $validated['create_if_missing'] ?? 0 || $company->id == $this::C_PCM;

        $user = User::where('uid', $uid)->where('company_id', $company->id)->where('is_deleted', 0)->first();
        if ($user)
        {
            $old_status = $user->status;
            $sexes = ['Male' => 0, 'Female' => 1];
            $validator = $this->validateRequest($request, [
                'id' => 'required|string|max:64', // uid
                'prenom' => 'nullable|string|max:60', // fname
                'nom' => 'nullable|string|max:60', // lname
                'fullname' => 'nullable|string|max:120',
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
                'inactive' => 'nullable|in:0,1', // inactive
                'shutdown' => 'nullable|in:0,1', // shutdown
                'access_contact_courriel' => 'nullable|email', // access_contact_courriel
                'access_demande_courriel' => 'nullable|email', // access_demande_courriel
                'lang' => 'nullable|in:1,2', // language
                'Profile_Keys' => 'nullable|string', // training profiles
            ]);
            if ($validator->fails()) 
            {
                return ApiResponse::error('Validation failed', $validator->errors(), 422);
            }
            $validated = $validator->validated();
            
            $prenom = $validated['prenom'] ?? null;
            $nom = $validated['nom'] ?? null;
            if ((!$prenom || !$nom) && !empty($validated['fullname'])) {
                $name_parts = explode(' ', trim($validated['fullname']), 2);
                $prenom = $prenom ?: ($name_parts[0] ?? null);
                $nom = $nom ?: ($name_parts[1] ?? '');
            }

            $status = $validated['status'] ?? null;
            $inactive = $validated['inactive'] ?? null;
            $shutdown = $validated['shutdown'] ?? false;
            
            if($inactive === 1){
                $status = 0;
            } else if($inactive === 0){
                $status = 1;
            }
            if($status == 1){
                $status = 3;
            }
            // return [$status, $old_status, $inactive];
            $password = null;

            if(array_key_exists('status', $validated) && !$shutdown){
                if($old_status == 0 && $status == 3){
                    $password = Str::random(10);
                    $password = Hash::make($password);
                }
            } 

            $data_user = [
                'uid' => $validated['id'] ?? null,
                'fname' => $prenom,
                'lname' => $nom,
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
                'status' => $status,
                'access_contact_courriel' => $validated['access_contact_courriel'] ?? null,
                'access_demande_courriel' => $validated['access_demande_courriel'] ?? null,
                'lang' => $validated['Employe_Langue'] ?? null,
            ];
            if($password){
                $data_user['password'] = $password;
            }
            
            foreach ($data_user as $key => $val)
            {
                if ($val === null)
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

            if ($old_status == 0 && $new_status == 3 && !$shutdown)
            {
                $email = $user->email ?: $user->email2;
                $email2 = $user->email2 ?: $user->email;
                $mailBuilder = Mail::to($email);
                if ($email != $email2)
                {
                    $mailBuilder->cc($email2);
                }
                // $mailBuilder->send(new UserReactivated($user));
            }

            $training_profiles = $validated['Profile_Keys'] ?? null;
            
            // if($company->id == 24 && $user && $training_profiles && $user->status == 3 && !$shutdown){
            if($user && $training_profiles && $user->status == 3 && !$shutdown){
                $this->assignProfiles($user, $training_profiles);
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
        
        [$user_techical, $company, $errorResponse] = $this->getAuthUserAndCompany($request);
        if ($errorResponse) {
            return $errorResponse;
        }

        $sexes = [0 => 'Male', 1 => 'Female'];
        $route_name = $request->route()->getName();
        $users_qb = User::select('*')->where('company_id', $company->id);
        $uid = false;
        if ($route_name == 'api.users.info')
        {
            $validator = $this->validateRequest($request, [
                'id' => 'nullable|string|max:64', // uid
            ]);
            if ($validator->fails()) 
            {
                return ApiResponse::error('Validation failed', $validator->errors(), 422);
            }
            $validated = $validator->validated();
            $uid = $validated['id'] ?? null;
            if($uid){
                $users_qb = $users_qb->where('uid', $uid);
            }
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

        [$user_techical, $company, $errorResponse] = $this->getAuthUserAndCompany($request);
        if ($errorResponse) {
            return $errorResponse;
        }   

        $path_public = "public";
        $path_company = md5("PAELO*" . $company->id . "-Company/2024");
        $path_documents = "$path_public/documents/$path_company/";
        $path_images = "$path_public/images/$path_company/";
        $path_directories = "$path_public/directories/$path_company/";

        $validator = $this->validateRequest($request, [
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

        [$user_techical, $company, $errorResponse] = $this->getAuthUserAndCompany($request);
        if ($errorResponse) {
            return $errorResponse;
        }   

        $path_public = "public";
        $path_company = md5("PAELO*" . $company->id . "-Company/2024");
        $path_documents = "$path_public/documents/$path_company/";
        $path_images = "$path_public/images/$path_company/";
        $path_directories = "$path_public/directories/$path_company/";

        $validator = $this->validateRequest($request, [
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
        [$user_techical, $company, $errorResponse] = $this->getAuthUserAndCompany($request);
        if ($errorResponse) {
            return $errorResponse;
        }   

        $trainings_qb = Training::select('*')->where('company_id', $company->id);
        $validator = $this->validateRequest($request, [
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
        [$user_techical, $company, $errorResponse] = $this->getAuthUserAndCompany($request);
        if ($errorResponse) {
            return $errorResponse;
        }   

        $user_trainings_qb = UserTraining::select('*')->where('company_id', $company->id);
        $validator = $this->validateRequest($request, [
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
                'user_email' => $user->email,
                'user_email2' => $user->email2,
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



    public function itinerary_board(Request $request)
    {
        [$user_techical, $company, $errorResponse] = $this->getAuthUserAndCompany($request);
        if ($errorResponse) {
            return $errorResponse;
        }   

        // ---------------------------------------------------------------
        // Query params
        // ---------------------------------------------------------------
        $user_division       = $request->query('user_division');
        $user_department     = $request->query('user_department');
        $user_subdepartment  = $request->query('user_subdepartment');
        $user_job            = $request->query('user_job');
        $user_employer       = $request->query('user_employer');
        $user_team           = $request->query('user_team');
        $user_category       = $request->query('user_category');
        $itinerary_name      = $request->query('itinerary_name');
        $itinerary_prefix    = $request->query('itinerary_prefix');
        $start_date          = $request->query('start_date');
        $end_date            = $request->query('end_date');

        // ---------------------------------------------------------------
        // Date range validation
        // ---------------------------------------------------------------
        if ($start_date && $end_date) {
            $dtStart = Carbon::parse($start_date);
            $dtEnd   = Carbon::parse($end_date);

            if ($dtEnd->lt($dtStart) || $dtStart->diffInDays($dtEnd) > 366) {
                return response()->json([
                    'error'   => 'Invalid date range.',
                    'message' => 'The date range must be positive and cannot exceed one year.',
                ], 400);
            }
        }

        $company_id = $user_techical->company_id;

        // ---------------------------------------------------------------
        // Step 1: candidate user_ids from usertrainingjob (+ itinerary /
        // date filters), same as the original $user_ids query builder.
        // ---------------------------------------------------------------

        $userIdsQuery = UserTrainingJob::query()
            ->select('user_training_job.user_id', 'user_training_job.id')
            ->where('user_training_job.company_id', $company_id)
            ->join('users', 'users.id', '=', 'user_training_job.user_id');

        if ($itinerary_name) {
            $jtg = JobTrainingGroup::where('company_id', $company_id)
                ->where('name', $itinerary_name)
                ->value('id');

            if (!$jtg) {
                return response()->json([
                    'error'   => 'Invalid itinerary name.',
                    'message' => 'The itinerary was not found.',
                ], 400);
            }
            $userIdsQuery->where('id', $jtg);
        }

        if ($itinerary_prefix) {
            $jtgPrefix = JobTrainingGroup::where('company_id', $company_id)
                ->where('prefix', $itinerary_prefix)
                ->value('id');

            if (!$jtgPrefix) {
                return response()->json([
                    'error'   => 'Invalid itinerary prefix.',
                    'message' => 'The itinerary was not found.',
                ], 400);
            }
            // NOTE: mirrors the original's ->andWhere(['prefix' => $jtg]);
            $userIdsQuery->where('prefix', $jtgPrefix);
        }

        if ($start_date && $end_date) {
            $userIdsQuery->whereBetween('date', [$start_date, $end_date]);
        }

        // ---------------------------------------------------------------
        // Lookups for the org-structure filters. Each resolves a name to
        // an ID and 400s if the name doesn't exist, exactly like Yii.
        // ---------------------------------------------------------------
        $uDivID = $uDepID = $uSubDepID = $uJobID = $uEmpID = $uTeamID = $uCatID = null;

        if ($user_division) {
            $uDivID = Location::where('company_id', $company_id)
                ->where('name', $user_division)
                ->value('id');

            if (!$uDivID) {
                return response()->json([
                    'error' => 'Invalid division.', 'message' => 'The division was not found.',
                ], 400);
            }
            $userIdsQuery->where('users.location_id', $uDivID);
        }

        if ($user_department) {
            $uDepID = Department::where('company_id', $company_id)
                ->where('name', $user_department)
                ->value('id');

            if (!$uDepID) {
                return response()->json([
                    'error' => 'Invalid department.', 'message' => 'The department was not found.',
                ], 400);
            }
            $userIdsQuery->where('users.department_id', $uDepID);
        }

        if ($user_subdepartment) {
            $uSubDepID = Subdepartment::where('company_id', $company_id)
                ->where('name', $user_subdepartment)
                ->value('id');

            if (!$uSubDepID) {
                return response()->json([
                    'error' => 'Invalid subdepartment.', 'message' => 'The subdepartment was not found.',
                ], 400);
            }
            $userIdsQuery->where('users.subdepartment_id', $uSubDepID);
        }

        if ($user_job) {
            $uJobID = Jobs::where('company_id', $company_id)
                ->where('name', $user_job)
                ->value('id');

            if (!$uJobID) {
                return response()->json([
                    'error' => 'Invalid job.', 'message' => 'The job was not found.',
                ], 400);
            }
            $userIdsQuery->where('users.work_id', $uJobID);
        }

        if ($user_employer) {
            $uEmpID = Employer::where('company_id', $company_id)
                ->where('name', $user_employer)
                ->value('id');

            if (!$uEmpID) {
                return response()->json([
                    'error' => 'Invalid employer.', 'message' => 'The employer was not found.',
                ], 400);
            }
            $userIdsQuery->where('users.employer_id', $uEmpID);
        }

        if ($user_team) {
            $uTeamID = Team::where('company_id', $company_id)
                ->where('name', $user_team)
                ->value('id');

            if (!$uTeamID) {
                return response()->json([
                    'error' => 'Invalid team.', 'message' => 'The team was not found.',
                ], 400);
            }
            $userIdsQuery->where('users.team_id', $uTeamID);
        }

        if ($user_category) {
            $uCatID = EmployeCategory::where('company_id', $company_id)
                ->where('name', $user_category)
                ->value('id');

            if (!$uCatID) {
                return response()->json([
                    'error' => 'Invalid employee category.', 'message' => 'The employee category was not found.',
                ], 400);
            }
            $userIdsQuery->where('users.employe_category_id', $uCatID);
        }

        $userIdRows = $userIdsQuery->get();
        $users = $userIdRows->pluck('user_id')->unique()->values()->all();

        // ---------------------------------------------------------------
        // Step 2: main user listing, with the same set of relations
        // eager-loaded that Yii pulled in via joinWith().
        // ---------------------------------------------------------------
        $query = User::query()
            ->with([
                'department', 'work', 'subdepartment', 'location', 'employer', 'role_user', 
                'section', 'team', 'employee_category', 'place_of_birth', 'subjob',
            ])
            ->where('users.company_id', $company_id)
            ->where('users.is_deleted', 0)
            ->where('username', '!=', 'admin1')
            ->where('username', '!=', 'strainer1')
            ->where('username', '!=', 'strainer12')
            ->where('status', '>', 0)
            ->whereIn('users.id', $users)
            ->when($uDivID, fn ($q) => $q->where('users.location_id', $uDivID))
            ->when($uDepID, fn ($q) => $q->where('users.department_id', $uDepID))
            ->when($uSubDepID, fn ($q) => $q->where('users.subdepartment_id', $uSubDepID))
            ->when($uJobID, fn ($q) => $q->where('users.work_id', $uJobID))
            ->when($uEmpID, fn ($q) => $q->where('users.employer_id', $uEmpID))
            ->when($uTeamID, fn ($q) => $q->where('users.team_id', $uTeamID))
            ->when($uCatID, fn ($q) => $q->where('users.employe_category_id', $uCatID));

        $filteredUsers = $query->get();

        if ($filteredUsers->isEmpty()) {
            return response()->json([]);
        }

        $userIDs = $filteredUsers->pluck('id')->all();

        // ---------------------------------------------------------------
        // Step 3: job groups derived from the filtered users
        // ---------------------------------------------------------------
        $jobGroupIDs = UserTrainingJob::where('company_id', $company_id)
            ->whereIn('user_id', $userIDs)
            ->pluck('job_training_group_id')
            ->unique()
            ->values()
            ->all();

        $groupsQuery = JobTrainingGroup::query()
            ->with('trainings')
            ->where('company_id', $company_id)
            ->whereIn('job_training_group.id', $jobGroupIDs);

        if ($itinerary_name) {
            $jtgId = JobTrainingGroup::where('company_id', $company_id)
                ->where('name', $itinerary_name)
                ->value('id');
            if ($jtgId) {
                $groupsQuery->where('job_training_group.id', $jtgId);
            }
        }

        if ($itinerary_prefix) {
            $jtgPrefixId = JobTrainingGroup::where('company_id', $company_id)
                ->where('prefix', $itinerary_prefix)
                ->value('id');
            if ($jtgPrefixId) {
                $groupsQuery->where('job_training_group.id', $jtgPrefixId);
            }
        }

        $groups = $groupsQuery->get();

        // ---------------------------------------------------------------
        // Step 4: collect all trainings tied to these groups (platform
        // 1 or 2 only, same as original).
        // ---------------------------------------------------------------
        $allTrainingIDs   = [];
        $allTrainingNames = [];
        $groupMap         = [];

        foreach ($groups as $group) {
            $trainings = Jobtrainingselection::query()
                ->select(['job_training_selection.training_id', 'training.name'])
                ->join('training', 'training.id', '=', 'job_training_selection.training_id')
                ->where('job_training_group_id', $group->id)
                ->whereIn('training.platform_id', [1, 2])
                ->get();

            $ids = $trainings->pluck('id')->all();
            $allTrainingIDs = array_merge($allTrainingIDs, $ids);
            $groupMap[$group->id] = $ids;

            foreach ($trainings as $training) {
                $allTrainingNames[$training->id] = $training->name;
            }
        }
        $allTrainingIDs = array_values(array_unique($allTrainingIDs));

        // ---------------------------------------------------------------
        // Step 5: bulk-fetch training progress (the "utrData" logic)
        // ---------------------------------------------------------------
        $trainingRecords = DB::table('user_training as ut')
            ->leftJoin('assigned_training as at', 'at.user_training_id', '=', 'ut.id')
            ->select([
                'ut.user_id',
                'ut.training_id',
                'ut.attestation',
                'ut.certification',
                'ut.progress',
                'at.id as assigned_id',
            ])
            ->whereIn('ut.user_id', $userIDs)
            ->whereIn('ut.training_id', $allTrainingIDs)
            ->get();

        // Index progress by [userID][trainingID]
        $progressMap = [];
        foreach ($trainingRecords as $record) {
            $progressMap[$record->user_id][$record->training_id] = $record;
        }

        // ---------------------------------------------------------------
        // Step 6: build the final response
        // ---------------------------------------------------------------
        $visible = AdminView::where('company_id', $company_id)
            ->get()
            ->pluck('visible_results', 'column_name')
            ->all();

        $jobStatusLabels = [
            1 => 'Permanent',
            2 => 'Permanent part-time',
            3 => 'Temporary full-time',
            4 => 'Temporary part-time',
        ];

        $result = [];

        foreach ($filteredUsers as $u) {
            $userData = [
                'user_id' => $u->id,
                'name'   => $u->fname . ' ' . $u->lname,
            ];

            if (!empty($visible['nas'])) {
                $userData['nap'] = $u->nas;
            }
            if (!empty($visible['role'])) {
                $userData['role'] = optional($u->role)->item_name;
            }
            if (!empty($visible['id'])) {
                $userData['matriculeID'] = $u->id;
            }
            if (!empty($visible['username'])) {
                $userData['username'] = $u->username;
            }
            if (!empty($visible['email'])) {
                $userData['corporate_email'] = $u->email;
            }
            if (!empty($visible['email2'])) {
                $userData['personal_email'] = $u->email2;
            }
            if (!empty($visible['department'])) {
                $userData['user_department'] = optional($u->dep)->depName;
            }
            if (!empty($visible['subdepartment'])) {
                $userData['user_subdepartment'] = optional($u->subdep)->subdepartmentName;
            }
            if (!empty($visible['employer'])) {
                $userData['user_employer'] = optional($u->empl)->employerName;
            }
            if (!empty($visible['location'])) {
                $userData['user_division'] = optional($u->loc)->locationName;
            }
            if (!empty($visible['teamID'])) {
                $userData['user_team'] = optional($u->team)->teamName;
            }
            if (!empty($visible['sectionID'])) {
                $userData['user_section'] = optional($u->section)->name;
            }
            if (!empty($visible['jobID'])) {
                $userData['user_job'] = optional($u->job)->jobName;
            }
            if (!empty($visible['job_status'])) {
                $userData['user_job_status'] = $jobStatusLabels[$u->job_status] ?? null;
            }
            if (!empty($visible['status'])) {
                if ($u->status > 0 || $u->status == -10) {
                    $userData['user_status'] = 'Active';
                } elseif ($u->status == 0) {
                    $userData['user_status'] = 'Inactive';
                } else {
                    $userData['user_status'] = null;
                }
            }
            if (!empty($visible['datestart'])) {
                $userData['user_start_date'] = $u->datestart;
            }
            if (!empty($visible['datestop'])) {
                $userData['user_stop_date'] = $u->datestop;
            }
            if (!empty($visible['lang'])) {
                $userData['user_lang'] = $u->lang;
            }
            if (!empty($visible['sex'])) {
                $userData['user_sex'] = $u->sex == 0 ? 'male' : ($u->sex == 1 ? 'female' : null);
            }
            if (!empty($visible['minority'])) {
                $userData['user_minority'] = $u->minority;
            }
            if (!empty($visible['dateofbirth'])) {
                $userData['user_birth_date'] = $u->dateofbirth;
            }
            if (!empty($visible['place_of_birth'])) {
                $userData['user_place_of_birth'] = optional($u->birthplace)->placeName;
            }
            if (!empty($visible['person_id'])) {
                $userData['user_perosn_id'] = $u->person_id;
            }
            if (!empty($visible['employeCategoryID'])) {
                $userData['user_employee_category'] = optional($u->employeeCategory)->categoryName;
            }
            if (!empty($visible['subposteID'])) {
                $userData['user_subposte'] = $u->subposteID != null ? optional($u->subposte)->subposteName : null;
            }
            if (!empty($visible['isLockoutResp'])) {
                $userData['user_is_lockout_responsible'] = $u->isLockoutResp;
            }
            if (!empty($visible['isProcedureResp'])) {
                $userData['user_is_procedure_responsible'] = $u->isProcedureResp;
            }

            $userData['itineraries'] = [];

            foreach ($groups as $group) {
                $groupData = [
                    'groupName' => $group->name,
                    'trainings' => [],
                ];

                $trainingsInGroup = $groupMap[$group->id] ?? [];
                foreach ($trainingsInGroup as $tID) {
                    $progress = $progressMap[$u->id][$tID] ?? null;

                    $groupData['trainings'][] = [
                        'training'      => $allTrainingNames[$tID],
                        'status'        => $progress ? 'started' : 'not_assigned',
                        'progress'      => $progress->progress ?? 0,
                        'attestation'   => $progress->attestation ?? null,
                        'certification' => $progress->certification ?? null,
                    ];
                }
                $userData['itineraries'][] = $groupData;
            }

            $result[] = $userData;
        }

        return response()->json($result);
    }


    public function user_training_info(Request $request)
    {
        [$user_techical, $company, $errorResponse] = $this->getAuthUserAndCompany($request);
        if ($errorResponse) {
            return $errorResponse;
        }

        // ---------------------------------------------------------------
        // Params (start_date, end_date, date_type are required)
        // ---------------------------------------------------------------

        $validator = $this->validateRequest($request, [
            'start_date' => 'required|date|date_format:Y-m-d',
            'end_date'   => 'required|date|date_format:Y-m-d',
            'date_type'  => 'required|in:1,2',    
        ]);
        if ($validator->fails()) 
        {
            return ApiResponse::error('Validation failed', $validator->errors(), 422);
        }
        $validated = $validator->validated();
 
        $start_date = $validated['start_date'];
        $end_date   = $validated['end_date'];
        $date_type  = $validated['date_type'];
 
        $id                     = $request->query('id');
        $user_department        = $request->query('user_department');
        $user_subdepartment     = $request->query('user_subdepartment');
        $user_division          = $request->query('user_division');
        $training_department    = $request->query('training_department');
        $training_subdepartment = $request->query('training_subdepartment');
        $training_division      = $request->query('training_division');
 
        $company_id = $user_techical->company_id;
        // ---------------------------------------------------------------
        // Date range validation
        // ---------------------------------------------------------------
        if ($start_date && $end_date) {
            $dtStart = Carbon::parse($start_date);
            $dtEnd   = Carbon::parse($end_date);
 
            if ($dtEnd->lt($dtStart) || $dtStart->diffInDays($dtEnd) > 366) {
                return response()->json([
                    'error'   => 'Invalid date range.',
                    'message' => 'The date range must be positive and cannot exceed one year.',
                ], 400);
            }
        }
 
        if ($date_type != 1 && $date_type != 2) {
            return response()->json([
                'name'    => 'Bad Request',
                'message' => 'Incorrect value of date_type',
                'code'    => 0,
                'status'  => 400,
                'type'    => 'yii\\web\\BadRequestHttpException',
            ], 400);
        }
 
        // ---------------------------------------------------------------
        // Which columns are visible for this company
        // ---------------------------------------------------------------
        $visible = AdminView::where('company_id', $company_id)
            ->get()
            ->pluck('visible_results', 'column_name')
            ->all();
 
        $lmsTrainer = Trainer::where('lname', 'LMS')
            ->where('company_id', $company_id)
            ->value('id');
 
        // ---------------------------------------------------------------
        // Build the dynamic SELECT list (same technique as before: one
        // selectRaw() call at the end so bindings line up in order).
        // ---------------------------------------------------------------
        $selects = [];
        $addSelect = function (string $sql, array $bindings = []) use (&$selects) {
            $selects[] = ['sql' => $sql, 'bindings' => $bindings];
        };
 
        $addSelect('assigned_training.id as user_training_id');
        $addSelect("CONCAT(users.lname, ', ', users.fname) as full_name");
 
        if (!empty($visible['nas'])) {
            $addSelect('users.nas as nap');
        }
        // if (!empty($visible['role'])) {
        //     $addSelect('roles.name as role');
        // }
        if (!empty($visible['id'])) {
            $addSelect('users.id as id');
        }
        if (!empty($visible['username'])) {
            $addSelect('users.username as username');
        }
        if (!empty($visible['email'])) {
            $addSelect('users.email as corporate_email');
        }
        if (!empty($visible['email2'])) {
            $addSelect('users.email2 as personal_email');
        }
        if (!empty($visible['department'])) {
            $addSelect('user_department.name as user_department');
        }
        if (!empty($visible['subdepartment'])) {
            $addSelect('user_subdepartment.name as user_subdepartment');
        }
        if (!empty($visible['employer'])) {
            $addSelect('employers.name as user_employer');
        }
        if (!empty($visible['location'])) {
            $addSelect('user_division.name as user_division');
        }
        if (!empty($visible['teamID'])) {
            $addSelect('user_team.name as user_team');
        }
        if (!empty($visible['sectionID'])) {
            $addSelect('sections.name as user_section');
        }
        if (!empty($visible['jobID'])) {
            $addSelect('works.name as user_job');
        }
        if (!empty($visible['job_status'])) {
            $addSelect("CASE
                WHEN users.job_status IS NULL THEN ''
                WHEN users.job_status = 1 THEN 'Permanent'
                WHEN users.job_status = 2 THEN 'Permanent part-time'
                WHEN users.job_status = 3 THEN 'Temporary full-time'
                WHEN users.job_status = 4 THEN 'Temporary part-time'
                ELSE null
            END as user_job_status");
        }
        if (!empty($visible['status'])) {
            $addSelect("CASE
                WHEN users.status > 0 THEN 'Active'
                WHEN users.status = 0 THEN 'Inactive'
                WHEN users.status = -10 THEN 'Active'
                ELSE null
            END as user_status");
        }
        if (!empty($visible['datestart'])) {
            $addSelect('users.datestart as user_start_date');
        }
        if (!empty($visible['datestop'])) {
            $addSelect('users.datestop as user_stop_date');
        }
        if (!empty($visible['lang'])) {
            $addSelect('users.lang as user_lang');
        }
        if (!empty($visible['sex'])) {
            $addSelect("CASE
                WHEN users.sex = 0 THEN 'male'
                WHEN users.sex = 1 THEN 'female'
                ELSE null
            END as user_sex");
        }
        if (!empty($visible['minority'])) {
            $addSelect('users.minority as user_minority');
        }
        if (!empty($visible['dateofbirth'])) {
            $addSelect('users.dateofbirth as user_birth_date');
        }
        if (!empty($visible['place_of_birth'])) {
            $addSelect('place_of_birth.name as user_plcae_of_birth');
        }
        if (!empty($visible['person_id'])) {
            $addSelect('users.person_id as user_perosn_id');
        }
        if (!empty($visible['employeCategoryID'])) {
            $addSelect('employee_category.name as user_employee_category');
        }
        if (array_key_exists('subposteID', $visible) && $visible['subposteID']) {
            $addSelect('subjobs.name as user_subposte');
        }
        if (!empty($visible['is_lockout_resp'])) {
            $addSelect('users.is_lockout_resp as user_is_lockout_responsible');
        }
        if (!empty($visible['is_procedure_resp'])) {
            $addSelect('users.is_procedure_resp as user_is_procedure_responsible');
        }
 
        // Fixed training/activity fields, always present
        $addSelect('training.name as training_name');
        $addSelect('ROUND(training.duration_th / 60, 2) as duration_theory');
        $addSelect('ROUND(training.duration_pr / 60, 2) as duration_practice');
        $addSelect('assigned_training.training_demand_id as training_demand_id');
        $addSelect('demand_team.name as training_demand_team');
        $addSelect('platforms.type as platform');
        $addSelect('training_department.name as training_department');
        $addSelect('training_subdepartment.name as training_subdepartment');
        $addSelect('training_division.name as training_division');
        $addSelect('assigned_training.attest_date as attestation_date');
        $addSelect('assigned_training.cert_date as certification_date');
        $addSelect("CASE
            WHEN training.platform_id = 2 THEN 0
            WHEN assigned_training.cert_date IS NOT NULL OR assigned_training.attest_date IS NOT NULL THEN 1
            ELSE 0
        END as lms");
        $addSelect("CASE
            WHEN training.platform_id IN (1, 4) AND NOT EXISTS (
                SELECT 1 FROM activities
                WHERE activities.assigned_training_id = assigned_training.id
                AND activities.type = 'Theory'
                AND (activities.trainer_id = ? OR activities.trainer_id IS NULL)
                AND activities.status != 'Completed'
            ) AND EXISTS (
                SELECT 1 FROM activities
                WHERE activities.assigned_training_id = assigned_training.id
                AND activities.type = 'Theory'
            ) THEN 1 ELSE 0 END as theory_by_trainer_done", [$lmsTrainer]);
        $addSelect("CASE
            WHEN training.platform_id IN (2, 4) AND NOT EXISTS (
                SELECT 1 FROM activities
                WHERE activities.assigned_training_id = assigned_training.id
                AND activities.type = 'Practice'
                AND (activities.trainer_id != ? OR activities.trainer_id IS NULL)
                AND activities.status != 'Completed'
            ) AND EXISTS (
                SELECT 1 FROM activities
                WHERE activities.assigned_training_id = assigned_training.id
                AND activities.type = 'Practice'
            ) THEN 1 ELSE 0 END as practice_by_trainer_done", [$lmsTrainer]);
        $addSelect('categories.new_name as category');
        $addSelect('training.prefix as prefix');
        $addSelect("CASE
            WHEN trainers.lname = 'LMS' THEN trainers.lname
            ELSE CONCAT(trainers.lname, ', ', trainers.fname)
        END as trainer");
        $addSelect('assigned_training.start_date as assigned_date');
        $addSelect('assigned_training.due_date as due_date');
        $addSelect('assigned_training.comments as comments');
        $addSelect('assigned_training.result as result');
        $addSelect('assigned_training.status as status');
        $addSelect('assigned_training.refresh_date as refresh_date');
        $addSelect("CASE
            WHEN assigned_training.refresh_date IS NULL THEN 1
            WHEN assigned_training.refresh_date > CURDATE() THEN 1
            ELSE 0
        END as is_valid");
 
        if ($company_id == 15) {
            $addSelect('training.interforce_training_id as interforce_training_id');
            $addSelect('training.interforce_procedure_id as interforce_procedure_id');
        }
 
        // ---------------------------------------------------------------
        // Base query + joins
        // ---------------------------------------------------------------
        $query = DB::table('assigned_training')
            ->leftJoin('users', function ($join) {
                $join->on('assigned_training.user_id', '=', 'users.id')
                     ->where('users.is_deleted', 0);
            })
            ->leftJoin('training', 'assigned_training.training_id', '=', 'training.id')
            ->leftJoin('categories', 'assigned_training.category_id', '=', 'categories.id')
            // ->leftJoin('role_user', 'users.id', '=', 'role_user.user_id')
            // ->leftJoin('roles', 'roles.id', '=', 'role_user.role_id')
            ->leftJoin('works', 'users.work_id', '=', 'works.id')
            ->leftJoin('platforms', 'assigned_training.platform_id', '=', 'platforms.id')
            ->leftJoin('training_demand', 'assigned_training.training_demand_id', '=', 'training_demand.id')
            ->leftJoin('trainers', 'assigned_training.trainer_id', '=', 'trainers.id')
            ->leftJoin('departments as training_department', 'training_department.id', '=', 'training.department_id')
            ->leftJoin('subdepartments as training_subdepartment', 'training_subdepartment.id', '=', 'training.subdepartment_id')
            ->leftJoin('locations as training_division', 'training_division.id', '=', 'training.location_id')
            ->leftJoin('departments as user_department', 'user_department.id', '=', 'users.department_id')
            ->leftJoin('subdepartments as user_subdepartment', 'user_subdepartment.id', '=', 'users.subdepartment_id')
            ->leftJoin('locations as user_division', 'user_division.id', '=', 'users.location_id')
            ->leftJoin('employers', 'employers.id', '=', 'users.employer_id')
            ->leftJoin('teams as user_team', 'user_team.id', '=', 'users.team_id')
            ->leftJoin('sections', 'sections.id', '=', 'users.section_id')
            ->leftJoin('teams as demand_team', 'demand_team.id', '=', 'training_demand.team_id')
            ->leftJoin('employe_category as employee_category', 'employee_category.id', '=', 'users.employe_category_id')
            ->leftJoin('subjobs', 'subjobs.id', '=', 'users.subjob_id')
            ->leftJoin('place_of_birth', 'place_of_birth.id', '=', 'users.place_of_birth_id')
            ->where('users.company_id', $company_id);
 
        if ($date_type == 1) {
            $query->whereBetween('assigned_training.start_date', [$start_date, $end_date]);
        } elseif ($date_type == 2) {
            $query->where(function ($q) use ($start_date, $end_date) {
                $q->whereBetween('assigned_training.attest_date', [$start_date, $end_date])
                  ->orWhereBetween('assigned_training.cert_date', [$start_date, $end_date]);
            });
        }
 
        if ($id) {
            $query->where('users.id', $id);
        }
 
        if ($user_department) {
            $uDepID = Department::where('company_id', $company_id)
                ->where('name', $user_department)
                ->value('id');
            if (!$uDepID) {
                return response()->json([
                    'error' => 'Invalid user department.', 'message' => 'The user deprtment was not found.',
                ], 400);
            }
            $query->where('users.department_id', $uDepID);
        }
 
        if ($user_subdepartment) {
            $uSubDepID = Subdepartment::where('company_id', $company_id)
                ->where('name', $user_subdepartment)
                ->value('id');
            if (!$uSubDepID) {
                return response()->json([
                    'error' => 'Invalid user subdepartment.', 'message' => 'The user subdepartment was not found.',
                ], 400);
            }
            $query->where('users.subdepartment_id', $uSubDepID);
        }
 
        if ($user_division) {
            $uDivID = Location::where('company_id', $company_id)
                ->where('name', $user_division)
                ->value('id');
            if (!$uDivID) {
                return response()->json([
                    'error' => 'Invalid user division.', 'message' => 'The user division was not found.',
                ], 400);
            }
            $query->where('users.location_id', $uDivID);
        }
 
        if ($training_department) {
            $tDepID = Department::where('company_id', $company_id)
                ->where('name', $training_department)
                ->value('id');
            if (!$tDepID) {
                return response()->json([
                    'error' => 'Invalid training department.', 'message' => 'The training department was not found.',
                ], 400);
            }
            $query->where('training.department_id', $tDepID);
        }
 
        if ($training_subdepartment) {
            $tSubDepID = Subdepartment::where('company_id', $company_id)
                ->where('name', $training_subdepartment)
                ->value('id');
            if (!$tSubDepID) {
                return response()->json([
                    'error' => 'Invalid training subdepartment.', 'message' => 'The training subdepartment was not found.',
                ], 400);
            }
            $query->where('training.subdepartment_id', $tSubDepID);
        }
 
        if ($training_division) {
            $tDivID = Location::where('company_id', $company_id)
                ->where('name', $training_division)
                ->value('id');
            if (!$tDivID) {
                return response()->json([
                    'error' => 'Invalid training division.', 'message' => 'The training division was not found.',
                ], 400);
            }
            $query->where('training.location_id', $tDivID);
        }
 
        // ---------------------------------------------------------------
        // Apply the dynamically-built SELECT list and run.
        // ---------------------------------------------------------------
        $selectSql      = implode(', ', array_column($selects, 'sql'));
        $selectBindings = array_merge(...array_map(fn ($s) => $s['bindings'], $selects));
 
        $assignedTrainings = $query
            ->selectRaw($selectSql, $selectBindings)
            ->get()
            ->map(fn ($row) => (array) $row)
            ->all();
 
        if (empty($assignedTrainings)) {
            return response()->json([]);
        }
 
        // ---------------------------------------------------------------
        // Bulk-fetch activities for every returned training, then group
        // them back onto their parent row.
        // ---------------------------------------------------------------
        $trainingIds = array_column($assignedTrainings, 'user_training_id');
 
        $activities = DB::table('activities')
            ->leftJoin('trainers', 'trainers.id', '=', 'activities.trainer_id')
            ->select([
                'activities.assigned_training_id as user_training_id',
                'activities.Date',
                'activities.Type',
                'activities.completed',
                DB::raw("CASE
                    WHEN trainers.lname = 'LMS' THEN trainers.lname
                    ELSE CONCAT(trainers.lname, ', ', trainers.fname)
                END as trainer_name"),
                'activities.Duration',
                'activities.Status',
                'activities.Notes',
            ])
            ->whereIn('activities.assigned_training_id', $trainingIds)
            ->get();
 
        $activitiesGrouped = [];
        foreach ($activities as $activity) {
            $activity = (array) $activity;
            $linkId = $activity['user_training_id'];
            unset($activity['user_training_id']);
            $activitiesGrouped[$linkId][] = $activity;
        }
 
        foreach ($assignedTrainings as &$training) {
            $parentId = $training['user_training_id'];
            $training['activities'] = $activitiesGrouped[$parentId] ?? [];
            unset($training['user_training_id']);
        }
        unset($training);
 
        return response()->json($assignedTrainings);
    }



    public function competency_index(Request $request)
    {
        [$user_techical, $company, $errorResponse] = $this->getAuthUserAndCompany($request);
        if ($errorResponse) {
            return $errorResponse;
        }
        
        $company_id = $user_techical->company_id;

        $competencies = Competency::select(['name', 'prefix'])
                        ->where('company_id', $company_id)
                        ->orderBy('name', 'asc')
                        ->get();
        
        return response()->json($competencies);
    }



    public function competency_create(Request $request){
        [$user_techical, $company, $errorResponse] = $this->getAuthUserAndCompany($request);
        if ($errorResponse) {
            return $errorResponse;
        }

        $company_id = $user_techical->company_id;

        $validator = $this->validateRequest($request, [
            'name' => 'required|string|max:100',
            'prefix' => 'nullable|string|max:100',
        ]);
        if ($validator->fails()) 
        {
            return ApiResponse::error('Validation failed', $validator->errors(), 422);
        }
        $validated = $validator->validated();
 
        $name   = $validated['name'];
        $prefix = $validated['prefix'];

        $competency = Competency::firstOrCreate([
            'name' => $name,
            'prefix' => $prefix,
            'company_id' => $company_id
        ]);

        if(!$competency->wasRecentlyCreated){
            return ApiResponse::error("Competency already exists", "Name already in use", 400);
        } else {
            return response()->json([
                'success' => true,
                'message' => "Success",
                'id' => $competency->id,
            ], 201);
        }
    }


    public function competency_update(Request $request){
        [$user_techical, $company, $errorResponse] = $this->getAuthUserAndCompany($request);
        if ($errorResponse) {
            return $errorResponse;
        }   
        
        $company_id = $user_techical->company_id;

        $validator = $this->validateRequest($request, [
            'id' => 'required|integer',
            'name' => 'required|string|max:100',
            'prefix' => 'nullable|string|max:100',
        ]);
        if ($validator->fails()) 
        {
            return ApiResponse::error('Validation failed', $validator->errors(), 422);
        }
        $validated = $validator->validated();
 
        $competency_data = [
            'name' => $validated['name'],
            'prefix' => $validated['prefix'],
        ];

        $competency = Competency::where('id', $validated['id'])->where('company_id', $company_id)->first();
        if(!$competency){
            return ApiResponse::error("Competency not found", "Competency not found", 404);
        }

        $competency->update($competency_data);
        return response()->json([
            'success' => true,
            'message' => "Success",
            'id' => $competency->id,
        ], 201);
    }

    /**
     * Normalize input array keys case-insensitively to match validation rule keys.
     *
     * @param array $input
     * @param array $rules
     * @return array
     */
    protected function makeKeysCaseInsensitive(array $input, array $rules = []): array
    {
        $ruleKeyMap = [];
        foreach (array_keys($rules) as $ruleKey) {
            $ruleKeyMap[strtolower($ruleKey)] = $ruleKey;
            $parts = explode('.', $ruleKey);
            foreach ($parts as $part) {
                if ($part !== '*') {
                    $ruleKeyMap[strtolower($part)] = $part;
                }
            }
        }

        $normalized = [];
        foreach ($input as $key => $value) {
            $targetKey = $key;
            if (!is_numeric($key)) {
                $lowerKey = strtolower($key);
                if (isset($ruleKeyMap[$lowerKey])) {
                    $targetKey = $ruleKeyMap[$lowerKey];
                }
            }

            if (is_array($value)) {
                $normalized[$targetKey] = $this->makeKeysCaseInsensitive($value, $rules);
            } else {
                $normalized[$targetKey] = $value;
            }
        }

        return $normalized;
    }

    /**
     * Create a Validator instance after making request input keys case-insensitive against rules.
     *
     * @param Request $request
     * @param array $rules
     * @param array $messages
     * @param array $customAttributes
     * @return \Illuminate\Validation\Validator
     */
    protected function validateRequest(Request $request, array $rules, array $messages = [], array $customAttributes = [])
    {
        $input = $this->makeKeysCaseInsensitive($request->all(), $rules);
        return Validator::make($input, $rules, $messages, $customAttributes);
    }


    private function assignProfiles($user, $training_profiles, $training_group_reset = false, $sendNewNotification = false, $sendNewNotificationDemand = false){
        $notification_sent = false;
        
        $groups = [];
        foreach (explode(',', $training_profiles) as $profile) {
            // Get training group from profile
            if(trim($profile) == "") continue;
            $group = TrainingGroup::where('interforce_profile_id', intval(trim($profile)))->first();
            if(!$group) continue;
            if(!$user->access_traininggroup || $training_group_reset){
                if($user->access_traininggroup != $group->id){
                    $user->access_traininggroup = $group->id;
                    $user->access_traininggroup_done = 0;
                    $user->save();
                }
            }

            // Get trainings of the group
            $trs = TrainingSelection::where('training_group_id', $group->id)->get();

            // Loop through trainings and assign each training to the user
            $new_tr = FALSE;
            $training_ids = [];
            foreach($trs as $tr){
                $utr_exists = UserTraining::where(['user_id' => $user->id, 'training_id' => $tr->training_id])->first();
                if (!$utr_exists){
                    $training_ids[] = $tr->training_id;
                    $new_tr = $new_tr || TRUE;
                }
            }
            $this->store(date('Y-m-d'), $user->id, $training_ids);
            if($sendNewNotification) $new_tr = TRUE;
            if($new_tr){
                // dispatch(new GroupTrainingEmailJob('new_training', $user, 'training_group'));
                // $groups[] = $group->name;
                // $log = new Logs();
                // $log->company_id = $user->company_id;
                // $log->user_id = $user->id;
                // $log->activity_type = Logs::GROUP_TRAINING_ASSIGNEMENT;
                // $log->comment = 'Group of training: ' . $group->name . '[' . $group->id . '] was assigned to user: ' . $user->lname . ' ' . $user->fname;
                // $log->save();
            }
        }

        return $notification_sent;
    }


    private function store($start_date, $user_id, $training_id, $end_date = null)
    {
        
        $user = User::find($user_id);
        if ($user){
            $this->check_company($user);
            $trainings = Training::whereIn('id', $training_id)->get();
            $trainer = null;

            // $survey = Training::where('company_id', $user->company_id)
            //                 ->where('category_id', 5)
            //                 ->where('active', 1)
            //                 ->first();

            $user_training_ids = [];
            foreach ($trainings as $training)
            {
                $userTrainingController = new UserTrainingController(request());
                list($user_training, $assigned_training) = $userTrainingController->store_template($training, $user, $start_date, $end_date, $trainer);

                // if ($survey)
                // {
                //     /*
                //     list($user_survey, $assigned_survey) = $this->store_template($survey, $user, $start_date, $end_date, $trainer);
                //     $user_training->survey_id = $user_survey->id;
                //     $user_training->save();
                //     $assigned_training->survey_id = $user_survey->id;
                //     $assigned_training->save();
                //     */
                // }
                $user_training_ids[] = $user_training->id;

                LogService::logTrainingAssignment($user, $training);

                // send email to user for new training assignation on queue
                // dispatch(new TrainingEmailJob('new_training', $user, $training, null));
            }
        }
        else{
            $this->not_found();
        }
        return $user_training_ids;
    }
}