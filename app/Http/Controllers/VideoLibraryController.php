<?php

namespace App\Http\Controllers;

use App\Models\LibraryVideo;
use App\Models\Category;
use App\Models\UserTraining;
use App\Models\Department;
use App\Models\User;
use App\Models\Work;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class VideoLibraryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $locale, $category_id)
    {
        // Récupère la catégorie et les emplois
        $category = Category::find($category_id);
        $jobs = Work::all();
        $libraryVideos = LibraryVideo::all(); // Renommé pour le pluriel pour plus de clarté

        // Vérifie si l'utilisateur et l'entreprise existent
        if (!isset($this->company) || !isset($this->user)) {
            abort(404, __('messages.user_or_company_not_found')); // Utilisation d'une chaîne traduite
        }

        // Récupère les départements associés à l'entreprise
        $departments = Department::where('company_id', $this->company->id)->get();

        if ($category) {
            $data['tutorial_video'] = $this->get_tutorial_video($category, $locale);
            $data['category'] = $category;

            // Récupère les formations utilisateur associées à la catégorie
            $userTrainings = UserTraining::where('user_id', $this->user->id)
                ->where('company_id', $this->company->id)
                ->where('category_id', $category_id)
                ->orderBy('id')
                ->get();

            foreach ($userTrainings as $i => $userTraining) {
                // Désérialisation de l'image de formation
                $image = $this->unserialize($userTraining->training->image);
                $userTraining->training->image = $image;

                // Calcule la durée totale des enregistrements de suivi
                $trackRecordDuration = $userTraining->track_records->sum('duration'); // Utilisation de la méthode sum()

                // Met à jour les informations de la formation utilisateur
                $userTraining->track_record_duration_second = $trackRecordDuration;
                $userTraining->track_record_duration = $this->sec_to_time_full($trackRecordDuration);
                $completedInfo = $this->completed_info($userTraining);
                $userTraining->is_completed = $completedInfo['completed'];
                $userTraining->date = $completedInfo['date'];
                $userTrainings[$i] = $userTraining;
            }

            // Prépare les données pour la vue
            $data['user_trainings'] = $userTrainings;
            $data['departments'] = $departments;
            $data['category_id'] = $category_id;
            $data['jobs'] = $jobs;
            $data['libraryvideo'] = $libraryVideos; // Utilisé le pluriel
        } else {
            return abort(404, __('messages.category_not_found')); // Utilisation d'une chaîne traduite
        }

        return view('libraryvideo.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale,$category_id)
    {
        // Récupère les départements et les emplois pour le formulaire
        $departments = Department::where('company_id', $this->company->id)->get();
        $jobs = Work::all();
        $category = Category::find($category_id);

        return view('libraryvideo.create', compact('departments', 'jobs','category'));
    }

    public function viewVideos(Request $request, $locale, $category_id)
    {
        // Récupère la catégorie et les vidéos de la bibliothèque
        $category = Category::find($category_id);
        $libraryvideo = LibraryVideo::where('category_id', $category_id)->get(); // Modifiez ici si nécessaire

        if (!$category) {
            return abort(404, 'Catégorie non trouvée.');
        }

        return view('view', [
            'libraryvideo' => $libraryvideo,
            'category' => $category,
        ]);
    
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store($locale, Request $request)
    {
        // Validation des données d'entrée
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'nullable|integer',
            'work_id' => 'nullable|integer',
            'date_creation' => 'nullable|date',
            'image' => 'nullable|image|max:20480', // Correction de la limite à 20 Mo
            'video' => 'nullable|mimes:mp4,mov,ogg,qt|max:50000',
            'url' => 'nullable|string|max:512',
            'display_order' => 'required|integer',
        ]);

        // Ajoute la company_id si nécessaire
        $validatedData['company_id'] = $this->company->id;
        
        // Stockage des fichiers
        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image')->store('images', 'public');
        }
        if ($request->hasFile('video')) {
            // Stockez le fichier vidéo et récupérez son chemin
            $validatedData['filename'] = $request->file('video')->store('videos', 'public'); // Enregistrez le chemin dans `filename`
        }

        // Création de la nouvelle vidéo dans la base de données
        try {
            LibraryVideo::create($validatedData);
            return redirect()->route('training-library_video.index', [
                'locale' => app()->getLocale()
            ])->with('success', __('messages.video_added_successfully')); // Utilisation d'une chaîne traduite
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'insertion de la vidéo : ' . $e->getMessage());
            return redirect()->back()->withErrors(__('messages.error_adding_video'))->withInput(); // Utilisation d'une chaîne traduite
        }
    }

    

    protected function completed_info($user_training)
    {
        $completed = count($user_training->track_records) ? true : false;
        $timestamp = false;

        foreach ($user_training->track_records as $i => $track_record) {
            if (!$track_record->answer_points) {
                $track_record->answer_points = -1;
            }
            if ($i == 0) {
                $timestamp = $track_record->last_stop;
            }
            if ($track_record->answer_points == -1) {
                $completed = false;
                break;
            }
            if ($timestamp < $track_record->last_stop) {
                $timestamp = $track_record->last_stop;
            }
        }

        $date = $timestamp ? date("Y-m-d", $timestamp) : false;
        return ['completed' => $completed, 'date' => $date];
    }

    protected function get_tutorial_video($category, $locale)
    {
        $video = "video_$locale";
        $tutorial_video = $category->$video ?? 'videos/default-category-tutorial-video.mp4';
        return Storage::url($tutorial_video);
    }
}
