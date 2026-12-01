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
        $search = $request->input('search', []);
        if (!is_array($search)) {
            $search = [];
        }

        $notifications = Notification::with(['user', 'category', 'employer', 'department', 'training'])
            ->whereHas('user', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            });

        $this->applyNotificationSearch($notifications, $search);
        $notifications->orderBy('id', 'desc');

        $perPage = $request->input('per_page') === 'all'
            ? max((clone $notifications)->count(), 1)
            : 20;

        $notifications = $notifications
            ->paginate($perPage)
            ->appends($request->query());

        $formIds = $notifications->getCollection()
            ->filter(fn ($notification) => (int) $notification->category_id >= 7)
            ->pluck('training_id')
            ->filter()
            ->unique()
            ->values();
        $formNames = $formIds->isEmpty()
            ? collect()
            : Form::whereIn('id', $formIds)->pluck('name', 'id');

        return view('notifications.index', compact('notifications', 'search', 'formNames'));
    }

    /**
     * Filtre la liste sur chaque colonne affichée.
     */
    private function applyNotificationSearch($query, array $search): void
    {
        $id = trim((string) ($search['id'] ?? ''));
        if ($id !== '') {
            $query->where('notifications.id', 'like', '%' . $id . '%');
        }

        $user = trim((string) ($search['user'] ?? ''));
        if ($user !== '') {
            $like = '%' . $user . '%';
            $query->whereHas('user', function ($q) use ($like) {
                $q->where('fname', 'like', $like)
                    ->orWhere('lname', 'like', $like)
                    ->orWhereRaw("CONCAT(COALESCE(fname, ''), ' ', COALESCE(lname, '')) LIKE ?", [$like]);
            });
        }

        $category = trim((string) ($search['category'] ?? ''));
        if ($category !== '') {
            $needle = mb_strtolower($category);
            $matchingIds = Category::query()->get()->filter(function ($cat) use ($needle) {
                $label = mb_strtolower($cat->translatedName());
                $raw = mb_strtolower((string) ($cat->new_name ?: $cat->cat_name));

                return ($label !== '' && str_contains($label, $needle))
                    || ($raw !== '' && str_contains($raw, $needle));
            })->pluck('id');

            $query->whereIn('category_id', $matchingIds->all() ?: [0]);
        }

        $employer = trim((string) ($search['employer'] ?? ''));
        if ($employer !== '') {
            $like = '%' . $employer . '%';
            $matchesAll = $this->matchesAllLabel($employer);
            $query->where(function ($q) use ($like, $matchesAll) {
                $q->where(function ($named) use ($like) {
                    $named->where('employer_id', '>', 0)
                        ->whereHas('employer', function ($employerQuery) use ($like) {
                            $employerQuery->where('name', 'like', $like);
                        });
                });
                if ($matchesAll) {
                    $q->orWhere('employer_id', '<=', 0);
                }
            });
        }

        $department = trim((string) ($search['department'] ?? ''));
        if ($department !== '') {
            $like = '%' . $department . '%';
            $matchesAll = $this->matchesAllLabel($department);
            $query->where(function ($q) use ($like, $matchesAll) {
                $q->where(function ($named) use ($like) {
                    $named->where('department_id', '>', 0)
                        ->whereHas('department', function ($departmentQuery) use ($like) {
                            $departmentQuery->where('name', 'like', $like);
                        });
                });
                if ($matchesAll) {
                    $q->orWhere('department_id', '<=', 0);
                }
            });
        }

        $training = trim((string) ($search['training'] ?? ''));
        if ($training !== '') {
            $like = '%' . $training . '%';
            $query->where(function ($q) use ($like) {
                $q->where(function ($trainingQuery) use ($like) {
                    $trainingQuery->where(function ($category) {
                        $category->whereNull('category_id')
                            ->orWhere('category_id', '<', 7);
                    })->whereIn('training_id', function ($sub) use ($like) {
                        $sub->select('id')
                            ->from('training')
                            ->where(function ($name) use ($like) {
                                $name->where('name', 'like', $like)
                                    ->orWhere('prefix', 'like', $like)
                                    ->orWhereRaw("CONCAT(COALESCE(prefix, ''), ' ', COALESCE(name, '')) LIKE ?", [$like]);
                            });
                    });
                })->orWhere(function ($formQuery) use ($like) {
                    $formQuery->where('category_id', '>=', 7)
                        ->whereIn('training_id', function ($sub) use ($like) {
                            $sub->select('id')
                                ->from('forms')
                                ->where('name', 'like', $like);
                        });
                });
            });
        }

        if (isset($search['notify_on']) && $search['notify_on'] !== '') {
            $query->where('notify_on', (int) $search['notify_on']);
        }

        if (isset($search['attachments']) && $search['attachments'] !== '') {
            $query->where('attachments', (int) $search['attachments']);
        }
    }

    /**
     * Garde la formation déjà enregistrée dans la liste, même si elle n'est plus proposée.
     */
    private function ensureCurrentTrainingListed(array &$trainings, Notification $notification): void
    {
        $categoryId = (int) $notification->category_id;
        $trainingId = (int) $notification->training_id;

        if ($categoryId <= 0 || $trainingId <= 0) {
            return;
        }

        $listed = $trainings[$categoryId] ?? [];
        if (isset($listed[$trainingId])) {
            return;
        }

        if ($categoryId < 7) {
            $current = Training::select('id', 'name', 'prefix')->find($trainingId);
            if ($current) {
                $trainings[$categoryId][$current->id] = trim($current->prefix . ' ' . $current->name);
            }
            return;
        }

        $current = Form::find($trainingId);
        if ($current) {
            $trainings[$categoryId][$current->id] = $current->name;
        }
    }

    /**
     * La formation choisie doit appartenir à la catégorie et à la société.
     */
    private function trainingBelongsToCategory(int $trainingId, int $categoryId): bool
    {
        $companyId = Auth::user()->company_id;

        if ($categoryId < 7) {
            return Training::where('id', $trainingId)
                ->where('category_id', $categoryId)
                ->where('company_id', $companyId)
                ->exists();
        }

        return Form::where('id', $trainingId)
            ->where('category_id', $categoryId)
            ->where('company_id', $companyId)
            ->exists();
    }

    /**
     * Le libellé « Tous » correspond aux employeurs et départements non précisés.
     */
    private function matchesAllLabel(string $term): bool
    {
        $term = mb_strtolower(trim($term));
        $label = mb_strtolower((string) __('app.all'));

        if ($term === '' || $label === '' || mb_strlen($term) < 2) {
            return false;
        }

        return $term === $label || str_starts_with($label, $term);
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
        $users = User::where('company_id', Auth::user()->company_id)
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['super_Trainer', 'supervisor', 'trainer']);
            })
            ->get();

        $currentUser = User::find($notification->user_id);
        if ($currentUser && !$users->contains(fn ($user) => (string) $user->id === (string) $currentUser->id)) {
            $users->prepend($currentUser);
        }

        $userList = $users->pluck('full_name', 'id');

        $categoryIds = self::CATEGORIES_INCLUDED;
        if ($notification->category_id && !in_array((int) $notification->category_id, $categoryIds, true)) {
            $categoryIds[] = (int) $notification->category_id;
        }

        $categories = Category::whereIn('id', $categoryIds)->get();
        $catList = $categories->mapWithKeys(function ($cat) {
            $label = $cat->code ?? $cat->new_name ?? $cat->cat_name ?? 'category_' . $cat->id;
            return [$cat->id => $label];
        });
        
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

        $this->ensureCurrentTrainingListed($trainings, $notification);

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
            'training_id' => 'required|integer',
        ]);

        if (!$this->trainingBelongsToCategory((int) $validated['training_id'], (int) $validated['category_id'])) {
            return redirect()->back()
                ->withErrors(['training_id' => __('app.select_at_least_one_training')])
                ->withInput();
        }
        
        $notification->employer_id = $validated['employer_id'] ?? 0;
        $notification->department_id = $validated['department_id'] ?? 0;
        $notification->training_id = $validated['training_id'];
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

    /**
     * Supprime les notifications cochées, uniquement dans la société de l'utilisateur.
     */
    public function destroySelected(Request $request, $locale)
    {
        $ids = array_values(array_filter(array_map('intval', explode(',', (string) $request->input('id')))));

        if ($ids === []) {
            return redirect()->route('notifications.index', [$locale])
                ->with('error', __('message.error_deleting'));
        }

        $companyId = Auth::user()->company_id;

        $deleted = Notification::whereIn('id', $ids)
            ->whereHas('user', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->delete();

        if ($deleted === 0) {
            return redirect()->route('notifications.index', [$locale])
                ->with('error', __('message.error_deleting'));
        }

        return redirect()->route('notifications.index', [$locale])
            ->with('success', __('message.successfully_deleted'));
    }
}
