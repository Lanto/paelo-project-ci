<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\AppController;
use App\Helper\MailHelper;
use App\Mail\UserCreated;
use App\Mail\UserReactivated;
use App\Models\Department;
use App\Models\Subdepartment;
use App\Models\User;
use App\Models\UsersRoles;
use App\Services\LogService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EvoliaController
{
    protected $server;
    protected $pendingRequest;
    protected $status;
    protected $sexes;
    protected $company_id;
    protected $user_id;
    protected $send_mail_to_user;

    /**
     * contruct
     */
    public function __construct()
    {
        $this->server = env('API_EVOLIA_SERVER');
        $username = env('API_EVOLIA_USERNAME');
        $password = env('API_EVOLIA_PASSWORD');
        $this->company_id = env('API_EVOLIA_COMPANY_ID');
        $this->send_mail_to_user = env('API_EVOLIA_SEND_MAIL_TO_USER');

        $user = User::where('ref', 'technical-user-api')->first();
        $this->user_id = $user ? $user->id : 0;
        $this->status = ['active' => User::STATUS_ACTIVE, 'inactive' => User::STATUS_INACTIVE];
        $this->sexes = ['M' => 0, 'F' => 1, 'X' => -1, 'P' => -1];

        $this->pendingRequest = Http::withBasicAuth($username, $password);
    }

    /**
     * members
     */
    public function members($query = null)
    {
        $query = $query ?? [];
        $query['skip'] = $query['skip'] ?? 0;
        $query['take'] = $query['take'] ?? 100;

        do {
            $response = $this->pendingRequest->get($this->server . '/v1/public/members', $query);
            $response_array = $response->json();
            $members = $response_array['members'] ?? [];
            $locations = $response_array['locations'] ?? [];
            $skills = $response_array['skills'] ?? [];
            $teams = $response_array['teams'] ?? [];

            foreach ($members as $member)
            {
                $user = $this->create_or_update($member);
                if ($user && $user->uid)
                {
                    $uid = $user->uid ?? false;
                    $id = $user->id;
                    $type = $user->is_create ? 'Create' : 'Update';
                    $status = $user->status == 1 ? 'Active' : ($user->status == 0 ? 'Inactive' : 'Other');
                    echo "$type => $uid : $id ($status)" . PHP_EOL;
                }
            }

            $query['skip'] += $query['take'];
        } while (!empty($members));
    }

    /**
     * create_or_update
     */
    protected function create_or_update($member)
    {
        $firstName = $member['firstName']; // Prénom
        $lastName = $member['lastName'];// Nom
        $pin = $member['pin'];// Matricule
        $uid = $pin;
        $email = $member['email'];// Email entreprise
        
        // Nettoyer l'email si c'est au format "Nom <email>"
        if (preg_match('/<([^>]+)>/', $email, $matches)) {
            $email = $matches[1];
        }
        
        $hiringDate = $member['hiringDate'];//date debut
        $status = $member['status']; // Statut
        
        if ($status == 'needs_approval')
        {
            return false;
        }

        $is_create = false;
        $user = User::where('company_id', $this->company_id)
            ->where('uid', $uid)
            ->where('is_deleted', 0)
            ->first();
        if ($user)
        {
            if ($status == 'deleted')
            {
                // Suffixer les identifiants pour libérer le matricule
                $deletionSuffix = '__deleted_' . $user->id . '_' . time();
                if ($user->username) {
                    $user->username = $user->username . $deletionSuffix;
                }
                $user->uid = $user->uid . $deletionSuffix;
                if ($user->email) {
                    $user->email = $user->email . $deletionSuffix;
                }
                if ($user->ref) {
                    $user->ref = $user->ref . $deletionSuffix;
                }
                $user->is_deleted = 1;
                $user->status = 0;
                $user->save();
                return $user;
            }
        }
        else
        {
            if ($status == 'deleted')
            {
                return false;
            }

            $is_create = true;
            $user = new User();
        }

        $user->uid = $uid;
        $user->fname = $firstName;
        $user->lname = $lastName;
        $user->email = $email;
        $user->datestart = $hiringDate;
        $user->company_id = $this->company_id;
        $user->status = $this->status[$status];
        if ($is_create)
        {
            $user->username = AppController::generate_unique_username($user->fname, $user->lname, $user->company_id );
            $user->ref = hash('sha256', ($user->username ?? '') . '-' . ($user->company_id ?? ''));
            $user->lang = 'en';
            $password = Str::random(10);
            $user->password = Hash::make($password);
            $user->password_plain = $password;

            $user->microsoft_token_expires_at = date('Y-m-d H:i:s');
        }
        DB::beginTransaction();
        try 
        {
            $user->save();

            if ($user)
            {
                if ($is_create)
                {
                    $user_id = $user->id;
                    $role_id = 4;
                    UsersRoles::create([
                        'user_id' => $user_id,
                        'role_id' => $role_id
                    ]);
                    $email = $user->email;
                    if ($email && $this->send_mail_to_user)
                    {
                        MailHelper::send($email, new UserCreated($user, $user->password, $email), null, 'Evolia - User created - ' . $email);
                    }

                    LogService::logUserCreation($user, $this->user_id);
                }
                else 
                {
                    if ($user->status == User::STATUS_INACTIVE && $status == User::STATUS_ACTIVE)
                    {
                        $email = $user->email;
                        if ($email && $this->send_mail_to_user)
                        {
                            MailHelper::send($email, new UserReactivated($user), null, 'Evolia - User reactivated - ' . $email);
                        }
                        LogService::logUserActivation($user, $this->user_id);
                    }
                    else if ($user->status == User::STATUS_ACTIVE && $status == User::STATUS_INACTIVE)
                    {
                        LogService::logUserDeactivation($user, $this->user_id);
                    }
                }
            }
            DB::commit();
        } 
        catch (QueryException $e) 
        {
            DB::rollBack();
            if ($is_create)
            {
                Log::error('[Evolia]User creation failed: ' . $e->getMessage());
            }
            else 
            {
                Log::error('[Evolia]User update failed: ' . $e->getMessage());
            }

            print($e->getMessage());
        }

        $user->is_create = $is_create;

        return $user;
    }

    /**
     * get_or_create
     */
    protected function get_or_create($name, $value)
    {
        if (!$value)
        {
            return null;
        }

        $id = null;
        switch ($name)
        {
            case 'dept':
                $department = Department::where('company_id', $this->company_id)->where('name', $value)->first();
                if (!$department)
                {
                    $department = Department::create(['name' => $value, 'company_id' => $this->company_id]);
                }
                $id = $department->id;
                break;
            case 'sdept':
                $subdepartment = Subdepartment::where('company_id', $this->company_id)->where('name', $value)->first();
                if (!$subdepartment)
                {
                    $subdepartment = Subdepartment::create(['name' => $value, 'company_id' => $this->company_id]);
                }
                $id = $subdepartment->id;
                break;
        }

        return $id;
    }
}
