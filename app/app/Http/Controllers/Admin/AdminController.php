<?php

namespace App\Http\Controllers\Admin;
use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * index
     */
    public function index(Request $request, $locale) 
    {
        $categories = Category::orderBy('cat_num', 'asc')
                        ->select('cat_num', 'new_name', 'image', 'id', 'code')
                        ->get();
        $tutorial_video = "videos/$locale-tutorial.mp4";
        $tutorial_video = Storage::url($tutorial_video);
        
        $nothing_assigned_category = 3;
        $nothing_assigned_training = 2;

        $not_started_category = 3;
        $not_started_training = 2;
        
        $in_progress_category = 3;
        $in_progress_training = 2;

        $all_done_category = 3;
        $all_done_training = 2;

        $assign_trainings = 1;
        $completed_trainings = 2;
        $timespent = '00:12:05';

        $online_training_and_evaluation = 4;
        $external_presentiel = 2;
        $online_reading_procedures = 5;
        $interactive_apprentice_booklet = 4;

        $data = compact(
            'categories', 
            'tutorial_video',
            'nothing_assigned_category',
            'nothing_assigned_training',
            'not_started_category',
            'not_started_training',
            'in_progress_category',
            'in_progress_training',
            'all_done_category',
            'all_done_training',
            'assign_trainings',
            'completed_trainings',
            'timespent',
            'online_training_and_evaluation',
            'external_presentiel',
            'online_reading_procedures',
            'interactive_apprentice_booklet'
        );
        return view('admin.dashboard', $data);
    }

    /**
     * create
     */
    public function create(Request $request)
    {
        return view('admin.register');
    }
}
