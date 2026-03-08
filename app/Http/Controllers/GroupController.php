<?php

namespace App\Http\Controllers;

use App\Models\Groups;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\UserGroup;
use Illuminate\Support\Arr;

class GroupController extends Controller
{
    /**
     * Affiche la liste des groupes.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // On récupère le texte recherché
        $search = $request->input('search');

        // Récupérer les groupes de la société de l'utilisateur connecté
        $groups = Groups::with(['company', 'users'])
            ->where('company_id', Auth::user()->company_id)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('users', function ($userQuery) use ($search) {
                            $userQuery->where('fname', 'like', "%{$search}%")
                                ->orWhere('lname', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10);

        // Pour garder la recherche dans la pagination
        $groups->appends(['search' => $search]);

        return view('groups.index', compact('groups'));
    }


    /**
     * Affiche le formulaire de création d'un groupe.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $companies = Company::all();
        return view('groups.create', compact('companies'));
    }

    /**
     * Enregistre un nouveau groupe.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'matricule_ids' => 'nullable|string',
            
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        $group = Groups::create($request->only(['name', 'description']));
        $group->company_id = Auth::user()->company_id;
        $group->created_at = now();
        $group->updated_at = now();
        $group->save();

        if($request->only(['matricule_ids'])['matricule_ids'] !== ""){
            $matricule_ids = $request->only(['matricule_ids'])['matricule_ids'];
            $matricule_ids = explode(',', $matricule_ids);
            $matricule_ids = array_unique($matricule_ids);
            $matricule_ids = array_map('trim', $matricule_ids);

            $users = Arr::flatten(User::select('id')->where('company_id', Auth::user()->company_id)->whereIn('uid', $matricule_ids)
                ->get()->toArray());
            $group->users()->attach($users);
        }   

        if ($request->has('users')) {
            $group->users()->attach($request->users);
        }

        return redirect()
            ->route('user-groups.index', ['locale' => app()->getLocale()])
            ->with('success', 'Le groupe a été créé avec succès.');
    }

    /**
     * Affiche les détails d'un groupe spécifique.
     *
     * @param  \App\Models\Groups  $group
     * @return \Illuminate\Http\Response
     */
    public function show(Groups $group)
    {
        $group->load(['company', 'users', 'lockouts']);
        return view('groups.show', compact('group'));
    }

    /**
     * Affiche le formulaire d'édition d'un groupe.
     *
     * @param  \App\Models\Groups  $group
     * @return \Illuminate\Http\Response
     */
    public function edit($locale, $id)
    {
        $companies = Company::all();
        $group = Groups::find($id);

        $group->users = UserGroup::where('group_id', $id)
            ->leftJoin('users', 'user_groups.user_id', '=', 'users.id')
            ->get();

        // Get filter parameters from request
        $department_id = request('department');
        $subdepartment_id = request('subdepartment');
        $location_id = request('location');
        $search = request('search');

        // Charger les départements, sous-départements et locations
        $departments = \App\Models\Department::where('company_id', Auth::user()->company_id)
            ->orWhereNull('company_id')
            ->get();

        $subdepartments = \App\Models\Subdepartment::where('company_id', Auth::user()->company_id)
            ->orWhereNull('company_id')
            ->get();

        $locations = \App\Models\Location::where('company_id', Auth::user()->company_id)
            ->orWhereNull('company_id')
            ->get();

        // Build query for available users with filters
        $availableUsersQuery = \App\Models\User::where('company_id', Auth::user()->company_id)
            ->whereIn('status', [1, 3, -10])->where('is_deleted', 0)
            ->whereNotIn('id', $group->users->pluck('id'));

        // Apply filters
        if ($department_id) {
            $availableUsersQuery->where('department_id', $department_id);
        }
        if ($subdepartment_id) {
            $availableUsersQuery->where('subdepartment_id', $subdepartment_id);
        }
        if ($location_id) {
            $availableUsersQuery->where('location_id', $location_id);
        }
        if ($search) {
            $availableUsersQuery->where(function ($query) use ($search) {
                $query->where('lname', 'like', "%{$search}%")
                    ->orWhere('fname', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%");
            });
        }

        $availableUsers = $availableUsersQuery->get();

        return view('groups.edit', compact('group', 'companies', 'departments', 'subdepartments', 'locations', 'availableUsers'));
    }

    /**
     * Met à jour un groupe spécifique.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Groups  $group
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $locale)
    {
        $group = Groups::find($request->id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'matricule_ids' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Mettre à jour les informations de base du groupe
        $group->update($request->only(['name', 'description']));

        $usersToSync = $request->has('users') ? $request->users : [];
        
        if($request->only(['matricule_ids'])['matricule_ids'] !== ""){
            $matricule_ids = $request->only(['matricule_ids'])['matricule_ids'];
            $matricule_ids = explode(',', $matricule_ids);
            $matricule_ids = array_unique($matricule_ids);
            $matricule_ids = array_map('trim', $matricule_ids);

            $users = Arr::flatten(User::select('id')->where('company_id', Auth::user()->company_id)->whereIn('uid', $matricule_ids)
                ->get()->toArray());
            $usersToSync = array_unique(array_merge($usersToSync, $users));
        }
        
        if(!empty($usersToSync)){
            $group->users()->sync($usersToSync);
        } else {
            $group->users()->detach();
        }

        return redirect()
            ->route('user-groups.index', ['locale' => app()->getLocale()])
            ->with('success', 'Le groupe a été mis à jour avec succès.');
    }

    /**
     * Supprime un groupe spécifique.
     *
     * @param  \App\Models\Groups  $group
     * @return \Illuminate\Http\Response
     */
    public function destroy($locale, $id)
    {
        try {
            DB::beginTransaction();

            $group = Groups::findOrFail($id);

            // Vérifier si l'utilisateur a le droit de supprimer ce groupe
            if ($group->company_id !== Auth::user()->company_id) {
                throw new \Exception(__('groups.unauthorized_delete'));
            }

            // Détacher tous les utilisateurs du groupe
            $group->users()->detach();

            // Supprimer toutes les relations dans la table pivot user_groups
            DB::table('user_groups')->where('group_id', $group->id)->delete();

            // Supprimer le groupe
            $group->delete();

            DB::commit();

            return redirect()
                ->route('user-groups.index', ['locale' => $locale])
                ->with('success', __('groups.delete_success'));
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', $e->getMessage() ?: __('groups.delete_error'));
        }
    }
}