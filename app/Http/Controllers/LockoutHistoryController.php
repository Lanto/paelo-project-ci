<?php

namespace App\Http\Controllers;

use App\Models\LockoutHistory;
use Illuminate\Http\Request;

class LockoutHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = LockoutHistory::with('user')->latest('date');
        
        // Filtrage par action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        
        // Filtrage par objet
        if ($request->filled('object')) {
            $query->where('object', $request->object);
        }
        
        $lockoutHistories = $query->paginate(env('PAGINATION_DEFAULT_LIMIT', 15));
        
        return view('lockout_histories.index', compact('lockoutHistories'));
    }
}
