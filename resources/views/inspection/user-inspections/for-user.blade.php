@extends('layouts.app-bo')
@section('title', __('inspection.for_user_title', ['name' => trim($user->fname . ' ' . $user->lname)]))

@section('content')
    @php
        $userName = trim($user->fname . ' ' . $user->lname);
        $sortLink = function (string $column) use ($sort, $dir, $userHash) {
            $nextDir = $sort === $column && $dir === 'asc' ? 'desc' : 'asc';

            return route('user-inspections.for-user', [
                'locale' => app()->getLocale(),
                'inspectionUser' => $userHash,
                'sort' => $column,
                'dir' => $nextDir,
                'q' => request('q'),
                'status' => request('status'),
            ]);
        };
    @endphp
    <div class="main-content container-fluid">
        <section class="section">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
                        <h4 class="card-title mb-0">{{ __('inspection.for_user_title', ['name' => $userName]) }}</h4>
                        <a href="{{ route('user-inspections.stats', ['locale' => app()->getLocale()]) }}"
                            class="btn btn-secondary">
                            <iconify-icon icon="tabler:arrow-left"></iconify-icon>
                            <span class="d-none d-md-inline ms-2">{{ __('app.back') }}</span>
                        </a>
                    </div>

                    <form method="GET"
                        action="{{ route('user-inspections.for-user', ['locale' => app()->getLocale(), 'inspectionUser' => $userHash]) }}"
                        class="row g-2 align-items-end mb-4">
                        <div class="col-12 col-md-6 col-xl-4">
                            <label class="form-label mb-1" for="for-user-q">{{ __('inspection.inspection_name') }}</label>
                            <input type="search" id="for-user-q" name="q" value="{{ request('q') }}" class="form-control"
                                autocomplete="off">
                        </div>
                        <div class="col-12 col-md-6 col-xl-3">
                            <label class="form-label mb-1" for="for-user-status">{{ __('inspection.status') }}</label>
                            <select id="for-user-status" name="status" class="form-select">
                                <option value="">{{ __('inspection.all_statuses') }}</option>
                                <option value="Assigned" @selected($status === 'Assigned')>
                                    {{ __('inspection.status_assigned') }}</option>
                                <option value="In Progress" @selected($status === 'In Progress')>
                                    {{ __('inspection.in_progress') }}</option>
                                <option value="Completed" @selected($status === 'Completed')>{{ __('inspection.completed') }}
                                </option>
                                <option value="Closed" @selected($status === 'Closed')>{{ __('inspection.closed') }}</option>
                            </select>
                        </div>
                        <input type="hidden" name="sort" value="{{ $sort }}">
                        <input type="hidden" name="dir" value="{{ $dir }}">
                        <div class="col-12 col-md-auto">
                            <button type="submit" class="btn btn-primary w-100">
                                <iconify-icon icon="tabler:search"></iconify-icon>
                                <span class="d-none d-md-inline ms-2">{{ __('layouts.search_for') }}</span>
                            </button>
                        </div>
                        <div class="col-12 col-md-auto">
                            <a href="{{ route('user-inspections.for-user', ['locale' => app()->getLocale(), 'inspectionUser' => $userHash]) }}"
                                class="btn btn-secondary w-100">{{ __('app.reset') }}</a>
                        </div>
                    </form>

                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th><a
                                            href="{{ $sortLink('inspection_name') }}">{{ __('inspection.inspection_name') }}</a>
                                    </th>
                                    <th><a href="{{ $sortLink('assigned_date') }}">{{ __('inspection.assigned_date') }}</a>
                                    </th>
                                    <th><a
                                            href="{{ $sortLink('expiration_date') }}">{{ __('inspection.expiration_date') }}</a>
                                    </th>
                                    <th><a href="{{ $sortLink('status') }}">{{ __('inspection.status') }}</a></th>
                                    <th class="table-actions">{{ __('app.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @forelse ($items as $item)
                                    @php
                                        $statusKey = match (strtolower((string) $item->status)) {
                                            'completed' => 'inspection.completed',
                                            'closed' => 'inspection.closed',
                                            'in progress' => 'inspection.in_progress',
                                            'assigned' => 'inspection.status_assigned',
                                            default => null,
                                        };
                                    @endphp
                                    <tr>
                                        <td>{{ $item->inspection?->inspection_name ?? '-' }}</td>
                                        <td>{{ $item->assigned_date?->format('Y-m-d') ?? '-' }}</td>
                                        <td>{{ $item->expiration_date?->format('Y-m-d') ?? '-' }}</td>
                                        <td>
                                            @if (strtolower((string) $item->status) === 'completed')
                                                <span class="badge bg-success">{{ __($statusKey) }}</span>
                                            @elseif (strtolower((string) $item->status) === 'closed')
                                                <span class="badge bg-danger">{{ __($statusKey) }}</span>
                                            @elseif ($statusKey)
                                                <span class="badge bg-info">{{ __($statusKey) }}</span>
                                            @else
                                                {{ $item->status }}
                                            @endif
                                        </td>
                                        <td class="sticky-search-button">
                                            @if ((strtolower((string) $item->status) === 'closed' || $item->non_conformities_count >= 0) && $item->inspection)
                                                <a href="{{ route('user-inspections.view-completed', ['locale' => app()->getLocale(), 'userInspection' => $item->id]) }}"
                                                    class="btn btn-link p-0" title="{{ __('inspection.view_non_conformities') }}"
                                                    aria-label="{{ __('inspection.view_non_conformities') }}">
                                                    <iconify-icon icon="tabler:eye" class="fs-5"></iconify-icon>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            {{ __('inspection.no_inspections_assigned') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $items->links() }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection