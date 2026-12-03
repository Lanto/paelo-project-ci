<?php

namespace App\Http\Controllers\LibraryVideo;

use App\Http\Controllers\AppController;
use App\Http\Controllers\Controller;
use App\Models\LibraryVideo;
use App\Models\LibraryVideoHistory;
use App\Models\Category;
use App\Models\UserTraining;
use App\Models\Department;
use App\Models\Work;
use App\Services\LogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use \Carbon\Carbon;

class VideoLibraryController extends Controller
{
    /**
     * Affiche la liste des vidéos de formation dans la bibliothèque.
     */
    public function index(Request $request, $locale, $category_id)
    {
        $category = Category::findOrFail($category_id);
        $departments = Department::where('company_id', $this->company->id)->get();
        $jobs = Work::where('company_id', $this->company->id)->get();

        // Récupère les formations utilisateur associées à la catégorie
        $userTrainings = UserTraining::where('user_id', $this->user->id)
            ->where('company_id', $this->company->id)
            ->where('category_id', $category_id)
            ->get()
            ->map(function ($userTraining) {
                $userTraining->training->image = $this->unserialize($userTraining->training->image);
                $trackRecordDuration = $userTraining->track_records->sum('duration');
                $userTraining->track_record_duration_second = $trackRecordDuration;
                $userTraining->track_record_duration = $this->sec_to_time_full($trackRecordDuration);
                $completionInfo = AppController::completed_info($userTraining);
                $userTraining->is_completed = $completionInfo['completed'];
                $userTraining->date = $completionInfo['date'];
                return $userTraining;
            });

        // Construction de la requête pour récupérer les vidéos filtrées
        $query = LibraryVideo::query();
        $query->where('company_id', auth()->user()->company_id);

        // Filtres dynamiques
        if ($request->filled('videoName')) {
            $query->where('name', 'like', '%' . $request->videoName . '%');
        }
        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }
        if ($request->filled('job')) {
            $query->where('work_id', $request->job);
        }
        if ($request->filled('creationDate')) {
            $query->whereDate('date_creation', $request->creationDate);
        }

        // ✅ Tri robuste : NULL à la fin, puis par display_order, puis par id pour stabilité
        $query->orderByRaw('CAST(display_order AS UNSIGNED) ASC');

        // Chargement par lots (défilement infini, sans pagination)
        $batchSize = 12;
        $offset = max(0, (int) $request->query('offset', 0));

        // Récupère et transforme les vidéos du lot courant (batchSize + 1 pour savoir s'il en reste)
        $libraryVideos = $query->with(['department', 'work'])->skip($offset)->take($batchSize + 1)->get();
        $hasMore = $libraryVideos->count() > $batchSize;
        $libraryVideos = $libraryVideos->take($batchSize)->map(function ($video) {
            $video->filename = empty($video->filename) ? $video->url : Storage::url($video->filename);
            $video->url = $this->getYouTubeEmbedUrl($video->url);
            return $video;
        });

        $nextOffset = $offset + $libraryVideos->count();

