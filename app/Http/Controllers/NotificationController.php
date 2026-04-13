<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Department;
use App\Models\Employer;
use App\Models\Form;
use App\Models\Notification;
use App\Models\Training;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /** Catégories proposées pour "Programmer une notification" (inclut Procédure et Carnet) */
    const CATEGORIES_INCLUDED = [1, 2, 3, 4, 5, 6, 7];
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $companyId = Auth::user()->company_id;

        $notifications = Notification::with(['user', 'category', 'employer', 'department', 'training'])
            ->whereHas('user', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->orderBy('id', 'desc')
            ->paginate(20);
        
        return view('notifications.index', compact('notifications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $model = new Notification();
        
        // Récupérer les utilisateurs (Super Trainer ou Supervisor)
        // Sélectionner les utilisateurs ayant le rôle 'super_Trainer', 'supervisor' ou 'trainer'
        $users = User::where('company_id', Auth::user()->company_id)
            ->whereHas('roles', function($query) {
                $query->whereIn('name', ['super_Trainer', 'supervisor', 'trainer']);
            })
            ->get();

        //dd($users); //supervisor, trainer, super_Trainer
        
        $userList = $users->pluck('full_name', 'id');
        
        // Récupérer les catégories (inclut Procédure et Carnet)
        $categories = Category::whereIn('id', self::CATEGORIES_INCLUDED)->get();
        $catList = $categories->mapWithKeys(function ($cat) {
            $label = $cat->code ?? $cat->new_name ?? $cat->cat_name ?? 'category_' . $cat->id;
            return [$cat->id => $label];
        });
        
        // Récupérer les formations par catégorie
        $trainings = [];
        foreach ($categories as $cat) {
            if ($cat->id < 7) {
                $trs = Training::select('id', 'name', 'prefix')
                    ->where('category_id', $cat->id)
                    ->where('company_id', Auth::user()->company_id)
                    ->get();
                $trainings[$cat->id] = $trs->mapWithKeys(function($item) {
                    return [$item->id => $item->prefix . ' ' . $item->name];
                });
            } else {
                $trs = Form::select('id', 'name as formname')
                    ->where('category_id', $cat->id)
                    ->where('company_id', Auth::user()->company_id)
                    ->get();
                $trainings[$cat->id] = $trs->pluck('formname', 'id');
            }
        }
        
        // Récupérer les employeurs
        $employers = Employer::where('company_id', Auth::user()->company_id)->get();
        $emplList = $employers->pluck('name', 'id');
        
        // Récupérer les départements
        $departments = Department::where('company_id', Auth::user()->company_id)->get();
        $depList = $departments->pluck('name', 'id');
        
        return view('notifications.create', [
            'model' => $model,
            'employers' => $emplList,
            'categories' => $catList,
            'users' => $userList,
            'departments' => $depList,
            'trainings' => $trainings,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|string|max:64',
            'category_id' => 'required|exists:categories,id',
            'employer_id' => 'nullable|integer',
            'department_id' => 'nullable|integer',
            'notify_on' => 'required|integer|in:1,2',
            'attachments' => 'nullable|integer',
            'training1' => 'nullable|array',
            'training2' => 'nullable|array',
            'training3' => 'nullable|array',
            'training4' => 'nullable|array',
            'training5' => 'nullable|array',
            'training6' => 'nullable|array',
            'training7' => 'nullable|array',
            'training8' => 'nullable|array',
            'training9' => 'nullable|array',
        ]);
        
        // Récupérer la liste de formations selon la catégorie
        $categoryId = $request->input('category_id');
        $trainingList = $request->input("training{$categoryId}", []);
        
        if (empty($trainingList)) {
            return redirect()->route('notifications.create', [app()->getLocale()])
                ->withErrors(['error' => __('Vous devez sélectionner au moins une formation')])
                ->withInput();
        }
        
        // $saved = false;
        // $model2 = null;
        
        foreach ($trainingList as $trainingId) {
            // if ($model2) {
            //     $model = new Notification();
            //     $model->userID = $model2->userID;
            //     $model->categoryID = $model2->categoryID;
            //     $model->employerID = $model2->employerID;
            //     $model->departmentID = $model2->departmentID;
            //     $model->notify_on = $model2->notify_on;
            //     $model->attachments = $validated['attachments'] ?? 0;
            // } else {
                $model = new Notification();
                $model->user_id = $validated['user_id'];
                $model->category_id = $validated['category_id'];
                $model->employer_id = $validated['employer_id'] ?? 0;
                $model->department_id = $validated['department_id'] ?? 0;
                $model->notify_on = $validated['notify_on'];
                $model->attachments = $validated['attachments'] ?? 0;
            // }
            
            $model->training_id = $trainingId;
            $model->save();
            
            // Vérifier si la notification existe déjà
            // $exists = Notification::where([
            //     'user_id' => $model->user_id,
            //     'category_id' => $model->category_id,
            //     'employer_id' => $model->employer_id,
            //     'department_id' => $model->department_id,
            //     'training_id' => $model->training_id,
            //     'notify_on' => $model->notify_on,
            // ])->first();
            
            // if (!$exists && $model->save()) {
            //     $model2 = $model;
            //     $saved = true;
            // }
        }
        
        return redirect()->route('notifications.index', [app()->getLocale()])
            ->with('success', __('Notification créée avec succès'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, Notification $notification)
    {  
        // Récupérer les utilisateurs (Super Trainer ou Supervisor)
        $users = User::where('company_id', Auth::user()->company_id)
            ->whereHas('roles', function($query) {
                $query->whereIn('name', ['Super Trainer', 'Supervisor']);
            })
            ->get();
        
        $userList = $users->pluck('full_name', 'id');
        
        $categories = Category::all();
        $catList = $categories->pluck('new_name', 'id');
        
        $trainings = [];
        foreach ($categories as $cat) {
            if ($cat->id < 7) {
                $trs = Training::select('id', 'name', 'prefix')
                    ->where('category_id', $cat->id)
                    ->where('company_id', Auth::user()->company_id)
                    ->get();
                $trainings[$cat->id] = $trs->mapWithKeys(function($item) {
                    return [$item->id => $item->prefix . ' ' . $item->name];
                });
            } else {
                $trs = Form::select('id', 'name as formname')
                    ->where('category_id', $cat->id)
                    ->where('company_id', Auth::user()->company_id)
                    ->get();
                $trainings[$cat->id] = $trs->pluck('formname', 'id');
            }
        }
        
        $employers = Employer::where('company_id', Auth::user()->company_id)->get();
        $emplList = $employers->pluck('name', 'id');
        
        $departments = Department::where('company_id', Auth::user()->company_id)->get();
        $depList = $departments->pluck('name', 'id');
        
        return view('notifications.edit', [
            'notification' => $notification,
            'users' => $userList,
            'employers' => $emplList,
            'categories' => $catList,
            'departments' => $depList,
            'trainings' => $trainings,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $locale, Notification $notification)
    {
        $validated = $request->validate([
            'user_id' => 'required|string|max:64',
            'category_id' => 'required|exists:categories,id',
            'employer_id' => 'nullable|integer',
            'department_id' => 'nullable|integer',
            'notify_on' => 'required|integer|in:1,2',
            'attachments' => 'nullable|integer',
        ]);
        
        $notification->employer_id = $validated['employer_id'] ?? 0;
        $notification->department_id = $validated['department_id'] ?? 0;
        $notification->fill($validated);
        $notification->save();
        
        return redirect()->route('notifications.index', [app()->getLocale()])
            ->with('success', __('Notification mise à jour avec succès'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Notification $notification)
    {
        $notification->delete();
        
        return redirect()->route('notifications.index', [app()->getLocale()])->with('success', __('Notification supprimée avec succès'));
    }
}
