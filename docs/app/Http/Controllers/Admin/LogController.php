<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LogController extends Controller
{
    public function index(Request $request)
    {
        // Récupérer les paramètres de filtrage
        $userId = $request->get('user_id');
        $activityType = $request->get('activity_type');
        $startDate = $request->get('start_date');
        
        // Construire la requête de base
        $query = Logs::where('company_id', Auth::user()->company_id);
        
        // Appliquer les filtres
        if ($userId) {
            $query->where('user_id', $userId);
        }
        
        if ($activityType) {
            $query->where('activity_type', $activityType);
        }
        
        if ($startDate) {
            $query->whereDate('time', $startDate);
        }
        
        // Récupérer les logs avec pagination
        $logs = $query->orderBy('time', 'desc')->paginate(15);
        
        // Récupérer tous les utilisateurs pour le filtre
        $users = User::where('company_id', Auth::user()->company_id)
            ->orderBy('fname', 'asc')
            ->orderBy('lname', 'asc')
            ->get();

        return view('admin.logs.index', compact('logs', 'users'));
    }

    /**
     * Récupérer les logs filtrés via AJAX
     */
    public function getFilteredLogs(Request $request)
    {
        $userId = $request->get('user_id');
        $activityType = $request->get('activity_type');
        $startDate = $request->get('start_date');
        
        // Construire la requête de base
        $query = Logs::where('company_id', Auth::user()->company_id);
        
        // Appliquer les filtres
        if ($userId) {
            $query->where('user_id', $userId);
        }
        
        if ($activityType) {
            $query->where('activity_type', $activityType);
        }
        
        if ($startDate) {
            $query->whereDate('time', $startDate);
        }
        
        // Récupérer les logs avec pagination
        $logs = $query->with('user')->orderBy('time', 'desc')->paginate(15);
        
        return response()->json([
            'logs' => $logs,
            'html' => view('admin.logs.partials.logs-table', compact('logs'))->render()
        ]);
    }
}