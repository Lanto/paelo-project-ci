<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingActivity;
use App\Models\MeetingReport;
use App\Models\MeetingTheme;
use App\Models\User;
use App\Models\Department;
use App\Models\Subdepartment;
use App\Models\Location;
use App\Models\Employer;
use App\Models\Work;
use App\Models\Section;
use App\Models\Team;
use App\Models\EmployeCategory;
use App\Models\PlaceOfBirth;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MeetingReportController extends Controller
{
    /**
     * Show the form for creating a new meeting report.
     */
    public function create(Request $request, string $locale)
    {
        $data = array();

        $category_id = $request->category_id ?? 10000000;

        // Nettoyer la session des utilisateurs sélectionnés quand on crée un nouveau rapport
        // Cela évite que les utilisateurs sélectionnés précédemment persistent
        session()->forget("users_in_group_meeting_report");

        // Récupérer les utilisateurs sélectionnés depuis la session pour afficher le nombre
        $users_in_group_id = session()->get("users_in_group_meeting_report", []);
        $users_in_group_count = count($users_in_group_id);

        // Récupérer les meetings, activités et thèmes
        $meetings = Meeting::orderBy('meeting_name')->get();
        $activities = MeetingActivity::orderBy('meeting_activity_name')->get();
        $themes = MeetingTheme::orderBy('theme')->get();

        // Vérifier si l'utilisateur est superformateur (role_id = 1)
        $is_superformateur = $this->user->role_user && $this->user->role_user->role_id == 1;

        $meeting_reports = MeetingReport::with(['meeting', 'activity', 'users', 'creator', 'themes'])
            ->where(function($query) {
                $query->where('is_archived', 0)
                      ->orWhereNull('is_archived');
            })
            ->when(!$is_superformateur, function($query) {
                // Si l'utilisateur n'est pas superformateur, filtrer pour afficher uniquement ses rapports
                $query->where('created_by', auth()->id());
            })
            ->orderByDesc('meeting_date')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        $data['meetings'] = $meetings;
        $data['activities'] = $activities;
        $data['themes'] = $themes;
        $data['category_id'] = $category_id;
        $data['users_in_group_count'] = $users_in_group_count;
        $data['meeting_reports'] = $meeting_reports;

        return view('meeting_reports.create', $data);
    }

    /**
     * Show the form for selecting participants.
     */
    public function select_participants(Request $request, string $locale)
    {
        $data = array();

        $category_id = $request->category_id ?? 10000000;
        $department_id = $request->department_id;
        $subdepartment_id = $request->subdepartment_id;
        $location_id = $request->location_id;
        $employer_id = $request->employer_id;
        $work_id = $request->work_id;
        $section_id = $request->section_id;
        $team_id = $request->team_id;
        $employee_category_id = $request->employee_category_id;
        $birth_place_id = $request->birth_place_id;
        $minority = $request->minority;
        $gender = $request->gender;
        $language_id = $request->language_id;
        $work_status = $request->work_status;

        // Vérifier que les données du formulaire sont en session
        $meeting_report_data = session()->get('meeting_report_data');
        if (!$meeting_report_data) {
            return redirect()
                ->route('meeting-reports.create', [$locale, 'category_id' => $category_id])
                ->with('error', __('meeting_reports.session_expired'));
        }

        // Récupérer les utilisateurs sélectionnés depuis la session (uniquement les superviseurs)
        $users_in_group_id = session()->get("users_in_group_meeting_report", []);
        $users_in_group = User::select('users.id', 'users.lname', 'users.fname', 'users.ref', 'users.nas', 'users.uid')
            ->join('users_roles', 'users.id', '=', 'users_roles.user_id')
            ->where('users_roles.role_id', 2) // role_id 2 = Supervisor
            ->whereIn('users.id', $users_in_group_id)
            ->get();

        // Utilisateurs disponibles - uniquement les superviseurs (role_id = 2)
        $qb_available_users = User::select('users.id', 'users.lname', 'users.fname', 'users.ref', 'users.nas', 'users.uid')
            ->join('users_roles', 'users.id', '=', 'users_roles.user_id')
            ->where('users_roles.role_id', 2); // role_id 2 = Supervisor
        $qb_available_users = $qb_available_users->where('users.company_id', $this->company->id);
        $qb_available_users = $qb_available_users->where('users.status', '>=', 1);
        $qb_available_users = $qb_available_users->whereNotIn('users.id', $users_in_group_id);
        $qb_available_users = $department_id ? $qb_available_users->where('users.department_id', $department_id) : $qb_available_users;
        $qb_available_users = $subdepartment_id ? $qb_available_users->where('users.subdepartment_id', $subdepartment_id) : $qb_available_users;
        $qb_available_users = $location_id ? $qb_available_users->where('users.location_id', $location_id) : $qb_available_users;
        $qb_available_users = $employer_id ? $qb_available_users->where('users.employer_id', $employer_id) : $qb_available_users;
        $qb_available_users = $work_id ? $qb_available_users->where('users.work_id', $work_id) : $qb_available_users;
        $qb_available_users = $section_id ? $qb_available_users->where('users.section_id', $section_id) : $qb_available_users;
        $qb_available_users = $team_id ? $qb_available_users->where('users.team_id', $team_id) : $qb_available_users;
        $qb_available_users = $employee_category_id ? $qb_available_users->where('users.employe_category_id', $employee_category_id) : $qb_available_users;
        $qb_available_users = $birth_place_id ? $qb_available_users->where('users.place_of_birth_id', $birth_place_id) : $qb_available_users;
        $qb_available_users = $minority !== null ? $qb_available_users->where('users.minority', $minority) : $qb_available_users;
        $qb_available_users = $gender ? $qb_available_users->where('users.sex', $gender) : $qb_available_users;
        $qb_available_users = $language_id ? $qb_available_users->where('users.lang', $language_id) : $qb_available_users;
        $qb_available_users = $work_status ? $qb_available_users->where('users.job_status', $work_status) : $qb_available_users;
        $available_users = $qb_available_users->orderBy('lname')->get();

        // Récupérer les listes pour les filtres
        $departments = Department::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $subdepartments = Subdepartment::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $locations = Location::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $employers = Employer::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $works = Work::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $sections = Section::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $teams = Team::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $employeeCategories = EmployeCategory::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $birthPlaces = PlaceOfBirth::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $groups = Group::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        
        // Langues disponibles
        $languages = collect([
            (object) ['id' => 'fr', 'name' => 'Français'],
            (object) ['id' => 'en', 'name' => 'English'],
            (object) ['id' => 'pt', 'name' => 'Português'],
            (object) ['id' => 'es', 'name' => 'Español'],
        ]);

        // Récupérer les meetings et activités pour affichage
        $meeting = Meeting::find($meeting_report_data['meeting_id']);
        $activity = MeetingActivity::find($meeting_report_data['meeting_activity_id']);

        $data['users_in_group'] = $users_in_group;
        $data['available_users'] = $available_users;
        $data['departments'] = $departments;
        $data['subdepartments'] = $subdepartments;
        $data['locations'] = $locations;
        $data['employers'] = $employers;
        $data['works'] = $works;
        $data['sections'] = $sections;
        $data['teams'] = $teams;
        $data['employeeCategories'] = $employeeCategories;
        $data['birthPlaces'] = $birthPlaces;
        $data['languages'] = $languages;
        $data['groups'] = $groups;
        $data['department_id'] = $department_id;
        $data['subdepartment_id'] = $subdepartment_id;
        $data['location_id'] = $location_id;
        $data['employer_id'] = $employer_id;
        $data['work_id'] = $work_id;
        $data['section_id'] = $section_id;
        $data['team_id'] = $team_id;
        $data['employee_category_id'] = $employee_category_id;
        $data['birth_place_id'] = $birth_place_id;
        $data['minority'] = $minority;
        $data['gender'] = $gender;
        $data['language_id'] = $language_id;
        $data['work_status'] = $work_status;
        $data['category_id'] = $category_id;
        $data['meeting_report_data'] = $meeting_report_data;
        $data['meeting'] = $meeting;
        $data['activity'] = $activity;

        return view('meeting_reports.select-participants', $data);
    }

    /**
     * Store form data temporarily and redirect to select participants.
     */
    public function store(Request $request, string $locale)
    {
        $validated = $request->validate([
            'meeting_id' => ['required', 'exists:meetings,id'],
            'meeting_activity_id' => ['required', 'exists:meeting_activities,id'],
            'meeting_date' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:0'],
            'attachment' => ['nullable', 'file', 'max:10240'], // 10MB max
            'theme_ids' => ['nullable', 'array'],
            'theme_ids.*' => ['exists:meeting_themes,id'],
        ]);

        // Gérer l'upload du fichier
        $attachment_path = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachment_path = $file->store('meeting_reports', 'public');
        }

        // Nettoyer la session des utilisateurs sélectionnés précédemment
        // pour commencer avec une liste vide pour ce nouveau rapport
        session()->forget("users_in_group_meeting_report");

        // Stocker les données en session
        session()->put('meeting_report_data', [
            'meeting_id' => $validated['meeting_id'],
            'meeting_activity_id' => $validated['meeting_activity_id'],
            'meeting_date' => $validated['meeting_date'],
            'duration_minutes' => $validated['duration_minutes'],
            'attachment_path' => $attachment_path,
            'theme_ids' => $validated['theme_ids'] ?? [],
            'category_id' => $request->category_id ?? 10000000,
        ]);

        return redirect()
            ->route('meeting-reports.select-participants', [$locale, 'category_id' => $request->category_id ?? 10000000]);
    }

    /**
     * Store the final meeting report with participants.
     */
    public function store_final(Request $request, string $locale)
    {
        // Récupérer les données depuis la session
        $meeting_report_data = session()->get('meeting_report_data');
        
        if (!$meeting_report_data) {
            return redirect()
                ->route('meeting-reports.create', [$locale, 'category_id' => $request->category_id ?? 10000000])
                ->with('error', __('meeting_reports.session_expired'));
        }

        // Créer le rapport de réunion
        $meeting_report = MeetingReport::create([
            'meeting_id' => $meeting_report_data['meeting_id'],
            'meeting_activity_id' => $meeting_report_data['meeting_activity_id'],
            'meeting_date' => $meeting_report_data['meeting_date'],
            'duration_minutes' => $meeting_report_data['duration_minutes'],
            'attachment_path' => $meeting_report_data['attachment_path'],
            'created_by' => auth()->id(),
        ]);

        // Récupérer les participants depuis la session
        $users_in_group_id = session()->get("users_in_group_meeting_report", []);
        
        // Attacher les utilisateurs au rapport
        if (!empty($users_in_group_id)) {
            $meeting_report->users()->attach($users_in_group_id);
        }

        // Attacher les thèmes au rapport
        if (!empty($meeting_report_data['theme_ids'])) {
            $meeting_report->themes()->attach($meeting_report_data['theme_ids']);
        }

        // Nettoyer la session
        session()->forget("users_in_group_meeting_report");
        session()->forget("meeting_report_data");

        return redirect()
            ->route('meeting-reports.create', [$locale, 'category_id' => $meeting_report_data['category_id']])
            ->with('success', __('meeting_reports.created'));
    }

    /**
     * Store temporary participants selection (add/remove)
     */
    public function store_temporary(Request $request, string $locale)
    {
        $action = $request->action ?? '';
        $available_users = $request->available_users ?? [];
        $users_in_group = $request->users_in_group ?? [];
        $group_id = $request->group_id ?? false;

        $users_in_group_existing = session()->get("users_in_group_meeting_report", []);

        // Gérer l'ajout d'un groupe d'utilisateurs
        if ($group_id) {
            $group = Group::find($group_id);
            if ($group) {
                $user_ids = [];
                foreach ($group->users as $user_grp) {
                    if (!in_array($user_grp->id, $users_in_group_existing)) {
                        $user_ids[] = $user_grp->id;
                    }
                }
                $users_in_group_existing = array_merge($users_in_group_existing, $user_ids);
            }
        } elseif ($action === 'add' && !empty($available_users)) {
            // Ajouter les utilisateurs sélectionnés
            foreach ($available_users as $user_id) {
                if (!in_array($user_id, $users_in_group_existing)) {
                    $users_in_group_existing[] = $user_id;
                }
            }
        } elseif ($action === 'remove' && !empty($users_in_group)) {
            // Retirer les utilisateurs sélectionnés
            $users_in_group_existing = array_diff($users_in_group_existing, $users_in_group);
            $users_in_group_existing = array_values($users_in_group_existing);
        }

        session()->put("users_in_group_meeting_report", $users_in_group_existing);

        return redirect()
            ->route('meeting-reports.select-participants', [
                $locale,
                'category_id' => $request->category_id ?? 10000000,
                'department_id' => $request->department_id,
                'subdepartment_id' => $request->subdepartment_id,
                'location_id' => $request->location_id,
                'employer_id' => $request->employer_id,
                'work_id' => $request->work_id,
                'section_id' => $request->section_id,
                'team_id' => $request->team_id,
                'employee_category_id' => $request->employee_category_id,
                'birth_place_id' => $request->birth_place_id,
                'minority' => $request->minority,
                'gender' => $request->gender,
                'language_id' => $request->language_id,
                'work_status' => $request->work_status,
            ]);
    }


    /**
     * Display the archive of all meeting reports.
     */
    public function archive(Request $request, string $locale)
    {
        $data = array();

        $category_id = $request->category_id ?? 10000000;

        // Vérifier si l'utilisateur est superformateur (role_id = 1)
        $is_superformateur = $this->user->role_user && $this->user->role_user->role_id == 1;

        // Récupérer tous les meeting reports archivés avec pagination
        $meeting_reports = MeetingReport::with(['meeting', 'activity', 'users', 'creator'])
            ->where('is_archived', 1)
            ->when(!$is_superformateur, function($query) {
                // Si l'utilisateur n'est pas superformateur, filtrer pour afficher uniquement ses rapports
                $query->where('created_by', auth()->id());
            })
            ->orderByDesc('meeting_date')
            ->orderByDesc('created_at')
            ->paginate(20);

        $data['category_id'] = $category_id;
        $data['meeting_reports'] = $meeting_reports;

        return view('meeting_reports.archive', $data);
    }

    /**
     * Archive a meeting report.
     */
    public function archive_item(Request $request, string $locale, int $id)
    {
        $meeting_report = MeetingReport::findOrFail($id);
        $meeting_report->is_archived = 1;
        $meeting_report->save();

        return redirect()
            ->route('meeting-reports.create', [$locale, 'category_id' => $request->category_id ?? 10000000])
            ->with('success', __('meeting_reports.archived'));
    }
}

