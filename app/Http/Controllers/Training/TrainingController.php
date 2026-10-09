<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Http\Controllers\User\TrackRecordController;
use App\Models\Answer;
use App\Models\Category;
use App\Models\Company;
use App\Models\Department;
use App\Models\Equipement;
use App\Models\Form;
use App\Models\Group;
use App\Models\Instructor;
use App\Models\Supervisor;
use App\Models\Location;
use App\Models\Module;
use App\Models\Platform;
use App\Models\Report;
use App\Models\RList;
use App\Models\Section;
use App\Models\Signer;
use App\Models\Subdepartment;
use App\Models\Work;
use App\Models\TrackRecord;
use App\Models\TrackRecordAnswer;
use App\Models\Training;
use App\Models\TrainingLevel;
use App\Models\TrainingResult;
use App\Models\UserTraining;
use App\Models\UserTrainingModule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\LiveReading;
use App\Models\User;
use App\Models\Groups;
use App\Models\Logs;
use App\Models\Task;
use App\Models\TrainingLog;
use App\Models\TrainingModule;
use App\Models\TrainingSigner;
use App\Models\UserTrainingQueue;
use App\Services\LogService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PhpParser\Node\Expr\Cast\Double;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Redirect;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;

class TrainingController extends Controller
{
    protected $data;
    protected $request_data;
    private const IMPORT_ASSIGNABLE_CATEGORIES = [
        'online_training' => 'online_training_and_evaluation',
        'procedure' => 'online_reading_procedures',
        'carnet' => 'interactive_apprentice_booklet',
    ];

    /**
     * contruct
     */
    public function __construct(Request $request)
    {
        parent::__construct($request);

        $data = array();
        
        $data['category'] = Category::find($request->category_id);
        $data['platforms'] = $request->category_id == 1 ? Platform::whereIn("id", [1, 2, 5])->get() : Platform::where("id", 1)->get();
        $data['training_result'] = TrainingResult::get();
        $data['training_levels'] = TrainingLevel::where('company_id', $this->company->id)->get();
        $data['departments'] = Department::where('company_id', $this->company->id)->get();
        $data['sections'] = Section::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['works'] = Work::where('company_id', $this->company->id)->orderBy('name')->get();
        $data['subdepartments'] = Subdepartment::where('company_id', $this->company->id)->get();
        $data['locations'] = Location::where('company_id', $this->company->id)->get();
        $data['equipements'] = Equipement::where('company_id', $this->company->id)->get();
        $data['forms'] = Form::where('company_id', $this->company->id)->get();
        $data['surveys'] = Training::where('company_id', $this->company->id)->where('category_id', 5)->get();
        $data['signers'] = /*Signer*/TrainingSigner::where('company_id', $this->company->id)->get();
        $data['yes_or_no_lists'] = RList::where('type', 'yes_or_no')->get();
        $data['following_trainings'] = Training::select('id', 'name', 'prefix')->where('company_id', $this->company->id)->where('active', 1)->get();
        $data['refreshs'] = [1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5, '6' => '> 5'];
        $data['costs'] = ['0-10' => '0 - 10', '11-25' => '10 - 25', '26-60' => '25 - 60', '61-120' => '60 - 120', '121-100000' => '> 120'];
        $data['procedure'] = $request->procedure;

        $this->data = $data;
    }

