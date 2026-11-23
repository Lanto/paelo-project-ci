<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Training;
use App\Models\TrainingModule;
use App\Services\LogService;
use App\Services\TrainingSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ModuleController extends Controller
{
    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        if ($request->has('type')) {
            $validated = $request->validate([
                'name' => 'required',
                'type' => 'required',
                
            ]);
            Log::info('Validated : ', $validated);
        }

        $data = $request->all();
        unset($data['_token']);

        $id = $request->input('id');
        unset($data['id']);
        $module = Module::find($id);

        $data['company_id'] = $this->company->id;
        $training_id = $data['training_id'];
        $training = Training::find($training_id);

        if ($training && $training->platform_id == 5) 
        {
            $data['type'] = 'Presentation';
        }

        $data = $this->get_not_null($data);
        if ($module) 
        {
            $this->check_company($module);
            $module->update($data);
        }
        else
        {
            if ($training && $training->category_id == 2)
            {
                // Une procédure ne contient qu'un seul module
                if ($training->modules()->exists())
                {
                    return redirect()->route('training.view', [$locale, $training])->with('error', __('message.procedure_single_module'));
                }
                // Mêmes valeurs que le module créé avec la procédure (TrainingController::store)
                $data['type'] = 'Field does not apply';
                $data['category_id'] = 2;
            }

            $data['type'] = $data['type'] ?? 'Theory / Exercises';
            
            // Si la formation est immutable, le nouveau module doit aussi être immutable
            if ($training && $training->is_immutable) {
                $data['is_immutable'] = 1;
            }
            
            $module = Module::create($data);
            $module->trainings()->attach([$training_id]);

            // Nouveau module visible pour les utilisateurs déjà assignés
            if ($training) {
                TrainingSyncService::syncUserTrainings($training);
            }
        }
        
        return redirect()->route('training.view', [$locale, $training])->with('success', __('message.successfully_registered'));
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale, $training_id)
    {
        $id = $request->id;
        $module = Module::find($id);
        $training = Training::findOrFail($training_id);

        if ($module) 
        {
            $this->check_company($module);

            LogService::logModuleDeletion($module, $training, Auth::id());

            $module->trainings()->detach();
            
            foreach ($module->tasks as $task)
            {
                $task->delete();
            }
            $module->delete();
            
            foreach ($module->track_records as $track_record)
            {
                foreach ($track_record->track_record_answers as $track_record_answer)
                {
                    $track_record_answer->delete();
                }
                $track_record->delete();
            }

            return redirect()->route('training.view', [$locale, $training])->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->route('training.view', [$locale, $training])->with('error', __('message.error_deleting'));
        }
    }

    /**
     * update_order
     */
    public function update_order(Request $request, $locale)
    {
        $training_id = $request->training_id;
        $ids = $request->ids;
        foreach ($ids as $i => $module_id)
        {
            $training_module = TrainingModule::where('training_id', $training_id)->where('module_id', $module_id)->first();
            $training_module->update(['order' => $i + 1]);
        }
        return $ids;
    }

    /**
     * view
     */
    public function view(String $locale, Module $module, Training $training)
    {
        // $training_id = $request->training_id;

        // $module = Module::find($request->id);
        if ($module) 
        {
            $this->check_company($module);
            
            // $training = Training::find($training_id);

            $data['module'] = $module;
            $data['training_id'] = $training->id;
            $data['training'] = $training;
            $data['tasks'] = $module->tasks;

            $documents = $this->unserialize($module->documents);   
            $data['documents'] = $documents;
            Session::put('downloads', $documents);
        }
        else
        {
            $this->not_found();
        }

        return view('training.module.view', $data);
    }
}
