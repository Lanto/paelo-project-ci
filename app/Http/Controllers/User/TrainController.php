<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\AppController;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Form;
use App\Models\UserForm;
use App\Models\UserTraining;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrainController extends Controller
{
    /**
     * index
     */
    public function index(Request $request, $locale)
    {
        $data = array();

        $category_id = $request->category_id;
        $category = Category::find($category_id);

        if ($category)
        {
            $data['tutorial_video'] = $this->get_tutorial_video($category, $locale);
            $data['category'] = $category;
            $user_trainings = [];
            if (in_array($category_id, [7, 9]))
            {
                $user_forms = UserForm::select('user_forms.*')
                                    ->leftJoin('forms', 'forms.id', '=', 'user_forms.form_id')
                                    ->where('user_forms.user_id', $this->user->id)
                                    ->where('user_forms.category_id', $category_id)
                                    ->where('user_forms.active', 1)
                                    ->where('forms.is_supervisor', 0)
                                    ->where('forms.is_meeting', 0)
                                    ->get();
                // Formulaires de rencontre originaux (vierges - non complétés)
                $meeting_user_forms_original = UserForm::select('user_forms.*')
                                    ->leftJoin('forms', 'forms.id', '=', 'user_forms.form_id')
                                    ->where('user_forms.user_id', $this->user->id)
                                    ->where('user_forms.category_id', $category_id)
                                    ->where('user_forms.active', 1)
                                    ->where('forms.is_supervisor', 0)
                                    ->where('forms.is_meeting', 1)
                                    ->where('user_forms.completed', 0)
                                    ->get();
                
                // Formulaires de rencontre remplis (complétés) - exclure les archivés
                $meeting_user_forms_completed = UserForm::select('user_forms.*')
                                    ->leftJoin('forms', 'forms.id', '=', 'user_forms.form_id')
                                    ->where('user_forms.user_id', $this->user->id)
                                    ->where('user_forms.category_id', $category_id)
                                    ->where('user_forms.active', 1)
                                    ->where('forms.is_supervisor', 0)
                                    ->where('forms.is_meeting', 1)
                                    ->where('user_forms.completed', 1)
                                    ->where('user_forms.is_archived', 0)
                                    ->get();
                $supervisor_user_forms = UserForm::select('user_forms.*')
                                    ->leftJoin('forms', 'forms.id', '=', 'user_forms.form_id')
                                    ->where('user_forms.user_id', $this->user->id)
                                    ->where('user_forms.category_id', $category_id)
                                    ->where('user_forms.active', 1)
                                    ->where('forms.is_supervisor', 1)
                                    ->where('user_forms.is_submitted', 1)
                                    ->get();
                $supervisor_forms = [];
                $users_supervisor_user_forms = [];
                $is_supervisor = false;
                if (in_array($this->user->role_user->role->id, [1, 2]))
                {
                    $is_supervisor = true;
                    $supervisor_forms = Form::where('company_id', $this->company->id)
                                            ->where('category_id', $category_id)
                                            ->where('is_supervisor', 1)
                                            ->get();
                    $users_supervisor_user_forms = UserForm::select('user_forms.*')
                                                ->leftJoin('forms', 'forms.id', '=', 'user_forms.form_id')
                                                ->where('user_forms.user_id', $this->user->id)
                                                ->where('user_forms.category_id', $category_id)
                                                ->where('user_forms.active', 1)
                                                ->where('forms.is_supervisor', 1)
                                                ->where('user_forms.is_submitted', 0)
                                                ->get();
                }
                $data['is_supervisor'] = $is_supervisor;
                $data['user_forms'] = $user_forms;
                $data['meeting_user_forms_original'] = $meeting_user_forms_original;
                $data['meeting_user_forms_completed'] = $meeting_user_forms_completed;
                $data['supervisor_forms'] = $supervisor_forms;
                $data['supervisor_user_forms'] = $supervisor_user_forms;
                $data['users_supervisor_user_forms'] = $users_supervisor_user_forms;
            }
            else
            {
                $user_trainings = UserTraining::where('user_id', $this->user->id)
                                    ->where('company_id', $this->company->id)
                                    ->where('category_id', $category_id)
                                    ->where('active', 1)
                                    ->orderBy('id')
                                    ->get();
                foreach ($user_trainings as $i => $user_training)
                {
                    $image = $this->unserialize($user_training->training->image);
                    $user_training->training->image = $image;
                    $track_record_duration = 0;
                    foreach ($user_training->track_records as $track_record)
                    {
                        $track_record_duration += $track_record->duration;
                    }
                    $user_training->track_record_duration_second = $track_record_duration;
                    $user_training->track_record_duration = $this->sec_to_time_full($track_record_duration);
                    // $completed_info = $this->completed_info($user_training);
                    $completed_info = AppController::completed_info($user_training, true);
                    $user_training->is_completed = $completed_info['completed'];
                    $user_training->score = $completed_info['score'];
                    $user_training->date = $completed_info['date'];
                    $user_trainings[$i] = $user_training;
                }
            }
            $data["user_trainings"] = $user_trainings;
            $data["category_id"] = $category_id;
        }
        else
        {
            $this->not_found();
        }
        return view('train.index', $data);
    }

    /**
     * completed_info
     */
    protected function completed_info($user_training)
    {
        $completed = count($user_training->track_records) ? true : false;
        $timestamp = false;

        foreach ($user_training->track_records as $i => $track_record)
        {
            if (!$track_record->answer_points)
            {
                $track_record->answer_points = -1;
            }
            if ($i == 0)
            {
                $timestamp = $track_record->last_stop;
            }
            if ($track_record->answer_points == -1)
            {
                $completed = false;
                break;
            }
            if ($timestamp < $track_record->last_stop)
            {
                $timestamp = $track_record->last_stop;
            }
        }

        $date = false;
        if ($timestamp) 
        {
            $date = date("Y-m-d", $timestamp);
        }
        return ['completed' => $completed, 'date' => $date];
    }

    /**
     * get_tutorial_video
     */
    protected function get_tutorial_video($category, $locale)
    {
        $video = "video_$locale";
        $tutorial_video = $category->$video;
        if (!$tutorial_video)
        {
            $tutorial_video = 'videos/default-category-tutorial-video.mp4';
        }
        $tutorial_video = Storage::url($tutorial_video);
        return $tutorial_video;
    }

    /**
     * archivedForms
     */
    public function archivedForms(Request $request, $locale, $category_id)
    {
        $category = Category::find($category_id);

        if (!$category)
        {
            $this->not_found();
        }

        if (!in_array($category_id, [7, 9]))
        {
            return redirect()->route('train-user.index', [$locale, $category_id]);
        }

        $archived_user_forms = UserForm::select('user_forms.*')
                                ->leftJoin('forms', 'forms.id', '=', 'user_forms.form_id')
                                ->where('user_forms.user_id', $this->user->id)
                                ->where('user_forms.category_id', $category_id)
                                ->where('user_forms.active', 1)
                                ->where('forms.is_supervisor', 0)
                                ->where('forms.is_meeting', 1)
                                ->where('user_forms.completed', 1)
                                ->where('user_forms.is_archived', 1)
                                ->get();

        $data = [
            'category' => $category,
            'category_id' => $category_id,
            'archived_user_forms' => $archived_user_forms,
            'locale' => $locale,
        ];

        return view('train.archived-forms', $data);
    }

    /**
     * do_not_show_again
     */
    public function do_not_show_again(Request $request)
    {
        $do_not_show_again = $request->do_not_show_again;

        session()->put("do_not_show_again", $do_not_show_again);

        return $do_not_show_again;
    }
}
