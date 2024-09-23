<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\TrainingDemand;
use Illuminate\Http\Request;

class TrainingDemandController extends Controller
{
    /**
     * index
     */
    public function index()
    {
        $data = array();
        
        $training_demands = TrainingDemand::where('company_id', $this->company->id)->get();
        $count_approved = 0;
        $count_declined = 0;
        $count_pending = 0;
        foreach ($training_demands as $training_demand)
        {
            switch ($training_demand->status)
            {
                case 'approved':
                    $count_approved++;
                    break;
                case 'declined':
                    $count_declined++;
                    break;
                case 'pending':
                    $count_pending++;
                    break;
            }
        }
        $data['training_demands'] = $training_demands;
        $data['count_approved'] = $count_approved;
        $data['count_declined'] = $count_declined;
        $data['count_pending'] = $count_pending;

        return view('training.training-demand', $data);
    }

    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        $validated = $request->validate([
            'name' => 'required'
        ]);

        $id = $request->input('id');
        $training_demand = TrainingDemand::find($id);

        if ($training_demand) 
        {
            $this->check_company($training_demand);
            $data = array(
                'name' => $request->name,
            );
            $training_demand->update($data);
        }
        else
        {
            $data = array(
                'name' => $request->name,
                'company_id' => $this->company->id
            );
            $training_demand = TrainingDemand::create($data);
        }
        
        return redirect()->route('training-demand.list', [$locale])->with('success', __('message.successfully_registered'));
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale)
    {
        $id = $request->id;
        $training_demand = TrainingDemand::find($id);

        if ($training_demand) 
        {
            $this->check_company($training_demand);
            $training_demand->delete();

            return redirect()->route('training-demand.list', [$locale])->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->route('training-demand.list', [$locale])->with('error', __('message.error_deleting'));
        }
    }
}
