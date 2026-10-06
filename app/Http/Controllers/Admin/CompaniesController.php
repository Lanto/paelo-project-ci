<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Models\GroupsCompany;
use App\Models\UsersRoles;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Matricule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;


class CompaniesController extends Controller
{

    public function index()
    {
        $companies = Company::all();
        $groups = GroupsCompany::all();
        $groups = $this->updateParentCompany($groups);
        $disableds = [
            1 => __('users.license_expired'), 
            0 => __('users.no'), 
            2 => __('users.technical_problem'), 
            3 => __('users.temporary_shutdown')
        ];
        $is_maintenance_active = Company::where('disabled', '!=', 0)->exists();
        return view('admin.companies.company', compact('companies', 'groups', 'disableds', 'is_maintenance_active'));
    }

    public function create($locale)
    {
        $companies = Company::all();
        $groups = GroupsCompany::all();
        $companies = Company::with('groupsCompany')->get();
        $disableds = [
            1 => __('users.license_expired'), 
            0 => __('users.no'), 
            2 => __('users.technical_problem'), 
            3 => __('users.temporary_shutdown')
        ];
        $is_maintenance_active = Company::where('disabled', '!=', 0)->exists();
        return view('admin.companies.company', compact('companies', 'groups', 'disableds', 'is_maintenance_active'));
    }
    /*
    public function store($locale,Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'license_type' => 'required|integer',
            'max_users' => 'required|integer',
            'display' => 'required|boolean',
            'stripe_customer_id' => 'nullable|string|max:64',
            'group_company_id' => 'nullable|integer',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'logo2' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
        ]);

    
        // Handle logo upload

        if ($request->hasFile('logo')) {
            $validatedData['logo'] = $request->file('logo')->store('images', 'public');
        }


        // Handle logo2 upload
        if ($request->hasFile('logo2')) {
            $validatedData['logo2'] = $request->file('logo2')->store('images', 'public');
        }

        Company::create($validatedData);

        return redirect()->route('companies.create',$locale)->with('success', 'Company created successfully.');
    }
*/
    public function store($locale, Request $request)
    {
        // Validation des données de l'entreprise
        $companyData = $request->validate([
            'name' => 'required|string|max:255',
            'license_type' => 'required|integer',
            'max_users' => 'required|integer',
            'login_code' => 'required|string|max:20',
            'display' => 'nullable|boolean',
            'stripe_customer_id' => 'nullable|string|max:64',
            'group_company_id' => 'nullable|integer|exists:group_company,id',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'logo2' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'is_parent_company' => 'nullable|integer',
            'disabled' => 'nullable|integer',
        ]);

        // Gestion du téléchargement du logo
        if ($request->hasFile('logo')) {
            $companyData['logo'] = $request->file('logo')->store('images', 'public');
        }

        // Gestion du téléchargement du logo2
        if ($request->hasFile('logo2')) {
            $companyData['logo2'] = $request->file('logo2')->store('images', 'public');
        }

        // Création de l'entreprise
        $company = Company::create($companyData);

        if($company){
           // création d'une ligne dans la table matricule
           $matricule = new Matricule();
           $matricule->company_id = $company->id;
           $matricule->counter = 1;
           $matricule->save();
        }

        // Validation des données utilisateur par défaut
        $userData = $request->validate([
            'uid' => 'nullable|string|max:64',
            'fname' => 'nullable|string|max:60',
            'lname' => 'nullable|string|max:60',
            'username' => 'nullable|string|max:64',
            'password' => 'nullable|string|max:64',
            'name' => 'nullable|string|max:255',
            'person_id' => 'nullable|string|max:255',
            'remember_token' => 'nullable|string|max:100',
            'role_id' => 'nullable|string|max:64',
            'lang' => 'nullable|string|max:2',
            'email' => 'nullable|string|max:64',
            'email2' => 'nullable|string|max:64',
            'company_id' => 'nullable|string|max:64',
            'department_id' => 'nullable|string|max:64',
            'datestart' => 'nullable|string|max:64',
            'datestop' => 'nullable|string|max:64',
            'work_id' => 'nullable|string|max:64',
            'nas' => 'nullable|string|max:64',
            'sex' => 'nullable|string|max:64',
            'minority' => 'nullable|string|max:64',
            'subdepartment_id' => 'nullable|string|max:64',
            'employer_id' => 'nullable|string|max:64',
            'status' => 'nullable|string|max:64',
            'location_id' => 'nullable|string|max:64',
            'job_status' => 'nullable|string|max:64',
            'section_id' => 'nullable|string|max:64',
            'dateofbirth' => 'nullable|string|max:64',
            'employe_category_id' => 'nullable|string|max:64',
            'place_of_birth_id' => 'nullable|string|max:64',
            'port_attach_id' => 'nullable|string|max:64',
            'adress' => 'nullable|string|max:64',
            'phone_number' => 'nullable|string|max:64',
            'emergency_contact' => 'nullable|string|max:64',
            'emergency_phone_number' => 'nullable|string|max:64',
            'iscontractor' => 'nullable|boolean',
            'cross_id' => 'nullable|integer',
            'is_deleted' => 'nullable|boolean',
            'failed_logins' => 'nullable|integer',
            'security_answer' => 'nullable|string|max:255',
            'is_lockout_resp' => 'nullable|string|max:255',
            'is_adminreq' => 'nullable|string|max:255',
            'is_procedure_resp' => 'nullable|string|max:255',
            'team_id' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
        ]);

        $userData['uid'] = $userData['uid'] ?? 'strainer1@' . strtolower(str_replace(' ', '', $companyData['name']));
        $userData['fname'] = $userData['fname'] ?? 'Account';
        $userData['lname'] = $userData['lname'] ?? 'Strainer1';
        $userData['username'] = $userData['username'] ?? 'strainer1';
        $userData['email'] = $userData['email'] ?? 'admin@' . strtolower(str_replace(' ', '', $companyData['name'])) . '.com';
        $userData['password_ref'] = Str::random(12);
        $userData['company_id'] = $company->id;
        $userData['status'] = $userData['status'] ?? 1;
        $userData['ref'] = $this->generateUniqueRef();

        // Mot de passe du compte strainer1 : récupérer dynamiquement le hash
        // du compte strainer1 de la compagnie 1 (compagnie de référence).
        $referenceStrainer = User::where('company_id', 1)
            ->where('username', 'strainer1')
            ->first();

        if ($referenceStrainer && !empty($referenceStrainer->password)) {
            // Le mot de passe est déjà haché : le copier tel quel.
            $userData['password'] = $referenceStrainer->password;
        } else {
            // Repli : générer un mot de passe aléatoire sécurisé si le compte
            // de référence est introuvable.
            $userData['password'] = bcrypt(Str::random(14));
        }

        // Gestion du téléchargement de l'avatar
        if ($request->hasFile('avatar')) {
            $userData['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user = User::create($userData);
         $userRol = $request->validate([
            'user_id' => 'nullable|integer',
            'role_id' => 'nullable|integer',
             ]);
   
             $userRol['user_id'] = $userRol['user_id'] ?? $user->id;
             $userRol['role_id'] = $userRol['role_id'] ?? 1;
       
         $role = UsersRoles::create($userRol);
        try {
            
           
            return redirect()->route('companies.create', $locale)->with([
                'password_message' => "The strainer1 account was created with the same password as the reference strainer1 account (company 1).",
                'success' => 'Company created successfully with a default user and role.',
            ]);
        } catch (\Exception $e) {
            //Log::error('Erreur lors de la création de l\'utilisateur :', ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la création de l\'utilisateur.');
        }
    }
    public function show(string $id)
    {
        // Votre logique ici
    }

    public function edit($locale, string $id)
    {
        // Votre logique ici
        $groups = GroupsCompany::all();
        $company = Company::all();
        $companies = Company::findOrFail($id);
        $groups = $this->updateParentCompany($groups);
        return view('admin.companies.updatecompanies', compact('companies', 'company', 'groups'));
    }

    public function update($locale, Request $request, string $id)
    {
        // Valider les données du formulaire
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'license_type' => 'required|integer',
            'max_users' => 'required|integer',
            'login_code' => 'required|string|max:20',
            'display' => 'nullable|boolean',
            'stripe_customer_id' => 'nullable|string|max:64',
            'group_company_id' => 'nullable|integer',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'logo2' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'disabled' => 'nullable|integer',
        ]);

        // Récupérer l'entreprise à mettre à jour par son ID
        $company = Company::findOrFail($id);

        // Handle logo upload

        if ($request->hasFile('logo')) {
            $validatedData['logo'] = $request->file('logo')->store('images', 'public');
        }


        // Handle logo2 upload
        if ($request->hasFile('logo2')) {
            $validatedData['logo2'] = $request->file('logo2')->store('images', 'public');
        }

        // Mettre à jour les attributs de l'entreprise
        $company->update($validatedData);

        // Si la compagnie vient d'être désactivée, déconnecter ses utilisateurs
        if (isset($validatedData['disabled']) && $validatedData['disabled'] != 0) {
            $this->invalidateSessionsForCompany($company->id);
        }

        // Redirection avec un message de succès
        return redirect()->route('companies.index', $locale)->with('success', 'Company updated successfully.');
    }

