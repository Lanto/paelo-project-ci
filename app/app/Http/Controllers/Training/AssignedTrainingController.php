<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\AssignedTraining;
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
}

