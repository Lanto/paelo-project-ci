<?php

declare(strict_types=1);

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\WorkCard\Concerns\EnsuresCurrentCompany;
use App\Http\Requests\WorkCard\MoveWorkCardQuestionRequest;
use App\Http\Requests\WorkCard\WorkCardQuestionRequest;
use App\Models\Department;
use App\Models\WorkCardQuestion;
use App\Services\LogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class QuestionsController extends Controller
{
    use EnsuresCurrentCompany;

    public function index(Request $request): View
    {
        $sort = in_array($request->query('sort'), ['label', 'position', 'created_at'], true)
            ? (string) $request->query('sort')
            : 'position';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';
        $companyId = auth()->user()->company_id;

        $questions = WorkCardQuestion::query()
            ->forCurrentCompany()
            ->with('department')
            ->when($request->filled('label'), function ($query) use ($request) {
                $query->where('label', 'like', '%'.$request->query('label').'%');
            })
            ->when($request->filled('department_id'), function ($query) use ($request, $companyId) {
                $departmentId = (int) $request->query('department_id');
                $belongsToCompany = Department::query()
                    ->where('company_id', $companyId)
                    ->whereKey($departmentId)
                    ->exists();

                if ($belongsToCompany) {
                    $query->where('department_id', $departmentId);
                }
            })
            ->orderBy($sort, $dir)
            ->orderBy('id')
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        $departments = Department::query()->where('company_id', $companyId)->get();

        return view('work-card.questions.index', [
            'questions' => $questions,
            'departments' => $departments,
            'sort' => $sort,
            'dir' => $dir,
        ]);
    }

    public function create(): View
    {
        $departments = Department::query()
            ->where('company_id', auth()->user()->company_id)
            ->get();

        return view('work-card.questions.create', [
            'departments' => $departments,
        ]);
    }

    public function store(WorkCardQuestionRequest $request): RedirectResponse
    {
        $question = WorkCardQuestion::create($request->validated());
        LogService::logWorkCardCatalog('created', $question, Auth::user());

        return redirect()
            ->route('work-card.questions.index', ['locale' => app()->getLocale()])
            ->with('success', __('work_card.questions.created'));
    }

    public function edit(string $locale, WorkCardQuestion $question): View
    {
        $this->ensureCurrentCompany($question);

        $departments = Department::query()
            ->where('company_id', auth()->user()->company_id)
            ->get();

        return view('work-card.questions.edit', [
            'question' => $question,
            'departments' => $departments,
        ]);
    }

    public function update(string $locale, WorkCardQuestion $question, WorkCardQuestionRequest $request): RedirectResponse
    {
        $this->ensureCurrentCompany($question);
        $question->update($request->validated());
        LogService::logWorkCardCatalog('updated', $question, Auth::user());

        return redirect()
            ->route('work-card.questions.index', ['locale' => app()->getLocale()])
            ->with('success', __('work_card.questions.updated'));
    }

    public function move(string $locale, WorkCardQuestion $question, MoveWorkCardQuestionRequest $request): RedirectResponse
    {
        $this->ensureCurrentCompany($question);
        $question->move($request->validated('direction'));

        return redirect()
            ->route('work-card.questions.index', [
                'locale' => app()->getLocale(),
            ] + $request->query())
            ->with('success', __('work_card.questions.reordered'));
    }

    public function destroy(string $locale, WorkCardQuestion $question): RedirectResponse
    {
        $this->ensureCurrentCompany($question);
        LogService::logWorkCardCatalog('deleted', $question, Auth::user());
        $question->delete();

        return redirect()
            ->route('work-card.questions.index', ['locale' => app()->getLocale()])
            ->with('success', __('work_card.questions.deleted'));
    }
}
