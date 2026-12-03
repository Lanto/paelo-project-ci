<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\WorkCard\Concerns\EnsuresCurrentCompany;
use App\Http\Requests\WorkCard\StoreWorkCardRequest;
use App\Http\Requests\WorkCard\UpdateSupervisorDecisionRequest;
use App\Http\Requests\WorkCard\UpdateSupervisorExecutionRequest;
use App\Http\Requests\WorkCard\UpdateSupervisorInspectionRequest;
use App\Http\Requests\WorkCard\UpdateSupervisorPlanningRequest;
use App\Http\Requests\WorkCard\UpdateWorkCardRequest;
use App\Http\Requests\WorkCard\UpdateWorkerFinishRequest;
use App\Http\Requests\WorkCard\UpdateWorkerInspectionRequest;
use App\Http\Requests\WorkCard\UpdateWorkerPlanningRequest;
use App\Http\Requests\WorkCard\UpdateWorkerWorkCardRequest;
use App\Models\ControlWays;
use App\Models\Department;
use App\Models\Parkings;
use App\Models\Permits;
use App\Models\Risks;
use App\Models\Role;
use App\Models\Rules;
use App\Models\Subdepartment;
use App\Models\Tools;
use App\Models\User;
use App\Models\Vehicles;
use App\Models\WorkCardQuestion;
use App\Models\WorkCards;
use App\Services\WorkCardService;
use Barryvdh\DomPDF\Facade\Pdf;
use DateTimeImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class WorkCardsController extends Controller
{
    use EnsuresCurrentCompany;

    public function __construct(
        Request $request,
        private readonly WorkCardService $workCardService,
    ) {
        parent::__construct($request);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $isWorkCardAdmin = $this->canEditSupervisorFields();

        $workCardQuery = WorkCards::query()->forCurrentCompany();
        $selectedDate = null;
        $previousDate = null;
        $nextDate = null;

        if ($isWorkCardAdmin) {
            $selectedDate = $this->resolveListingDate($request->query('date'));

            $workCardQuery->whereDate('date', $selectedDate);

            $previousDate = $this->formatNeighborDate(
                WorkCards::query()
                    ->forCurrentCompany()
                    ->whereDate('date', '<', $selectedDate)
                    ->max('date')
            );
            $nextDate = $this->formatNeighborDate(
                WorkCards::query()
                    ->forCurrentCompany()
                    ->whereDate('date', '>', $selectedDate)
                    ->min('date')
            );
        } else {
            $workCardQuery->where('affected_to', auth()->user()->id)
                ->where('date', '>=', now()->startOfDay())
                ->where('date', '<', now()->endOfDay());
        }

        $workCards = $workCardQuery
            ->with(['affectedTo', 'createdBy'])
            ->get();

        return view('work-card.index', compact(
            'workCards',
            'selectedDate',
            'previousDate',
            'nextDate',
            'isWorkCardAdmin',
        ));
    }

    public function complete($locale, ?WorkCards $workCard = null): View
    {
        $canEditSupervisorFields = $this->canEditSupervisorFields();

        if ($workCard !== null) {
            $this->ensureCurrentCompany($workCard);
            $workCard->load([
                'tools',
                'tasks',
                'department',
                'subdepartment',
                'affectedTo',
                'createdBy',
                'permit',
                'vehicle',
                'parking',
                'inspectionAnswers',
                'places',
                'planningLines',
                'rule',
            ]);
        }

        if (! $canEditSupervisorFields && ($workCard === null || (int) $workCard->affected_to !== (int) auth()->id())) {
            abort(403);
        }

        $viewData = [
            'workCard' => $workCard,
            'canEditSupervisorFields' => $canEditSupervisorFields,
            'questions' => $workCard === null
                ? collect()
                : WorkCardQuestion::query()
                    ->forCurrentCompany()
                    ->where('department_id', $workCard->department_id)
                    ->orderBy('position')
                    ->orderBy('id')
                    ->get(),
            'rules' => $workCard === null
                ? collect()
                : Rules::query()->forCurrentCompany()->orderBy('id')->get(),
            'risks' => $workCard === null
                ? collect()
                : Risks::query()->forCurrentCompany()->orderBy('name')->get(),
            'controlWays' => $workCard === null
                ? collect()
                : ControlWays::query()->forCurrentCompany()->orderBy('name')->get(),
        ];

        if ($canEditSupervisorFields) {
            $companyId = auth()->user()->company_id;

            $viewData['departments'] = Department::where('company_id', $companyId)->get();
            $viewData['subdepartments'] = Subdepartment::where('company_id', $companyId)->get();
            $viewData['workers'] = User::query()
                ->where('company_id', $companyId)
                ->where('is_deleted', 0)
                ->whereIn('status', [
                    User::STATUS_ACTIVE,
                    User::STATUS_PASSWORDRESET,
                    User::STATUS_PASSWORDCHANGE,
                ])
                ->get();
            $viewData['tools'] = Tools::query()->forCurrentCompany()->get();
            $viewData['permits'] = Permits::query()->forCurrentCompany()->get();
            $viewData['vehicles'] = Vehicles::query()->forCurrentCompany()->get();
            $viewData['parkings'] = Parkings::query()->forCurrentCompany()->get();
        }

        return view('work-card.complete', $viewData);
    }

    public function print(string $locale, WorkCards $workCard): Response
    {
        $this->ensureCurrentCompany($workCard);

        if (! $this->canEditSupervisorFields() && (int) $workCard->affected_to !== (int) auth()->id()) {
            abort(403);
        }

        if ($workCard->status !== WorkCards::STATUS_LOCKED) {
            abort(403);
        }

        $workCard->load([
            'company',
            'tools',
            'tasks',
            'department',
            'subdepartment',
            'affectedTo',
            'createdBy',
            'permit',
            'vehicle',
            'parking',
            'inspectionAnswers',
            'places',
            'planningLines',
            'rule',
        ]);

        return Pdf::loadView('work-card.print', [
            'workCard' => $workCard,
        ])->setPaper('a4', 'portrait')->stream(__('work_card.print.filename').'.pdf');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWorkCardRequest $request): RedirectResponse
    {
        $this->workCardService->createDraft($request->validated());

        return redirect()
            ->route('work-card.index', ['locale' => app()->getLocale()])
            ->with('success', __('work_card.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(WorkCards $workCards)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WorkCards $workCards)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($locale, UpdateWorkCardRequest $request, WorkCards $workCard): RedirectResponse
    {
        $this->ensureCurrentCompany($workCard);
        $this->workCardService->updateDraft($workCard, $request->validated());

        return redirect()
            ->route('work-card.complete', [
                'locale' => app()->getLocale(),
                'workCard' => $workCard,
            ])
            ->with('success', __('work_card.updated'));
    }

    public function updateByWorker($locale, UpdateWorkerWorkCardRequest $request, WorkCards $workCard): RedirectResponse
    {
        $this->ensureCurrentCompany($workCard);
        $this->workCardService->updateByWorker($workCard, $request->validated());

        return redirect()
            ->route('work-card.complete', [
                'locale' => app()->getLocale(),
                'workCard' => $workCard,
            ])
            ->with('success', __('work_card.updated'));
    }

    public function updateInspection(string $locale, UpdateSupervisorInspectionRequest $request, WorkCards $workCard): JsonResponse|RedirectResponse
    {
        $this->ensureCurrentCompany($workCard);
        $this->workCardService->updateInspectionBySupervisor($workCard, $request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => __('work_card.inspection.saved'),
                'errors' => $request->completenessErrors(),
            ]);
        }

        return redirect()
            ->route('work-card.complete', [
                'locale' => app()->getLocale(),
                'workCard' => $workCard,
                'step' => 'inspection',
            ])
            ->with('success', __('work_card.inspection.updated'));
    }

    public function updateInspectionByWorker(string $locale, UpdateWorkerInspectionRequest $request, WorkCards $workCard): JsonResponse|RedirectResponse
    {
        $this->ensureCurrentCompany($workCard);
        $this->workCardService->updateInspectionByWorker($workCard, $request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => __('work_card.inspection.saved'),
                'errors' => $request->completenessErrors(),
            ]);
        }

        return redirect()
            ->route('work-card.complete', [
                'locale' => app()->getLocale(),
                'workCard' => $workCard,
                'step' => 'inspection',
            ])
            ->with('success', __('work_card.inspection.updated'));
    }

    public function updatePlanning(string $locale, UpdateSupervisorPlanningRequest $request, WorkCards $workCard): RedirectResponse
    {
        $this->ensureCurrentCompany($workCard);
        $this->workCardService->updatePlanningBySupervisor($workCard, $request->validated());

        return redirect()
            ->route('work-card.complete', [
                'locale' => app()->getLocale(),
                'workCard' => $workCard,
                'step' => 'planning',
            ])
            ->with('success', __('work_card.planning.updated'));
    }

    public function updatePlanningByWorker(string $locale, UpdateWorkerPlanningRequest $request, WorkCards $workCard): RedirectResponse
    {
        $this->ensureCurrentCompany($workCard);
        $this->workCardService->updatePlanningByWorker($workCard, $request->validated());

        return redirect()
            ->route('work-card.complete', [
                'locale' => app()->getLocale(),
                'workCard' => $workCard,
                'step' => 'planning',
            ])
            ->with('success', __('work_card.planning.updated'));
    }

    public function updateDecision(string $locale, UpdateSupervisorDecisionRequest $request, WorkCards $workCard): RedirectResponse
    {
        $this->ensureCurrentCompany($workCard);
        $this->workCardService->updateDecisionBySupervisor($workCard, $request->validated());

        return redirect()
            ->route('work-card.complete', [
                'locale' => app()->getLocale(),
                'workCard' => $workCard,
                'step' => 'decision',
            ])
            ->with('success', __('work_card.decision.updated'));
    }

    public function updateExecution(string $locale, UpdateSupervisorExecutionRequest $request, WorkCards $workCard): RedirectResponse
    {
        $this->ensureCurrentCompany($workCard);
        $this->workCardService->updateExecutionBySupervisor($workCard, $request->validated());

        return redirect()
            ->route('work-card.complete', [
                'locale' => app()->getLocale(),
                'workCard' => $workCard,
                'step' => 'execution',
            ])
            ->with('success', __('work_card.execution.updated'));
    }

    public function updateFinish(string $locale, UpdateWorkerFinishRequest $request, WorkCards $workCard): RedirectResponse
    {
        $this->ensureCurrentCompany($workCard);
        $this->workCardService->updateFinishByWorker($workCard, $request->validated());

        return redirect()
            ->route('work-card.complete', [
                'locale' => app()->getLocale(),
                'workCard' => $workCard,
                'step' => 'finish',
            ])
            ->with('success', __('work_card.finish.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkCards $workCards)
    {
        //
    }

    private function canEditSupervisorFields(): bool
    {
        $roleId = auth()->user()?->role_user?->role_id;

        return in_array($roleId, Role::CAN_ACCESS_WORK_CARD_ADMINISTRATION, true);
    }

    private function resolveListingDate(mixed $value): string
    {
        if (! is_string($value)) {
            return now()->toDateString();
        }

        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errors = DateTimeImmutable::getLastErrors();

        if (
            $parsed === false
            || $parsed->format('Y-m-d') !== $value
            || (is_array($errors) && (($errors['warning_count'] ?? 0) > 0 || ($errors['error_count'] ?? 0) > 0))
        ) {
            return now()->toDateString();
        }

        return $parsed->format('Y-m-d');
    }

    private function formatNeighborDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return Carbon::parse($value)->toDateString();
    }
}
