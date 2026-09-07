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
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Mail\Mailables\Attachment;

class UKGController
{
    protected $service;
    protected $send_mail_to_user;
    protected $user_id;
    protected $user;

    // Collecteurs d'événements pour le rapport email
    protected $events = [];
    protected $errors = [];
    protected $emailErrors = []; // Erreurs email spécifiques (pour fichier Excel en PJ)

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
        $this->events = [];
        $this->errors = [];

        // login
        echo 'login' . PHP_EOL;
        $login = $this->login();
        $login_success = $login->success;

        if ($login_success)
        {
            $this->addEvent('Login', 'Connexion réussie');

            // ExecuteReport
            echo 'ExecuteReport' . PHP_EOL;
            $ExecuteReport = $this->ExecuteReport();
            $ExecuteReport_success = $ExecuteReport->success;
            $ExecuteReport_data = $ExecuteReport->data;

            $ReportKey = $ExecuteReport_data->ReportKey ?? false;
            $ReportRetrievalUri = $ExecuteReport_data->ReportRetrievalUri ?? false;
            if ($ExecuteReport_success && $ReportKey)
            {
                $this->addEvent('ExecuteReport', 'Rapport exécuté avec succès (ReportKey: ' . $ReportKey . ')');

                // ReportStream
                echo 'ReportStream' . PHP_EOL;
                $ReportStream = $this->ReportStream($ReportKey, $ReportRetrievalUri);
                $ReportStream_success = $ReportStream->success;
                $ReportStream_data = $ReportStream->data;
                if ($ReportStream_success)
                {
                    $this->addEvent('ReportStream', 'Données récupérées : ' . count($ReportStream_data) . ' enregistrements');

                    $created_count = 0;
                    $updated_count = 0;

                    foreach ($ReportStream_data as $ReportStream_row)
                    {
                        $data_user = (array) $ReportStream_row;

                        $EmailAddress = trim($data_user['Email Address'] ?? '');
                        $EmployeeNumber = $data_user['Employee Number'] ?? '?';
                        $EmployeeName = trim(($data_user['First Name'] ?? '') . ' ' . ($data_user['Last Name'] ?? ''));

                        // Validation complète de l'adresse email
                        $emailValidation = $this->validateEmail($EmailAddress);

                        if ($emailValidation['valid'])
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

                                if ($user->is_create) {
                                    $created_count++;
                                } else {
                                    $updated_count++;
                                }
                            }
                            else 
                            {
                                echo $EmployeeNumber . ' Create or Update Failed' . PHP_EOL;
                                $this->addError('Create/Update Failed', 'Employee Number: ' . $EmployeeNumber . ' — ' . $user);
                            }
                        }
                        else
                        {
                            // Utilisateur NON créé/mis à jour — signalé dans le rapport d'erreurs
                            $reason = $emailValidation['reason'] ?? 'Email invalide';
                            $this->emailErrors[] = [
                                'matricule' => $EmployeeNumber,
                                'nom' => $EmployeeName,
                                'email' => $EmailAddress ?: '(vide)',
                                'raison' => $reason,
                            ];
                            $this->addError('Email invalide — utilisateur non créé', 
                                'Matricule: ' . $EmployeeNumber . ' | Nom: ' . $EmployeeName . ' | Email: "' . ($EmailAddress ?: '(vide)') . '" | Raison: ' . $reason);
                            echo $EmployeeNumber . ' BLOQUÉ — ' . $reason . PHP_EOL;
                        }
                    }

                    $this->addEvent('Traitement', "Créés: $created_count | Mis à jour: $updated_count");
                }
                else 
                {
                    $this->addError('ReportStream Error', $ReportStream->message ?? 'Erreur inconnue');
                }
            }
            else 
            {
                $this->addError('ExecuteReport Error', $ExecuteReport->message ?? 'Erreur inconnue');
            }

            // Logoff
            echo 'Logoff' . PHP_EOL;
            $Logoff = $this->Logoff();
            $Logoff_success = $Logoff->success;
            if (!$Logoff_success)
            {
                $this->addError('Logoff Error', $Logoff->message ?? 'Erreur inconnue');
                print_r($Logoff->message);
            }
            else
            {
                $this->addEvent('Logoff', 'Déconnexion réussie');
            }
        }
        else 
        {
            $this->addError('Login Error', $login->message ?? 'Erreur inconnue');
            print_r($login->message);
            echo PHP_EOL;
        }

        // Envoi des emails récapitulatifs
        $this->sendSummaryEmails();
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

            $supervisor = User::where('company_id', $company->id)->where('uid', $EmployeeNumberSupervisor)->where('is_deleted', 0)->first();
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

                    if ($this->send_mail_to_user)
                    {
                        try {
                            $recipients = array_filter(array_unique([$supervisor->email, $supervisor->email2]));
                            if (!empty($recipients)) {
                                Mail::to($recipients)->send(new UserCreated($supervisor, $supervisor->password, $recipients));
                            }
                        } catch (\Throwable $e) {
                            Log::error('[UKG] Échec envoi email création superviseur : ' . $e->getMessage());
                        }
                    }

                    LogService::logUserCreation($supervisor, $this->user_id);
                }
            }

            $is_create = false;
            $user = User::where('company_id', $company->id)->where('uid', $EmployeeNumber)->where('is_deleted', 0)->first();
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

                    if ($this->send_mail_to_user)
                    {
                        try {
                            $recipients = array_filter(array_unique([$user->email, $user->email2]));
                            if (!empty($recipients)) {
                                Mail::to($recipients)->send(new UserCreated($user, $user->password, $recipients));
                            }
                        } catch (\Throwable $e) {
                            Log::error('[UKG] Échec envoi email création utilisateur : ' . $e->getMessage());
                        }
                    }

                    LogService::logUserCreation($user, $this->user_id);
                }
                else 
                {
                    if ($user->status == User::STATUS_INACTIVE && $EmploymentStatus == User::STATUS_ACTIVE)
                    {
                        if ($this->send_mail_to_user)
                        {
                            try {
                                $recipients = array_filter(array_unique([$user->email, $user->email2]));
                                if (!empty($recipients)) {
                                    Mail::to($recipients)->send(new UserReactivated($user));
                                }
                            } catch (\Throwable $e) {
                                Log::error('[UKG] Échec envoi email réactivation : ' . $e->getMessage());
                            }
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
     * Ajouter un événement (info/succès)
     */
    protected function addEvent(string $label, string $detail): void
    {
        $this->events[] = ['label' => $label, 'detail' => $detail, 'time' => now()->format('H:i:s')];
    }

    /**
     * Ajouter une erreur
     */
    protected function addError(string $label, $detail): void
    {
        $detailStr = is_string($detail) ? $detail : json_encode($detail, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        $this->errors[] = ['label' => $label, 'detail' => $detailStr, 'time' => now()->format('H:i:s')];
        // Les erreurs sont aussi des événements
        $this->events[] = ['label' => '❌ ' . $label, 'detail' => $detailStr, 'time' => now()->format('H:i:s')];
    }

    /**
     * Envoyer les emails récapitulatifs
     * - mfabrice@paelo.ca : TOUS les événements (résumé complet) + Excel erreurs email en PJ
     * - Autres destinataires : SEULEMENT les erreurs + Excel erreurs email en PJ
     */
    protected function sendSummaryEmails(): void
    {
        $excelPath = null;

        // Générer le fichier Excel si il y a des erreurs email
        if (count($this->emailErrors)) {
            $excelPath = $this->generateEmailErrorsExcel();
        }

        // Email 1 : Tous les événements → mfabrice@paelo.ca
        $summaryData = [];
        $i = 1;
        foreach ($this->events as $event) {
            $summaryData[$i . '. [' . $event['time'] . '] ' . $event['label']] = $event['detail'];
            $i++;
        }

        // Ajouter un résumé des erreurs email dans le corps
        if (count($this->emailErrors)) {
            $summaryData['📊 RÉSUMÉ ERREURS EMAIL'] = count($this->emailErrors) . ' utilisateur(s) non créé(s) à cause d\'erreurs email. Voir fichier Excel en pièce jointe pour la liste complète.';
        }

        if (count($summaryData)) {
            try {
                $mail = new ApiUKGEmail($summaryData, $this->user);
                if ($excelPath && file_exists($excelPath)) {
                    $mail->attach($excelPath, [
                        'as' => 'erreurs_email_ukg_' . date('Y-m-d') . '.xlsx',
                        'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    ]);
                }
                Mail::to('mfabrice@paelo.ca')->send($mail);
                echo '[Mail] Récapitulatif complet envoyé à mfabrice@paelo.ca' . PHP_EOL;
            } catch (\Throwable $e) {
                echo '[Mail] Échec envoi récapitulatif : ' . $e->getMessage() . PHP_EOL;
                Log::error('[UKG] Échec envoi email récapitulatif : ' . $e->getMessage());
            }
        }

        // Email 2 : Seulement les erreurs → destinataires
        if (count($this->errors)) {
            $errorData = [];
            $i = 1;
            foreach ($this->errors as $error) {
                $errorData[$i . '. [' . $error['time'] . '] ' . $error['label']] = $error['detail'];
                $i++;
            }

            if (count($this->emailErrors)) {
                $errorData['📊 TOTAL ERREURS EMAIL'] = count($this->emailErrors) . ' utilisateur(s) bloqué(s). Voir fichier Excel en pièce jointe.';
            }

            $errorRecipients = [
                'vmfabs@gmail.com',
                'mario@paelo.ca',
                'lderagon@infasco.com',
                'elevesque@mpg.heicocompanies.com',
                'support@paelo.ca',
                'tlanto@paelo.ca',
            ];

            try {
                $mail = new ApiUKGEmail($errorData, $this->user);
                if ($excelPath && file_exists($excelPath)) {
                    $mail->attach($excelPath, [
                        'as' => 'erreurs_email_ukg_' . date('Y-m-d') . '.xlsx',
                        'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    ]);
                }
                Mail::to($errorRecipients)->send($mail);
                echo '[Mail] Erreurs envoyées à ' . implode(', ', $errorRecipients) . PHP_EOL;
            } catch (\Throwable $e) {
                echo '[Mail] Échec envoi erreurs : ' . $e->getMessage() . PHP_EOL;
                Log::error('[UKG] Échec envoi email erreurs : ' . $e->getMessage());
            }
        }

        // Nettoyer le fichier temporaire
        if ($excelPath && file_exists($excelPath)) {
            @unlink($excelPath);
        }
    }

    /**
     * Générer un fichier Excel avec la liste des erreurs email
     * @return string|null Chemin du fichier temporaire
     */
    protected function generateEmailErrorsExcel(): ?string
    {
        try {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Erreurs Email UKG');

            // En-têtes
            $sheet->setCellValue('A1', 'Matricule');
            $sheet->setCellValue('B1', 'Nom');
            $sheet->setCellValue('C1', 'Email');
            $sheet->setCellValue('D1', 'Raison du blocage');

            // Style en-têtes
            $headerStyle = [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D32F2F']],
            ];
            $sheet->getStyle('A1:D1')->applyFromArray($headerStyle);

            // Données
            $row = 2;
            foreach ($this->emailErrors as $error) {
                $sheet->setCellValue('A' . $row, $error['matricule']);
                $sheet->setCellValue('B' . $row, $error['nom']);
                $sheet->setCellValue('C' . $row, $error['email']);
                $sheet->setCellValue('D' . $row, $error['raison']);
                $row++;
            }

            // Auto-largeur colonnes
            foreach (['A', 'B', 'C', 'D'] as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // Sauvegarder dans un fichier temporaire
            $filePath = storage_path('app/ukg_email_errors_' . date('Ymd_His') . '.xlsx');
            $writer = new Xlsx($spreadsheet);
            $writer->save($filePath);

            return $filePath;
        } catch (\Throwable $e) {
            Log::error('[UKG] Échec génération Excel erreurs email : ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Valider une adresse email de manière approfondie
     * - Vérifie le format (caractères spéciaux, structure)
     * - Vérifie que le domaine existe (DNS MX ou A record)
     * 
     * @return array{valid: bool, reason: string}
     */
    protected function validateEmail(?string $email): array
    {
        // Vérifier si l'email est vide ou null
        if (empty($email) || trim($email) === '') {
            return ['valid' => false, 'reason' => 'Adresse email vide ou manquante'];
        }

        $email = trim($email);

        // Vérifier les espaces dans l'email
        if (preg_match('/\s/', $email)) {
            return ['valid' => false, 'reason' => 'Contient des espaces'];
        }

        // Vérifier les caractères spéciaux non autorisés (accents, cédilles, etc.)
        if (preg_match('/[àâäéèêëïîôùûüçÀÂÄÉÈÊËÏÎÔÙÛÜÇ]/', $email)) {
            return ['valid' => false, 'reason' => 'Contient des caractères accentués non autorisés'];
        }

        // Vérifier les caractères non-ASCII (emojis, caractères spéciaux unicode)
        if (preg_match('/[^\x20-\x7E]/', $email)) {
            return ['valid' => false, 'reason' => 'Contient des caractères spéciaux non autorisés'];
        }

        // Vérifier le format basique avec filter_var
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Donner un message plus précis selon le problème
            if (!str_contains($email, '@')) {
                return ['valid' => false, 'reason' => 'Pas de symbole @ trouvé'];
            }
            if (substr_count($email, '@') > 1) {
                return ['valid' => false, 'reason' => 'Plusieurs symboles @ trouvés'];
            }
            $parts = explode('@', $email);
            if (empty($parts[0])) {
                return ['valid' => false, 'reason' => 'Partie locale vide (avant @)'];
            }
            if (empty($parts[1])) {
                return ['valid' => false, 'reason' => 'Domaine vide (après @)'];
            }
            if (!str_contains($parts[1], '.')) {
                return ['valid' => false, 'reason' => 'Domaine invalide (pas de point) : ' . $parts[1]];
            }
            return ['valid' => false, 'reason' => 'Format invalide'];
        }

        // Vérifier que le domaine existe (DNS MX ou A record)
        $domain = substr($email, strrpos($email, '@') + 1);
        if (!$this->domainExists($domain)) {
            return ['valid' => false, 'reason' => 'Le domaine "' . $domain . '" n\'existe pas (aucun enregistrement DNS MX/A)'];
        }

        return ['valid' => true, 'reason' => ''];
    }

    /**
     * Vérifier si un domaine email existe via DNS
     */
    protected function domainExists(string $domain): bool
    {
        // Vérifier MX record (serveur mail)
        if (checkdnsrr($domain, 'MX')) {
            return true;
        }

        // Fallback : vérifier A record (le domaine existe au moins)
        if (checkdnsrr($domain, 'A')) {
            return true;
        }

        // Fallback : vérifier AAAA record (IPv6)
        if (checkdnsrr($domain, 'AAAA')) {
            return true;
        }

        return false;
    }

    /**
     * send_email (conservé pour compatibilité mais redirige vers le nouveau système)
     * @deprecated Utiliser addError() + sendSummaryEmails() à la place
     */
    protected function send_email($data)
    {
        $to = ['mfabrice@paelo.ca'];
        $cc = ['vmfabs@gmail.com'];

        try {
            $mailBuilder = Mail::to($to);
            $mailBuilder->cc($cc);
            $mailBuilder->send(new ApiUKGEmail($data, $this->user));
        } catch (\Throwable $e) {
            echo '[Mail] Échec envoi email : ' . $e->getMessage() . PHP_EOL;
            Log::error('[UKG] Email non envoyé : ' . $e->getMessage(), ['data' => $data]);
        }
    }

}
