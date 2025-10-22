<?php

namespace App\Http\Controllers\LibraryVideo;

use App\Http\Controllers\Controller;
use App\Models\LibraryVideoHistory;
use App\Models\UserTraining;
use App\Models\Category;
use Illuminate\Http\Request;

class LibraryVideoHistoryController extends Controller
{
    /**
     * Affiche l'historique des vidéos avec pagination et filtres.
     */
    public function list(Request $request)
    {
        $company_id = $this->company->id ?? auth()->user()->company_id ?? $request->company_id;

        $query = LibraryVideoHistory::query()
            ->join('library_video', 'library_video.id', '=', 'library_video_history.library_video_id')
            ->leftJoin('users', 'users.id', '=', 'library_video_history.user_id')
            ->where('library_video.company_id', $company_id)
            ->select('library_video_history.*'); // IMPORTANT

        if ($request->filled('video_name')) {
            $query->where('library_video.name', 'like', '%' . $request->video_name . '%');
        }

        if ($request->filled('user_name')) {
            $query->where('users.name', 'like', '%' . $request->user_name . '%');
        }

        if ($request->filled('matricule')) {
            $query->where('users.matricule', 'like', '%' . $request->matricule . '%');
        }

        if ($request->filled('date')) {
            $query->whereDate('library_video_history.date', $request->date);
        }

        // on peut toujours eager-loader les relations si on a bien sélectionné les colonnes du model
        $history = $query->with(['video', 'user'])->orderBy('library_video_history.date', 'desc')->paginate(5);

        return view('libraryvideo.history', compact('history'));
    }
}
