<?php

namespace App\Http\Controllers\Api;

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
use Illuminate\Support\Facades\Mail;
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
        $response = $this->pendingRequest->get($this->server . '/v1/public/members', $query);
        $response_array = $response->json();
        $members = $response_array['members'] ?? [];
        $locations = $response_array['locations'] ?? [];
        $skills = $response_array['skills'] ?? [];
        $teams = $response_array['teams'] ?? [];
        foreach ($members as $member)
        {
            $user = $this->create_or_update($member);
            $uid = $member['uid'] ?? false;
            $id = $user->id;
            $type = $user->is_create ? 'Create' : 'Update';
            $status = $user->status == 1 ? 'Active' : ($user->status == 0 ? 'Inactive' : 'Other');
            echo "$type => $uid : $id ($status)" . PHP_EOL;
        }
    }

    /**
     * create_or_update
     */
    protected function create_or_update($member)
    {
        $uid = $member['uid'];
        $status = $member['status'];
        $firstName = $member['firstName'];
        $lastName = $member['lastName'];
        $code = $member['code'];
        $pin = $member['pin'];
        $email = $member['email'];
        $phone = $member['phone'];
        $hiringDate = $member['hiringDate'];
        $status = $member['status'];
        $gender = $member['gender'];
        $birthdate = $member['birthdate'];
        $homeAddress = $member['homeAddress'];
        $city = $homeAddress['city'];
        $country = $homeAddress['country'];
        $line1 = $homeAddress['line1'];
        $postalCode = $homeAddress['postalCode'];
        $state = $homeAddress['state'];
        $custom = $member['custom'];
        $company = $custom['company'];
        $employeeId = $custom['employeeId'];
        $div = $custom['div'];
        $serv = $custom['serv'];
        $dept = $custom['dept'];
        $sdept = $custom['sdept'];

        if ($status == 'needs_approval')
        {
            return false;
        }

        $is_create = false;
        $user = User::where('company_id', $this->company_id)
            ->where(function ($query) use ($uid, $pin) 
            {
                $query->where('ref', $uid)
                    ->orWhere('uid', $pin);
            })
            ->first();
        if ($user)
        {
            if ($status == 'deleted')
            {
                $user->is_deleted = 1;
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

        $user->status = $this->status[$status];
        if ($is_create)
        {
            $user->ref = $uid;
            $user->username = $this->generate_unique_username($lastName, $firstName, $this->company_id);
            $user->lang = 'en';
            $password = Str::random(10);
            $user->password = Hash::make($password);
            $user->password_plain = $password;
        }
        else 
        {
            if (!$user->ref)
            {
                $user->ref = $uid;
            }
        }
        $user->uid = $pin;
        $user->fname = $firstName;
        $user->lname = $lastName;
        $user->email = $email;
        $user->phone_number = $phone;
        $user->datestart = $hiringDate;
        $user->sex = $this->sexes[$gender];
        $user->adress = "$line1, $city, $state $postalCode, $country";
        $user->dateofbirth = $birthdate;
        $user->company_id = $this->company_id;
        $user->division = $div;
        $user->department_id = $this->get_or_create('dept', $dept);
        $user->subdepartment_id = $this->get_or_create('sdept', $sdept);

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
                        $mailBuilder = Mail::to($email);
                        $mailBuilder->send(new UserCreated($user, $user->password, $email));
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
                            $mailBuilder = Mail::to($email);
                            $mailBuilder->send(new UserReactivated($user));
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
        }

        $user->is_create = $is_create;

        return $user;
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