    public function destroy($locale, $id)
    {
        $company = Company::findOrFail($id);
        $company->delete();

        return redirect()->route('companies.index', $locale)->with('success', 'Company deleted successfully.');
    }
    /**
     * Génère une référence aléatoire unique.
     *
     * @return string
     */
    protected function generateUniqueRef(): string
    {
        do {
            // Générer une chaîne aléatoire de 12 caractères
            $ref = Str::random(12);
        } while (User::where('ref', $ref)->exists()); // Vérifier l'unicité

        return $ref;
    }

    /**
     * updateParentCompany
     */
    public function updateParentCompany($group_companies)
    {
        $new_group_companies = [];
        foreach ($group_companies as $group_company)
        {
            $group_company->parent_company = new Company();
            foreach ($group_company->companies ?? [] as $company)
            {
                if ($company->is_parent_company)
                {
                    $group_company->parent_company = $company;
                    break;
                }
            }
            $new_group_companies[] = $group_company;
        }
        return $new_group_companies;
    }

    /**
     * Mettre les compagnies sélectionnées en mode maintenance (problème technique)
     */
    public function enableMaintenanceAll($locale, Request $request)
    {
        $companyIds = $request->input('company_ids', []);

        if (!empty($companyIds)) {
            Company::whereIn('id', $companyIds)->update(['disabled' => 2]);

            // Déconnecter les utilisateurs des compagnies désactivées
            $this->invalidateSessionsForCompanyIds($companyIds);
        }

        return redirect()->route('companies.index', $locale)
            ->with('success', __('company.maintenance_mode_enabled'));
    }

