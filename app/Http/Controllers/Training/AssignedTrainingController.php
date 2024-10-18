<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\AssignedTraining;
use App\Models\Category;
use App\Models\User;
use App\Models\UserTraining;
use DB;
use Illuminate\Http\Request;

class AssignedTrainingController extends Controller
{
    /**
     * attestation_update
     */
    public function attestation_update(Request $request, $locale)
    {
        $id = $request->id;
        $presentiel_id = $request->presentiel_id;
        $attest_date = $request->input('attest_date');
        $trainer_id = $request->input('trainer_id');

        $assigned_training = AssignedTraining::find($id);
        if ($assigned_training)
        {
            $this->check_company($assigned_training);

            $assigned_training->attest_date = $attest_date;
            $assigned_training->trainer_id = $trainer_id;
            $assigned_training->save();
        }
        else
        {
            $this->not_found();
        }
        return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('success', __('message.successfully_registered'));
    }

    /**
     * attestation_remove
     */
    public function attestation_remove(Request $request, $locale)
    {
        $presentiel_id = $request->presentiel_id;
        $assigned_training_id = $request->assigned_training_id;

        $assigned_training = AssignedTraining::find($assigned_training_id);
        if ($assigned_training)
        {
            $this->check_company($assigned_training);

            $assigned_training->attest_date = null;
            $assigned_training->save();
        }
        else
        {
            $this->not_found();
        }
        return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('success', __('message.successfully_registered'));
    }

    public function assign_users()
    {
        $users = User::join('users_roles', 'users.id', '=', 'users_roles.user_id')
            ->join('roles', 'users_roles.role_id', '=', 'roles.id')
            ->where('roles.id', '!=', 7)
            ->select('users.*')
            ->get();

        return view('assigned_training.assign_users', ['users' => $users]);
    }


    public function view_assigned_training($locale,$id)
    {
        $categories = DB::table('categories')
            ->where('id', '<', 9) // Add the condition for category id
            ->get();

        // Fetch user trainings with a LEFT JOIN to ensure categories without trainings are also included
        $user_trainings = UserTraining::leftJoin('users', 'user_training.user_id', '=', 'users.id')
            ->leftJoin('training', 'user_training.training_id', '=', 'training.id')
            ->rightJoin('categories', 'user_training.category_id', '=', 'categories.id') // Include categories even without training data
            ->where('user_training.user_id', '=', $id)
            ->select('user_training.*', 'users.*', 'training.*', 'categories.cat_name as category_name', 'categories.id as category_id')
            ->get()
            ->groupBy('category_id');


        return view('assigned_training.view_assigned_training', ['user_trainings' => $user_trainings, 'categories' => $categories]);
    }
}

