<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\UserTrainingQueue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserTrainingQueueController extends Controller
{
    private const FORM_CATEGORY_IDS = [7, 9];
    private const REPORT_CATEGORY_IDS = [8];

    /**
     * Liste des formations en attente d'assignation (LMS priorité 1 et par lot priorité 2).
     */
    public function index(Request $request, $locale)
    {
        $request_data = $request->all();
        $this->request_data = $request_data;
        $parameters = $request_data;
        $parameters['locale'] = $locale;

        $paginate = $this->setting->paginate ?? 50;

        $query = UserTrainingQueue::query()
            ->select([
                'user_training_queue.*',
                'users.uid as matricule',
                'users.fname',
                'users.lname',
                DB::raw('COALESCE(training.prefix, "") as training_prefix'),
                DB::raw('COALESCE(training.name, forms.name, reports.name) as training_name'),
            ])
            ->join('users', 'users.id', '=', 'user_training_queue.user_id')
            ->leftJoin('training', function ($join) {
                $join->on('training.id', '=', 'user_training_queue.training_id')
                    ->whereNotIn('user_training_queue.category_id', array_merge(self::FORM_CATEGORY_IDS, self::REPORT_CATEGORY_IDS));
            })
            ->leftJoin('forms', function ($join) {
                $join->on('forms.id', '=', 'user_training_queue.training_id')
                    ->whereIn('user_training_queue.category_id', self::FORM_CATEGORY_IDS);
            })
            ->leftJoin('reports', function ($join) {
                $join->on('reports.id', '=', 'user_training_queue.training_id')
                    ->whereIn('user_training_queue.category_id', self::REPORT_CATEGORY_IDS);
            })
            ->where('user_training_queue.company_id', $this->company->id)
            ->whereIn('user_training_queue.priority', [1, 2])
            ->where('user_training_queue.completed', 0);

        $search = trim((string) ($request->get('search') ?? ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('users.uid', 'like', "%{$search}%")
                    ->orWhere('users.fname', 'like', "%{$search}%")
                    ->orWhere('users.lname', 'like', "%{$search}%")
                    ->orWhere('users.username', 'like', "%{$search}%")
                    ->orWhere('training.prefix', 'like', "%{$search}%")
                    ->orWhere('training.name', 'like', "%{$search}%")
                    ->orWhere('forms.name', 'like', "%{$search}%")
                    ->orWhere('reports.name', 'like', "%{$search}%");
            });
        }

        $this->set_qb('uid', 'users.uid', 'like', $query);
        $this->set_qb('fname', 'users.fname', 'like', $query);
        $this->set_qb('lname', 'users.lname', 'like', $query);
        $this->set_qb('prefix', 'training.prefix', 'like', $query);
        $training_name_filter = trim((string) ($request_data['training_name'] ?? ''));
        if ($training_name_filter !== '') {
            $query->where(function ($q) use ($training_name_filter) {
                $q->where('training.name', 'like', "%{$training_name_filter}%")
                    ->orWhere('forms.name', 'like', "%{$training_name_filter}%")
                    ->orWhere('reports.name', 'like', "%{$training_name_filter}%");
            });
        }

        $sortable = [
            'uid' => 'users.uid',
            'fname' => 'users.fname',
            'lname' => 'users.lname',
            'prefix' => 'training.prefix',
            'training_name' => 'training_name',
            'date_start' => 'user_training_queue.date_start',
            'date_due' => 'user_training_queue.date_due',
        ];
        $sort_by = $request->get('sort_by', 'date_start');
        $sort_dir = $request->get('sort_dir', 'asc');
        if (!isset($sortable[$sort_by])) {
            $sort_by = 'date_start';
        }
        if (!in_array($sort_dir, ['asc', 'desc'])) {
            $sort_dir = 'asc';
        }

        $query->orderBy($sortable[$sort_by], $sort_dir);
        $query->orderBy('user_training_queue.id', 'asc');

        $perPage = $request->input('per_page');
        if ($perPage === 'all') {
            $count = (clone $query)->count();
            $queue_items = $query->paginate($count ?: 1);
        } else {
            $queue_items = $query->paginate($paginate);
        }

        return view('training.user-training-queue.index', [
            'queue_items' => $queue_items,
            'parameters' => $parameters,
            'sort_by' => $sort_by,
            'sort_dir' => $sort_dir,
            'search' => $search,
        ]);
    }

    /**
     * Annuler une ou plusieurs entrées de la file (sélection).
     */
    public function cancel(Request $request, $locale)
    {
        $ids = $this->parseIds($request->input('queue_ids', []));

        if (empty($ids)) {
            return redirect()->back()->with('warning', __('message.not_found'));
        }

        $deleted = UserTrainingQueue::where('company_id', $this->company->id)
            ->whereIn('priority', [1, 2])
            ->whereIn('id', $ids)
            ->delete();

        if ($deleted) {
            return redirect()->route('user-training-queue.index', [$locale])
                ->with('success', __('message.successfully_deleted'));
        }

        return redirect()->back()->with('warning', __('message.not_found'));
    }

    /**
     * Annuler toutes les formations en attente de la compagnie.
     */
    public function cancelAll(Request $request, $locale)
    {
        $deleted = UserTrainingQueue::where('company_id', $this->company->id)
            ->whereIn('priority', [1, 2])
            ->where('completed', 0)
            ->delete();

        if ($deleted) {
            return redirect()->route('user-training-queue.index', [$locale])
                ->with('success', __('message.successfully_deleted'));
        }

        return redirect()->back()->with('warning', __('app.no_pending_queued_trainings'));
    }

    /**
     * Modifier les dates d'une entrée de la file.
     */
    public function updateDates(Request $request, $locale)
    {
        $request->validate([
            'queue_id' => 'required|integer',
            'date_start' => 'required|date',
            'date_due' => 'nullable|date|after_or_equal:date_start',
        ]);

        $queue = UserTrainingQueue::where('company_id', $this->company->id)
            ->whereIn('priority', [1, 2])
            ->where('id', $request->input('queue_id'))
            ->first();

        if (!$queue) {
            return redirect()->back()->with('warning', __('message.not_found'));
        }

        $this->check_company($queue);

        $queue->date_start = $request->input('date_start');
        $queue->date_due = $request->input('date_due') ?: null;
        $queue->save();

        return redirect()->route('user-training-queue.index', [$locale])
            ->with('success', __('message.successfully_registered'));
    }

    /**
     * @param mixed $ids
     * @return array
     */
    private function parseIds($ids): array
    {
        if (is_string($ids)) {
            $ids = array_filter(explode(',', $ids));
        }

        if (!is_array($ids)) {
            return [];
        }

        return array_values(array_filter(array_map('intval', $ids)));
    }
}
