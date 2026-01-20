<?php

namespace App\Observers;

use App\Models\Company;
use App\Models\User;
use App\Models\UserActivity;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        $this->log_user_activity($user);
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        if ($user->wasChanged('status')) 
        {
            $this->log_user_activity($user);
        }
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }

    /**
     * log_user_activity
     */
    protected function log_user_activity($user)
    {
        $status = $user->status;
        $date = date('Y-m-d');

        $user_activity = UserActivity::where('company_id', $user->company_id)->where('date', $date)->first();
        if (!$user_activity)
        {
            $user_activity = new UserActivity();
            $user_activity->company_id = $user->company_id;
            $user_activity->date = $date;
            $user_activity->active = 0;
            $user_activity->inactive = 0;
            $user_activity->temporary = 0;
            $user_activity->save();
        }

        if (in_array($status, [1, 3, -10]))
        {
            $user_activity->active = $user_activity->active + 1;
        }
        else if (in_array($status, [0]))
        {
            $user_activity->inactive = $user_activity->inactive + 1;
        }
        else if (in_array($status, [-1, -2]))
        {
            $user_activity->temporary = $user_activity->temporary + 1;
        }
        
        $user_activity->save();

        return $user_activity;
    }
}