        // Requête AJAX : renvoie uniquement les cartes du lot suivant
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => view('libraryvideo._cards', ['libraryVideo' => $libraryVideos])->render(),
                'has_more' => $hasMore,
                'next_offset' => $nextOffset,
            ]);
        }

        return view('libraryvideo.index', [
            'hasMore' => $hasMore,
            'nextOffset' => $nextOffset,
            'tutorial_video' => $this->get_tutorial_video($category, $locale),
            'category' => $category,
            'user_trainings' => $userTrainings,
            'departments' => $departments,
            'category_id' => $category_id,
            'jobs' => $jobs,
            'libraryVideo' => $libraryVideos,
        ]);
    }

    /**
     * Affiche le formulaire pour créer une nouvelle vidéo.
     */
    public function create($locale, $category_id)
    {
        $departments = Department::where('company_id', $this->company->id)->get();
        $jobs = Work::where('company_id', $this->company->id)->get();
        $category = Category::findOrFail($category_id);

        // Calculer la prochaine valeur d'ordre disponible pour cette compagnie
        $nextOrder = LibraryVideo::where('company_id', $this->company->id)->max('display_order') + 1;

        return view('libraryvideo.create', compact('departments', 'jobs', 'category', 'nextOrder'));
    }

    public function list(Request $request, $locale, $category_id)
    {
        // build base query with company filter
        $query = LibraryVideo::where('company_id', auth()->user()->company_id);

        // dynamic filters (similar to public index)
        if ($request->filled('videoName')) {
            $query->where('name', 'like', '%' . $request->videoName . '%');
        }
        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }
        if ($request->filled('job')) {
            $query->where('work_id', $request->job);
        }
        if ($request->filled('creationDate')) {
            $query->whereDate('date_creation', $request->creationDate);
        }

        // ✅ Tri avec gestion des NULL et stabilisation
        $query->orderByRaw('display_order IS NULL')
              ->orderBy('display_order', 'asc')
              ->orderBy('id', 'asc');

        // paginate results instead of pulling entire set
        $libraryVideos = $query->paginate(25);

        // keep full id list if some other logic needs it (arrows etc.)
        $video = LibraryVideo::where('company_id', auth()->user()->company_id)
            ->orderByRaw('display_order IS NULL')
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'asc')
            ->pluck('id');

        $departments = Department::where('company_id', $this->company->id)->get();
        $works = Work::where('company_id', $this->company->id)->get();
        $category = Category::findOrFail($category_id);

        return view('libraryvideo.liste', compact('departments', 'works', 'category', 'libraryVideos', 'video'));
    }

    /**
     * Stocke une nouvelle vidéo dans la bibliothèque.
     */
    public function store(Request $request, $locale, $category_id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'nullable|integer',
            'work_id' => 'nullable|integer',
            'date_creation' => 'nullable|date',
            'image' => 'nullable|image|max:20480',
            'video' => 'nullable|mimes:mp4,mov,ogg,qt|max:500000',
            'url' => 'nullable|string|max:512',
            'display_order' => 'required|integer|min:1',
        ]);

        // if date_creation missing use today (creation date)
        $validatedData['date_creation'] = $validatedData['date_creation'] ?? Carbon::now()->toDateString();

        $companyId = $this->company->id;
        $validatedData['company_id'] = $companyId;

        // ✅ Transaction pour éviter les conflits de display_order
        DB::transaction(function () use ($validatedData, $request, $companyId) {
            // Si display_order est utilisé, décaler les suivants (uniquement pour cette compagnie)
            if (LibraryVideo::where('company_id', $companyId)
                ->where('display_order', $validatedData['display_order'])
                ->exists()) {
                
                LibraryVideo::where('company_id', $companyId)
                    ->where('display_order', '>=', $validatedData['display_order'])
                    ->orderBy('display_order', 'desc')
                    ->get()
                    ->each(function ($video) {
                        $video->increment('display_order');
                    });
            }

            // Gestion des fichiers
            if ($request->hasFile('image')) {
                $validatedData['image'] = $request->file('image')->store('images', 'public');
            }
            if ($request->hasFile('video')) {
                $validatedData['filename'] = $request->file('video')->store('videos', 'public');
            }

            LibraryVideo::create($validatedData);
        });

        return redirect()->route('training-library_video.list', [
            'locale' => $locale,
            'category_id' => $category_id
        ])->with('success', __('messages.video_added_successfully'));
    }

    /**
     * Met à jour une vidéo existante dans la bibliothèque.
     */
    public function update(Request $request, $locale, $id)
    {
        $libraryVideo = LibraryVideo::findOrFail($id);
        $companyId = $this->company->id;
    
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'nullable|integer',
            'work_id' => 'nullable|integer',
            'date_creation' => 'nullable|date',
            'image' => 'nullable|image|max:20480',
            'video' => 'nullable|mimes:mp4,mov,ogg,qt|max:50000',
            'url' => 'nullable|string|max:512',
            'display_order' => 'nullable|integer|min:1',
        ]);
    
        // override date_creation to current day on update
        $validatedData['date_creation'] = Carbon::now()->toDateString();

        $validatedData['company_id'] = $companyId;
    
        // Gestion des fichiers image
        if ($request->hasFile('image')) {
            if ($libraryVideo->image) {
                Storage::delete('public/' . $libraryVideo->image);
            }
            $validatedData['image'] = $request->file('image')->store('images', 'public');
        }
    
        // Gestion des fichiers vidéo
        if ($request->hasFile('video')) {
            if ($libraryVideo->filename) {
                Storage::delete('public/' . $libraryVideo->filename);
            }
            $validatedData['filename'] = $request->file('video')->store('videos', 'public');
        }
    
        // Préserver les anciens fichiers s'ils ne sont pas modifiés
        $validatedData['filename'] = $validatedData['filename'] ?? $libraryVideo->filename;
        $validatedData['image'] = $validatedData['image'] ?? $libraryVideo->image;
    
        try {
            DB::transaction(function () use ($libraryVideo, $validatedData, $companyId) {
                // Si display_order change, gérer le swap
                if (isset($validatedData['display_order']) && 
                    $validatedData['display_order'] != $libraryVideo->display_order) {
                    
                    // Trouver la vidéo avec le même order (uniquement dans la même compagnie)
                    $existingVideo = LibraryVideo::where('company_id', $companyId)
                        ->where('display_order', $validatedData['display_order'])
                        ->where('id', '!=', $libraryVideo->id)
                        ->first();
    
                    if ($existingVideo) {
                        // Swap des orders
                        $existingVideo->update(['display_order' => $libraryVideo->display_order]);
                    }
                }
    
                // Mise à jour de la vidéo actuelle
                $libraryVideo->update($validatedData);
            });
    
            return redirect()->route('training-library_video.list', ['locale' => $locale])
                ->with('success', __('messages.video_updated_successfully'));
    
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la mise à jour de la vidéo : ' . $e->getMessage());
            return redirect()->back()->withErrors(['error_updating_video' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Récupère la vidéo tutorielle pour une catégorie.
     */
    protected function get_tutorial_video($category, $locale)
    {
        $videoField = "video_$locale";
        return Storage::url($category->$videoField ?? 'videos/default-category-tutorial-video.mp4');
    }

    public function destroy($locale, $id)
    {
        try {
            $libraryVideo = LibraryVideo::findOrFail($id);
            $category_id = $libraryVideo->category_id ?? 11; // ✅ Récupérer la catégorie de la vidéo

            // Supprimer les historiques associés
            LibraryVideoHistory::where('library_video_id', $id)->delete();

            // Supprimer les fichiers liés
            if ($libraryVideo->image) {
                Storage::delete('public/' . $libraryVideo->image);
            }
            if ($libraryVideo->filename) {
                Storage::delete('public/' . $libraryVideo->filename);
            }

            // Supprimer la vidéo
            $libraryVideo->delete();

            LogService::logVideothequeDeletion($libraryVideo, $this->user);

            // ✅ category_id dynamique au lieu de 11 en dur
            return redirect()->route('training-library_video.list', ['locale' => $locale, 'category_id' => $category_id])
                ->with('success', 'Vidéo supprimée avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('training-library_video.list', ['locale' => $locale, 'category_id' => $category_id ?? 11])
                ->with('error', 'Erreur lors de la suppression de la vidéo : ' . $e->getMessage());
        }
    }

    /**
     * Transforme une URL YouTube en URL d'intégration.
     */
    function getYouTubeEmbedUrl($url)
    {
        $patterns = [
            '/youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/watch\?.*&v=([a-zA-Z0-9_-]{11})/',
            '/youtu\.be\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                // ✅ Correction : suppression des espaces avant l'ID
                return 'https://www.youtube.com/embed/' . $matches[1];
            }
        }

        return $url;
    }

    public function saveHistory(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'library_video_id' => 'required|exists:library_video,id',
            'start_time' => 'required|integer',
            'stop_time' => 'required|integer',
            'date' => 'required|date',
            'duration' => 'required|integer',
        ]);

        $historique = new LibraryVideoHistory();
        $historique->user_id = $validated['user_id'];
        $historique->library_video_id = $validated['library_video_id'];
        $historique->start_time = $validated['start_time'];
        $historique->stop_time = $validated['stop_time'];
        $historique->date = $validated['date'];
        $historique->duration = $validated['duration'];
        $historique->save();

        return response()->json(['message' => 'Historique sauvegardé avec succès']);
    }

    /**
     * Réordonne une vidéo (swap display_order avec vidéo adjacente).
     */
    public function reorder(Request $request, $locale, $category_id, $id)
    {
        $request->validate(['direction' => 'required|in:up,down']);
        
        $companyId = auth()->user()->company_id;
        
        // Cast numérique pour la comparaison
        $currentVideo = LibraryVideo::where('company_id', $companyId)->findOrFail($id);
        $currentOrder = (int) $currentVideo->display_order;
        
        // Trouver la vidéo adjacente avec cast numérique
        $swapVideo = LibraryVideo::where('company_id', $companyId)
            ->whereRaw('CAST(display_order AS UNSIGNED) ' . 
                    ($request->direction === 'up' ? '<' : '>') . ' ?', [$currentOrder])
            ->orderByRaw('CAST(display_order AS UNSIGNED) ' . 
                        ($request->direction === 'up' ? 'DESC' : 'ASC'))
            ->first();
        
        if ($swapVideo) {
            $swapOrder = (int) $swapVideo->display_order;
            
            // Swap atomique avec cast explicite
            DB::transaction(function () use ($currentVideo, $swapVideo, $currentOrder, $swapOrder) {
                LibraryVideo::where('id', $currentVideo->id)
                    ->update(['display_order' => DB::raw($swapOrder)]);
                LibraryVideo::where('id', $swapVideo->id)
                    ->update(['display_order' => DB::raw($currentOrder)]);
            });
        }
        
        return redirect()->back()->with('success', __('message.order_updated'));
    }

    /**
     * Backwards compatibility helpers for the old move_up/move_down routes.
     */
    public function moveUp(Request $request, $locale, $category_id, $id)
    {
        $request->merge(['direction' => 'up']);
        return $this->reorder($request, $locale, $category_id, $id);
    }

    public function moveDown(Request $request, $locale, $category_id, $id)
    {
        $request->merge(['direction' => 'down']);
        return $this->reorder($request, $locale, $category_id, $id);
    }

    /**
 * Ré-indexe les display_order de manière séquentielle (1, 2, 3...) par compagnie
 */
    protected function reindexDisplayOrders($companyId)
    {
        return DB::transaction(function () use ($companyId) {
            LibraryVideo::where('company_id', $companyId)
                ->orderByRaw('CAST(display_order AS UNSIGNED) ASC')
                ->orderBy('id', 'ASC')
                ->get()
                ->each(function ($video, $index) {
                    $video->display_order = $index + 1;
                    $video->save(['timestamps' => false]);
                });
            
            return true;
        });
    }
}