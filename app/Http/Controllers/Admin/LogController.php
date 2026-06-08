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
        
        // Paramètres de recherche par colonne
        $searchId = $request->get('search_id');
        $searchDate = $request->get('search_date');
        $searchUser = $request->get('search_user');
        $searchActivity = $request->get('search_activity');
        $searchComment = $request->get('search_comment');
        
        // Construire la requête de base
        $query = Logs::where('company_id', Auth::user()->company_id);
        
        // Appliquer les filtres principaux
        if ($userId) {
            $query->where('user_id', $userId);
        }
        
        if ($activityType) {
            $query->where('activity_type', $activityType);
        }
        
        if ($startDate) {
            $query->whereDate('time', $startDate);
        }
        
        // Appliquer les recherches par colonne
        if ($searchId) {
            $query->where('id', 'like', "%{$searchId}%");
        }
        
        if ($searchDate) {
            $query->where('time', 'like', "%{$searchDate}%");
        }
        
        if ($searchUser) {
            $query->whereHas('user', function ($q) use ($searchUser) {
                $q->where('fname', 'like', "%{$searchUser}%")
                  ->orWhere('lname', 'like', "%{$searchUser}%");
            });
        }
        
        if ($searchActivity) {
            // Chercher par le texte de l'activité (trouver les clés correspondantes)
            $matchingTypes = collect(Logs::getActivityTypes())
                ->filter(fn($label) => str_contains(strtolower($label), strtolower($searchActivity)))
                ->keys()
                ->toArray();
            
            if (!empty($matchingTypes)) {
                $query->whereIn('activity_type', $matchingTypes);
            } else {
                $query->whereRaw('1 = 0'); // Aucun résultat si pas de match
            }
        }
        
        if ($searchComment) {
            $query->where('comment', 'like', "%{$searchComment}%");
        }
        
        // Récupérer les logs avec pagination
        $logs = $query->orderBy('time', 'desc')->paginate(50);
        
        // Récupérer tous les utilisateurs pour le filtre
        $users = User::where('company_id', Auth::user()->company_id)
            ->where('is_deleted', 0)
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