<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\AssignedTraining;
use App\Models\Category;
use App\Models\Form;
use App\Models\Presentiel;
use App\Models\User;
use App\Models\UserForm;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class UserFormController extends Controller
{
    /**
     * create_presentiel
     */
    public function create_presentiel(Request $request)
    {
        $is_view = 'create';

        $data = $this->data($request, $is_view);
        
        return view('training.user-form', $data);
    }

    /**
     * create
     */
    public function create(Request $request)
    {
        $data = [];

        $user_id = $request->user_id ?? false;
        $category_id = $request->category_id ?? false;

        $user = User::find($user_id);
        $category = Category::find($category_id);
        if ($user && $category)
        {
            $contractor_assign = [0, 1];
            if ($this->user->role_user->role->id == 6)
            {
                $contractor_assign = [1];
            }
            $this->check_company($user);
            $data["user"] = $user;
            $data["category"] = $category;
            $forms = Form::select('forms.*')
                            ->leftJoin('user_forms', function ($join) use ($user_id) {
                                $join->on('user_forms.form_id', '=', 'forms.id')
                                     ->where('user_forms.user_id', '=', $user_id);
                            })
                            ->whereNull('user_forms.id')
                            ->where('forms.category_id', $category->id)
                            ->where('forms.company_id', $this->company->id)
                            ->where('forms.presentiel', 0)
                            ->whereIn('forms.contractor_assign', $contractor_assign)
                            ->orderBy('forms.name', 'ASC')
                            ->get();
            $data["forms"] = $forms;
        }
        else
        {
            $this->not_found();
        }

        return view('training.user-form.create', $data);
    }

    /**
     * view
     */
    public function view(Request $request)
    {
        $is_view = true;
        
        $data = $this->data($request, $is_view);
        
        return view('training.user-form', $data);
    }

    /**
     * edit
     */
    public function edit(Request $request)
    {
        $is_view = false;

        $data = $this->data($request, $is_view);
        
        return view('training.user-form', $data);
    }

    /**
     * fill
     */
    public function fill(Request $request)
    {
        $is_view = "fill";

        $data = $this->data($request, $is_view);
        $data['fill'] = true;
        
        return view('training.user-form', $data);
    }

    /**
     * data
     */
    public function data(Request $request, $is_view)
    {
        $data = [];

        $is_create = false;
        if ($is_view === "create" || $is_view === "fill")
        {
            $is_view = false;
            $is_create = true;
        }
        
        $data['is_view'] = $is_view;
        $assigned_training_id = $request->assigned_training_id ?? false;
        if ($assigned_training_id)
        {
            $assigned_training = AssignedTraining::find($assigned_training_id);
            if (!$assigned_training)
            {
                $this->not_found();
            }
            $presentiel = $assigned_training->presentiel;
        }
        else
        {
            $presentiel_id = $request->presentiel_id ?? false;
            if ($presentiel_id)
            {
                $presentiel = Presentiel::find($presentiel_id);
                if (!$presentiel)
                {
                    $this->not_found();
                }
            }
            else
            {
                $user_form_id = $request->user_form_id ?? false;
                if ($user_form_id)
                {
                    $user_form = UserForm::find($user_form_id);
                    if (!$user_form)
                    {
                        $this->not_found();
                    }
                }
                else
                {
                    $user_form = false;
                }
            }
        }

        $data['trainees'] = [];
        if (isset($presentiel) && $presentiel)
        {
            foreach ($presentiel->activities_presentiel as $i => $activity_presentiel)
            {
                foreach ($activity_presentiel->activities as $activity)
                {
                    if ($activity->assigned_training)
                    {
                        $data['trainees'][$activity->assigned_training->user->id] = $activity->assigned_training->user;
                    }
                }
            }
            foreach ($presentiel->assigned_training as $assign_training)
            {
                $data['trainees'][$assign_training->user->id] = $assign_training->user;
            }
        }

        if ($is_create)
        {
            $form_id = $request->form_id ?? false;
            if ($form_id)
            {
                $form = Form::find($form_id);
            }
            else
            {
                $user_form = new UserForm();
                $form = $assign_training->training->form;
                if (!$form || ($form && !$form->id))
                {
                    $form = Form::where('training_id', $presentiel->training_id)->where('presentiel', 1)->first();
                }
            }
        }
        else 
        {
            if (isset($assigned_training))
            {
                $user_form = $assigned_training->user_form;
            }
            else if (isset($presentiel))
            {
                $user_id = $request->user_id ?? false;
                foreach ($presentiel->assigned_training as $assign_training)
                {
                    if ($assign_training->user->id == $user_id)
                    {
                        $user_form = $assign_training->user_form;
                        $assigned_training = $assign_training;
                        break;
                    }
                }
            }
            else
            {
                $assigned_training = false;
            }
            $form = $user_form->form;
        }
        if ($form) 
        {   
            $this->check_company($form);
            $form->load(['images' => function ($query) {
                $query->orderBy('order');
            }]);

            if ($user_form)
            {
                $unserialized_answers = $this->unserialize($user_form->answers);
                $user_form->answers = is_array($unserialized_answers) ? $unserialized_answers : [];
                $data['user_form'] = $user_form;
            }
            $data['assigned_training'] = isset($assigned_training) ? $assigned_training : false;
            $data['presentiel'] = isset($presentiel) ? $presentiel : false;
            $data['form'] = $form;
            $data['category'] = $form->category;
            $data['form_fields'] = [];
            foreach ($form->form_fields as $i => $form_field)
            {
                if ($form_field->type == 5)
                {
                    $content = explode("|", $form_field->content);
                    $form_field->content = $content[0];
                    unset($content[0]);
                    $form_field->list = $content;
                }
                $data['form_fields'][$i] = $form_field;
            }

            $assign_users = User::where("company_id", $this->company->id)
                                ->where('is_deleted', 0)
                                ->get();
            $data['assign_users'] = $assign_users;
            $data['form_images'] = $form->images;
        }
        else
        {
            $this->not_found();
        }
        
        return $data;
    }

    /**
     * store_presentiel
     */
    public function store_presentiel(Request $request, $locale)
    {
        $assigned_training_id = $request->assigned_training_id;
        $user_form_id = $request->user_form_id;

        if ($assigned_training_id && !$user_form_id)
        {
            $assigned_training = AssignedTraining::find($assigned_training_id);

            $form_id = $assigned_training->training->form_id;
            if (!$form_id)
            {
                $form = Form::where('training_id', $assigned_training->presentiel->training_id)->where('presentiel', 1)->first();
                $form_id = $form->id;
            }

            $data = array(
                'user_id' => $assigned_training->user_id,
                'form_id' => $form_id,
                'category_id' => $assigned_training->training->category_id,
                'assigned_training_id' => $assigned_training->id
            );
            $user_form = UserForm::create($data);
            $assigned_training->user_form_id = $user_form->id;
            $assigned_training->save();
        }

        $data = $request->all();
        unset($data['_token']);
        unset($data['assigned_training_id']);
        unset($data['user_form_id']);
        
        // Get form to identify image fields (type 21) and checkbox fields (type 8)
        if (!isset($user_form) || !$user_form)
        {
            $user_form = UserForm::find($user_form_id);
        }
        $form = $user_form ? $user_form->form : Form::find($form_id ?? null);
        $image_fields_html = []; // HTML field names (with underscores)
        if ($form) {
            foreach ($form->form_fields as $field) {
                if ($field->type == 21) {
                    $image_fields_html[] = str_replace(' ', '_', $field->field);
                }
            }
        }
        
        // En édition : repartir des réponses existantes
        $answers = [];
        if ($user_form && !empty($user_form->answers)) {
            $existing = is_array($user_form->answers) ? $user_form->answers : @unserialize($user_form->answers);
            if (is_array($existing)) {
                $answers = $existing;
            }
        }
        // Cases à cocher (type 8) : initialiser par ID (0 si non coché à la soumission)
        if ($form) {
            foreach ($form->form_fields as $field) {
                if ($field->type == 8) {
                    $answers['field[' . $field->id . ']'] = 0;
                }
            }
        }
        
        $data_user_form = [];
        foreach ($data as $key => $val)
        {
            if (in_array($key, array('signature', 'signature_i', 'signature_s')))
            {
                $data_user_form[$key] = $val;
            }
            elseif ($key === 'field_image' && is_array($val))
            {
                // Upload d'images par ID (type 21, permet plusieurs champs avec le même libellé)
                foreach ($val as $field_id => $file) {
                    if ($file && $file instanceof \Illuminate\Http\UploadedFile) {
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $path = $file->storeAs('user-forms/images', $filename, 'public');
                        $answers['field_image[' . $field_id . ']'] = Storage::url($path);
                    }
                }
            }
            elseif (in_array($key, $image_fields_html) && $request->hasFile($key))
            {
                // Handle image upload (ancien format par libellé)
                $file = $request->file($key);
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('user-forms/images', $filename, 'public');
                $key_original = str_replace("_", " ", $key);
                $answers[$key_original] = Storage::url($path);
            }
            else
            {
                // Si la valeur est un tableau (format name="field[id]"), aplatir (sauf fichiers déjà traités)
                if (is_array($val) && $key !== 'field_image') {
                    foreach ($val as $field_id => $field_value) {
                        if ($field_value instanceof \Illuminate\Http\UploadedFile) {
                            continue;
                        }
                        $key_with_id = $key . '[' . $field_id . ']';
                        $answers[$key_with_id] = $field_value;
                    }
                } elseif (!is_array($val)) {
                    $key_original = str_replace("_", " ", $key);
                    // Keep existing answer if no new file uploaded for image fields
                    if (in_array($key, $image_fields_html) && !$request->hasFile($key) && $user_form) {
                        $existing_answers = unserialize($user_form->answers ?? '');
                        if (is_array($existing_answers) && isset($existing_answers[$key_original])) {
                            $answers[$key_original] = $existing_answers[$key_original];
                        }
                    } else {
                        $answers[$key_original] = $val;
                    }
                }
            }
        }

        // Champs multimodaux (type 20) : synchroniser texte vs dessin et garantir l'enregistrement du dessin
        if ($form) {
            foreach ($form->form_fields as $field) {
                if ($field->type == 20) {
                    $drawingVal = null;
                    if (!empty($data['field_drawing']) && is_array($data['field_drawing'])) {
                        $drawingVal = $data['field_drawing'][$field->id] ?? $data['field_drawing'][(string) $field->id] ?? null;
                    }
                    $drawingSent = $drawingVal !== null && $drawingVal !== '';
                    $textSent = (isset($data['field']) && is_array($data['field']) && array_key_exists($field->id, $data['field']))
                        || array_key_exists($field->field, $data)
                        || array_key_exists(str_replace(' ', '_', $field->field), $data);
                    if ($textSent) {
                        $answers['field_drawing[' . $field->id . ']'] = '';
                        $answers[$field->field . ' drawing'] = '';
                        $answers[str_replace(' ', '_', $field->field) . '_drawing'] = '';
                    }
                    if ($drawingSent) {
                        $answers['field_drawing[' . $field->id . ']'] = $drawingVal;
                        $answers['field[' . $field->id . ']'] = '';
                        $answers[$field->field] = '';
                        $answers[str_replace(' ', '_', $field->field)] = '';
                    }
                }
            }
        }

        $data_user_form['answers'] = serialize($answers);

        if (!isset($user_form) || !$user_form)
        {
            $user_form = UserForm::find($user_form_id);
        }

        if ($user_form)
        {
            $user_form->update($data_user_form);
        }
        else
        {
            $this->not_found();
        }        
        
        if ($assigned_training_id)
        {
            return redirect()->route('user-form.edit-form', [$locale, $assigned_training_id])->with('success', __('message.successfully_registered'));
        }
        else
        {
            return redirect()->route('user-form.edit-form-id', [$locale, $user_form->id])->with('success', __('message.successfully_registered'));
        }
    }

    /**
     * store_fill
     */
    public function store_fill(Request $request, $locale)
    {
        $form_id = $request->input('form_id') ?? false;
        $user_form_id = $request->input('user_form_id') ?? false;

        if ($user_form_id)
        {
            $user_form = UserForm::find($user_form_id);
            $form = $user_form->form;
            $form_id = $form->id;
        }
        else
        {
            $user_form = false;
            $form = Form::find($form_id);
        }
        if ($form)
        {
            $this->check_company($form);

            $data_all = $request->all();
            $user_id = $this->user->id;
            $data = $data_all;
            
            if ($user_id)
            {
                unset($data['_token']);
                unset($data['form_id']);
                unset($data['user_form_id']);
                unset($data['assigned_training_id']);
                unset($data['is_submitted']);
                $is_submitted = $data_all['is_submitted'] ?? 0;
                
                // Get form to identify image fields (type 21) and checkbox fields (type 8)
                $image_fields_html = []; // HTML field names (with underscores)
                foreach ($form->form_fields as $field) {
                    if ($field->type == 21) {
                        $image_fields_html[] = str_replace(' ', '_', $field->field);
                    }
                }
                
                // En édition : repartir des réponses existantes pour ne pas perdre les champs non envoyés
                $answers = [];
                if ($user_form && !empty($user_form->answers)) {
                    $existing = is_array($user_form->answers) ? $user_form->answers : @unserialize($user_form->answers);
                    if (is_array($existing)) {
                        $answers = $existing;
                    }
                }
                // Cases à cocher (type 8) : initialiser par ID (0 si non coché à la soumission)
                foreach ($form->form_fields as $field) {
                    if ($field->type == 8) {
                        $answers['field[' . $field->id . ']'] = 0;
                    }
                }
                
                $data_user_form = array(
                    'user_id' => $user_id,
                    'form_id' => $form_id,
                    'category_id' => $form->category_id,
                    'is_submitted' => $is_submitted
                );
                foreach ($data as $key => $val)
                {
                    if (in_array($key, array('signature', 'signature_i', 'signature_s')))
                    {
                        $data_user_form[$key] = $val;
                    }
                    elseif ($key === 'field_image' && is_array($val))
                    {
                        foreach ($val as $field_id => $file) {
                            if ($file && $file instanceof \Illuminate\Http\UploadedFile) {
                                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                                $path = $file->storeAs('user-forms/images', $filename, 'public');
                                $answers['field_image[' . $field_id . ']'] = Storage::url($path);
                            }
                        }
                    }
                    elseif (in_array($key, $image_fields_html) && $request->hasFile($key))
                    {
                        $file = $request->file($key);
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $path = $file->storeAs('user-forms/images', $filename, 'public');
                        $key_original = str_replace("_", " ", $key);
                        $answers[$key_original] = Storage::url($path);
                    }
                    else
                    {
                        if (is_array($val) && $key !== 'field_image') {
                            foreach ($val as $field_id => $field_value) {
                                if ($field_value instanceof \Illuminate\Http\UploadedFile) {
                                    continue;
                                }
                                $key_with_id = $key . '[' . $field_id . ']';
                                $answers[$key_with_id] = $field_value;
                            }
                        } elseif (!is_array($val)) {
                            $key_original = str_replace("_", " ", $key);
                            if (in_array($key, $image_fields_html) && !$request->hasFile($key) && $user_form) {
                                $existing_answers = unserialize($user_form->answers ?? '');
                                if (is_array($existing_answers) && isset($existing_answers[$key_original])) {
                                    $answers[$key_original] = $existing_answers[$key_original];
                                }
                            } else {
                                $answers[$key_original] = $val;
                            }
                        }
                    }
                }

                // Champs multimodaux (type 20) : synchroniser texte vs dessin et garantir l'enregistrement du dessin
                foreach ($form->form_fields as $field) {
                    if ($field->type == 20) {
                        $drawingVal = null;
                        if (!empty($data['field_drawing']) && is_array($data['field_drawing'])) {
                            $drawingVal = $data['field_drawing'][$field->id] ?? $data['field_drawing'][(string) $field->id] ?? null;
                        }
                        $drawingSent = $drawingVal !== null && $drawingVal !== '';
                        $textSent = (isset($data['field']) && is_array($data['field']) && array_key_exists($field->id, $data['field']))
                            || array_key_exists($field->field, $data)
                            || array_key_exists(str_replace(' ', '_', $field->field), $data);
                        if ($textSent) {
                            $answers['field_drawing[' . $field->id . ']'] = '';
                            $answers[$field->field . ' drawing'] = '';
                            $answers[str_replace(' ', '_', $field->field) . '_drawing'] = '';
                        }
                        if ($drawingSent) {
                            $answers['field_drawing[' . $field->id . ']'] = $drawingVal;
                            $answers['field[' . $field->id . ']'] = '';
                            $answers[$field->field] = '';
                            $answers[str_replace(' ', '_', $field->field)] = '';
                        }
                    }
                }

                $assigned_user_id = false;
                $is_self_assigned = false;
                $original_user_id = $user_id; // Sauvegarder l'user_id original du superviseur
                
                // Vérifier si le formulaire était vierge avant la sauvegarde (pour les formulaires de superviseur)
                $was_empty = false;
                if ($user_form && $form->is_supervisor == 1)
                {
                    $existing_answers = $user_form->answers;
                    $was_empty = (empty($existing_answers) || is_null($existing_answers) || $existing_answers == '' || $existing_answers == 'a:0:{}');
                }
                
                if ($is_submitted)
                {
                    $data_user_form['completed'] = 1;
                    $data_user_form['completed_date'] = date('Y-m-d');
                    $assigned_to_user = $form->assigned_to_user;
                    if (count($assigned_to_user))
                    {
                        $assigned_to_user = $assigned_to_user[0];
                        // Chercher avec le nouveau format ou l'ancien
                        $assigned_user_id = false;
                        $field_with_underscores = str_replace(' ', '_', $assigned_to_user->field);
                        $assigned_field_key = 'field[' . $assigned_to_user->id . ']';
                        foreach ($answers as $answer_key => $answer_val) {
                            // Clé par ID: field[id]
                            if ($answer_key === $assigned_field_key) {
                                $assigned_user_id = $answer_val;
                                break;
                            }
                            // Ancien format: field[id] avec underscores dans le nom
                            if (strpos($answer_key, '[') !== false) {
                                $field_base = substr($answer_key, 0, strpos($answer_key, '['));
                                if ($field_base === $field_with_underscores || $field_base === $assigned_to_user->field) {
                                    $assigned_user_id = $answer_val;
                                    break;
                                }
                            }
                            elseif ($answer_key === $assigned_to_user->field) {
                                $assigned_user_id = $answer_val;
                                break;
                            }
                        }
                        
                        if ($assigned_user_id)
                        {
                            // Vérifier si l'utilisateur s'assigne à lui-même
                            $is_self_assigned = ($assigned_user_id == $user_id);
                            
                            // Ne changer l'user_id que si ce n'est PAS une auto-assignation
                            if (!$is_self_assigned)
                            {
                                $data_user_form['user_id'] = $assigned_user_id;
                            }
                        }
                    }
                }
                $data_user_form['answers'] = serialize($answers);
                
                if ($user_form)
                {
                    $user_form->update($data_user_form);
                }
                else
                {
                    $user_form = UserForm::create($data_user_form);
                }
                
                // Pour les formulaires de superviseur, créer une copie vierge
                // - Après soumission (peu importe si c'était vierge ou pas)
                // - Après la première sauvegarde d'un formulaire qui était vierge (pour garder un formulaire vierge disponible)
                if ($form->is_supervisor == 1 && ($is_submitted || $was_empty))
                {
                    // Vérifier si une copie vierge n'existe pas déjà
                    $existing_original = UserForm::where('user_id', $original_user_id)
                        ->where('form_id', $form_id)
                        ->where('category_id', $form->category_id)
                        ->where('active', 1)
                        ->where(function($query) {
                            $query->whereNull('answers')
                                  ->orWhere('answers', '')
                                  ->orWhere('answers', 'a:0:{}');
                        })
                        ->where('id', '!=', $user_form->id)
                        ->first();
                    
                    // Si aucune copie vierge n'existe, en créer une pour le superviseur
                    if (!$existing_original)
                    {
                        UserForm::create([
                            'user_id' => $original_user_id,
                            'form_id' => $form_id,
                            'category_id' => $form->category_id,
                            'active' => 1,
                            'completed' => 0,
                            'is_submitted' => 0
                        ]);
                    }
                }
                
                // Pour les formulaires de rencontre, créer une copie vierge après complétion
                if ($is_submitted && $form->is_meeting == 1)
                {
                    // Vérifier si une copie vierge n'existe pas déjà
                    $existing_original = UserForm::where('user_id', $user_id)
                        ->where('form_id', $form_id)
                        ->where('category_id', $form->category_id)
                        ->where('active', 1)
                        ->where('completed', 0)
                        ->first();
                    
                    // Si aucune copie vierge n'existe, en créer une
                    if (!$existing_original)
                    {
                        UserForm::create([
                            'user_id' => $user_id,
                            'form_id' => $form_id,
                            'category_id' => $form->category_id,
                            'active' => 1,
                            'completed' => 0,
                            'is_submitted' => 0
                        ]);
                    }
                }
                
                return redirect()->route('train-user.index', [$locale, $user_form->category_id])->with('success', __('message.successfully_registered'));
            }
        }

        $this->not_found();
    }

    /**
     * store
     */
    public function store(Request $request, $locale)
    {
        $user_id = $request->user_id;
        $form_id = $request->form_id;
        
        $user = User::find($user_id);
        if ($user)
        {
            $this->check_company($user);

            $forms = Form::whereIn('id', $form_id)->get();
            foreach ($forms as $form)
            {
                $user_form = new UserForm();
                $user_form->user_id = $user->id;
                $user_form->form_id = $form->id;
                $user_form->category_id = $form->category->id;
                $user_form->save();
            }
        }
        else
        {
            $this->not_found();
        }
        return redirect()->route('assign-users.view', [$locale, $user_id])->with('success', __('message.successfully_registered'));
    }

    /**
     * destroy
     */
    public function destroy(Request $request, $locale, $id = null)
    {
        $user_form_id = $id ?? $request->id;
        $user_form = UserForm::find($user_form_id);

        if ($user_form) 
        {
            $this->check_company($user_form);

            $user_id = $user_form->user_id;

            $user_form->delete();
            
            return redirect()->route('assign-users.view', [$locale, $user_id])->with('success', __('message.successfully_deleted'));
        } 
        else 
        {
            $this->not_found();
        }
    }

    /**
     * archive
     */
    public function archive(Request $request, $locale, $id)
    {
        $user_form = UserForm::find($id);

        if ($user_form) 
        {
            $this->check_company($user_form);

            $user_form->is_archived = 1;
            $user_form->save();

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
    public function unarchive(Request $request, $locale, $id)
    {
        $user_form = UserForm::find($id);

        if ($user_form) 
        {
            $this->check_company($user_form);

            $user_form->is_archived = 0;
            $user_form->save();

            return redirect()->back()->with('success', __('message.successfully_registered'));
        } 
        else 
        {
            $this->not_found();
        }
    }

    /**
     * list
     */
    public function list(Request $request, $locale)
    {
        $data = [];

        $user_id = $request->user_id;
        $presentiel_id = $request->presentiel_id;

        $presentiel = Presentiel::find($presentiel_id);

        $assigned_training = AssignedTraining::where('company_id', $this->company->id)
                            ->where('user_id', $user_id)
                            ->where('presentiel_id', $presentiel_id)
                            ->first();

        $user_forms = [];
        if ($assigned_training)
        {
            if ($assigned_training->user_form->form->name)
            {
                $user_forms[$assigned_training->user_form_id] = $assigned_training->user_form;
            }

            foreach ($assigned_training->user_forms as $user_form)
            {
                if ($user_form->form->name)
                {
                    $user_forms[$user_form->id] = $user_form;
                }
            }
        }

        $parameters = Session::get('assigned_training_filter', []);
        $parameters['locale'] = $locale;
        $data['parameters'] = $parameters;

        $data['presentiel'] = $presentiel;
        $data['assigned_training'] = $assigned_training;
        $data['user_forms'] = $user_forms;

        return view('training.user-form.list', $data);
    }

    /**
     * enable
     */
    public function enable(Request $request)
    {
        $id = $request->id;
        $user_form = UserForm::find($id);
        
        if ($user_form)
        {
            $this->check_company($user_form);

            $user_form->active = 1;
            $user_form->save();

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }

    /**
     * disable
     */
    public function disable(Request $request)
    {
        $id = $request->id;
        $user_form = UserForm::find($id);
        
        if ($user_form)
        {
            $this->check_company($user_form);

            $user_form->active = 0;
            $user_form->save();

            return redirect()->back()->with('success', __('message.successfully_registered'));
        }
        else
        {
            $this->not_found();
        }
    }
}
