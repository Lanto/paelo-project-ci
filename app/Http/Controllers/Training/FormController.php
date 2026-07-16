<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Form;
use App\Models\FormField;
use App\Models\FormFieldTypes;
use App\Models\Training;
use App\Models\User;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FormController extends Controller
{
    protected $data;

    /**
     * contruct
     */
    public function __construct(Request $request)
    {
        parent::__construct($request);

        $data = array();
        
        $data['category'] = Category::find($request->category_id);
        $data['trainings'] = Training::select('id', 'name', 'prefix')
                                ->where('company_id', $this->company->id)
                                ->where('active', 1)
                                // ->where('disable', 0)
                                ->where('platform_id', 2)
                                ->get();

        $this->data = $data;
    }

    /**
     * create
     */
    public function create(Request $request)
    {
        $data = $this->data;

        $data['has_assign_to_user'] = false;
        $data['form_fields'] = [];

        return view('training.form-edit', $data);
    }

    /**
     * edit
     */
    public function edit(Request $request)
    {
        $data = $this->data;

        $form = Form::with(['images' => function ($query) {
            $query->orderBy('order');
        }])->find($request->id);
        $data['form'] = $form;
        if ($form) 
        {
            $this->check_company($form);
            
            $has_assign_to_user = false;
            foreach ($form->form_fields as $form_field)
            {
                if ($form_field->type == 19)
                {
                    $has_assign_to_user = true;
                }
            }
            $data['has_assign_to_user'] = $has_assign_to_user;

            $form_field_types = FormFieldTypes::orderBy('id', 'ASC')->get();
            $data['form_field_types'] = [];
            foreach ($form_field_types as $form_field_type)
            {
                $data['form_field_types'][$form_field_type->id] = $form_field_type->name;
            }

            $data['category'] = $form->category;
            $data['training'] = $form->training;
            $data['form_fields'] = $form->form_fields;
            $data['form_images'] = $form->images;
        }
        else
        {
            $this->not_found();
        }

        return view('training.form-edit', $data);
    }

    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        $id = $request->input('id');
        $form = Form::find($id);

        $validation = [
            'name' => 'required'
        ];

        $validated = $request->validate($validation);

        $data = $request->all();
        unset($data['_token']);
        unset($data['id']);

        if (!$form)
        {
            $data['company_id'] = $this->company->id;
        }
        
        $data = $this->get_not_null($data);

        $data['presentiel'] = $data['presentiel'] ?? 0;
        $data['contractor_assign'] = $data['contractor_assign'] ?? 0;
        $data['is_supervisor'] = $data['is_supervisor'] ?? 0;
        $data['is_meeting'] = $data['is_meeting'] ?? 0;
        if (!$data['presentiel'])
        {
            $data['training_id'] = 0;
        }

        if ($form) 
        {
            $this->check_company($form);

            $form->update($data);
        }
        else
        {
            $form = Form::create($data);

            LogService::logFormCreation($form, Auth::id());
        }
        
        if ($data['is_supervisor'])
        {
            $form_field = FormField::where('form_id', $form->id)->where('type', 19)->first();
            if (!$form_field)
            {
                $form_field = new FormField();
                $form_field->form_id = $form->id;
                $form_field->field = "Assign to User";
                $form_field->type = 19;
                $form_field->order = 1;
                $form_field->required = 1;
                $form_field->save();
            }
        }

        return redirect(route('training.index', [$locale]) . '#form')->with('success', __('message.successfully_registered'));
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale)
    {
        $id = $request->id;
        $form = Form::find($id);

        if ($form) 
        {
            $this->check_company($form);

            $form->delete();

            LogService::logFormDeletion($form, Auth::id());

            return redirect()->route('training.index', $locale)->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            return redirect()->route('training.index', $locale)->with('error', __('message.error_deleting'));
        }
    }

    /**
     * view
     */
    public function view(Request $request)
    {
        $data = $this->data;

        $data['is_view'] = false;

        $form = Form::with(['images' => function ($query) {
            $query->orderBy('order');
        }, 'form_fields' => function ($query) {
            $query->orderBy('order');
        }])->find($request->id);
        $data['form'] = $form;
        if ($form) 
        {
            $this->check_company($form);
            
            $data['category'] = $form->category;
            $data['form_fields'] = [];
            // Utiliser un tableau pour éviter les doublons basés sur l'ID
            $seen_ids = [];
            foreach ($form->form_fields as $form_field)
            {
                // Éviter les doublons en vérifiant l'ID
                if (in_array($form_field->id, $seen_ids)) {
                    continue;
                }
                $seen_ids[] = $form_field->id;
                
                if ($form_field->type == 5)
                {
                    $content = explode("|", $form_field->content);
                    $form_field->content = $content[0];
                    unset($content[0]);
                    $form_field->list = $content;
                }
                $data['form_fields'][] = $form_field;
            }
            // Réindexer le tableau pour éviter les problèmes d'indexation
            $data['form_fields'] = array_values($data['form_fields']);

            $assign_users = User::where("company_id", $this->company->id)->get();
            $data['assign_users'] = $assign_users;
            $data['form_images'] = $form->images;
        }
        else
        {
            $this->not_found();
        }

        return view('training.form-view', $data);
    }

    /**
     * archive
     */
    public function archive(Request $request, $locale)
    {
        $form_id = $request->input('training_id') ?? $request->training_id;
        $form = Form::find($form_id);
        
        if ($form)
        {
            $form->is_archived = 1;
            $form->save();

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
        $form_id = $request->input('training_id') ?? $request->training_id;
        $form = Form::find($form_id);
        
        if ($form)
        {
            $form->is_archived = 0;
            $form->save();

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }
}
