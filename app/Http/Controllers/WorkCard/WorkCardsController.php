<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\WorkCard\Concerns\EnsuresCurrentCompany;
use App\Http\Requests\WorkCard\StoreWorkCardRequest;
use App\Http\Requests\WorkCard\UpdateWorkCardRequest;
use App\Models\Department;
use App\Models\Parkings;
use App\Models\Permits;
use App\Models\Role;
use App\Models\Subdepartment;
use App\Models\Tools;
use App\Models\User;
use App\Models\Vehicles;
use App\Models\WorkCards;
use App\Services\WorkCardService;
use DateTimeImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        $isWorkCardAdmin = in_array(
            auth()->user()->role_user->role_id,
            Role::CAN_ACCESS_WORK_CARD_ADMINISTRATION,
            true
        );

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
        if ($workCard !== null) {
            $this->ensureCurrentCompany($workCard);
            $workCard->load(['tools', 'tasks']);
        }

        $companyId = auth()->user()->company_id;

        $departments = Department::where('company_id', $companyId)->get();
        $subdepartments = Subdepartment::where('company_id', $companyId)->get();
        $workers = User::query()
            ->where('company_id', $companyId)
            ->where('is_deleted', 0)
            ->whereIn('status', [
                User::STATUS_ACTIVE,
                User::STATUS_PASSWORDRESET,
                User::STATUS_PASSWORDCHANGE,
            ])
            ->get();
        $tools = Tools::query()->forCurrentCompany()->get();
        $permits = Permits::query()->forCurrentCompany()->get();
        $vehicles = Vehicles::query()->forCurrentCompany()->get();
        $parkings = Parkings::query()->forCurrentCompany()->get();

        return view('work-card.complete', compact(
            'departments',
            'subdepartments',
            'workers',
            'tools',
            'permits',
            'vehicles',
            'parkings',
            'workCard',
        ));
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkCards $workCards)
    {
        //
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
