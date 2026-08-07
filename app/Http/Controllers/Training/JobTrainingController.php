<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Competency;
use App\Models\JobTrainingGroup;
use App\Models\Training;
use App\Services\LogService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobTrainingController extends Controller
{
    /**
     * index
     */
    public function index(Request $request)
    {
        $data = array();

        $prefix = $request->prefix;
        $name = $request->name;
        $description = $request->description;
        
        $qb_job_training_groups = JobTrainingGroup::with(['trainings', 'competencies'])
            ->where('company_id', $this->company->id);
        $qb_job_training_groups = $prefix ? $qb_job_training_groups->where('prefix', 'like', "%$prefix%") : $qb_job_training_groups;
        $qb_job_training_groups = $name ? $qb_job_training_groups->where('name', 'like', "%$name%") : $qb_job_training_groups;
        $qb_job_training_groups = $description ? $qb_job_training_groups->where('description', 'like', "%$description%") : $qb_job_training_groups;

        $sort_by = $request->get('sort_by', 'name');
        $sort_order = $request->get('sort_order', 'asc');
        $qb_job_training_groups = $qb_job_training_groups->orderBy($sort_by, $sort_order);

        $job_training_groups = $qb_job_training_groups->paginate($this->setting->paginate);
        $data['job_training_groups'] = $job_training_groups;

        $categories = Category::where('id', '<=', 6)->get();
        $data['categories'] = $categories;

        $data['prefix'] = $prefix;
        $data['name'] = $name;
        $data['description'] = $description;

        $data['sort_by'] = $sort_by;
        $data['sort_order'] = $sort_order;

        return view('training.job-training', $data);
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
        $job_training_group = JobTrainingGroup::find($id);
        $data = array(
            'prefix' => $request->prefix,
            'name' => $request->name,
            'description' => $request->description,
            'company_id' => $this->company->id,
            'contractor_assign' => intval($request->contractor_assign ?? '0'),
        );

        if ($job_training_group) 
        {
            $this->check_company($job_training_group);

            try 
            {
                $job_training_group->update($data);
            } 
            catch (QueryException $e)
            {
                $attribute =  $data['prefix'] . ' - ' . $data['name'];
                return Controller::query_exception($e, $attribute);
            }

            LogService::logJobTrainingModification($job_training_group, Auth::id());
        }
        else
        {
            try 
            {
                $job_training_group = JobTrainingGroup::create($data);
            } 
            catch (QueryException $e)
            {
                $attribute =  $data['prefix'] . ' - ' . $data['name'];
                return Controller::query_exception($e, $attribute);
            }
        }
        
        return redirect()->route('job-training.list', [$locale])->with('success', __('message.successfully_registered'));
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale)
    {
        $id = $request->id;
        $job_training_group = JobTrainingGroup::find($id);

        if ($job_training_group) 
        {
            $this->check_company($job_training_group);
            $job_training_group->delete();

            return redirect()->route('job-training.list', [$locale])->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->route('job-training.list', [$locale])->with('error', __('message.error_deleting'));
        }
    }

    /**
     * training_detach
     */
    public function training_detach(Request $request, $locale, $job_training_group_id)
    {
        $training_id = $request->id;
        $job_training_group = JobTrainingGroup::find($job_training_group_id);

        if ($job_training_group) 
        {
            $this->check_company($job_training_group);
            $job_training_group->trainings()->detach($training_id);

            LogService::logJobTrainingModification($job_training_group, Auth::id());
            return redirect()->route('job-training.view', [$locale, $job_training_group->id])->with('success', __('message.successfully_registered'));
        } 
        else 
        {
            return redirect()->route('job-training.list', [$locale])->with('error', __('message.error_deleting'));
        }
    }

    /**
     * view
     */
    public function view(Request $request)
    {
        $job_training_group = JobTrainingGroup::with('competencies')->find($request->id);
        $data['job_training_group'] = $job_training_group;
        $training_categories = [];
        if ($job_training_group)
        {
            $this->check_company($job_training_group);
            foreach ($job_training_group->trainings as $training)
            {
                $training_categories[$training->category_id.'-'.$training->platform_id][] = $training;
            }
        }
        else
        {
            $this->not_found();
        }
        $data['training_categories'] = $training_categories;

        $trainings = [];
        $training_ids = [];
        foreach ($training_categories as $training_category)
        {
            foreach ($training_category as $training)
            {
                $trainings[$training->id] = $training;
                $training_ids[] = $training->id;
            }
        }
        $data['trainings'] = $trainings;

        $categories = Category::where('id', '<=', 6)->get();
        $category_1_2 = clone $categories[0];
        $category_1_2->code = 'external_presentiel';
        $categories[] = $category_1_2;
        $data['categories'] = $categories;

        $new_trainings_tmp = Training::where('company_id', $this->company->id)
                                ->whereNotIn('id', $training_ids)
                                ->where('category_id', '<=', 6)
                                ->where('platform_id', '<=', 2)
                                ->where('is_archived', 0)
                                ->where('active', 1)
                                ->get();
        $new_trainings = [];
        foreach ($new_trainings_tmp as $training)
        {
            if ($training->category_id == 1 && $training->platform_id == 2)
            {
                $training->category->code = 'external_presentiel';
            }
            $new_trainings[] = $training;
        }
        $data['new_trainings'] = $new_trainings;

        $linked_competency_ids = $job_training_group->competencies->pluck('id')->all();
        $new_competencies_qb = Competency::where('company_id', $this->company->id);
        if (count($linked_competency_ids)) {
            $new_competencies_qb->whereNotIn('id', $linked_competency_ids);
        }
        $data['new_competencies'] = $new_competencies_qb->get();

        return view('training.job-training-view', $data);
    }

    /**
     * competency_select
     */
    public function competency_select(Request $request, $locale)
    {
        $id = $request->input('id');
        $raw = (array) $request->input('competency_id', []);
        $competency_ids = array_values(array_unique(array_filter(array_map('intval', array_keys($raw)))));

        $job_training_group = JobTrainingGroup::find($id);
        if (! $job_training_group) {
            return redirect()->route('job-training.list', $locale)->with('error', __('message.error_training_not_found'));
        }

        $this->check_company($job_training_group);

        if (count($competency_ids)) {
            $allowed = Competency::where('company_id', $this->company->id)
                ->whereIn('id', $competency_ids)
                ->pluck('id')
                ->all();
            if (count($allowed)) {
                $job_training_group->competencies()->syncWithoutDetaching($allowed);
                LogService::logJobTrainingModification($job_training_group, Auth::id());
            }
        }

        return redirect()->route('job-training.view', [$locale, $id])->with('success', __('message.successfully_registered'));
    }

    /**
     * competency_detach
     */
    public function competency_detach(Request $request, $locale, $job_training_group_id)
    {
        $competency_id = (int) $request->input('id');
        $job_training_group = JobTrainingGroup::find($job_training_group_id);

        if (! $job_training_group) {
            return redirect()->route('job-training.list', $locale)->with('error', __('message.error_deleting'));
        }

        $this->check_company($job_training_group);

        $exists = Competency::where('company_id', $this->company->id)->whereKey($competency_id)->exists();
        if ($exists) {
            $job_training_group->competencies()->detach($competency_id);
            LogService::logJobTrainingModification($job_training_group, Auth::id());

            return redirect()->route('job-training.view', [$locale, $job_training_group->id])->with('success', __('message.successfully_registered'));
        }

        return redirect()->route('job-training.view', [$locale, $job_training_group->id])->with('error', __('message.error_deleting'));
    }

    /**
     * training_select
     */
    public function training_select(Request $request, $locale)
    {
        $id = $request->id;
        $training_ids = $request->training_id;
        $job_training_group = JobTrainingGroup::find($id);
        if ($job_training_group)
        {
            $job_training_group->trainings()->attach($training_ids);

            LogService::logJobTrainingModification($job_training_group, Auth::id());
            return redirect()->route('job-training.view', [$locale, $id])->with('success', __('message.successfully_registered'));
        }
        else
        {
            return redirect()->route('job-training.list', $locale)->with('error', __('message.error_training_not_found'));
        }
    }
}