    /**
     * index
     */
    public function index(Request $request, $locale)
    {
        $preview_training_id = session()->get('preview_training_id', false);
        $preview_module_id = session()->get('preview_module_id', false);
        $preview_task_id = session()->get('preview_task_id', false);
        
        // Nettoyer les track_records de preview SCORM/xAPI sauvegardés en base
        $previewIds = session()->get('preview_track_record_ids', []);
        if (!empty($previewIds)) {
            TrackRecord::whereIn('id', $previewIds)->delete();
        }
        session()->forget(['preview_training_id', 'track_records', 'preview_module_id', 'preview_task_id', 'preview_track_record_ids']);

        if ($preview_training_id && $preview_module_id)
        {
            $preview_training = Training::findOrFail($preview_training_id);
            if (!$preview_task_id)
            {
                return redirect()->route('training.view', [$locale, $preview_training]);
            }
            else 
            {
                $preview_module = Module::findOrFail($preview_module_id);
                return redirect()->route('module.view', [$locale, $preview_module, $preview_training]);
            }
        }

        $data = $this->data;
        $data['platforms'] = Platform::get();

        $is_archived = $request->is_archived ?? 0;
        $data['is_archived'] = $is_archived;

        $page_number = $request->page_number ?? $this->setting->paginate;
        $data['page_numbers'] = [10 => '10', 25 => '25', 50 => '50', 100 => '100', 200 => '200', 500 => '500'];
        $data['page_number'] = $page_number;

        $is_training_administrator = $this->user->role_user->role_id == 8;
        $group_company_id = $request->group_company_id ?? 0;
        if ($is_training_administrator)
        {
            $group_company_id = $this->user->company->group_company_id;
        }
        $data['group_company_id'] = $group_company_id;
        $data['is_training_administrator'] = $is_training_administrator;
        if ($group_company_id)
        {
            $company_ids = [];
            $company_list = [];
            $groups_companies = Company::where('group_company_id', $group_company_id)->orderBy('name', 'asc')->get();
            foreach ($groups_companies as $company)
            {
                $company_list[$company->id] = $company;
                $company_ids[$company->id] = $company->id;
            }
            $data['groups_companies'] = $groups_companies;
        }
        else 
        {
            $company_ids = [$this->company->id];
            $company_list = [$this->company->id => $this->company];
        }
        $data['company_list'] = $company_list;

        $categories = Category::where('id', '<=', 6)->get();    
        foreach ($categories as $category)
        {
            $data['training_' . $category->id] = array();
        }

        $request_data = $request->all();
        $this->request_data = $request_data;
        $parameters = $request_data;
        $parameters['locale'] = $locale;
        $parameters['platform_id'] = $parameters['platform_id'] ?? '';
        $parameters['company_id'] = $parameters['company_id'] ?? '';
        $parameters['department_id'] = $parameters['department_id'] ?? '';
        $parameters['subdepartment_id'] = $parameters['subdepartment_id'] ?? '';
        $parameters['section_id'] = $parameters['section_id'] ?? '';
        $parameters['work_id'] = $parameters['work_id'] ?? '';
        $parameters['cost'] = $parameters['cost'] ?? '';
        $parameters['paid'] = $parameters['paid'] ?? '';
        $parameters['refresh'] = $parameters['refresh'] ?? '';
        unset($parameters['page_number']);
        $data['parameters'] = $parameters;

        $count_trining = DB::table('training')
            ->selectRaw("
                COUNT(*) AS count_all_training,
                SUM(CASE WHEN active = 0 THEN 1 ELSE 0 END) AS count_disable_training,
                SUM(CASE WHEN paid = 1 THEN 1 ELSE 0 END) AS count_paid_training,
                SUM(CASE WHEN is_immutable = 1 THEN 1 ELSE 0 END) AS count_immutable_training,
                SUM(CASE WHEN category_id = 1 THEN 1 ELSE 0 END) AS 'count_category_id_1',
                SUM(CASE WHEN category_id = 2 THEN 1 ELSE 0 END) AS 'count_category_id_2',
                SUM(CASE WHEN category_id = 3 THEN 1 ELSE 0 END) AS 'count_category_id_3',
                SUM(CASE WHEN category_id = 4 THEN 1 ELSE 0 END) AS 'count_category_id_4',
                SUM(CASE WHEN category_id = 5 THEN 1 ELSE 0 END) AS 'count_category_id_5',
                SUM(CASE WHEN category_id = 6 THEN 1 ELSE 0 END) AS 'count_category_id_6'
            ")
            ->where('is_archived', $is_archived)
            ->whereIn('company_id', $company_ids)
            ->first();
        $count_all_training = $count_trining->count_all_training;
        $count_disable_training = $count_trining->count_disable_training;
        $count_paid_training = $count_trining->count_paid_training;
        $count_immutable_training = $count_trining->count_immutable_training;

        if (!$group_company_id)
        {
            $companies_paid_training = Company::select('id')->where('is_admin_paid_training', 1)->get();
            foreach ($companies_paid_training as $company) $company_ids[] = $company->id;
        }

        $category_ids = [1, 2, 3, 4, 5, 6];
        foreach ($category_ids as $category_id)
        {
            $count_category_id = 'count_category_id_' . $category_id;
            $data['count_category_id_' . $category_id] = $count_trining->$count_category_id;
            $data['training_' . $category_id] = [];
            $currentCatPage = (int) $request->input('page_cat_' . $category_id, 1);
            $trainings = $this->get_qb($company_ids, $is_archived, $category_id)->paginate($page_number, ['*'], 'page_cat_' . $category_id, $currentCatPage);
            foreach ($trainings as $i => $training)
            {
                $training->duration_th = $this->minute_to_time($training->duration_th); // #conversion-time (sec_to_time)
                $training->duration_pr = $this->minute_to_time($training->duration_pr); // #conversion-time (sec_to_time)
                $logs = LogService::getLog(Logs::ACTION_TRAINING_DEACTIVATION, $training);
                if ($training->active == 0)
                {
                    // $log_inactive = $logs->last();
                    $log_inactive = [];
                    foreach ($logs as $log)
                    {
                        $log_inactive[$log->user_id] = trim($log->user->fname . ' ' . $log->user->lname);
                    }
                    
                    if ($log_inactive)
                    {
                        $training->log_inactive = implode(', ', $log_inactive);
                    }
                }
            }
            $data['training_' . $category_id] = $trainings;
        }
        
        $data['count_all_training'] = $count_all_training;
        $data['count_disable_training'] = $count_disable_training;
        $data['count_paid_training'] = $count_paid_training;
        $data['count_immutable_training'] = $count_immutable_training;

        $data['forms_7'] = Form::whereIn('company_id', $company_ids)->where('category_id', 7)->where('is_archived', $is_archived)->get();

        $data['forms_9'] = Form::whereIn('company_id', $company_ids)->where('category_id', 9)->where('is_archived', $is_archived)->get();

        $data['reports'] = Report::whereIn('company_id', $company_ids)->where('is_archived', $is_archived)->get();
        
        return view('training.index', $data);
    }

    /**
     * get_qb
     */
    public function get_qb($company_ids, $is_archived, $category_id=0)
    {
        
        $training_qb = Training::select('training.*');
        $training_qb = $training_qb->whereIn('company_id', $company_ids);
        $training_qb = $training_qb->where('is_archived', $is_archived);
        $training_qb = $category_id ? $training_qb->where('category_id', $category_id) : $training_qb;

        $this->set_qb('platform_id', 'training.platform_id', '=', $training_qb);
        $this->set_qb('company_id', 'training.company_id', '=', $training_qb);
        $this->set_qb('department_id', 'training.department_id', '=', $training_qb);
        $this->set_qb('subdepartment_id', 'training.subdepartment_id', '=', $training_qb);
        $this->set_qb('section_id', 'training.section_id', '=', $training_qb);
        $this->set_qb('work_id', 'training.work_id', '=', $training_qb);
        $this->set_qb('location_id', 'training.location_id', '=', $training_qb);
        $this->set_qb('prefix', 'training.prefix', 'like', $training_qb);
        $this->set_qb('rev', 'training.rev', 'like', $training_qb);
        $this->set_qb('name', 'training.name', 'like', $training_qb);
        $cost = $this->request_data['cost'] ?? false;
        if ($cost)
        {
            list($start, $end) = explode('-', $cost, 2);
            $this->request_data['cost'] = ['start' => $start, 'end' => $end];
        }
        $this->set_qb('cost', 'training.cost', 'between', $training_qb);
        $this->request_data['cost'] = $cost;
        $this->set_qb('paid', 'training.paid', '=', $training_qb);
        $refresh = $this->request_data['refresh'] ?? 0;
        if ($refresh == '6')
        {
            $this->set_qb('refresh', 'training.refresh', '>', $training_qb);
        }
        else
        {
            $this->set_qb('refresh', 'training.refresh', '=', $training_qb);
        }

        $training_qb = $training_qb->orderBy('training.id', 'desc');

        return $training_qb;
    }

    /**
     * create
     */
    public function create(Request $request)
    {
        $data = $this->data;
        $category_id = $request->category_id;
        $data['procedure'] = $request->procedure;
        if ($category_id == 1)
        {
            return view('training.edit', $data);
        }
        else
        {
            return view('training.edit-simple', $data);
        }
    }

    /**
     * edit
     */
    public function edit(String $locale, Training $training)
    {
        $data = $this->data;
        $data['platforms'] = Platform::get();
        // $training = Training::find($request->id);
        $data['training'] = $training;
        if ($training) 
        {
            $this->check_company($training);
            
            $data['category'] = $training->category;
            $category_id = $training->category_id;
        }
        else
        {
            $this->not_found();
        }

        if ($category_id == 1)
        {
            return view('training.edit', $data);
        }
        else
        {
            return view('training.edit-simple', $data);
        }
    }

    /**
     * view
     */
    public function view(String $locale, Training $training)
    {
        // Nettoyer les track_records de preview SCORM/xAPI sauvegardés en base
        $previewIds = session()->get('preview_track_record_ids', []);
        if (!empty($previewIds)) {
            TrackRecord::whereIn('id', $previewIds)->delete();
        }
        session()->forget(['preview_training_id', 'track_records', 'preview_module_id', 'preview_task_id', 'preview_track_record_ids']);

        $data = $this->data;

        // $training = Training::find($request->id);
        $data['training'] = $training;
        if ($training) 
        {
            $this->check_company($training);
            
            $data['category'] = $training->category;

            $data['modules'] = $training->modules;

            $documents = $this->unserialize($training->documents);
            $data['documents'] = $documents;
            Session::put('downloads', $documents);
        }
        else
        {
            $this->not_found();
        }
        // Ne proposer en copie que les modules non archivés
        $data['all_modules'] = Module::where('company_id', $this->company->id)
                                    ->where('category_id', $training->category_id)
                                    ->where('is_archived', 0)
                                    ->get();

        return view('training.view', $data);
    }

    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        $id = $request->input('id');
        $training = Training::find($id);
        $procedure = $request->input('procedure');

        $validation = [
            'platform_id' => 'required',
            'name' => 'required',
            'prefix' => 'required',
            'result' => 'required',
        ];
        if ($training)
        {
            unset($validation['platform_id']);
            unset($validation['result']);
        }
        if ($procedure)
        {
            unset($validation['platform_id']);
            unset($validation['result']);
        }

        // Validation de base
        $validated = $request->validate($validation);

        // Validation métier : nom/préfixe uniques par compagnie.
        $name = trim((string) $request->input('name', ''));
        $prefix = trim((string) $request->input('prefix', ''));
        $duplicateErrors = [];

        if ($name !== '' && $this->trainingNameExistsForCompany($this->company->id, $name, $training?->id)) {
            $duplicateErrors['name'] = __('app.training_name_already_used', ['name' => $name]);
        }
        if ($prefix !== '' && $this->trainingPrefixExistsForCompany($this->company->id, $prefix, $training?->id)) {
            $duplicateErrors['prefix'] = __('app.prefix_already_used', ['prefix' => $prefix]);
        }

        if (!empty($duplicateErrors)) {
            return redirect()->back()
                ->withErrors($duplicateErrors)
                ->with('training_duplicate_info', __('app.training_duplicate_info'))
                ->withInput();
        }

        $data = $request->all();
        unset($data['_token']);
        unset($data['id']);

        if (!$training)
        {
            $data['creator_id'] = $this->user->id;
            $data['company_id'] = $this->company->id;
        }
        if ($procedure)
        {
            $data['platform_id'] = 1;
            $data['result'] = 1;
        }

        if ($request->hasFile('image')) 
        {
            $file_paths = $this->store_files($request->file('image'), 'images');
            $data['image'] = serialize($file_paths);
        }
        if ($request->hasFile('file')) 
        {
            $file_paths = $this->store_files($request->file('file'), 'documents');
            $data['image'] = serialize($file_paths);
        }
        if ($request->hasFile('documents')) 
        {
            $file_paths = $this->store_files($request->file('documents'), 'documents');
            $data['documents'] = serialize($file_paths);
        }
        
        $data = $this->get_not_null($data);
        $rev = $data['rev'] ?? false;
        if ($rev)
        {
            $training_log = new TrainingLog();
            $training_log->category_id = $training ? $training->category_id : $data['category_id'];
            $training_log->training_id = $id ?? 0;
            $training_log->user_id = $this->user->id;
            $training_log->comment = $rev;
        }
        if ($training) 
        {
            $this->check_company($training);

            // Ne pas écraser platform_id si non soumis dans le formulaire
            if (!$request->filled('platform_id')) {
                unset($data['platform_id']);
            }
            // Ne pas écraser result si non soumis
            if (!$request->has('result') || $request->input('result') === '' || $request->input('result') === null) {
                unset($data['result']);
            }

            if ($rev && $training->rev != $rev)
            {
                $training_log->save();

                $notification = intval($data['notification'] ?? '0');
                $result_reassign = $this->reassign($training, $notification);
            }
            
            $data['randomize'] = intval($data['randomize'] ?? '0');
            $data['disable'] = intval($data['disable'] ?? '0');
            $data['paid'] = intval($data['paid'] ?? '0');
            $data['self_assign'] = intval($data['self_assign'] ?? '0');
            $data['contractor_assign'] = intval($data['contractor_assign'] ?? '0');
            $data['is_immutable'] = intval($data['is_immutable'] ?? '0');
            $data['notification'] = intval($data['notification'] ?? '0');
            $data['signature_required'] = intval($data['signature_required'] ?? '0');
            $data['exam_locked'] = intval($data['exam_locked'] ?? '0');

            try 
            {
                $training->update($data);
            } 
            catch (QueryException $e)
            {
                $platform = Platform::find($data['platform_id'] ?? $training->platform_id);
                $attribute = ($platform->type ?? '') . ' - ' . ($data['name'] ?? $training->name);
                return Controller::query_exception($e, $attribute);
            }
            
            // Mettre à jour tous les modules associés à ce training si is_immutable a changé
            if (array_key_exists('is_immutable', $data)) {
                $modules = Module::whereIn('id', function($query) use ($training) {
                    $query->select('module_id')
                          ->from('training_modules')
                          ->where('training_id', $training->id);
                })->get();
                
                foreach($modules as $module) {
                    $module->is_immutable = $training->is_immutable;
                    $module->save();
                }
            }

            if (isset($result_reassign) && $result_reassign)
            {
                return redirect()->route('training.index', $locale)
                    ->with('success_stay', __('message.successfully_registered') . '<br><br>' .$result_reassign[1]);
            }
        }
        else
        {
            // Traitement des champs checkbox pour la création
            $data['randomize'] = intval($data['randomize'] ?? '0');
            $data['disable'] = intval($data['disable'] ?? '0');
            $data['paid'] = intval($data['paid'] ?? '0');
            $data['self_assign'] = intval($data['self_assign'] ?? '0');
            $data['contractor_assign'] = intval($data['contractor_assign'] ?? '0');
            $data['is_immutable'] = intval($data['is_immutable'] ?? '0');
            
            try 
            {
                $training = Training::create($data);
                LogService::logTrainingCreation($training, $this->user);
            } 
            catch (QueryException $e)
            {
                $platform = Platform::find($data['platform_id'] ?? null);
                $attribute = ($platform->type ?? '') . ' - ' . ($data['name'] ?? '');
                return Controller::query_exception($e, $attribute);
            }
            $category_id = $request->category_id;
            if ($category_id == 2 && $training)
            {
                $data = [
                    "name" => $training->name,
                    "type" => "Field does not apply",
                    "company_id" => $this->company->id,
                    "category_id" => $category_id,
                    "is_immutable" => $training->is_immutable
                ];
                $module = Module::create($data);
                $module->trainings()->attach([$training->id]);
            }
            else
            {
                // Mettre à jour tous les modules existants associés à ce training
                $modules = Module::whereIn('id', function($query) use ($training) {
                    $query->select('module_id')
                          ->from('training_modules')
                          ->where('training_id', $training->id);
                })->get();
                
                foreach($modules as $module) {
                    $module->is_immutable = $training->is_immutable;
                    $module->save();
                }
            }

            if ($rev)
            {
                $training_log->save();
            }
        }
        
        return redirect()->route('training.index', $locale)->with('success', __('message.successfully_registered'))->with('highlight_training', $training->id);
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale)
    {
        $id = $request->id;
        $training = Training::find($id);

        if ($training) 
        {
            $this->check_company($training);

            if ($training->image) 
            {
                $image = @unserialize($training->image);
                $this->delete_paths($image);
            }
            if ($training->documents) 
            {
                $documents = @unserialize($training->documents);
                $this->delete_paths($documents);
            }

            foreach ($training->modules as $module)
            {
                $module->trainings()->detach();
                
                foreach ($module->tasks as $task)
                {
                    foreach ($task->answers as $answer)
                    {
                        $this->delete_paths($answer->filepath);
                        $answer->delete();
                    }
                    $data_path = $task->data_path;
                    if ($task->data_type != 'url')
                    {
                        $data_path = @unserialize($task->data_path);
                    }
                    $this->delete_paths($data_path);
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
            }

            foreach ($training->forms as $form)
            {
                $form->delete();
            }
            
            foreach ($training->user_trainings as $user_training)
            {
                UserTrainingController::destroy_related($user_training, false);
            }

            foreach ($training->assigned_trainings as $assigned_training)
            {
                $assigned_training->delete();
            }

            foreach ($training->training_logs as $training_log)
            {
                $training_log->delete();
            }

            $training->delete();

            LogService::logTrainingDeletion($training, Auth::id());

            return redirect()->route('training.index', $locale)->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->route('training.index', $locale)->with('error', __('message.error_deleting'));
        }
    }

    /**
     * module_select
     */
    public function module_select(Request $request, $locale)
    {
        $module_ids = $request->module_id;
        $training_id = $request->training_id;
        $training = Training::find($training_id);
        if ($training) 
        {
            $this->check_company($training);

            $training->modules()->sync($module_ids);

            return redirect()->route('training.view', [$locale, $training])->with('success', __('message.successfully_registered'));
        }
        else
        {
            return redirect()->route('training.index', $locale)->with('error', __('message.error_training_not_found'));
        }
    }

    /**
     * module_duplicate
     */
    public function module_duplicate(Request $request, $locale)
    {
        $module_ids = $request->module_id;
        $training_id = $request->training_id;
        $training = Training::find($training_id);
        if ($training) 
        {
            $this->check_company($training);

            if ($module_ids)
            {
                $modules = Module::whereIn('id', $module_ids)->get();
                $new_module_ids = [];
                foreach ($modules as $module)
                {
                    $new_module = $module->replicate();
                    $new_module->is_immutable = $module->is_immutable; // S'assurer que is_immutable est copié
                    $new_module->save();
                    $new_module_id = $new_module->id;
                    $new_module_ids[] = $new_module_id;
                    foreach ($module->tasks as $task)
                    {
                        $new_task = $task->replicate();
                        $new_task->module_id = $new_module_id;
                        if (in_array($task->data_type, array('image', 'video')))
                        {
                            $new_task->data_path = serialize([]);
                            $data_path = $this->unserialize($task->data_path);
                            if (count($data_path))
                            {
                                $new_data_path = [];
                                foreach ($data_path as $key_dp => $val_dp)
                                {
                                    $file_info = pathinfo($val_dp);
                                    $new_path = $file_info['dirname'] . '/' . $file_info['filename'] . '_' . $new_module_id . '.' . $file_info['extension'];
                                    Storage::copy($val_dp, $new_path);
                                    $new_data_path[$key_dp] = $new_path;
                                }
                                $new_task->data_path = serialize($new_data_path);
                            }
                        }
                        $documents = $this->unserialize($task->documents);
                        $new_task->documents = serialize([]);
                        if (count($documents))
                        {
                            $new_documents = [];
                            foreach ($documents as $key_doc => $val_doc)
                            {
                                $file_info = pathinfo($val_doc);
                                $new_path = $file_info['dirname'] . '/' . $file_info['filename'] . '_' . $new_module_id . '.' . $file_info['extension'];
                                Storage::copy($val_doc, $new_path);
                                $new_documents[$key_doc] = $new_path;
                            }
                            $new_task->documents = serialize($new_documents);
                        }
                        $new_task->save();

                        foreach ($task->answers as $answer)
                        {
                            $new_answer = $answer->replicate();
                            $new_answer->task_id = $new_task->id;
                            $new_answer->save();
                        }
                    }
                    $new_module->trainings()->attach([$training_id]);
                }

                return redirect()->route('training.view', [$locale, $training])->with('success', __('message.successfully_registered'));
            }
            else
            {
                return redirect()->route('training.view', [$locale, $training])->with('warning', __('message.no_module_selected'));
            }
        }
        else
        {
            return redirect()->route('training.index', $locale)->with('error', __('message.error_training_not_found'));
        }
    }

    /**
     * delete_file
     */
    public function delete_file($locale, $training_id, $filename)
    {
        // 1. Récupération via l'URL (plus de $request->id null)
        $training = Training::find($training_id);

        if (!$training) {
            return redirect()->back()->with('error', __('message.error_deleting'));
        }

        $this->check_company($training);

        $deleted = false;
        $filepath_to_delete = '';

        // 2. Chercher en session (pour le bug Company 24 / Storyline)
        $downloads = Session::get('downloads', []);
        if (isset($downloads[$filename]) && !empty(trim($downloads[$filename]))) {
            $filepath_to_delete = $downloads[$filename];
        }

        // 3. Chercher en base de données (pour les autres compagnies)
        if (empty($filepath_to_delete)) {
            $documents = $this->unserialize($training->documents);
            if (is_array($documents) && array_key_exists($filename, $documents)) {
                $filepath_to_delete = $documents[$filename];
            }
        }

        // 4. Suppression physique du fichier
        if (!empty($filepath_to_delete)) {
            if (Storage::disk('public')->exists($filepath_to_delete)) {
                Storage::disk('public')->delete($filepath_to_delete);
                $deleted = true;
            } elseif (Storage::exists($filepath_to_delete)) {
                Storage::delete($filepath_to_delete);
                $deleted = true;
            }
        }

        // 5. Ultime recours : recherche dans le dossier 'directories'
        if (!$deleted) {
            $publicFiles = Storage::disk('public')->allFiles('directories');
            foreach ($publicFiles as $file) {
                if (basename($file) === $filename) {
                    Storage::disk('public')->delete($file);
                    $deleted = true;
                    $filepath_to_delete = $file;
                    break;
                }
            }
        }

        // 6. Mise à jour de la base de données
        if ($deleted) {
            $documents = $this->unserialize($training->documents);
            if (is_array($documents) && array_key_exists($filename, $documents)) {
                unset($documents[$filename]);
                $training->update(["documents" => serialize($documents)]);
            }
        }

        // 7. Nettoyage de la session
        if (isset($downloads[$filename])) {
            unset($downloads[$filename]);
            Session::put('downloads', $downloads);
        }

        if ($deleted) {
            return redirect()->back()->with('success', __('message.successfully_deleted'));
        }

        return redirect()->back()->with('error', __('message.not_found'));
    }

    /**
     * disable
     */
    public function disable(Request $request, $locale)
    {
        $training_id = $request->input('training_id');
        $training = Training::find($training_id);
        
        if ($training)
        {
            LogService::logTrainingDeactivation($training, Auth::id());

            $training->active = 0;
            $training->save();
            
            foreach ($training->user_trainings as $user_training)
            {
                if ($user_training->progress != 100)
                {
                    $user_training->active = 0;
                    $user_training->save();
                }
            }

            return redirect()->route('training.view', [$locale, $training])->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * enable
     */
    public function enable(Request $request, $locale)
    {
        $training_id = $request->input('training_id') ?? $request->training_id;
        $training = Training::find($training_id);
        
        if ($training)
        {
            $logs = LogService::getLog(Logs::ACTION_TRAINING_DEACTIVATION, $training);
            $count_logs = count($logs);
            foreach ($logs as $log)
            {
                if ($this->user->id == $log->user_id || $this->user->username == 'strainer1')
                {
                    $log->delete();
                    $count_logs--;
                }
            }

            if ($count_logs > 0)
            {
                return redirect()->route('training.index', [$locale])->with('success', __('message.successfully_registered'));
            }

            $training->active = 1;
            $training->save();

            $tasks = [];
            foreach ($training->modules as $module)
            {
                foreach ($module->tasks as $task)
                {
                    $tasks[$task->id] = ['task' => $task, 'module' => $module];
                }
            }

            $tasks_new = $tasks;
            $user_trainings = UserTraining::where('training_id', $training->id)->get();
            foreach ($user_trainings as $user_training)
            {
                foreach ($user_training->track_records as $track_record)
                {
                    $task_id = $track_record->task->id;
                    unset($tasks_new[$task_id]);
                }

                foreach ($tasks_new as $task_id => $task)
                {
                    $module = $task['module'];
                    $task = $task['task'];
                    
                    if ($training->category_id != 2)
                    {
                        TrackRecordController::create_track_record($user_training, $module, $task);
                    }
                }

                if ($user_training->progress != 100)
                {
                    $user_training->active = 1;
                    $user_training->save();
                }
            }
            
            return redirect()->route('training.index', [$locale])->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * enable_get
     */
    public function enable_get(Request $request, String $locale, Training $training)
    {
        $request->merge(['training_id' => $training->id]);
        
        return $this->enable($request, $locale);
    }

    /**
     * archive
     */
    public function archive(Request $request, $locale)
    {
        $training_id = $request->input('training_id') ?? $request->training_id;
        $training = Training::find($training_id);
        
        if ($training)
        {
            $training->is_archived = 1;
            $training->save();

            // Archiver aussi tous les modules liés à cette formation
            $moduleIds = $training->modules()->pluck('modules.id')->all();
            if (!empty($moduleIds)) {
                Module::whereIn('id', $moduleIds)->update(['is_archived' => 1]);
            }

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * unarchive
     */
    public function unarchive(Request $request, $locale)
    {
        $training_id = $request->input('training_id') ?? $request->training_id;
        $training = Training::find($training_id);
        
        if ($training)
        {
            $training->is_archived = 0;
            $training->save();

            // Désarchiver aussi tous les modules liés à cette formation
            $moduleIds = $training->modules()->pluck('modules.id')->all();
            if (!empty($moduleIds)) {
                Module::whereIn('id', $moduleIds)->update(['is_archived' => 0]);
            }

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    public function live_reading($locale)
    {
        $data = [];
        $request = request();
        $data['category'] = Category::whereIn('id', [1, 2])->get();

        if($request->isMethod('post')) {
            $category_id = $request->input('category_id');
            $training_id = $request->input('training_id');
            return redirect()->route('trainings.select-trainee', [
                'locale' => $locale,
                'category_id' => $category_id,
                'training_id' => $training_id
            ]);
        }
        return view('training.live_reading', compact('data'));
    }

    public function get_by_category($locale, $category_id)
    {
        $category = Category::select('id', 'code')->find($category_id);

        if ($category && $category->code === 'form') {
            $forms = Form::select('id', 'name')
                ->where('category_id', $category_id)
                ->where('company_id', $this->user->company_id);

            if (request()->boolean('exclude_archived')) {
                $forms->where('is_archived', 0);
            }

            return response()->json($forms->orderBy('name')->get());
        }

        $trainings = Training::select('id', 'name')
            ->where('category_id', $category_id)
            ->where('company_id', $this->user->company_id)
            ->where('platform_id', 1);

        if (request()->boolean('exclude_archived')) {
            $trainings->where('is_archived', 0);
        }

        return response()->json($trainings->orderBy('name')->get());
    }

    public function select_trainee($locale, $category_id, $training_id)
    {
        $request = request();
        $search = null;
        $depId = null;
        $subdepId = null;
        $locId = null;
        $liveMembers = [];

        if ($request->isMethod('post')) {
            $search = $request->input('search');
            $depId = $request->input('departments');
            $subdepId = $request->input('subdepartments'); 
            $locId = $request->input('locations');
            $liveMembers = $request->input('live_members', []);
            if (is_string($liveMembers)) {
                $liveMembers = explode(',', $liveMembers);
            }
            $liveMembers = array_filter($liveMembers); // Remove empty values
            
            if (!empty($liveMembers)) {
                // $history = new LiveReading();
                // $history->training_id = $training_id;
                // $history->user_id = auth()->id();
                // $history->start_time = now();
                // $history->status = 'in_progress';
                // $history->save();

                foreach ($liveMembers as $member_id) {
                    $participant = new Livereading();
                    $participant->trainingID = $training_id;
                    $participant->companyID = $this->user->company_id;
                    $participant->trainees = $member_id;
                    $participant->date = now();
                    $participant->completed = false;
                    $participant->trainerID = $this->user->id;
                    $participant->duration = 0;
                    $participant->updated_at = now();
                    $participant->save();
                }

                return redirect()->route('trainings.live-reading', [
                    'locale' => $locale,
                    'training_id' => $training_id,
                    'members' => implode(',', $liveMembers)
                ]);
            }
        }

        $users = User::where('company_id', $this->company->id)
            ->where('username', '!=', 'admin')
            ->whereIn('status', [1, 3, -10, 0])->where('is_deleted', 0)
            ->whereNotIn('id', $liveMembers);

        if ($search) {
            $users->where(function($query) use ($search) {
                $query->where('lname', 'like', "%$search%")
                    ->orWhere('fname', 'like', "%$search%")
                    ->orWhere('id', $search);
            });
        }

        if ($depId) {
            $users->where('department_id', $depId);
        }
        if ($subdepId) {
            $users->where('subdepartment_id', $subdepId);
        }
        if ($locId) {
            $users->where('location_id', $locId);
        }

        $availUsers = $users->orderBy('lname')
            ->orderBy('fname')
            ->get()
            ->mapWithKeys(function($user) {
                $name = $user->lname . ' ' . $user->fname . ' (' . $user->id . ')';
                if ($user->employee_id) {
                    $name .= ' [' . str_pad($user->employee_id, 3, "0", STR_PAD_LEFT) . ']';
                }
                return [$user->id => $name];
            })->toArray();

        $members = User::whereIn('id', isset($model->live_members) ? $model->live_members : [])
            ->where('company_id', $this->company->id)
            ->get()
            ->mapWithKeys(function($user) {
                $name = $user->lname . ' ' . $user->fname . ' (' . $user->id . ')';
                if ($user->employee_id) {
                    $name .= ' [' . $user->employee_id . ']';
                }
                return [$user->id => $name];
            })->toArray();

        $userGroups = Group::where('company_id', $this->company->id)
            ->get()
            ->mapWithKeys(function($group) {
                return [$group->id => $group->name];
            })->toArray();

        $departments = Department::where('company_id', $this->company->id)
            ->orderBy('name')
            ->get();
            
        $subdepartments = Subdepartment::where('company_id', $this->company->id)
            ->orderBy('name')
            ->get();

        $locations = Location::where('company_id', $this->company->id)
            ->orderBy('name')
            ->get();

        return view('training.select_trainee', [
            'availUsers' => $availUsers,
            'userGroups' => $userGroups,
            'members' => $members,
            'departments' => $departments,
            'subdepartments' => $subdepartments,
            'locations' => $locations,
            'search' => $search,
            'category_id' => $category_id,
            'training_id' => $training_id,
            'members' => $members
        ]);
    }

    /**
     * log
     */
    public function log(Request $request)
    {
        $data = array();

        $training_id = $request->training_id;
        $training = Training::find($training_id);
        if ($training)
        {
            $this->check_company($training);

            $data['training'] = $training;
            $data['training_logs'] = $training->training_logs;

            return view('lib.training-log-list', $data);
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * preview
     */
    public function preview(Request $request, String $locale, Training $training, Module $module, Task $task)
    {
        // $id = $request->id;
        // $training = Training::find($id);
        // $module_id = $request->module_id ?? false;
        $module_id = $module->id ?? false;
        // $task_id = $request->task_id ?? false;
        $task_id = $task->id ?? false;
        if ($training)
        {
            $this->check_company($training);
            
            session()->put('preview_training_id', $training->id);

            $track_records = [];
            foreach ($training->modules as $module)
            {
                if ($module_id)
                {
                    if ($module_id != $module->id)
                    {
                        continue;
                    }
                    session()->put('preview_module_id', $module->id);
                }
                
                foreach ($module->tasks as $task)
                {
                    if ($task_id)
                    {
                        if ($task_id != $task->id)
                        {
                            continue;
                        }
                        session()->put('preview_task_id', $task->id);
                    }

                    $track_record = $this->create_track_record_preview($training, $module, $task);
                    $track_records[$track_record->id] = $track_record;
                }
            }
            session()->put('track_records', $track_records);
            
            $track_record = reset($track_records);
            if ($track_record)
            {
                if ($training->category_id == 2)
                {
                    return redirect()->route('track-record.read', ['locale' => $locale, 'track_record_id' => $track_record->id]);
                }
                else
                {
                    return redirect()->route('track-record.exam', ['locale' => $locale, 'track_record_id' => $track_record->id]);
                }
            }
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * create_track_record_preview
     */
    protected function create_track_record_preview($training, $module, $task)
    {
        $user_training = new UserTraining();
        $user_training->id = $training->id;
        $user_training->training = $training;

        // Pour les contenus SCORM/xAPI, sauvegarder en base car ils font des requêtes HTTP au LRS
        // qui ne partagent pas la session PHP
        if (in_array($task->data_type, ['scorm', 'xapi'])) {
            // Créer un UserTraining temporaire pour satisfaire la contrainte FK
            $preview_user_training = session()->get('preview_user_training_id');
            if (!$preview_user_training || !UserTraining::find($preview_user_training)) {
                $temp_ut = UserTraining::create([
                    'user_id' => $this->user->id,
                    'training_id' => $training->id,
                    'company_id' => $this->company->id,
                    'category_id' => $training->category_id,
                    'name' => '[PREVIEW] ' . $training->name,
                    'fname' => $this->user->fname ?? 'Preview',
                    'lname' => $this->user->lname ?? 'User',
                    'active' => 0,
                    'assigned_date' => date('Y-m-d'),
                    'progress' => 0,
                    'attestation' => 0,
                    'certification' => 0,
                    'platform_id' => $training->platform_id ?? 1,
                    'counter' => 0,
                    'notification' => 0,
                    'notification30' => 0,
                    'notification0' => 0,
                    'th_duration_taken' => 0,
                    'pr_duration_taken' => 0,
                    'reassigned' => 0,
                    'expired' => 0,
                ]);
                $preview_user_training = $temp_ut->id;
                session()->put('preview_user_training_id', $preview_user_training);
            }

            $track_record = TrackRecord::create([
                'user_training_id' => $preview_user_training,
                'module_id' => $module->id,
                'module_order' => $module->pivot->order ?? 0,
                'module_name' => $module->name,
                'task_id' => $task->id,
                'task_order' => $task->order,
                'task_title' => $task->title,
                'task_data_path' => $task->data_path,
                'data_type' => $task->data_type,
                'trainee' => 0,
                'instructor' => 0,
                'supervisor' => 0,
                'question' => $task->question,
                'answer_type' => $task->answer_type,
                'answer_points' => -1,
                'task_duration' => $task->duration,
            ]);

            // Sauvegarder l'ID pour le nettoyage après le preview
            $previewIds = session()->get('preview_track_record_ids', []);
            $previewIds[] = $track_record->id;
            session()->put('preview_track_record_ids', $previewIds);

            return $track_record;
        }

        $track_record = new TrackRecord();
        $track_record->user_training_id = $user_training->id;
        $track_record->module_id = $module->id;
        $track_record->module_order = $module->pivot->order;
        $track_record->module_name = $module->name;
        $track_record->task_id = $task->id;
        $track_record->task_order = $task->order;
        $track_record->task_title = $task->title;
        $track_record->task_data_path = $task->data_path;
        $track_record->data_type = $task->data_type;
        $track_record->trainee = 0;
        $track_record->instructor = 0;
        $track_record->supervisor = 0;
        $track_record->question = $task->question;
        $track_record->answer_type = $task->answer_type;
        $track_record->answer_points = -1;
        $track_record->task_duration = $task->duration;
        $track_record->module = $module;
        $track_record->task = $task;
        $track_record->user_training = $user_training;
        $track_record->id = (/*$training->id . $module->id . */$task->id) * -1;

        $track_record_answers = [];
        foreach ($task->answers as $answer)
        {
            $track_record_answer = new TrackRecordAnswer();
            $track_record_answer->track_record_id = $track_record->id;
            $track_record_answer->answer = $answer->answer;
            $track_record_answer->correct = $answer->correct;
            $track_record_answer->feedback = $answer->feedback;
            $track_record_answer->filename = $answer->filename;
            $track_record_answer->filepath = $answer->filepath;
            $track_record_answer->id = $track_record->id . $answer->id;
            $track_record_answers[] = $track_record_answer;
        }
        $track_record->setRelation('module', $module);
        $track_record->setRelation('task', $task);
        $track_record->setRelation('user_training', $user_training);
        $track_record->setRelation('answers', collect($track_record_answers));

        return $track_record;
    }

    /**
     * duplicate
     */
    public function duplicate(Request $request)
    {
        $data = array();

        $training_id = $request->input('training_id');
        $destination_company_id = $request->input('destination_company_id');
        $training = Training::find($training_id);
        if ($training)
        {
            DB::beginTransaction();
            try 
            {
                $image = $this->unserialize($training->image);
                $new_image = [];
                foreach ($image as $key => $val)
                {
                    $new_val = $this->duplicate_paths($val, $destination_company_id);
                    $new_image[$key] = $new_val;
                }
                $new_training = $training->replicate();
                $new_training->company_id = $destination_company_id;
                $new_training->image = $this->get_duplicated_path($training->image, $destination_company_id);
                $new_training->documents = $this->get_duplicated_path($training->documents, $destination_company_id);
                $new_training->save();

                foreach ($training->modules as $module)
                {
                    $new_module = $module->replicate();
                    $new_module->company_id = $destination_company_id;
                    $new_module->save();

                    $training_module = new TrainingModule();
                    $training_module->training_id = $new_training->id;
                    $training_module->module_id = $new_module->id;
                    $training_module->order = $module->order;
                    $training_module->save();

                    foreach ($module->tasks as $task)
                    {
                        $new_task = $task->replicate();
                        $new_task->module_id = $new_module->id;
                        if ($new_task->data_type != 'url')
                        {
                            $new_task->data_path = $this->get_duplicated_path($task->data_path, $destination_company_id);
                        }
                        $new_task->documents = $this->get_duplicated_path($task->documents, $destination_company_id);
                        $new_task->save();
                        
                        foreach ($task->answers as $answer)
                        {
                            $new_answer = $answer->replicate();
                            $new_answer->task_id = $new_task->id;
                            $new_answer->filepath = $this->duplicate_paths($task->filepath, $destination_company_id);
                            $new_answer->save();
                        }
                    }
                }
                DB::commit();
            } 
            catch (\Exception $e) 
            {
                DB::rollBack();
                return redirect()->back()->with('error_stay', __('message.error_registered'));
            }
            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        
        $this->not_found();
    }

    public function import(): View{
        return view('training.import');
    }

    public function importOnlineUsers(): View
    {
        return view('training.import-online-users', [
            'categories' => self::IMPORT_ASSIGNABLE_CATEGORIES,
            'selectedCategory' => 'online_training',
        ]);
    }

    public function importOnlineUsersHandle($locale, Request $request): RedirectResponse
    {
        // Import volumineux (ex: 3000+ lignes)
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');

        $inserted = 0;
        $ignored = 0;
        $failure = 0;

        if (!$request->hasFile('online_users_file')) {
            return redirect()->route('training.import-online-users', ['locale' => $locale])
                ->with('error', 'Aucun fichier sélectionné.');
        }

        $input = $request->input();
        $selectedCategory = (string) ($input['import_category'] ?? 'online_training');
        if (!array_key_exists($selectedCategory, self::IMPORT_ASSIGNABLE_CATEGORIES)) {
            return redirect()->route('training.import-online-users', ['locale' => $locale])
                ->with('error', 'Catégorie invalide.');
        }
        $model = [];

        foreach ($input as $field => $value) {
            if (substr($field, -7, 7) === "_exists") {
                $fieldName = substr($field, 0, -7);
                $colName = $input[$fieldName] ?? null;
                if ($colName !== null && trim((string) $colName) !== '') {
                    $model[$fieldName] = strtolower(trim((string) $colName));
                }
            }
        }

        $rawData = $this->handleOnlineUsersFileUpload($request);
        if (empty($rawData)) {
            return redirect()->route('training.import-online-users', ['locale' => $locale])
                ->with('error', 'Le fichier est vide ou illisible.');
        }

        $data = $this->normalizeOnlineUsersImportData($rawData, $model);
        [$inserted, $ignored, $failure, $report] = $this->handleOnlineUsersTrainingsArray($data, $selectedCategory);

        $msg = "Import terminé. {$inserted} ajoutées, {$ignored} ignorées (déjà assignées), {$failure} en erreur.";
        return redirect()->route('training.import-online-users', ['locale' => $locale])
            ->with('success', $msg)
            ->with('import_report', array_slice($report, 0, 500));
    }

    public function importPresentielTrainings(): View
    {
        return view('training.import-presentiel-trainings');
    }

    public function importPresentielTrainingsHandle($locale, Request $request): RedirectResponse|View
    {
        $request->validate([
            'presentiel_file' => 'required|file|mimes:xlsx,xls,csv',
            'worksheet' => 'nullable|string|max:255',
            'profile_col' => 'nullable|string|max:5|regex:/^[A-Za-z]+$/',
            'header_row' => 'nullable|integer|min:0',
        ]);

        try {
            @set_time_limit(0);
            @ini_set('memory_limit', '512M');

            $uploadedFile = $request->file('presentiel_file');
            $tempPath = $uploadedFile->storeAs(
                'imports/presentiel',
                uniqid('presentiel_', true) . '.' . $uploadedFile->getClientOriginalExtension()
            );

            $absolutePath = storage_path('app/' . $tempPath);
            $worksheet = trim((string) $request->input('worksheet', ''));
            $sheet = 0;
            $profileColLetter = strtoupper(trim((string) $request->input('profile_col', 'A')));
            $profileCol = Coordinate::columnIndexFromString($profileColLetter) - 1;
            $headerRow = (int) $request->input('header_row', 0);
            $companyId = (int) $this->company->id;

            if ($worksheet !== '') {
                $spreadsheet = IOFactory::load($absolutePath);
                $sheetByName = $spreadsheet->getSheetByName($worksheet);
                $sheetIndex = $sheetByName ? $spreadsheet->getIndex($sheetByName) : null;

                if ($sheetIndex === null || $sheetIndex === false || $sheetIndex < 0) {
                    @unlink($absolutePath);
                    return view('training.import-presentiel-trainings', [
                        'import_error' => "La feuille '{$worksheet}' est introuvable dans le fichier.",
                    ]);
                }

                $sheet = (int) $sheetIndex;
            }

            $params = [
                'file' => $absolutePath,
                '--sheet' => $sheet,
                '--profile-col' => $profileCol,
                '--header-row' => $headerRow,
                '--company_id' => $companyId,
            ];

            $exitCode = Artisan::call('training:import-presentiel', $params);
            $output = Artisan::output();
            $structuredReport = $this->buildPresentielImportReport($output);
            $errorDetails = $this->extractPresentielImportErrorDetails($output);

            // Nettoyage du fichier temporaire d'import
            @unlink($absolutePath);

            if ($exitCode !== 0) {
                return view('training.import-presentiel-trainings', [
                    'import_error' => "L'import a échoué (code {$exitCode}).",
                    'import_error_details' => $errorDetails,
                    'import_structured_report' => $structuredReport,
                ]);
            }

            return view('training.import-presentiel-trainings', [
                'import_success' => 'Import présentiel terminé avec succès.',
                'import_structured_report' => $structuredReport,
            ]);
        } catch (\Throwable $e) {
            return view('training.import-presentiel-trainings', [
                'import_error' => "Erreur pendant l'import : " . $e->getMessage(),
            ]);
        }
    }

    private function buildPresentielImportReport(string $output): array
    {
        $missingRowsDetailed = [];
        $sessionsByTraining = [];
        $currentTrainingCode = null;

        $lines = preg_split('/\r\n|\r|\n/', $output) ?: [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (preg_match('/^Formation\s+(.+)\s*:\s*(\d+)\s+utilisateurs trouvés$/u', $line, $m)) {
                $currentTrainingCode = trim($m[1]);
                if (!isset($sessionsByTraining[$currentTrainingCode])) {
                    $sessionsByTraining[$currentTrainingCode] = [
                        'training_prefix' => $currentTrainingCode,
                        'users_count' => (int) $m[2],
                        'start_date' => null,
                        'end_date' => null,
                        'session_status' => 'inconnu',
                    ];
                } else {
                    $sessionsByTraining[$currentTrainingCode]['users_count'] = (int) $m[2];
                }
                continue;
            }
            if ($currentTrainingCode && preg_match('/^→\s*Date de début.*:\s*(\d{4}-\d{2}-\d{2})$/u', $line, $m)) {
                $sessionsByTraining[$currentTrainingCode]['start_date'] = $m[1];
                continue;
            }
            if ($currentTrainingCode && preg_match('/^→\s*Date de fin.*:\s*(\d{4}-\d{2}-\d{2})$/u', $line, $m)) {
                $sessionsByTraining[$currentTrainingCode]['end_date'] = $m[1];
                continue;
            }
            if (preg_match('/^→\s*Session créée pour\s+(.+)$/u', $line, $m)) {
                $code = trim($m[1]);
                if (!isset($sessionsByTraining[$code])) {
                    $sessionsByTraining[$code] = [
                        'training_prefix' => $code,
                        'users_count' => null,
                        'start_date' => null,
                        'end_date' => null,
                        'session_status' => 'créée',
                    ];
                } else {
                    $sessionsByTraining[$code]['session_status'] = 'créée';
                }
                continue;
            }
            if (preg_match('/^→\s*Session existante trouvée pour\s+(.+),/u', $line, $m)) {
                $code = trim($m[1]);
                if (!isset($sessionsByTraining[$code])) {
                    $sessionsByTraining[$code] = [
                        'training_prefix' => $code,
                        'users_count' => null,
                        'start_date' => null,
                        'end_date' => null,
                        'session_status' => 'existante',
                    ];
                } else {
                    $sessionsByTraining[$code]['session_status'] = 'existante';
                }
                continue;
            }
            if (preg_match('/^Formation non trouvée pour le code\s*:\s*(.+)\s+\(matricule\s+(.+)\)$/u', $line, $m)) {
                $code = trim($m[1]);
                $uid = trim($m[2]);
                $missingRowsDetailed[] = [
                    'uid' => $uid,
                    'training_prefix' => $code,
                    'status' => 'error',
                    'reason' => 'Formation introuvable dans la base',
                ];
            }
        }

        return [
            'sessions' => array_values($sessionsByTraining),
            'import_report' => $missingRowsDetailed,
        ];
    }

    private function extractPresentielImportErrorDetails(string $output): array
    {
        $details = [];
        $lines = preg_split('/\r\n|\r|\n/', $output) ?: [];
        $patterns = [
            '/Impossible de trouver les en-têtes/i',
            '/Aucune colonne de formation détectée/i',
            '/Aucune donnée n\'a été collectée/i',
            '/Le fichier Excel est vide/i',
            '/Le fichier n\'existe pas/i',
            '/Erreur lors de la lecture du fichier/i',
            '/Formation non trouvée pour le code/i',
            '/utilisateur/i',
            '/introuvable/i',
        ];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $line)) {
                    $details[] = $line;
                    break;
                }
            }

            if (count($details) >= 30) {
                break;
            }
        }

        return $details;
    }

    private function handleOnlineUsersTrainingsArray(array $data, string $category): array
    {
        $inserted = 0;
        $ignored = 0;
        $failure = 0;
        $report = [];
        $today = date('Y-m-d');

        // Préchargements pour limiter les requêtes SQL ligne par ligne
        $uids = [];
        $prefixes = [];
        foreach ($data as $row) {
            $uid = trim((string) ($row['uid'] ?? ''));
            $prefix = $this->normalizeTrainingPrefix($row['training_prefix'] ?? '');
            if ($uid !== '') {
                $uids[$uid] = true;
            }
            if ($prefix !== '') {
                $prefixes[$prefix] = true;
            }
        }

        $usersByUid = User::where('company_id', $this->company->id)
            ->whereIn('uid', array_keys($uids))
            ->get()
            ->keyBy('uid');

        $trainingQuery = Training::where('company_id', $this->company->id);
        if ($category === 'online_training') {
            $trainingQuery->where('platform_id', 1);
            // "Formation en ligne" = catégorie 1 uniquement (évite d'assigner un carnet/procédure au même préfixe).
            $trainingQuery->where('category_id', 1);
        } elseif ($category === 'procedure') {
            $trainingQuery->where('category_id', 2);
        } elseif ($category === 'carnet') {
            $trainingQuery->where('category_id', 3);
        }
        // Important: on charge toutes les colonnes nécessaires à store_template()
        // (category_id, platform_id, name, etc.) pour éviter les NULL sur category_id.
        $trainings = $trainingQuery->get();
        $trainingsByPrefix = [];
        foreach ($trainings as $training) {
            $key = $this->normalizeTrainingPrefix($training->prefix);
            if ($key !== '' && isset($prefixes[$key])) {
                $trainingsByPrefix[$key] = $training;
            }
        }

        $existingPairs = [];
        $userIds = $usersByUid->pluck('id')->all();
        $trainingIds = array_map(function ($t) {
            return (int) $t->id;
        }, array_values($trainingsByPrefix));
        if (!empty($userIds) && !empty($trainingIds)) {
            $existing = UserTraining::where('company_id', $this->company->id)
                ->whereIn('user_id', $userIds)
                ->whereIn('training_id', $trainingIds)
                ->get(['user_id', 'training_id']);
            foreach ($existing as $item) {
                $existingPairs[$item->user_id . ':' . $item->training_id] = true;
            }
        }

        foreach ($data as $row) {
            try {
                DB::beginTransaction();
                $uid = trim((string) ($row['uid'] ?? ''));
                $prefix = $this->normalizeTrainingPrefix($row['training_prefix'] ?? '');

                if ($uid === '' || $prefix === '') {
                    $failure++;
                    $report[] = ['uid' => $uid, 'training_prefix' => $prefix, 'status' => 'error', 'reason' => 'Matricule ou préfixe vide'];
                    DB::rollBack();
                    continue;
                }

                $user = $usersByUid->get($uid);

                if (!$user) {
                    $failure++;
                    $report[] = ['uid' => $uid, 'training_prefix' => $prefix, 'status' => 'error', 'reason' => 'Utilisateur introuvable'];
                    DB::rollBack();
                    continue;
                }

                $training = $trainingsByPrefix[$prefix] ?? null;

                if (!$training) {
                    $failure++;
                    $report[] = ['uid' => $uid, 'training_prefix' => $prefix, 'status' => 'error', 'reason' => 'Formation introuvable'];
                    DB::rollBack();
                    continue;
                }

                $pairKey = $user->id . ':' . $training->id;
                $alreadyAssigned = isset($existingPairs[$pairKey]);

                if ($alreadyAssigned) {
                    $ignored++;
                    $report[] = ['uid' => $uid, 'training_prefix' => $prefix, 'status' => 'ignored', 'reason' => 'Déjà assignée'];
                    DB::rollBack();
                    continue;
                }

                $assignedDate = $this->parseExcelDateValue($row['assigned_date'] ?? null) ?: $today;
                $attestDate = $this->parseExcelDateValue($row['attest_date'] ?? null);
                $certDate = $this->parseExcelDateValue($row['cert_date'] ?? null);
                $completionDate = $this->parseExcelDateValue($row['completion_date'] ?? null);
                $durationMinutes = $this->parseDurationToMinutes($row['duration_minutes'] ?? null);

                /** @var UserTrainingController $userTrainingController */
                $userTrainingController = app(UserTrainingController::class);
                [$userTraining, $assignedTraining] = $userTrainingController->store_template(
                    $training,
                    $user,
                    $assignedDate,
                    null,
                    null,
                    []
                );

                $importCompleted = false;
                $effectiveCompletionDate = null;

                if ($durationMinutes > 0 && $category !== 'carnet') {
                    $firstTrack = $userTraining->track_records()->orderBy('id')->first();
                    if ($firstTrack) {
                        $firstTrack->duration = $durationMinutes * 60;
                        $firstTrack->save();
                    }
                }

                if ($attestDate || $certDate) {
                    $effectiveCompletionDate = $certDate ?: $attestDate;
                    $refreshDate = $this->computeRefreshDateFromCompletion($training, $effectiveCompletionDate);

                    if ($attestDate) {
                        $userTraining->attestation = max(1, (int) $userTraining->attestation);
                        $userTraining->attest_assigner = Auth::id();
                        $userTraining->attest_date = $attestDate;
                    }
                    if ($certDate) {
                        $userTraining->certification = max(1, (int) $userTraining->certification);
                        $userTraining->cert_assigner = Auth::id();
                        $userTraining->cert_date = $certDate;
                    }
                    $userTraining->progress = 100;
                    if ($refreshDate) {
                        $userTraining->refresh_date = $refreshDate;
                    }
                    $userTraining->save();

                    $assignedTraining->attest_date = $attestDate ?: $assignedTraining->attest_date;
                    $assignedTraining->cert_date = $certDate ?: $assignedTraining->cert_date;
                    $assignedTraining->status = 'Completed';
                    $assignedTraining->completed = 1;
                    $assignedTraining->training_passed = 1;
                    if ($refreshDate) {
                        $assignedTraining->refresh_date = $refreshDate;
                    }
                    $assignedTraining->save();
                    $this->markAssignedTrainingActivitiesCompleted($assignedTraining, $durationMinutes);
                    $importCompleted = true;

                }
                if (!$attestDate && !$certDate && $completionDate) {
                    $refreshDate = $this->computeRefreshDateFromCompletion($training, $completionDate);

                    if ((int) $training->result === 2) {
                        $userTraining->certification = max(1, (int) $userTraining->certification);
                        $userTraining->cert_assigner = Auth::id();
                        $userTraining->cert_date = $completionDate;
                    } else {
                        $userTraining->attestation = max(1, (int) $userTraining->attestation);
                        $userTraining->attest_assigner = Auth::id();
                        $userTraining->attest_date = $completionDate;
                    }
                    $userTraining->progress = 100;
                    if ($refreshDate) {
                        $userTraining->refresh_date = $refreshDate;
                    }
                    $userTraining->save();

                    $assignedTraining->status = 'Completed';
                    $assignedTraining->completed = 1;
                    $assignedTraining->training_passed = 1;
                    if ((int) $training->result === 2) {
                        $assignedTraining->cert_date = $completionDate;
                    } else {
                        $assignedTraining->attest_date = $completionDate;
                    }
                    if ($refreshDate) {
                        $assignedTraining->refresh_date = $refreshDate;
                    }
                    $assignedTraining->save();
                    $this->markAssignedTrainingActivitiesCompleted($assignedTraining, $durationMinutes);
                    $importCompleted = true;
                    $effectiveCompletionDate = $completionDate;
                }

                if ($importCompleted && $category === 'carnet') {
                    $this->markBookletTrackRecordsCompleted($userTraining, $effectiveCompletionDate, $durationMinutes);
                }

                DB::commit();
                $existingPairs[$pairKey] = true; // Empêche les doublons dans le même import
                $inserted++;
                $report[] = ['uid' => $uid, 'training_prefix' => $prefix, 'status' => 'inserted', 'reason' => 'Ajoutée'];
            } catch (\Throwable $e) {
                DB::rollBack();
                $failure++;
                $report[] = [
                    'uid' => trim((string) ($row['uid'] ?? '')),
                    'training_prefix' => trim((string) ($row['training_prefix'] ?? '')),
                    'status' => 'error',
                    'reason' => $e->getMessage(),
                ];
                \Log::warning('Import formation en ligne utilisateur: ligne ignorée', [
                    'row' => $row,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return [$inserted, $ignored, $failure, $report];
    }

    private function normalizeTrainingPrefix($value): string
    {
        return strtolower(trim((string) $value));
    }

    /**
     * Date de renouvellement = date de complétion + training.refresh (années).
     * Restauré après régression (retirée dans 93d370a87).
     */
    private function computeRefreshDateFromCompletion($training, ?string $completionDate): ?string
    {
        $refreshYears = (int) ($training->refresh ?? 0);
        if ($refreshYears <= 0 || !$completionDate) {
            return null;
        }

        try {
            $date = new \DateTime($completionDate);
            $date->modify('+' . $refreshYears . ' year');
            return $date->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function markAssignedTrainingActivitiesCompleted($assignedTraining, int $durationMinutes = 0): void
    {
        if (!$assignedTraining) {
            return;
        }

        foreach ($assignedTraining->activities as $activity) {
            if ($durationMinutes > 0 && (int) $activity->duration <= 0) {
                $activity->duration = $durationMinutes * 60;
            }
            $activity->completed = 1;
            $activity->status = 'Completed';
            $activity->save();
        }
    }

    /**
     * Marque toutes les tâches d'un carnet importé comme complétées
     * (apprenti maîtrise, instructeur et superviseur validés).
     */
    private function markBookletTrackRecordsCompleted(UserTraining $userTraining, ?string $completionDate, int $durationMinutes = 0): void
    {
        $timestamp = $completionDate ? strtotime($completionDate) : time();
        if ($timestamp === false) {
            $timestamp = time();
        }
        $dateStr = $completionDate ?: date('Y-m-d');
        $dateTimeStr = date('Y-m-d H:i:s', $timestamp);

        $instructor = Instructor::where('user_training_id', $userTraining->id)
            ->orderByDesc('prime')
            ->first();
        $supervisor = Supervisor::where('user_training_id', $userTraining->id)
            ->orderByDesc('prime')
            ->first();

        $trackRecords = $userTraining->track_records()->get();
        $trackCount = $trackRecords->count();
        $perTaskDuration = ($durationMinutes > 0 && $trackCount > 0)
            ? (int) round(($durationMinutes * 60) / $trackCount)
            : 0;

        foreach ($trackRecords as $trackRecord) {
            $trackRecord->trainee = 3;
            $trackRecord->instructor = 1;
            $trackRecord->supervisor = 1;
            $trackRecord->trainee_date = $dateTimeStr;
            $trackRecord->instructor_date = $dateTimeStr;
            $trackRecord->supervisor_date = $dateTimeStr;

            if ($instructor) {
                $trackRecord->instructor_id = $instructor->user_id;
            }
            if ($supervisor) {
                $trackRecord->supervisor_id = $supervisor->user_id;
            }
            if ($perTaskDuration > 0) {
                $trackRecord->duration = $perTaskDuration;
            }
            if (!$trackRecord->last_start) {
                $trackRecord->last_start = $timestamp;
            }
            if (!$trackRecord->last_stop) {
                $trackRecord->last_stop = $trackRecord->last_start + ($perTaskDuration > 0 ? $perTaskDuration : 0);
            }
            $trackRecord->answer_points = $trackRecord->task_id;
            $trackRecord->save();
        }

        foreach ($userTraining->user_training_modules as $userTrainingModule) {
            $userTrainingModule->completion_date = $dateStr;
            $userTrainingModule->score = 100;
            $userTrainingModule->save();
        }
    }

    private function handleOnlineUsersFileUpload(Request $request): array
    {
        $sheetName = $request->input('worksheet');
        $extension = $request->file('online_users_file')->clientExtension();
        $path = $request->file('online_users_file')->store('documents', 'public');
        $filePath = Storage::path("public/" . $path);

        if ($extension === 'xlsx') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        } elseif ($extension === 'xls') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } else {
            Storage::delete("public/" . $path);
            return [];
        }

        $reader->setReadDataOnly(true);
        $datasheet = $reader->load($filePath);

        if ($sheetName) {
            $sheet = $datasheet->getSheetByName($sheetName);
            if ($sheet === null) {
                $sheet = $this->findOnlineUsersBestSheet($datasheet);
            }
        } else {
            $sheet = $this->findOnlineUsersBestSheet($datasheet);
        }

        $data = $sheet ? $sheet->toArray() : [];
        Storage::delete("public/" . $path);

        return $data;
    }

    private function convertOnlineUsersToNamedArray(array $data, array $model): array
    {
        if (empty($data)) {
            return [];
        }

        $header = array_shift($data);
        if (!is_array($header)) {
            return [];
        }

        $header = array_map(function ($k) {
            return trim(strtolower((string) $k));
        }, $header);

        $aliases = [
            'matricule id' => 'uid',
            'matricule' => 'uid',
            'uid' => 'uid',
            'matricule_id' => 'uid',
            'préfixe de la formation' => 'training_prefix',
            'prefixe de la formation' => 'training_prefix',
            'préfixe' => 'training_prefix',
            'prefixe' => 'training_prefix',
            'prefix' => 'training_prefix',
            'préfixe formation' => 'training_prefix',
            'training prefix' => 'training_prefix',
            'date d\'assignation' => 'assigned_date',
            'assigned date' => 'assigned_date',
            'date d\'attestation' => 'attest_date',
            'date attestation' => 'attest_date',
            'date de certification' => 'cert_date',
            'date certification' => 'cert_date',
            'date de réussite' => 'completion_date',
            'date de reussite' => 'completion_date',
            'date réussite' => 'completion_date',
            'date reussite' => 'completion_date',
            'durée' => 'duration_minutes',
            'duree' => 'duration_minutes',
            'duration' => 'duration_minutes',
            'durée réel' => 'duration_minutes',
            'durée réelle' => 'duration_minutes',
            'duree reel' => 'duration_minutes',
            'duree reelle' => 'duration_minutes',
        ];

        $modelTrimmed = array_map(function ($v) {
            return trim(strtolower((string) $v));
        }, $model);

        $mappedKeys = [];
        foreach ($header as $key) {
            $found = array_search($key, $modelTrimmed, true);
            if ($found !== false) {
                $mappedKeys[] = $found;
            } else {
                $mappedKeys[] = $aliases[$key] ?? $key;
            }
        }

        $rows = [];
        foreach ($data as $line) {
            if (!is_array($line)) {
                continue;
            }

            $values = array_map(function ($v) {
                return is_string($v) ? trim($v) : $v;
            }, $line);

            $combined = @array_combine($mappedKeys, $values);
            if ($combined === false) {
                continue;
            }

            $rows[] = $combined;
        }

        return $rows;
    }

    private function normalizeOnlineUsersImportData(array $rawData, array $model): array
    {
        if ($this->isOnlineUsersMatrixFormat($rawData)) {
            return $this->convertOnlineUsersMatrixToRows($rawData);
        }

        return $this->convertOnlineUsersToNamedArray($rawData, $model);
    }

    private function isOnlineUsersMatrixFormat(array $data): bool
    {
        if (count($data) < 4) {
            return false;
        }

        $row2col1 = strtolower(trim((string) ($data[1][0] ?? '')));
        $row3col1 = strtolower(trim((string) ($data[2][0] ?? '')));

        return str_contains($row2col1, 'formation') && str_contains($row3col1, 'préfixe')
            || str_contains($row2col1, 'formation') && str_contains($row3col1, 'prefix');
    }

    private function convertOnlineUsersMatrixToRows(array $data): array
    {
        // Format matrice attendu:
        // Ligne 2: noms de formations (col 1..N)
        // Ligne 3: préfixes de formation (col 1..N)
        // Lignes suivantes: col 0 = matricule, col 1..N = date/valeur si la formation est présente
        $prefixes = $data[2] ?? [];
        $rows = [];

        for ($r = 3; $r < count($data); $r++) {
            $line = $data[$r] ?? [];
            $uid = trim((string) ($line[0] ?? ''));
            if ($uid === '') {
                continue;
            }

            for ($c = 1; $c < count($prefixes); $c++) {
                $prefix = trim((string) ($prefixes[$c] ?? ''));
                if ($prefix === '') {
                    continue;
                }

                $cell = $line[$c] ?? null;
                if ($cell === null || trim((string) $cell) === '') {
                    continue;
                }

                // On transforme la cellule de matrice en "une ligne = une formation utilisateur"
                $rows[] = [
                    'uid' => $uid,
                    'training_prefix' => $prefix,
                    // Par défaut, la date présente dans la cellule est utilisée comme date d'assignation
                    'assigned_date' => $cell,
                ];
            }
        }

        return $rows;
    }

    private function parseExcelDateValue($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value) && (float) $value > 0) {
            try {
                $date = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float) $value);
                return $date ? $date->format('Y-m-d') : null;
            } catch (\Throwable $e) {
                return null;
            }
        }

        $str = trim((string) $value);
        if ($str === '') {
            return null;
        }

        $timestamp = strtotime($str);
        if ($timestamp === false) {
            return null;
        }
        return date('Y-m-d', $timestamp);
    }

    private function parseDurationToMinutes($value): int
    {
        if ($value === null || $value === '') {
            return 0;
        }

        if (is_numeric($value)) {
            $num = (float) $value;
            // Excel stocke souvent les heures en fraction de jour (ex: 0.5 = 12h)
            if ($num > 0 && $num < 1) {
                return (int) round($num * 24 * 60);
            }
            // Sinon, on suppose déjà en minutes
            return (int) round($num);
        }

        $str = trim((string) $value);
        if ($str === '') {
            return 0;
        }

        if (preg_match('/^(\d{1,2}):(\d{2})(?::(\d{2}))?$/', $str, $m)) {
            $h = (int) $m[1];
            $min = (int) $m[2];
            $sec = isset($m[3]) ? (int) $m[3] : 0;
            return (int) round(($h * 60) + $min + ($sec / 60));
        }

        return (int) preg_replace('/\D+/', '', $str);
    }

    private function findOnlineUsersBestSheet($spreadsheet)
    {
        foreach ($spreadsheet->getWorksheetIterator() as $ws) {
            $row = $ws->rangeToArray('A1:H1', null, true, true, true);
            $rowVals = array_values($row[1] ?? []);
            $normalized = array_map(function ($v) {
                return trim(strtolower((string) $v));
            }, $rowVals);

            $hasMatricule = in_array('matricule', $normalized, true) || in_array('uid', $normalized, true);
            $hasPrefixe = in_array('prefixe', $normalized, true) || in_array('préfixe', $normalized, true) || in_array('prefix', $normalized, true);
            if ($hasMatricule && $hasPrefixe) {
                return $ws;
            }
        }

        return $spreadsheet->getSheet($spreadsheet->getFirstSheetIndex());
    }


    public function importHandle($locale, Request $request): RedirectResponse{
        $inserted = 0;
        $failure = 0;
        $updated = 0;
        
        if($request->hasFile('trainings_file')){
            
            $input = $request->input();
            
            $model = [];
            $match = [];

            $duration_metric = (int) ($input['duration_metric'] ?? 1);
            $platform = (int) ($input['platform'] ?? 0);

            foreach($input as $field => $value){
                if(substr($field, -7, 7) === "_exists"){
                    $fieldName = substr($field, 0, -7);
                    $colName = $input[$fieldName] ?? null;
                    if ($colName !== null && trim((string)$colName) !== '') {
                        $model[$fieldName] = strtolower(trim((string)$colName));
                    }
                }
                if(substr($field, 0, 6) === "match_"){
                    $match[substr($field, 6)] = substr($field, 6);
                }
            }

            $data = $this->convertToNamedArray($this->handleFileUpload($request), $model);
            
            [$inserted, $failure, $updated] = $this->handleTrainingsArray($data, $model, $match, $duration_metric, $platform);

            $msg = 'Import completed. '.$inserted.' successfully imported. '.$updated.' successfully updated. '.$failure.' were not imported due to errors.';
            if ($inserted + $updated === 0 && $failure > 0) {
                return redirect()->route('training.import', $locale)
                    ->with('error', $msg . ' ' . (__('app.trainings_import_error_check_columns') ?: 'Vérifiez les en-têtes des colonnes (Nom, Préfixe, Résultat, etc.).'))
                    ->with('success', $msg);
            }
            return redirect()->route('training.import', $locale)->with('success', $msg);
        }

        return redirect()->route('training.import', $locale)->with('success', 'Import completed. No file uploaded or file could not be read.');
    }


    private function handleTrainingsArray(Array $data, Array $model, Array $match, int $duration_metric, int $platform): Array {
        $inserted = 0;
        $failure = 0;
        $updated = 0;

        foreach($data as $d){
            $training_data = [];
            foreach($model as $field => $field_name){
                if (array_key_exists($field, $d)) {
                    $training_data[$field] = trim((string)($d[$field] ?? ''));
                }
            }

            $name_val = trim((string)($training_data['name'] ?? ''));
            if ($name_val === '') {
                $failure++;
                continue;
            }

            $training = null;
            foreach($match as $m){
                $val = isset($d[$m]) ? trim((string)$d[$m]) : '';
                if(null === $training){
                    $training = Training::where('company_id', $this->company->id)
                                        ->where($m, $val);
                } else {
                    $training = $training->where('company_id', $this->company->id)
                                        ->where($m, $val);
                }
            }

            if(null !== $training){
                $training = $training->first();
            }

            $training_exists = (null !== $training);

            try {
                if(!$training_exists){
                    if($this->addTraining($training_data, $duration_metric, $platform)) {
                        $inserted++;
                    } else {
                        $failure++;
                    }
                } else {
                    if($this->updateTraining($training, $training_data, $duration_metric, $platform)) {
                        $updated++;
                    } else {
                        $failure++;
                    }
                }
            } catch (\Throwable $e) {
                $failure++;
                \Log::warning('Training import row failed', ['name' => $name_val, 'error' => $e->getMessage()]);
            }
        }
        return [$inserted, $failure, $updated];
    }


    private function addTraining(array $training_data, int $duration_metric, int $platform): bool {
        // Pour la formation en ligne (platform 1), le résultat est obligatoire
        if ($platform == 1 && empty(trim((string)($training_data['result'] ?? '')))) {
            return false;
        }
        // Pour la formation présentielle (platform 100), résultat et nombre max de participants obligatoires
        if ($platform == 100) {
            $resultVal = trim((string)($training_data['result'] ?? ''));
            if ($resultVal === '') {
                return false;
            }
            $maxAtt = $training_data['max_attendancy'] ?? null;
            if (!isset($training_data['max_attendancy']) || trim((string)$maxAtt) === '') {
                return false;
            }
        }

        $training = new Training();

        $training->is_archived = 0;
        $training->interforce_training_id = 0;
        $training->interforce_procedure_id = 0;
        $training->signer_id = 0;
        // $training->documents = [];
        $training->documents = serialize([]);
        $training->creator_id = Auth::user()->id;

        $training->company_id = Auth::user()->company_id;

        $name = trim((string)($training_data['name'] ?? ''));
        if ($name === '') {
            return false;
        }
        $training->name = $name;
        $training->prefix = trim((string)($training_data['prefix'] ?? ''));

        // Préfixe unique par compagnie (import Excel)
        if ($training->prefix !== '' && $this->trainingPrefixExistsForCompany($training->company_id, $training->prefix, null)) {
            return false;
        }
        $training->setPlatformCategory($platform);

        if ($training->platform_id == 1 && ($training->category_id == 1 || $training->category_id == 2)) {
            // LMS en ligne : toujours théorique OUI, pratique NON (ignorer les colonnes Excel)
            $training->requires_theory = 1;
            $training->requires_practice = 0;
        } else {
            if (array_key_exists('requires_theory', $training_data)) {
                $training->setTheory($training_data['requires_theory']);
            }

            if (array_key_exists('requires_practice', $training_data)) {
                $training->setPractice($training_data['requires_practice']);
            }

            if ($training->requires_theory === null) {
                $training->setTheory(1);
            }
            if ($training->requires_practice === null) {
                $training->setPractice(0);
            }
        }

        $training->details = trim(str_replace(array("\n","\r"), '', $training_data['details'] ?? ''));

        if(array_key_exists('needs_exam_th', $training_data)){
            $training->setTheoryExam($training_data['needs_exam_th']);
        } else {
            $training->needs_exam_th = 0;
        }

        if(array_key_exists('needs_exam_pr', $training_data)){
            $training->setPracticeExam($training_data['needs_exam_pr']);
        } else {
            $training->needs_exam_pr = 0;
        }

        if(array_key_exists('result', $training_data)){
            $training->setResult($training_data['result']);
        } else {
            $training->setResult(1);
        }

        if(array_key_exists('duration_th', $training_data)){
            $training->setTheoryDuration($training_data['duration_th'], $duration_metric);
        }

        if(array_key_exists('duration_pr', $training_data)){
            $training->setPracticeDuration($training_data['duration_pr'], $duration_metric);
        }

        if(array_key_exists('task_video_restrict_fstforward', $training_data)){
            $training->setRestrictFF($training_data['task_video_restrict_fstforward']);
        } else {
            $training->task_video_restrict_fstforward = 0;
        }

        if(array_key_exists('randomize', $training_data)){
            $training->setRandomize($training_data['randomize']);
        } else {
            $training->randomize = 0;
        }

        if(array_key_exists('disable', $training_data)){
            $training->setDisable($training_data['disable']);
        } else {
            $training->disable = 0;
        }

        if(array_key_exists('self_assign', $training_data)){
            $training->setSelfAssign($training_data['self_assign']);
        }

        if(array_key_exists('contractor_assign', $training_data)){
            $training->setContractorAssign($training_data['contractor_assign']);
        } else {
            $training->contractor_assign = 0;
        }

        if(array_key_exists('is_immutable', $training_data)){
            $training->is_immutable = intval($training_data['is_immutable']);
        }

        if(array_key_exists('form_id', $training_data)){
            $training->setForm($training_data['form_id']);
        }

        if(array_key_exists('survey_id', $training_data)){
            $training->setSurvey($training_data['survey_id']);
        }

        if(array_key_exists('cost', $training_data)){
            $training->cost = floatval($training_data['cost']);
        }

        if(array_key_exists('max_attendancy', $training_data)){
            $training->max_attendancy = $training_data['max_attendancy'];
        }

        if(array_key_exists('refresh', $training_data)){
            $training->refresh = $training_data['refresh'];
        }

        if(array_key_exists('threshold', $training_data)){
            $training->threshold = intval($training_data['threshold']);
        } else {
            $training->threshold = 80;
        }

        if(array_key_exists('department_id', $training_data)){
            $training->setField(Department::class, 'department_id', $training_data['department_id']);
        } else {
            $training->department_id = 0;
        }

        if(array_key_exists('section_id', $training_data)){
            $training->section_id = $training_data['section_id'] !== '' ? (int) $training_data['section_id'] : null;
        }

        if(array_key_exists('work_id', $training_data)){
            $training->work_id = $training_data['work_id'] !== '' ? (int) $training_data['work_id'] : null;
        }

        if(array_key_exists('subdepartment_id', $training_data)){
            $training->setField(Subdepartment::class, 'subdepartment_id', $training_data['subdepartment_id']);
        }

        if(array_key_exists('location_id', $training_data)){
            $training->setField(Location::class, 'location_id', $training_data['location_id']);
        }

        if(array_key_exists('equipement_id', $training_data)){
            $training->setField(Equipement::class, 'equipement_id', $training_data['equipement_id']);
        }


        if(array_key_exists('training_level_id', $training_data)){
            $training->setField(TrainingLevel::class, 'training_level_id', $training_data['training_level_id']);
        }

        if (array_key_exists('signer_id', $training_data)) {
            $training->signer_id = $this->resolveSignerId($training->company_id, trim((string)($training_data['signer_id'] ?? '')));
        }

        if(!$training->save()) return false;

        return true;
    }

    /**
     * Résout un signataire et retourne l'id à enregistrer dans training.signer_id.
     * training.signer_id doit toujours être l'id du TrainingSigner (table training_signers), pas le user_id.
     * Cherche par ID numérique, par nom dans training_signers, ou par "Prénom Nom" dans users puis firstOrCreate TrainingSigner.
     */
    private function resolveSignerId(int $company_id, string $value): int {
        if ($value === '') {
            return 0;
        }
        if (is_numeric($value)) {
            $s = TrainingSigner::where(['company_id' => $company_id, 'id' => (int) $value])->first();
            return $s ? (int) $s->id : 0;
        }
        $v = trim(preg_replace('/\s+/', ' ', $value));

        $signer = TrainingSigner::where('company_id', $company_id)
            ->where(function ($q) use ($v) {
                $q->where('name', $v)
                    ->orWhereRaw('LOWER(TRIM(name)) = ?', [strtolower($v)]);
            })
            ->first();
        if ($signer) {
            return (int) $signer->id;
        }

        $user = User::where('company_id', $company_id)
            ->where(function ($q) use ($v) {
                $q->whereRaw('LOWER(CONCAT(TRIM(fname), \' \', TRIM(lname))) = ?', [strtolower($v)])
                    ->orWhereRaw('LOWER(TRIM(name)) = ?', [strtolower($v)]);
            })
            ->first();
        if ($user) {
            $fullName = trim(preg_replace('/\s+/', ' ', $user->fname . ' ' . $user->lname));
            $signer = TrainingSigner::firstOrCreate(
                ['company_id' => $company_id, 'user_id' => $user->id],
                ['name' => $fullName]
            );
            return (int) $signer->id;
        }

        return 0;
    }

    private function updateTraining(Training $training, array $training_data, int $duration_metric, int $platform): bool {
        // Pour la formation en ligne (platform 1), le résultat est obligatoire
        if ($platform == 1 && empty(trim((string)($training_data['result'] ?? '')))) {
            return false;
        }
        // Pour la formation présentielle (platform 100), résultat et nombre max de participants obligatoires
        if ($platform == 100) {
            $resultVal = trim((string)($training_data['result'] ?? ''));
            if ($resultVal === '') {
                return false;
            }
            $maxAtt = $training_data['max_attendancy'] ?? null;
            if (!isset($training_data['max_attendancy']) || trim((string)$maxAtt) === '') {
                return false;
            }
        }

        $name = trim((string)($training_data['name'] ?? ''));
        if ($name === '') {
            return false;
        }
        $training->name = $name;
        $training->prefix = trim((string)($training_data['prefix'] ?? ''));

        // Préfixe unique par compagnie (import Excel) - exclure la formation courante
        if ($training->prefix !== '' && $this->trainingPrefixExistsForCompany((int) $training->company_id, $training->prefix, (int) $training->id)) {
            return false;
        }

        if ($platform == 1) {
            $training->requires_theory = 1;
            $training->requires_practice = 0;
        }

        $training->details = trim(str_replace(array("\n","\r"), '', $training_data['details'] ?? ''));

        if(array_key_exists('needs_exam_th', $training_data)){
            $training->setTheoryExam($training_data['needs_exam_th']);
        } else {
            $training->needs_exam_th = 0;
        }

        if(array_key_exists('needs_exam_pr', $training_data)){
            $training->setPracticeExam($training_data['needs_exam_pr']);
        } else {
            $training->needs_exam_pr = 0;
        }

        if(array_key_exists('result', $training_data)){
            $training->setResult($training_data['result']);
        } else {
            $training->setResult(1);
        }

        if(array_key_exists('duration_th', $training_data)){
            $training->setTheoryDuration($training_data['duration_th'], $duration_metric);
        }

        if(array_key_exists('duration_pr', $training_data)){
            $training->setPracticeDuration($training_data['duration_pr'], $duration_metric);
        }

        if(array_key_exists('task_video_restrict_fstforward', $training_data)){
            $training->setRestrictFF($training_data['task_video_restrict_fstforward']);
        } else {
            $training->task_video_restrict_fstforward = 0;
        }

        if(array_key_exists('randomize', $training_data)){
            $training->setRandomize($training_data['randomize']);
        } else {
            $training->randomize = 0;
        }

        if(array_key_exists('disable', $training_data)){
            $training->setDisable($training_data['disable']);
        } else {
            $training->disable = 0;
        }

        if(array_key_exists('self_assign', $training_data)){
            $training->setSelfAssign($training_data['self_assign']);
        }

        if(array_key_exists('contractor_assign', $training_data)){
            $training->setContractorAssign($training_data['contractor_assign']);
        } else {
            $training->contractor_assign = 0;
        }

        if(array_key_exists('is_immutable', $training_data)){
            $training->is_immutable = intval($training_data['is_immutable']);
        }

        if(array_key_exists('form_id', $training_data)){
            $training->setForm($training_data['form_id']);
        }

        if(array_key_exists('survey_id', $training_data)){
            $training->setSurvey($training_data['survey_id']);
        }

        if(array_key_exists('following_training_id', $training_data)){
            $training->setFollowingTraining($training_data['following_training_id']);
        }

        if(array_key_exists('cost', $training_data)){
            $training->cost = floatval($training_data['cost']);
        }

        if(array_key_exists('max_attendancy', $training_data)){
            $training->max_attendancy = $training_data['max_attendancy'];
        }

        if(array_key_exists('refresh', $training_data)){
            $training->refresh = $training_data['refresh'];
        }

        if(array_key_exists('threshold', $training_data)){
            $training->threshold = intval($training_data['threshold']);
        }

        if(array_key_exists('department_id', $training_data)){
            $training->setField(Department::class, 'department_id', $training_data['department_id']);
        } else {
            $training->department_id = 0;
        }

        if(array_key_exists('section_id', $training_data)){
            $training->section_id = $training_data['section_id'] !== '' ? (int) $training_data['section_id'] : null;
        }

        if(array_key_exists('work_id', $training_data)){
            $training->work_id = $training_data['work_id'] !== '' ? (int) $training_data['work_id'] : null;
        }

        if(array_key_exists('subdepartment_id', $training_data)){
            $training->setField(Subdepartment::class, 'subdepartment_id', $training_data['subdepartment_id']);
        }

        if(array_key_exists('location_id', $training_data)){
            $training->setField(Location::class, 'location_id', $training_data['location_id']);
        }

        if(array_key_exists('equipement_id', $training_data)){
            $training->setField(Equipement::class, 'equipement_id', $training_data['equipement_id']);
        }

        if(array_key_exists('training_level_id', $training_data)){
            $training->setField(TrainingLevel::class, 'training_level_id', $training_data['training_level_id']);
        }

        if (array_key_exists('signer_id', $training_data)) {
            $training->signer_id = $this->resolveSignerId($training->company_id, trim((string)($training_data['signer_id'] ?? '')));
        }

        if(!$training->save()) return false;

        // Mettre à jour tous les modules associés à ce training si is_immutable a changé
        if(array_key_exists('is_immutable', $training_data)){
            $modules = Module::whereIn('id', function($query) use ($training) {
                $query->select('module_id')
                      ->from('training_modules')
                      ->where('training_id', $training->id);
            })->get();
            
            foreach($modules as $module) {
                $module->is_immutable = $training->is_immutable;
                $module->save();
            }
        }
        
        return true;
    }

    /**
     * Vérifie si un préfixe est déjà utilisé par une autre formation de la même compagnie.
     * Comparaison insensible à la casse et au trim, pour éviter les doublons "ABC" vs " abc ".
     */
    private function trainingPrefixExistsForCompany(int $companyId, string $prefix, ?int $excludeTrainingId = null): bool
    {
        $p = trim($prefix);
        if ($p === '') {
            return false;
        }

        $q = Training::where('company_id', $companyId)
            ->whereRaw('LOWER(TRIM(prefix)) = ?', [strtolower($p)]);

        if ($excludeTrainingId) {
            $q->where('id', '!=', $excludeTrainingId);
        }

        return $q->exists();
    }

    /**
     * Vérifie si un nom de formation est déjà utilisé par une autre formation de la même compagnie.
     * Comparaison insensible à la casse et au trim, pour éviter les doublons "Formation A" vs " formation a ".
     */
    private function trainingNameExistsForCompany(int $companyId, string $name, ?int $excludeTrainingId = null): bool
    {
        $n = trim($name);
        if ($n === '') {
            return false;
        }

        $q = Training::where('company_id', $companyId)
            ->whereRaw('LOWER(TRIM(name)) = ?', [strtolower($n)]);

        if ($excludeTrainingId) {
            $q->where('id', '!=', $excludeTrainingId);
        }

        return $q->exists();
    }



    private function handleFileUpload(Request $request) : Array{
        $sheet_name = $request->input('worksheet');
        $extension =  $request->file('trainings_file')->clientExtension();
        $path = $request->file('trainings_file')->store('documents', 'public');
        $filePath = Storage::path("public/" . $path);

        if ($extension === 'xlsx') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        } elseif ($extension === 'xls') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } else {
            Storage::delete("public/" . $path);
            return [];
        }

        $reader->setReadDataOnly(true);

        // Charger le fichier puis choisir la bonne feuille de manière sûre
        $datasheet = $reader->load($filePath);

        if ($sheet_name) {
            $sheet = $datasheet->getSheetByName($sheet_name);
            if ($sheet === null) {
                // Si la feuille demandée n'existe pas, on prend la première
                $sheet = $datasheet->getSheet($datasheet->getFirstSheetIndex());
            }
        } else {
            // Aucun nom de feuille fourni : on prend simplement la première
            $sheet = $datasheet->getSheet($datasheet->getFirstSheetIndex());
        }

        $data = $sheet ? $sheet->toArray() : [];

        Storage::delete("public/" . $path);

        return $data;
    }


    /** Colonnes Excel (EN/FR) mappées vers le champ du modèle si pas trouvé dans le formulaire */
    private const IMPORT_COLUMN_ALIASES = [
        'name' => 'name', 'nom' => 'name',
        'prefix' => 'prefix', 'préfixe' => 'prefix', 'prefixe' => 'prefix',
        'result' => 'result', 'résultat' => 'result', 'resultat' => 'result',
        'signer_id' => 'signer_id', 'signataire' => 'signer_id', 'signer' => 'signer_id',
    ];

    private function convertToNamedArray(Array $data, $model): Array {
        $index = null;
        $keys = array_shift($data);
        $keys = array_map(function($k) {
            return trim(strtolower((string)$k));
        }, $keys);

        $model_trimmed = array_map(function($v) {
            return trim((string)$v);
        }, $model);

        $new_keys = [];
        foreach($keys as $k){
            $found = array_search($k, $model_trimmed);
            if ($found !== false) {
                $new_keys[] = $found;
            } else {
                $new_keys[] = (self::IMPORT_COLUMN_ALIASES[$k] ?? $k);
            }
        }

        $named = [];
        foreach($data as $ln => $vals) {
            $vals = array_map('trim', array_map('strval', $vals));
            $key = !is_null($index) ? ($vals[$index] ?? $ln) : $ln;
            $combined = @array_combine($new_keys, $vals);
            if ($combined === false) {
                $combined = [];
                for ($i = 0; $i < min(count($new_keys), count($vals)); $i++) {
                    $combined[$new_keys[$i]] = $vals[$i] ?? '';
                }
            }
            $named[is_string($key) ? strtolower($key) : $ln] = $combined;
        }

        return $named;
    }


    public function copy():View {
        $companies = Company::all()->sortBy("name");

        return view('training.copy', compact('companies'));
    }


    public function getTrainings(Request $request): Collection{
        $company_id = intval($request->query('company_id'));
        
        $trainings = [];
        
        $trainings = Training::where(['company_id' => $company_id])
                     ->orderBy('category_id')->orderBy('name')
                     ->get(['id', 'name', 'category_id', 'prefix']);

        return $trainings;
    }


    public function copyHandle(Request $request, $locale) : RedirectResponse {
        $src_company = intval($request->post('source'));
        $dst_company = intval($request->post('destination'));
        $trainings = $request->post('training_id');

        DB::beginTransaction();
        $training_ids = $this->createTrainingRecords($trainings, $src_company, $dst_company);
        
        $module_ids = $this->createModuleRecords($training_ids, $src_company, $dst_company);
        
        $task_ids = $this->createTaskRecords($module_ids, $src_company, $dst_company);
        
        // DB::rollback();
        DB::commit();
        return redirect()->route('training.copy', [$locale])->with('success', __('message.successfully_registered'));
    }


private function createTrainingRecords(array $trainings, $src_company, $dst_company) : array {
    $src_company_path = md5("PAELO*" . $src_company . "-Company/2024");
    $dst_company_path = md5("PAELO*" . $dst_company . "-Company/2024");
    $training_ids = [];

    foreach($trainings as $training_id){
        $src_training = Training::where(['id' => $training_id])->first();
        $dst_training = new Training();

        foreach($src_training->getAttributes() as $key => $value){
            switch ($key) {
                case 'id':
                    continue 2; // <-- continue la boucle foreach externe
                case 'company_id':
                    $dst_training->company_id = $dst_company;
                    continue 2;
                
                case 'image':
                    if($src_training->image != NULL){
                        $array = unserialize($src_training->image);
                        if(!empty($array)){
                            $name = array_key_first($array);
                            $path = $array[$name];
                            $new_path = str_replace($src_company_path, $dst_company_path, $path);
                            if(is_file(storage_path() . "/app/" . $path) && !is_file(storage_path() . "/app/" . $new_path)){
                                File::copy(storage_path() . "/app/" . $path, storage_path() . "/app/" . $new_path);
                            }
                            // dd([
                            //     storage_path(), 
                            //     storage_path() . "/app/" . $path,
                            //     is_file(storage_path() . "/app/" . $path), 
                            //     storage_path() . "/app/" . $new_path, 
                            //     is_file(storage_path() . "/app/" . $new_path)
                            //     ]);
                            $image[$name] = $new_path;
                            $dst_training->image = serialize($image);
                        } else {
                            $dst_training->{$key} = $src_training->{$key};    
                        }
                    } else {
                        $dst_training->{$key} = $src_training->{$key};    
                    }
                    continue 2;
                case 'documents':
                    if($src_training->documents != NULL){
                        $array = unserialize($src_training->documents);
                        if(!empty($array)){
                            $documents = [];
                            foreach($array as $name => $path){
                                $new_path = str_replace($src_company_path, $dst_company_path, $path);
                                if(is_file(storage_path() . "/app/" . $path) && !is_file(storage_path() . "/app/" . $new_path)){
                                    File::copy(storage_path() . "/app/" . $path, storage_path() . "/app/" . $new_path);
                                }
                                $documents[$name] = $new_path;
                            }
                            $dst_training->documents = serialize($documents);
                        } else {
                            $dst_training->{$key} = $src_training->{$key};    
                        }
                    } else {
                        $dst_training->{$key} = $src_training->{$key};    
                    }
                    continue 2;
                default:
                    $dst_training->{$key} = $src_training->{$key};
                    break;
            }
        }

        $dst_training->save();
        $training_ids[$training_id] = $dst_training->id;
    }

    return $training_ids;
}


    private function createModuleRecords(array $training_ids, $src_company, $dst_company) : array {
        $module_ids = [];

        foreach($training_ids as $src_training_id => $dst_training_id){
            
            $training_modules = TrainingModule::where(['training_id' => $src_training_id])->get();
            foreach($training_modules as $src_training_module) {
                $src_module = Module::where(['id' => $src_training_module->module_id])->first();
                $dst_module = new Module();
                foreach($src_module->getAttributes() as $key => $value){
                    if($key == 'id') continue;
                    if($key == 'company_id'){
                        $dst_module->company_id = $dst_company;
                        continue;
                    }
                    $dst_module->{$key} = $src_module->{$key};
                }
                $dst_module->save();
                $module_ids[$src_module->id] = $dst_module->id;
                $dst_training_module = new TrainingModule();
                $dst_training_module->training_id = $dst_training_id;
                $dst_training_module->module_id = $dst_module->id;
                $dst_training_module->order = $src_training_module->order;
                $dst_training_module->save();
            }
        }
        return $module_ids;
    }


private function createTaskRecords(array $module_ids, $src_company, $dst_company) : array {
    $src_company_path = md5("PAELO*" . $src_company . "-Company/2024");
    $dst_company_path = md5("PAELO*" . $dst_company . "-Company/2024");

    $task_ids = [];

    foreach($module_ids as $src_module_id => $dst_module_id){
        $src_tasks = Task::where(['module_id' => $src_module_id])->get();
        foreach ($src_tasks as $src_task){
            
            $dst_task = new Task();
            $image = [];
            $data_path = [];
            $documents = [];
            foreach($src_task->getAttributes() as $key => $value){
                switch ($key) {
                    case 'id':
                        continue 2; // continue la boucle foreach externe

                    case 'company_id':
                        $dst_task->company_id = $dst_company;
                        continue 2;

                    case 'data_path':
                        if($src_task->data_path != NULL){
                            if($src_task->data_type == "url"){
                                $dst_task->data_path = $src_task->data_path;
                                continue 2;
                            } else if($src_task->data_type == "scorm"){
                                $array = unserialize($src_task->data_path);
                                if(!empty($array)){
                                    $name = array_key_first($array);
                                    $path = $array[$name];
                                    $new_path = str_replace($src_company_path, $dst_company_path, $path);
                                    if(is_file(storage_path() . "/app/" . $path) && !is_file(storage_path() . "/app/" . $new_path)){
                                        try{
                                            File::copy(storage_path() . "/app/" . $path, storage_path() . "/app/" . $new_path);
                                        } catch (Exception $e){
                                            dd($e);
                                        }
                                    }

                                    $data = $array[0];
                                    $new_data = str_replace($src_company_path, $dst_company_path, $data);
                                    if(is_dir(storage_path() . "/app/" . $data) && !is_dir(storage_path() . "/app/" . $new_data)){
                                        try{
                                            File::copyDirectory(storage_path() . "/app/" . $data, storage_path() . "/app/" . $new_data);
                                        } catch (Exception $e){
                                            dd($e);
                                        }
                                    }
                                    $data_path[$name] = $new_path;
                                    $data_path[] = $new_data;
                                    $dst_task->data_path = serialize($data_path);
                                }
                            } else {
                                $array = unserialize($src_task->data_path);
                                if(!empty($array)){
                                    $name = array_key_first($array);
                                    $path = $array[$name];
                                    $new_path = str_replace($src_company_path, $dst_company_path, $path);
                                    if(is_file(storage_path() . "/app/" . $path) && !is_file(storage_path() . "/app/" . $new_path)){
                                        try{
                                            File::copy(storage_path() . "/app/" . $path, storage_path() . "/app/" . $new_path);
                                        } catch (Exception $e){
                                            dd($e);
                                        }
                                    }
                                    // dd([
                                    //     storage_path(), 
                                    //     storage_path() . "/app/" . $path,
                                    //     is_file(storage_path() . "/app/" . $path), 
                                    //     storage_path() . "/app/" . $new_path, 
                                    //     is_file(storage_path() . "/app/" . $new_path)
                                    //     ]);
                                    $data_path[$name] = $new_path;
                                    $dst_task->data_path = serialize($data_path);
                                } else {
                                    $dst_task->{$key} = $src_task->{$key};    
                                }
                            }
                        } else {
                            $dst_task->{$key} = $src_task->{$key};    
                        }
                        continue 2;

                    case 'documents':
                        if($src_task->documents != NULL){
                            $array = unserialize($src_task->documents);
                            if(!empty($array)){
                                foreach($array as $name => $file){
                                    $new_file = str_replace($src_company_path, $dst_company_path, $file);
                                    if(is_file(storage_path() . "/app/" . $file) && !is_file(storage_path() . "/app/" . $new_file)){
                                        File::copy(storage_path() . "/app/" . $file, storage_path() . "/app/" . $new_file);
                                    }
                                    $documents[$name] = $new_file;
                                }
                                $dst_task->documents = serialize($documents);
                            } else {
                                $dst_task->{$key} = $src_task->{$key};    
                            }
                        } else {
                            $dst_task->{$key} = $src_task->{$key};    
                        }
                        continue 2;

                    
                    case 'module_id':
                        $dst_task->{$key} = $dst_module_id;
                        break;
                        
                    default:
                        $dst_task->{$key} = $src_task->{$key};
                        break;
                }
            }

            $dst_task->save();
            // dd(["SRC" => $src_task, "DST" => $dst_task]);
            $task_ids[$src_task->id] = $src_task->id;
            $this->createAnswerRecords($src_task->id, $dst_task->id, $src_company, $dst_company);
        }
    }

    return $task_ids;
}


    private function createAnswerRecords($src_task_id, $dst_task_id, $src_company, $dst_company){
        $src_company_path = md5("PAELO*" . $src_company . "-Company/2024");
        $dst_company_path = md5("PAELO*" . $dst_company . "-Company/2024");

        $src_answers = Answer::where(['task_id' => $src_task_id])->get();

        foreach ($src_answers as $answer) {
            $dst_answer = new Answer([
                'task_id' => $dst_task_id,
                'answer' => $answer->answer,
                'correct' => $answer->correct,
                'feedback' => $answer->feedback,
                'filename' => $answer->filename,
            ]);
            if($answer->filepath != NULL && is_file($answer->filepath)){
                $new_path = str_replace($src_company_path, $dst_company_path, $answer->filepath);
                if(is_file($answer->filepath) && !is_file($new_path)){
                    Storage::copy($answer->filepath, $new_path);
                }               
            }
            $dst_answer->save();
        }

    }

    /**
     * reassign
     */
    public function reassign($training, $notification)
    {
        $category_id = $training->category_id;
        $platform_id = $training->platform_id;
        
        if ($category_id == 1 && in_array($platform_id, [2, 3, 4, 5]))
        {
            return false;
        }

        $success_count = 0;
        $users = [];
        $trainings = [];

        $user_trainings = UserTraining::where('training_id', $training->id)->get();
        foreach ($user_trainings as $user_training)
        {
            $user = $user_training->user;
            $training = $user_training->training;
            $refresh = $training->refresh;

            $existing_assignment = UserTrainingQueue::where('user_id', $user->id)
                ->where('training_id', $training->id)
                ->where('priority', 2)
                ->where('completed', 0)
                ->first();

            if ($existing_assignment) 
            {
                continue;
            }
            
            $exist_user_trainings = UserTraining::where('user_id', $user_training->user_id)
                    ->where('training_id', $user_training->training_id)
                    ->where('attestation', 0)
                    ->where('certification', 0)
                    ->exists();
            if ($exist_user_trainings)
            {
                continue;
            }

            $start_date = date('Y-m-d');

            $queue = new UserTrainingQueue();
            $queue->user_id = $user->id;
            $queue->category_id = $training->category_id;
            $queue->training_id = $training->id;
            $queue->date_start = $start_date;
            $queue->date_due = null;
            $queue->training_group_id = 0;
            $queue->job_training_group_id = 0;
            $queue->company_id = $this->company->id;
            $queue->priority = 2;
            $queue->completed = 0;
            $queue->reassign = 1;
            $queue->training_update = 1 + $notification;
            $queue->source = $user_training->id;
            $queue = $queue->save();
            if ($queue)
            {
                $success_count++;
                $users[$user->id] = $user;
                $trainings[$training->id] = $training;
            }
        }

        if ($success_count > 0) 
        {
            $users = collect($users);
            $trainings = collect($trainings);
            LogService::logTrainingAssignmentGroup($users, $trainings, Auth::user());
            return ['success', __('app.trainings_queued_message_info')];
        }
        else 
        {
            return ['warning', __('app.nothing_reassigned')];
        }
    }
}