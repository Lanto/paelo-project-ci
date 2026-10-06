<?php

namespace App\Http\Controllers;

use App\Models\LockoutHistory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class LockoutHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $lockoutHistories = $this->buildIndexQuery($request)
            ->paginate(env('PAGINATION_DEFAULT_LIMIT', 10))
            ->appends($request->query());

        return view('lockout_histories.index', compact('lockoutHistories'));
    }

    private function buildIndexQuery(Request $request): Builder
    {
        $companyId = auth()->user()->company_id;
        $sortable = ['date', 'user', 'action', 'object', 'comment'];
        $sortBy = in_array($request->input('sort_by'), $sortable, true)
            ? $request->input('sort_by')
            : 'date';
        $sortDir = $request->input('sort_dir') === 'asc' ? 'asc' : 'desc';

        $query = LockoutHistory::query()
            ->select('lockout_history.*')
            ->with('user')
            ->whereHas('user', function ($userQuery) use ($companyId) {
                $userQuery->where('company_id', $companyId);
            })
            ->when($request->filled('date'), function ($query) use ($request) {
                $dates = explode('|', (string) $request->input('date'));
                if (count($dates) === 2 && $dates[0] !== '' && $dates[1] !== '') {
                    $query->whereBetween('lockout_history.date', [
                        $dates[0].' 00:00:00',
                        $dates[1].' 23:59:59',
                    ]);
                }
            })
            ->when($request->filled('user'), function ($query) use ($request) {
                $term = '%'.$request->input('user').'%';
                $query->whereHas('user', function ($userQuery) use ($term) {
                    $userQuery->where(function ($nameQuery) use ($term) {
                        $nameQuery->where('fname', 'like', $term)
                            ->orWhere('lname', 'like', $term);
                    });
                });
            })
            ->when(
                $request->filled('action') && array_key_exists($request->input('action'), LockoutHistory::ACTION_CHOICES),
                fn ($query) => $query->where('lockout_history.action', $request->input('action'))
            )
            ->when(
                $request->filled('object') && array_key_exists($request->input('object'), LockoutHistory::OBJECT_CHOICES),
                fn ($query) => $query->where('lockout_history.object', $request->input('object'))
            )
            ->when($request->filled('comment'), function ($query) use ($request) {
                $query->where('lockout_history.comment', 'like', '%'.$request->input('comment').'%');
            });

        if ($sortBy === 'user') {
            $query->leftJoin('users', 'users.id', '=', 'lockout_history.user_id')
                ->orderBy('users.lname', $sortDir)
                ->orderBy('users.fname', $sortDir);
        } else {
            $query->orderBy('lockout_history.'.$sortBy, $sortDir);
        }

        return $query;
    }
}
