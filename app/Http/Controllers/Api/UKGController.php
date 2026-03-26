<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\UserCreated;
use App\Mail\UserReactivated;
use App\Models\Company;
use App\Models\Department;
use App\Models\Division;
use App\Models\EmployeCategory;
use App\Models\Employer;
use App\Models\GroupsCompany;
use App\Models\Location;
use App\Models\Matricule;
use App\Models\Section;
use App\Models\Subdepartment;
use App\Models\Team;
use App\Models\User;
use App\Models\UsersRoles;
use App\Models\Work;
use App\Services\LogService;
use App\Services\UKGService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UKGController
{
    protected $service;
    protected $send_mail_to_user;
    protected $user_id;

    /**
     * __construct
     */
    public function __construct()
    {
        $this->service = new UKGService();
        $this->send_mail_to_user = env('API_UKG_SEND_MAIL_TO_USER', false);
        $user = User::where('ref', 'technical-user-api')->first();
        $this->user_id = $user ? $user->id : 0;
    }

    /**
     * execute
     */
    public function execute()
    {
        // login
        echo 'login' . PHP_EOL;
        $login = $this->login();
        $login_success = $login->success;
        $login_data = $login->data;

        if ($login_success)
        {
            // ExecuteReport
            echo 'ExecuteReport' . PHP_EOL;
            $ExecuteReport = $this->ExecuteReport();
            $ExecuteReport_success = $ExecuteReport->success;
            $ExecuteReport_data = $ExecuteReport->data;

            $ReportKey = $ExecuteReport_data->ReportKey ?? false;
            $ReportRetrievalUri = $ExecuteReport_data->ReportRetrievalUri ?? false;
            if ($ExecuteReport_success && $ReportKey)
            {
                // ReportStream
                echo 'ReportStream' . PHP_EOL;
                $ReportStream = $this->ReportStream($ReportKey, $ReportRetrievalUri);
                $ReportStream_success = $ReportStream->success;
                $ReportStream_data = $ReportStream->data;
                if ($ReportStream_success)
                {
                    foreach ($ReportStream_data as $ReportStream_row)
                    {
                        $user = $this->create_or_update($ReportStream_row);
                        if ($user)
                        {
                            $id = $user->id;
                            $uid = $user->uid;
                            $type = $user->is_create ? 'Create' : 'Update';
                            $status = $user->status == 1 ? 'Active' : ($user->status == 0 ? 'Inactive' : 'Other');
                            echo "$type => $uid : $id ($status)" . PHP_EOL;
                        }
                        else 
                        {
                            $data_user = (array) $ReportStream_row;
                            echo $data_user['Employee Number'] . 'Create or Update Failed' . PHP_EOL;
                        }
                    }
                }
            }

            // Logoff
            echo 'Logoff' . PHP_EOL;
            $Logoff = $this->Logoff();
            $Logoff_success = $Logoff->success;
            $Logoff_data = $Logoff->data;
        }
    }

    /**
     * login
     */
    public function login()
    {
        $response = $this->service->login();

        $response_object = $response->getData();
        
        return $response_object;
    }

    /**
     * GetReportList
     */
    public function GetReportList()
    {
        $response = $this->service->GetReportList();
        
        $response_object = $response->getData();

        return $response_object;
    }

    /**
     * ExecuteReport
     */
    public function ExecuteReport()
    {
        $response = $this->service->ExecuteReport();
        
        $response_object = $response->getData();

        return $response_object;
    }

    /**
     * GetReportParameters
     */
    public function GetReportParameters()
    {
        $response = $this->service->GetReportParameters();
        
        $response_object = $response->getData();

        return $response_object;
    }

    /**
     * ReportStream
     */
    public function ReportStream($ReportKey, $ReportRetrievalUri)
    {
        $response = $this->service->ReportStream($ReportKey, $ReportRetrievalUri);
        
        $response_object = $response->getData();

        return $response_object;
    }

    /**
     * Logoff
     */
    public function Logoff()
    {
        $response = $this->service->Logoff();

        $response_object = $response->getData();
        
        return $response_object;
    }

    /**
     * create_or_update
     */
    protected function create_or_update($data_user)
    {
        $list_status = ['Active' => User::STATUS_ACTIVE, 'Terminated' => User::STATUS_INACTIVE];
        $list_job_status = ['Full Time' => 1, 'Part Time' => 2];

        $data_user = (array) $data_user;

        $EmployeeNumber = $data_user['Employee Number'];
        $LastName = $data_user['Last Name'];
        $FirstName = $data_user['First Name'];
        $Company = $data_user['Company'];
        $EmailAddress = $data_user['Email Address'];
        $SeniorityDate = $data_user['Seniority Date'];
        $LastHireDate = $data_user['Last Hire Date'];
        $TerminationDate = $data_user['Termination Date'];
        $Division = $data_user['Division'];
        $Department = $data_user['Department'];
        $LocationCode = $data_user['Location Code'];
        $Location = $data_user['Location'];
        $SupervisorName = $data_user['Supervisor Name'];
        $EmployeeNumberSupervisor = $data_user['Employee Number (Supervisor)'];
        $JobTitle = $data_user['Job Title'];
        $Shift = $data_user['Shift'];
        $FullPartTime = $data_user['Full/Part Time'];
        $PayGroup = $data_user['Pay Group'];
        $EmployeeType = $data_user['Employee Type'];
        $EmploymentStatus = $data_user['Employment Status'];

        DB::beginTransaction();
        try 
        {
            $company = Company::where('name', $Company)->first();
            if (!$company)
            {
                $group_company = GroupsCompany::where('name', 'like', '%MPG%')->first();
                $company = new Company();
                $company->name = $Company;
                $company->login_code = $this->generate_login_code($Company);
                $company->group_company_id = $group_company ? $group_company->id : null;
                $company->save();

                if ($company)
                {
                    $matricule = new Matricule();
                    $matricule->company_id = $company->id;
                    $matricule->counter = 1;
                    $matricule->save();

                    $strainer1 = new User();
                    $strainer1->uid = 'strainer1@' . strtolower(str_replace(' ', '', $company->name));
                    $strainer1->fname = 'Account';
                    $strainer1->lname = 'Strainer1';
                    $strainer1->username = 'strainer1';
                    $strainer1->email = 'admin@' . strtolower(str_replace(' ', '', $company->name)) . '.com';
                    $strainer1->password_ref = Str::random(12);
                    $strainer1->company_id = $company->id;
                    $strainer1->status = 1;
                    $strainer1->ref = hash('sha256', $strainer1->username . '-' . $strainer1->company_id);
                    $default_password = 'k34@gXVl(FO4ApS';
                    $strainer1->password = bcrypt($default_password);
                    $strainer1->password_plain = $default_password;
                    $strainer1->microsoft_token_expires_at = date('Y-m-d H:i:s');
                    $strainer1->save();
                    
                    if ($strainer1)
                    {
                        $user_role = new UsersRoles();
                        $user_role->user_id = $strainer1->id;
                        $user_role->role_id = 1;
                        $user_role->save();
                    }
                }
            }

            $is_create = false;
            $user = User::where('company_id', $company->id)->where('uid', $EmployeeNumber)->first();
            if (!$user)
            {
                $is_create = true;
                $user = new User();
            }

            $user->uid = $EmployeeNumber;
            $user->lname = $LastName;
            $user->fname = $FirstName;
            $user->company_id = $company->id;
            $user->email = $EmailAddress;
            $user->seniority_date = $SeniorityDate;
            $user->datestart = $LastHireDate ? Carbon::parse($LastHireDate)->toDateString() : null;
            $user->datestop = $TerminationDate ? Carbon::parse($TerminationDate)->toDateString() : null;
            $user->division = $this->get_or_create('division', $Division, $company->id, $user->division);
            $user->department_id = $this->get_or_create('department', $Department, $company->id, $user->department_id);
            $user->location_id = $this->get_or_create('location', $Location, $company->id, $user->location_id, $LocationCode);
            $user->work_id = $this->get_or_create('poste', $JobTitle, $company->id, $user->work_id);
            $user->team_id = $this->get_or_create('equipe', $Shift, $company->id, $user->team_id);
            $user->job_status = $list_job_status[$FullPartTime] ?? null;
            $user->section_id = $this->get_or_create('section', $PayGroup, $company->id, $user->section_id);
            $user->status = $list_status[$EmploymentStatus] ?? null;
            $user->employe_category_id = $this->get_or_create('employee_categorie', $EmployeeType, $company->id, $user->employe_category_id);

            if ($is_create)
            {
                $user->username = $this->generate_unique_username($user->lname, $user->fname, $company->id);
                $user->ref = hash('sha256', ($user->username ?? '') . '-' . ($user->company_id ?? ''));
                $user->lang = 'en';
                $password = Str::random(10);
                $user->password = Hash::make($password);
                $user->password_plain = $password;

                $user->microsoft_token_expires_at = date('Y-m-d H:i:s');
            }
            $user->save();

            if ($user)
            {
                if ($is_create)
                {
                    $user_role = new UsersRoles();
                    $user_role->user_id = $user->id;
                    $user_role->role_id = 4;
                    $user_role->save();

                    $email = $user->email;
                    if ($email && $this->send_mail_to_user)
                    {
                        $mailBuilder = Mail::to($email);
                        $mailBuilder->send(new UserCreated($user, $user->password, $email));
                    }

                    LogService::logUserCreation($user, $this->user_id);
                }
                else 
                {
                    if ($user->status == User::STATUS_INACTIVE && $EmploymentStatus == User::STATUS_ACTIVE)
                    {
                        $email = $user->email;
                        if ($email && $this->send_mail_to_user)
                        {
                            $mailBuilder = Mail::to($email);
                            $mailBuilder->send(new UserReactivated($user));
                        }
                        LogService::logUserActivation($user, $this->user_id);
                    }
                    else if ($user->status == User::STATUS_ACTIVE && $EmploymentStatus == User::STATUS_INACTIVE)
                    {
                        LogService::logUserDeactivation($user, $this->user_id);
                    }
                }
            }
            $user->is_create = $is_create;
            DB::commit();
        } 
        catch (QueryException $e) 
        {
            DB::rollBack();
            if ($is_create)
            {
                Log::error('[UKG]User creation failed: ' . $e->getMessage());
            }
            else 
            {
                Log::error('[UKG]User update failed: ' . $e->getMessage());
            }
            print($e->getMessage());
            $user = false;
        }

        return $user;
    }

    /**
     * get_or_create
     */
    protected function get_or_create($name, $value, $company_id, $default_value = null, $code=null)
    {
        if (!$value)
        {
            return $default_value;
        }

        $id = null;
        switch ($name)
        {
            case 'division':
                $division = Division::where('company_id', $company_id)->where('name', $value)->first();
                if (!$division)
                {
                    $division = Division::create(['name' => $value, 'company_id' => $company_id]);
                }
                $id = $division->id;
                break;
            case 'location':
                $location = Location::where('company_id', $company_id)->where('name', $value)->first();
                if (!$location)
                {
                    $location = Location::create(['name' => $value, 'company_id' => $company_id, 'code' => $code]);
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
     * generate_login_code
     */
    public function generate_login_code($name)
    {
        $words = preg_split('/\s+/', trim($name));
        $initials = '';

        foreach ($words as $word) 
        {
            if ($word !== '') 
            {
                $initials .= strtoupper($word[0]);
            }
        }

        $initials = substr($initials, 0, 3);

        while (strlen($initials) < 3) 
        {
            $initials .= chr(rand(65, 90));
        }

        $numbers = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

        $letters = chr(rand(97, 122)) . chr(rand(97, 122)); // a-z

        return $initials . $numbers . $letters;
    }
}
