{{-- Résultats de la liste des formations présentielles à planifier (rechargés en AJAX) --}}
<span id="ps-total" class="d-none">{{ $rows->total() }}</span>
<div class="table-responsive">
    <table class="table align-middle ps-table mb-0">
        <thead>
            <tr>
                <th style="width: 40px;"><input type="checkbox" class="form-check-input" id="ps-check-all" /></th>
                @php
                $sortable = ['user' => __('app.ps_user'), 'uid' => __('app.uid'), 'training' => __('app.training')];
                @endphp
                @foreach ($sortable as $key => $label)
                <th aria-sort="{{ ($sort ?? '') === $key ? (($dir ?? 'asc') === 'desc' ? 'descending' : 'ascending') : 'none' }}">
                    <a href="#" class="text-reset text-decoration-none d-inline-flex align-items-center gap-1" data-ps-sort="{{ $key }}" data-ps-dir="{{ ($sort ?? '') === $key ? ($dir ?? 'asc') : '' }}">
                        {{ $label }}
                        @if (($sort ?? '') === $key)
                        <i class="ti {{ ($dir ?? 'asc') === 'desc' ? 'ti-arrow-down' : 'ti-arrow-up' }}"></i>
                        @else
                        <i class="ti ti-arrows-sort text-muted"></i>
                        @endif
                    </a>
                </th>
                @endforeach
                <th>{{ __('app.ps_itinerary') }}</th>
                <th>{{ __('app.ps_status') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
            <tr>
                <td>
                    <input type="checkbox" class="form-check-input ps-check"
                        data-user="{{ $row->user_id }}"
                        data-training="{{ $row->training_id }}"
                        data-max="{{ (int) $row->max_attendancy }}" />
                </td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <span class="ps-avatar">{{ mb_strtoupper(mb_substr($row->fname, 0, 1) . mb_substr($row->lname, 0, 1)) }}</span>
                        <div class="lh-sm">
                            <div class="fw-semibold text-primary text-uppercase">{{ $row->lname }}</div>
                            <small class="text-muted">{{ $row->fname }}</small>
                        </div>
                    </div>
                </td>
                <td>{{ $row->uid }}</td>
                <td class="fw-semibold">{{ $row->training_prefix ? $row->training_prefix . ' · ' : '' }}{{ $row->training_name }}</td>
                <td>
                    @foreach ($itineraries[$row->user_id . '-' . $row->training_id] ?? [] as $label)
                    <span class="ps-pill">{{ $label }}</span>
                    @endforeach
                </td>
                <td><span class="ps-status">{{ __('app.ps_status_to_schedule') }}</span></td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-4">{{ __('app.no_data_available') }}</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-md-flex align-items-center justify-content-between mt-3 gap-3">
    <div class="d-flex align-items-center gap-3">
        <span class="text-muted">
            @if ($rows->total() > 0)
            {{ __('app.ps_range', ['from' => $rows->firstItem(), 'to' => $rows->lastItem(), 'total' => $rows->total()]) }}
            @else
            {{ __('app.ps_range', ['from' => 0, 'to' => 0, 'total' => 0]) }}
            @endif
        </span>
        <span class="text-muted">{{ __('app.ps_page_x_of_y', ['page' => $rows->currentPage(), 'pages' => max($rows->lastPage(), 1)]) }}</span>
    </div>

    @if ($rows->lastPage() > 1)
    @php
    $current = $rows->currentPage();
    $last = $rows->lastPage();
    $from = max(1, $current - 2);
    $to = min($last, $current + 2);
    @endphp
    <nav>
        <ul class="pagination mb-0">
            <li class="page-item {{ $rows->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $rows->previousPageUrl() ?: '#' }}" data-ps-page>{{ __('app.ps_previous') }}</a>
            </li>
            @if ($from > 1)
            <li class="page-item"><a class="page-link" href="{{ $rows->url(1) }}" data-ps-page>1</a></li>
            @if ($from > 2)<li class="page-item disabled"><span class="page-link">…</span></li>@endif
            @endif
            @for ($p = $from; $p <= $to; $p++)
            <li class="page-item {{ $p == $current ? 'active' : '' }}">
                <a class="page-link" href="{{ $rows->url($p) }}" data-ps-page>{{ $p }}</a>
            </li>
            @endfor
            @if ($to < $last)
            @if ($to < $last - 1)<li class="page-item disabled"><span class="page-link">…</span></li>@endif
            <li class="page-item"><a class="page-link" href="{{ $rows->url($last) }}" data-ps-page>{{ $last }}</a></li>
            @endif
            <li class="page-item {{ $rows->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $rows->nextPageUrl() ?: '#' }}" data-ps-page>{{ __('app.ps_next') }}</a>
            </li>
        </ul>
    </nav>
    @endif
</div>
