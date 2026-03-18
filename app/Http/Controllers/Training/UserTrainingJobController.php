<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\UserTrainingJob;
use Illuminate\Http\Request;

class UserTrainingJobController extends Controller
{
    /**
     * destroy
     */
    public function destroy(Request $request, $locale, $user_id)
    {
        $id = $request->id;

        $user_training_job = UserTrainingJob::where('job_training_group_id', $id)
            ->where('user_id', $user_id)
            ->first();
        
        if ($user_training_job) 
        {
            $user_training_job->delete();

            return redirect()->back()->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->back()->with('error', __('message.error_deleting'));
        }
    }
}
