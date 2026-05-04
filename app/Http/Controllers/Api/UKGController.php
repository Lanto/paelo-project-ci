<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\AppController;
use App\Http\Controllers\Controller;
use App\Mail\ApiUKGEmail;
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
use App\Models\WorkStatus;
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
    protected $user;

    /**
     * __construct
     */
    public function __construct()
    {
        $this->service = new UKGService();
        $this->send_mail_to_user = env('API_UKG_SEND_MAIL_TO_USER', false);
        $user = User::where('ref', 'technical-user-api')->first();
        $this->user = $user;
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
                    $data_mail = [];
                    foreach ($ReportStream_data as $ReportStream_row)
                    {
                        $data_user = (array) $ReportStream_row;

                        $EmailAddress = $data_user['Email Address'];
                        if (filter_var($EmailAddress, FILTER_VALIDATE_EMAIL))
                        {
                            $return = $this->create_or_update($ReportStream_row);
                            $success = $return['success'];
                            $user = $return['user'];
                            if ($success)
                            {
                                $id = $user->id;
                                $uid = $user->uid;
                                $type = $user->is_create ? 'Create' : 'Update';
                                $status = $user->status == 1 ? 'Active' : ($user->status == 0 ? 'Inactive' : 'Other');
                                echo "$type => $uid : $id ($status)" . PHP_EOL;
                            }
                            else 
                            {
                                echo $data_user['Employee Number'] . 'Create or Update Failed' . PHP_EOL;
                                $data_mail['Create or Update Failed : ' . $data_user['Employee Number']] = $user;
                            }
                        }
                        else 
                        {
                            $data_mail['E-mail address invalid : "' . $EmailAddress . '"'] = $data_user;
                        }
                    }

                    if (count($data_mail))
                    {
                        $this->send_email($data_mail);
                    }
                }
                else 
                {
                    $data_mail = [];
                    $data_mail['Report Stream Error'] = $ReportStream->message ?? '';
                    $this->send_email($data_mail);
                }
            }
            else 
            {
                $data_mail = [];
                $data_mail['Execute Report Error'] = $ExecuteReport->message ?? '';
                $this->send_email($data_mail);
            }

            // Logoff
            echo 'Logoff' . PHP_EOL;
            $Logoff = $this->Logoff();
            $Logoff_success = $Logoff->success;
            if (!$Logoff_success)
            {
                $data_mail = [];
                $data_mail['Logoff Error'] = $Logoff->message ?? '';
                $this->send_email($data_mail);

                print_r($Logoff->message);
            }
        }
        else 
        {
            $data_mail = [];
            $data_mail['Login error'] = $login->message ?? '';
            $this->send_email($data_mail);

            print_r($login->message);
            echo PHP_EOL;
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
        $langs = ['French' => 'fr', 'English' => 'en', 'Spanish' => 'es', 'Portuguese' => 'pt'];

        $data_user = (array) $data_user;

        $EmployeeNumber = $data_user['Employee Number'];
        $LastName = $data_user['Last Name'];
        $FirstName = $data_user['First Name'];
        $CompanyCode = $data_user['Company Code'];
        $Company = $data_user['Company'];
        $EmailAddress = $data_user['Email Address'];
        $SeniorityDate = $data_user['Seniority Date'];
        $LastHireDate = $data_user['Last Hire Date'];
        $TerminationDate = $data_user['Termination Date'];
        $Division = $data_user['Division'];
        $Department = $data_user['Department'];
        $LocationCode = $data_user['Location Code'];
        $Location = $data_user['Location'];
        $PreferredLanguageForPayStatement = $data_user['Preferred Language For Pay Statement'];
        $SupervisorName = $data_user['Supervisor Name'];
        $EmployeeNumberSupervisor = $data_user['Employee Number (Supervisor)'];
        $EmailSupervisor = $data_user['Email (Supervisor)'];
        $JobTitle = $data_user['Job Title'];
        $Shift = $data_user['Shift'];
        $FullPartTime = $data_user['Full/Part Time'];
        $PayGroup = $data_user['Pay Group'];
        $EmployeeType = $data_user['Employee Type'];
        $EmploymentStatus = $data_user['Employment Status'] ? 'Terminated' : 'Terminated';

        $is_create = false;
        DB::beginTransaction();
        try 
        {
            $company = Company::where('code', $CompanyCode)->first();
            if (!$company)
            {
                $group_company = GroupsCompany::where('name', 'like', '%MPG%')->first();
                $company = new Company();
                $company->name = $Company;
                $company->code = $CompanyCode;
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

            $supervisor = User::where('company_id', $company->id)->where('uid', $EmployeeNumberSupervisor)->first();
            if (!$supervisor && $EmployeeNumberSupervisor)
            {
                $supervisor_names = array_map('trim', explode(',', $SupervisorName));
                $supervisor_fname = $supervisor_names[0] ?? null;
                $supervisor_lname  = $supervisor_names[1] ?? null;

                $supervisor = new User();
                $supervisor->uid = $EmployeeNumberSupervisor;
                $supervisor->fname = $supervisor_fname;
                $supervisor->lname = $supervisor_lname;
                $supervisor->company_id = $company->id;
                $supervisor->email = $EmailSupervisor;
                $supervisor->username = AppController::generate_unique_username($supervisor->fname, $supervisor->lname, $company->id);
                $supervisor->ref = hash('sha256', ($supervisor->username ?? '') . '-' . ($supervisor->company_id ?? ''));
                $supervisor->lang = 'fr';
                $password = Str::random(10);
                $supervisor->password_ref = Str::random(12);
                $supervisor->password = Hash::make($password);
                $supervisor->password_plain = $password;
                $supervisor->microsoft_token_expires_at = date('Y-m-d H:i:s');
                $supervisor->status = 1;
                $supervisor->save();
                
                if ($supervisor)
                {
                    $user_role = new UsersRoles();
                    $user_role->user_id = $supervisor->id;
                    $user_role->role_id = 4;
                    $user_role->save();

                    $email = $supervisor->email;
                    if ($email && $this->send_mail_to_user && $this->canSendMail())
                    {
                        $mailBuilder = Mail::to($email);
                        $mailBuilder->send(new UserCreated($supervisor, $supervisor->password, $email));
                    }

                    LogService::logUserCreation($supervisor, $this->user_id);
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
            $user->department_id = $this->get_or_create('department', $Division, $company->id, $user->department_id);
            $user->subdepartment_id = $this->get_or_create('subdepartment', $Department, $company->id, $user->subdepartment_id);
            $user->location_id = $this->get_or_create('location', $Location, $company->id, $user->location_id, $LocationCode);
            $user->work_id = $this->get_or_create('poste', $JobTitle, $company->id, $user->work_id);
            $user->team_id = $this->get_or_create('equipe', $Shift, $company->id, $user->team_id);
            $user->job_status = $this->get_or_create('job_status', $FullPartTime, $company->id, $user->job_status);
            $user->section_id = $this->get_or_create('section', $PayGroup, $company->id, $user->section_id);
            $user->employe_category_id = $this->get_or_create('employee_categorie', $EmployeeType, $company->id, $user->employe_category_id);
            $user->lang = $langs[$PreferredLanguageForPayStatement] ?? 'fr';
            if ($supervisor && $supervisor->id)
            {
                $user->supervisor = $supervisor->id;
            }

            if ($is_create)
            {
                $user->status = $list_status[$EmploymentStatus] ?? null;
                $user->username = AppController::generate_unique_username($user->fname, $user->lname, $user->company_id);
                $user->ref = hash('sha256', ($user->username ?? '') . '-' . ($user->company_id ?? ''));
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
                    if ($email && $this->send_mail_to_user && $this->canSendMail())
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
                        if ($email && $this->send_mail_to_user && $this->canSendMail())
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
            $error = false;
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
            $error = $e->getMessage();
        }

        return ['success' => $user ? true : false, 'user' => $user ? $user : $error];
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
            case 'job_status':
                $job_status = WorkStatus::where('company_id', $company_id)->where('name', $value)->first();
                if (!$job_status)
                {
                    $job_status = WorkStatus::create(['name' => $value, 'company_id' => $company_id]);
                }
                $id = $job_status->id;
                break;
        }
        return $id;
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

    /**
     * send_email
     */
    protected function send_email($data)
    {
        if (!$this->canSendMail()) {
            echo '[Mail] Connexion SMTP indisponible — email ignoré.' . PHP_EOL;
            Log::warning('[UKG] Email non envoyé : connexion SMTP indisponible.', ['data' => $data]);
            return;
        }

        $to = ['mfabrice@paelo.ca'];
        $cc = ['apeppas@paelo.ca', 'mario@paelo.ca'];

        $mailBuilder = Mail::to($to);
        $mailBuilder->cc($cc);
        $mailBuilder->send(new ApiUKGEmail($data, $this->user));
    }

    /**
     * canSendMail
     * Teste la connexion SMTP avant d'envoyer un mail.
     * Retourne true si le serveur est joignable, false sinon.
     */
    protected function canSendMail(): bool
    {
        $host = config('mail.mailers.smtp.host');
        $port = config('mail.mailers.smtp.port', 587);

        if (empty($host)) {
            return false;
        }

        try {
            $connection = @fsockopen($host, $port, $errno, $errstr, 3);
            if ($connection) {
                fclose($connection);
                return true;
            }
            return false;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
