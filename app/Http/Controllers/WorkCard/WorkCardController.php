<?php

namespace App\Http\Controllers\WorkCard;

use App\Http\Controllers\Controller;
use App\Models\WorkCard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkCardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $workCards = $this->workCardsQuery($request)
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 15))
            ->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('work-card.partials.list-items', [
                    'workCards' => $workCards,
                ])->render(),
                'has_more' => $workCards->hasMorePages(),
                'next_page' => $workCards->hasMorePages() ? $workCards->currentPage() + 1 : null,
            ]);
        }

        return view('work-card.index', [
            'workCards' => $workCards,
            'statusFilter' => $request->get('status', ''),
            'statuses' => WorkCard::STATUSES,
        ]);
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    private function workCardsQuery(Request $request)
    {
        $query = WorkCard::query()
            ->forCompany($this->company->id)
            ->visibleTo($this->user)
            ->with(['worker', 'supervisor', 'department', 'subdepartment'])
            ->orderByDesc('work_date')
            ->orderByDesc('id');

        if ($request->filled('status') && in_array($request->status, WorkCard::STATUSES, true)) {
            $query->ofStatus($request->status);
        }

        return $query;
    }

    public function complete(Request $locale, WorkCard $workCard)
    {
        return view('work-card.complete', [
            'workCard' => $workCard,
        ]);
    }
}
