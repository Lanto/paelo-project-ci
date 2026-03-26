<?php

namespace App\Http\Controllers\Inspection;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Inspection;
use App\Models\User;
use App\Models\UserInspection;
use Illuminate\Http\Request;

class InspectionAssignController extends Controller
{
    /**
     * Display list of users for assignment
     */
    public function users(Request $request, $locale)
    {
        $data = array();

        $request_data = $request->all();
        $this->request_data = $request_data;
        $parameters = $request_data;
        $parameters['locale'] = $locale;

        $paginate = $this->setting->paginate;
        $users_qb = User::where('company_id', $this->company->id);
        if (auth()->user()->role_user->role->id == 6) {
            $users_qb->where('employer_id', auth()->user()->employer_id);
        }
        $this->set_qb('uid', 'users.uid', 'like', $users_qb);
        $this->set_qb('nas', 'users.nas', 'like', $users_qb);
        $this->set_qb('fname', 'users.fname', 'like', $users_qb);
        $this->set_qb('lname', 'users.lname', 'like', $users_qb);
        $this->set_qb('username', 'users.username', 'like', $users_qb);
        $this->set_qb('department_id', 'users.department_id', '=', $users_qb);
        $this->set_qb('user_status', 'users.status', '=', $users_qb);
        $users = $users_qb->paginate($paginate);

        $data['users'] = $users;
        $data['user_status'] = [0 => __('users.inactive'), 1 => __('users.active')];
        $data['departments'] = Department::where('company_id', $this->company->id)->get();
        $data['parameters'] = $parameters;
        $data['locale'] = $locale;

        return view('inspection.assign-users.users', $data);
    }

    /**
     * View user inspections assignment
     */
    public function view(Request $request, $locale)
    {
        $data = array();

        $id = $request->id;
        $user = User::find($id);
        if ($user) {
            $this->check_company($user);
            $data["user"] = $user;
            $data["user_inspections"] = $user->user_inspections()
                ->with('inspection')
                ->whereIn('id', function ($query) use ($user) {
                    $query->selectRaw('MAX(id)')
                        ->from('user_inspections')
                        ->where('user_id', $user->id)
                        ->whereNull('deleted_at')
                        ->groupBy('inspection_id');
                })
                ->where(function ($query) {
                    $query->whereNotNull('expiration_date')
                        ->orWhere('expiration_date', '>=', now());
                })
                ->get();
            $data["locale"] = $locale;

            $data['is_assign'] = true;
        } else {
            $this->not_found();
        }
        return view('inspection.assign-users.view', $data);
    }

    /**
     * Store inspection assignment to user
     */
    public function store(Request $request, $locale)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            'inspection_id' => 'required|exists:inspections,id',
            'periodicity' => 'required|in:1,3',
        ]);

        // Check if already assigned
        $existing = UserInspection::where('user_id', $validatedData['user_id'])
            ->where('inspection_id', $validatedData['inspection_id'])
            ->where('expiration_date', '>=', now())
            ->whereNull('deleted_at')
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', __('inspection.already_assigned'));
        }

        $userInspection = new UserInspection();
        $userInspection->user_id = $validatedData['user_id'];
        $userInspection->inspection_id = $validatedData['inspection_id'];
        $userInspection->periodicity = $validatedData['periodicity'];
        $userInspection->expiration_date = now()->addMonths((int)$validatedData['periodicity'])->toDateString();
        $userInspection->assigned_date = now();
        $userInspection->status = 'Assigned';
        $userInspection->company_id = $this->company->id;
        $userInspection->save();

        return redirect()->back()->with('success', __('inspection.assigned_successfully'));
    }

    /**
     * Remove inspection assignment from user
     */
    public function destroy(Request $request, $locale, $id)
    {
        $userInspection = UserInspection::with('user')->find($id);
        if ($userInspection) {
            $this->check_company($userInspection->user);
            $userInspection->delete();
            return redirect()->back()->with('success', __('inspection.unassigned_successfully'));
        }
        return redirect()->back()->with('error', __('inspection.not_found'));
    }
}
