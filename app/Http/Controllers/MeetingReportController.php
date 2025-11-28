<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingActivity;
use App\Models\MeetingReport;
use App\Models\User;
use App\Models\Department;
use App\Models\Subdepartment;
use App\Models\Location;
use App\Models\Employer;
use App\Models\Work;
use App\Models\Section;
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

        // Récupérer les utilisateurs sélectionnés depuis la session pour afficher le nombre
        $users_in_group_id = session()->get("users_in_group_meeting_report", []);
        $users_in_group_count = count($users_in_group_id);

        // Récupérer les meetings et activités
        $meetings = Meeting::orderBy('meeting_name')->get();
        $activities = MeetingActivity::orderBy('meeting_activity_name')->get();

        $meeting_reports = MeetingReport::with(['meeting', 'activity', 'users', 'creator'])
            ->where(function($query) {
                $query->where('is_archived', 0)
                      ->orWhereNull('is_archived');
            })
            ->orderByDesc('meeting_date')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        $data['meetings'] = $meetings;
        $data['activities'] = $activities;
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

        // Vérifier que les données du formulaire sont en session
        $meeting_report_data = session()->get('meeting_report_data');
        if (!$meeting_report_data) {
            return redirect()
                ->route('meeting-reports.create', [$locale, 'category_id' => $category_id])
                ->with('error', __('meeting_reports.session_expired'));
        }

        // Récupérer les utilisateurs sélectionnés depuis la session
        $users_in_group_id = session()->get("users_in_group_meeting_report", []);
        $users_in_group = User::select('id', 'lname', 'fname', 'ref', 'nas', 'uid')
            ->whereIn('id', $users_in_group_id)
            ->get();

        // Utilisateurs disponibles
        $qb_available_users = User::select('users.id', 'users.lname', 'users.fname', 'users.ref', 'users.nas', 'users.uid');
        $qb_available_users = $qb_available_users->where('users.company_id', $this->company->id);
        $qb_available_users = $qb_available_users->where('users.status', '>=', 1);
        $qb_available_users = $qb_available_users->whereNotIn('users.id', $users_in_group_id);
        $qb_available_users = $department_id ? $qb_available_users->where('users.department_id', $department_id) : $qb_available_users;
        $qb_available_users = $subdepartment_id ? $qb_available_users->where('users.subdepartment_id', $subdepartment_id) : $qb_available_users;
        $qb_available_users = $location_id ? $qb_available_users->where('users.location_id', $location_id) : $qb_available_users;
        $qb_available_users = $employer_id ? $qb_available_users->where('users.employer_id', $employer_id) : $qb_available_users;
        $qb_available_users = $work_id ? $qb_available_users->where('users.work_id', $work_id) : $qb_available_users;
        $qb_available_users = $section_id ? $qb_available_users->where('users.section_id', $section_id) : $qb_available_users;
        $available_users = $qb_available_users->orderBy('lname')->get();

        // Récupérer les listes pour les filtres
        $departments = Department::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $subdepartments = Subdepartment::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $locations = Location::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $employers = Employer::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $works = Work::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
        $sections = Section::where('company_id', $this->company->id)->orWhereNull('company_id')->get();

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
        $data['department_id'] = $department_id;
        $data['subdepartment_id'] = $subdepartment_id;
        $data['location_id'] = $location_id;
        $data['employer_id'] = $employer_id;
        $data['work_id'] = $work_id;
        $data['section_id'] = $section_id;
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
        ]);

        // Gérer l'upload du fichier
        $attachment_path = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachment_path = $file->store('meeting_reports', 'public');
        }

        // Stocker les données en session
        session()->put('meeting_report_data', [
            'meeting_id' => $validated['meeting_id'],
            'meeting_activity_id' => $validated['meeting_activity_id'],
            'meeting_date' => $validated['meeting_date'],
            'duration_minutes' => $validated['duration_minutes'],
            'attachment_path' => $attachment_path,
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
        $result_qrcode = $request->result_qrcode ?? '';

        $users_in_group_existing = session()->get("users_in_group_meeting_report", []);

        if ($action === 'add' && !empty($available_users)) {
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

        // Gérer le scan QR code
        if ($result_qrcode) {
            $user = User::where('company_id', $this->company->id)
                ->where(function($query) use ($result_qrcode) {
                    $query->where('uid', $result_qrcode)
                        ->orWhere('id', $result_qrcode);
                })
                ->first();

            if ($user && !in_array($user->id, $users_in_group_existing)) {
                $users_in_group_existing[] = $user->id;
            }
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
            ]);
    }

    /**
     * Scan QR code for participant selection
     */
    public function scan_qrcode(Request $request, string $locale)
    {
        $result_qrcode = $request->result_qrcode ?? '';

        $user = User::where('company_id', $this->company->id)
            ->where(function($query) use ($result_qrcode) {
                $query->where('uid', $result_qrcode)
                    ->orWhere('id', $result_qrcode);
            })
            ->first();

        if ($user) {
            return response()->json([
                'user_id' => $user->id,
                'user_name' => $user->fname . ' ' . $user->lname . ' [' . $user->uid . ']',
            ]);
        }

        return response()->json([
            'user_id' => null,
            'user_name' => null,
        ]);
    }

    /**
     * Display the archive of all meeting reports.
     */
    public function archive(Request $request, string $locale)
    {
        $data = array();

        $category_id = $request->category_id ?? 10000000;

        // Récupérer tous les meeting reports archivés avec pagination
        $meeting_reports = MeetingReport::with(['meeting', 'activity', 'users', 'creator'])
            ->where('is_archived', 1)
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

