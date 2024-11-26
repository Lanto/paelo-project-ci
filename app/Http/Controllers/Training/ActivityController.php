<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        $id = $request->input('id');
        $presentiel_id = $request->input('presentiel_id');
        
        $trainer_id = $request->input('trainer_id');
        $duration = $request->input('duration');
        $status = $request->input('status');
        $notes = $request->input('notes');

        $data = array(
            'trainer_id' => $trainer_id,
            'duration' => $this->time_to_second($duration),
            'status' => $status,
            'notes' => $notes
        );
        $data = $this->get_not_null($data);
        
        $activity = Activity::find($id);
        if ($activity) 
        {
            $activity->update($data);
        }
        else
        {
            $this->not_found();
        }
        
        return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('success', __('message.successfully_registered'));
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale)
    {
        $id = $request->id;
        $presentiel_id = $request->presentiel_id;

        $activity = Activity::find($id);
        if ($activity)
        {
            $assigned_training = $activity->assigned_training;
            $assigned_training->delete();
            $activity->delete();

            return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('success', __('message.successfully_deleted'));
        } 
        else
        {
            return redirect()->route('presentiel.view', [$locale, $presentiel_id])->with('error', __('message.error_deleting'));
        }
    }
}
