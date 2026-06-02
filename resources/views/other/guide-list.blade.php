@extends('layouts.app-bo')
@section('title', __('other.guides'))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-0 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="solar:question-circle-linear"></iconify-icon>
                            {{ __("other.guides") }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($guides) }}</b> {{ __('app.items') }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('guide.edit', [$locale, 0]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-plus fs-4"></i>
                            {{ __("other.create") }}
                        </a>
                        <a href="{{ route('guide.index', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card" id="training-demand">
            <div class="card-body">
                <div class="mt-3 text-end">
                    {{ $guides->appends(request()->query())->links() }}
                </div>
                <form action="{{ route('guide.list', $locale) }}" method="GET" id="form-search">
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="sticky-search-button sortable-header" data-sort="label">
                                        {{ __("app.name") }}
                                        @if($sort_by == 'label') <i class="ti ti-arrow-{{ $sort_order == 'asc' ? 'up' : 'down' }} fs-5"></i> @endif
                                    </th>
                                    <th class="sortable-header" data-sort="description">
                                        {{ __("app.description") }}
                                        @if($sort_by == 'description') <i class="ti ti-arrow-{{ $sort_order == 'asc' ? 'up' : 'down' }} fs-5"></i> @endif
                                    </th>
                                    <th class="sortable-header" data-sort="url">
                                        {{ __("other.link_to") }}
                                        @if($sort_by == 'url') <i class="ti ti-arrow-{{ $sort_order == 'asc' ? 'up' : 'down' }} fs-5"></i> @endif
                                    </th>
                                    <th class="sortable-header" data-sort="filename">
                                        {{ __("app.filename") }}
                                        @if($sort_by == 'filename') <i class="ti ti-arrow-{{ $sort_order == 'asc' ? 'up' : 'down' }} fs-5"></i> @endif
                                    </th>
                                    <th class="sortable-header" data-sort="videoname">
                                        {{ __("other.video") }}
                                        @if($sort_by == 'videoname') <i class="ti ti-arrow-{{ $sort_order == 'asc' ? 'up' : 'down' }} fs-5"></i> @endif
                                    </th>
                                    <th class="sortable-header" data-sort="authorized_role">
                                        {{ __("other.list_of_authorized_role") }}
                                        @if($sort_by == 'authorized_role') <i class="ti ti-arrow-{{ $sort_order == 'asc' ? 'up' : 'down' }} fs-5"></i> @endif
                                    </th>
                                    <th class="table-reference sticky-search-button">{{ __("app.actions") }}</th>
                                </tr>
                            </thead>
                            <thead class="thead-light">
                                <tr>
                                    <th class="sticky-search-button">
                                        <input type="text" class="form-control" id="label" name="label" value="{{ $label }}"/>
                                    </th>
                                    <th>
                                        <input type="text" class="form-control" id="description" name="description" value="{{ $description }}"/>
                                    </th>
                                    <th>
                                        <input type="text" class="form-control" id="url" name="url" value="{{ $url }}"/>
                                    </th>
                                    <th>
                                        <input type="text" class="form-control" id="filename" name="filename" value="{{ $filename }}"/>
                                    </th>
                                    <th>
                                        <input type="text" class="form-control" id="videoname" name="videoname" value="{{ $videoname }}"/>
                                    </th>
                                    <th>
                                        <input type="text" class="form-control" id="authorized_role" name="authorized_role" value="{{ $authorized_role }}"/>
                                    </th>
                                    <th class="sticky-search-button">
                                        <button class="btn bg-success-subtle text-success" type="submit" title="{{ __('app.search') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-search fs-4"></i>
                                        </button>
                                        <a class="btn bg-danger-subtle text-danger" href="{{ route('guide.list', $locale) }}" title="{{ __('app.reset_filter') }}" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                            <i class="ti ti-filter-off fs-4"></i>
                                        </a>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($guides as $guide)
                                @php
                                $action = route('guide.destroy', [$locale]);
                                $id = $guide->id;
                                $name = $guide->label;
                                $message_question = __('message.confirmation_delete_item');
                                $message_warning = '';
                                @endphp
                                <tr>
                                    <td class="sticky-search-button">{{ $guide->label }}</td>
                                    <td>{!! nl2br($guide->description) !!}</td>
                                    <td>{{ $guide->url }}</td>
                                    <td>
                                        @foreach(@unserialize($guide->filename) ?: [] as $key => $val) 
                                        {{ $key }}
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach(@unserialize($guide->videoname) ?: [] as $key => $val) 
                                        {{ $key }}
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach(@unserialize($guide->authorized_role) ?: [] as $key => $val) 
                                        <span class="badge text-bg-info">{{ $val }}</span> 
                                        @endforeach
                                    </td>
                                    <td class="table-reference sticky-search-button">
                                        <a href="{{ route('guide.edit', [$locale, $guide->id]) }}" class="text-primary">
                                            <i class="ti ti-edit fs-4"></i>
                                        </a>
                                        @if ($guide->filename)
                                        <a href="{{ route('guide.download', [$locale, $guide->id]) }}" class="text-info">
                                            <i class="ti ti-download fs-5"></i>
                                        </a>
                                        @endif
                                        <a href="javascript:void(0)" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" data-bs-toggle-tooltip="{{ __('title.delete') }}" class="text-danger delete">
                                            <i class="ti ti-trash fs-4"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

@endsection

@section('scripts')
<script type="text/javascript">
    $(function() {
        $('th.sortable-header').css('cursor', 'pointer').on('click', function() {
            var column = $(this).data('sort');
            var currentSort = '{{ $sort_by }}';
            var currentOrder = '{{ $sort_order }}';
            var newOrder = (column === currentSort && currentOrder === 'asc') ? 'desc' : 'asc';

            var url = new URL(window.location.href);
            url.searchParams.set('sort_by', column);
            url.searchParams.set('sort_order', newOrder);
            window.location.href = url.toString();
        });
    });
</script>
@endsection