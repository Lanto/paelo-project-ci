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

        // Vérifie si l'utilisateur et l'entreprise existent
        if (!isset($this->company) || !isset($this->user)) {
            abort(404, 'Utilisateur ou entreprise non trouvé.');
        }

        // Récupère les départements associés à l'entreprise
        $departments = Department::where('company_id', $this->company->id)->get();

        if ($category) {
            $data['tutorial_video'] = $this->get_tutorial_video($category, $locale);
            $data['category'] = $category;

            // Récupère les formations utilisateur associées à la catégorie
            $user_trainings = UserTraining::where('user_id', $this->user->id)
                                ->where('company_id', $this->company->id)
                                ->where('category_id', $category_id)
                                ->orderBy('id')
                                ->get();

            foreach ($user_trainings as $i => $user_training) {
                // Désérialisation de l'image de formation
                $image = $this->unserialize($user_training->training->image);
                $user_training->training->image = $image;

                // Calcule la durée totale des enregistrements de suivi
                $track_record_duration = 0;
                foreach ($user_training->track_records as $track_record) {
                    $track_record_duration += $track_record->duration;
                }

                // Met à jour les informations de la formation utilisateur
                $user_training->track_record_duration_second = $track_record_duration;
                $user_training->track_record_duration = $this->sec_to_time_full($track_record_duration);
                $completed_info = $this->completed_info($user_training);
                $user_training->is_completed = $completed_info['completed'];
                $user_training->date = $completed_info['date'];
                $user_trainings[$i] = $user_training;
            }

            // Prépare les données pour la vue
            $data["user_trainings"] = $user_trainings;
            $data["departments"] = $departments;
            $data["jobs"] = $jobs;
        } else {
            return abort(404, 'Catégorie non trouvée.');
        }

        return view('libraryvideo.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($locale, $category_id)
    {
        // Récupère les départements et la catégorie pour le formulaire
        $departments = Department::where('company_id', $this->company->id)->get();
        $category = Category::find($category_id);
        $jobs = Work::all();
        
        return view('libraryvideo.create', compact('category', 'departments', 'jobs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($locale, Request $request)
    {
        // Validation des données d'entrée
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'company_id' => 'required|integer',
            'department_id' => 'nullable|integer',
            'work_id' => 'nullable|integer',
            'date_creation' => 'nullable|date',
            'image' => 'nullable|image|max:20048',
            'video' => 'nullable|mimes:mp4,mov,ogg,qt|max:50000',
            'url' => 'nullable|string|max:512',
            'display_order' => 'required|integer',
        ]);
        dd($validatedData);
        // Vous pouvez retirer cette ligne si vous avez déjà la company_id dans $this->company
        $validatedData['company_id'] = 1; // Remplacez par la valeur appropriée

        // Gestion des fichiers vidéo
        if ($request->hasFile('video')) {
            $validatedData['filename'] = $request->file('video')->store('videos', 'public');
            $validatedData['filetype'] = 'file';
        } else {
            $validatedData['filename'] = $request->input('url');
            $validatedData['filetype'] = 'url';
        }

        // Gestion des fichiers d'image
        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image')->store('images', 'public');
        }

        // Création de la nouvelle vidéo dans la base de données
        LibraryVideo::create($validatedData);

        try {
            LibraryVideo::create($validatedData);
            return redirect()->route('training-library_video.index', [
                'locale' => app()->getLocale()
            ])->with('success', 'Vidéo ajoutée avec succès');
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'insertion de la vidéo : ' . $e->getMessage());
            return redirect()->back()->withErrors('Erreur lors de l\'insertion de la vidéo.')->withInput();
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
