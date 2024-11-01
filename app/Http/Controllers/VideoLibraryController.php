<?php

namespace App\Http\Controllers;

use App\Models\LibraryVideo;
use App\Models\Category;
use App\Models\UserTraining;
use App\Models\Department;
use App\Models\Work;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class VideoLibraryController extends Controller
{
    /**
     * Affiche la liste des vidéos de formation dans la bibliothèque.
     */
    public function index(Request $request, $locale, $category_id)
    {
        $category = Category::findOrFail($category_id);
        $departments = Department::where('company_id', $this->company->id)->get();
        $jobs = Work::all();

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
                $completionInfo = $this->completed_info($userTraining);
                $userTraining->is_completed = $completionInfo['completed'];
                $userTraining->date = $completionInfo['date'];
                return $userTraining;
            });

        // Récupérez les vidéos sans filtrer par category_id
        $libraryVideos = LibraryVideo::all()->map(function ($video) {
            // Vérifie si le champ filename est vide et utilise l'URL si c'est le cas
            $video->filename = empty($video->filename) ? $video->url : Storage::url($video->filename);

            // Vérifie si l'URL est un lien YouTube et transforme-le en lien d'intégration
            $video->url = $this->getYouTubeEmbedUrl($video->url);

            return $video;
        });

        return view('libraryvideo.index', [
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
        $jobs = Work::all();
        $category = Category::findOrFail($category_id);

        return view('libraryvideo.create', compact('departments', 'jobs', 'category'));
    }

    /**
     * Stocke une nouvelle vidéo dans la bibliothèque.
     */
    public function store(Request $request, $locale)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'nullable|integer',
            'work_id' => 'nullable|integer',
            'date_creation' => 'nullable|date',
            'image' => 'nullable|image|max:20480',
            'video' => 'nullable|mimes:mp4,mov,ogg,qt|max:50000',
            'url' => 'nullable|string|max:512',
            'display_order' => 'required|integer',
        ]);

        $validatedData['company_id'] = $this->company->id;

        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image')->store('images', 'public');
        }

        if ($request->hasFile('video')) {
            $validatedData['filename'] = $request->file('video')->store('videos', 'public');
        }

        try {
            LibraryVideo::create($validatedData);
            return redirect()->route('training-library_video.index', ['locale' => $locale])
                ->with('success', __('messages.video_added_successfully'));
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'insertion de la vidéo : ' . $e->getMessage());
            return redirect()->back()->withErrors(__('messages.error_adding_video'))->withInput();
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

    /**
     * Récupère les informations de complétion de la formation.
     */
    protected function completed_info($userTraining)
    {
        $completed = true;
        $lastStopTimestamp = null;

        foreach ($userTraining->track_records as $trackRecord) {
            $trackRecord->answer_points = $trackRecord->answer_points ?? -1;
            if ($trackRecord->answer_points == -1) {
                $completed = false;
                break;
            }
            if (!$lastStopTimestamp || $trackRecord->last_stop > $lastStopTimestamp) {
                $lastStopTimestamp = $trackRecord->last_stop;
            }
        }

        $date = $lastStopTimestamp ? date("Y-m-d", $lastStopTimestamp) : null;
        return ['completed' => $completed, 'date' => $date];
    }

    /**
     * Transforme une URL YouTube en URL d'intégration.
     */
    function getYouTubeEmbedUrl($url) {
        // Utilise une expression régulière pour extraire l'ID de la vidéo de l'URL
        preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/', $url, $matches);
    
        if (!empty($matches[1])) {
            // Crée une URL d'intégration sans paramètres supplémentaires
            return 'https://www.youtube.com/embed/' . $matches[1];
        }
    
        return $url; // Si l'URL n'est pas reconnue, la renvoie telle quelle
    }
}