    /**
     * Réactiver les compagnies sélectionnées (désactiver le mode maintenance)
     */
    public function disableMaintenanceAll($locale, Request $request)
    {
        $companyIds = $request->input('company_ids', []);

        if (!empty($companyIds)) {
            Company::whereIn('id', $companyIds)->update(['disabled' => 0]);
        }

        return redirect()->route('companies.index', $locale)
            ->with('success', __('company.maintenance_mode_disabled'));
    }

    /**
     * Invalider les sessions de tous les utilisateurs des compagnies désactivées
     * (sauf strainer1)
     */
    protected function invalidateSessionsForDisabledCompanies(): void
    {
        $this->invalidateSessionsForCompanyIds(
            Company::where('disabled', '!=', 0)->pluck('id')->toArray()
        );
    }

    /**
     * Invalider les sessions des utilisateurs d'une compagnie spécifique
     */
    protected function invalidateSessionsForCompany(int $companyId): void
    {
        $this->invalidateSessionsForCompanyIds([$companyId]);
    }

    /**
     * Supprimer les sessions en base de données pour les utilisateurs des compagnies données
     * (sauf strainer1)
     */
    protected function invalidateSessionsForCompanyIds(array $companyIds): void
    {
        if (empty($companyIds)) {
            return;
        }

        // Récupérer les IDs des utilisateurs à déconnecter (sauf strainer1 et administrator)
        $userIds = User::whereIn('company_id', $companyIds)
            ->whereNotIn('username', ['strainer1', 'administrator'])
            ->where('is_deleted', 0)
            ->pluck('id')
            ->toArray();

        if (empty($userIds)) {
            return;
        }

        // Si sessions stockées en base de données
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->whereIn('user_id', $userIds)
                ->delete();
        }

        // Si sessions stockées en fichier, on supprime les fichiers
        // (Le middleware CheckCompanyDisabled les déconnectera à la prochaine requête)
    }
}
