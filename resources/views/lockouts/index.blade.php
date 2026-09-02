@extends('layouts.app-bo')
@section('title', __('app.lockout_management'))
<style>
    .bg-draft {
        background-color: #d5cea9;
        color: #000 !important;
    }
    .bg-writed {
        background-color: #0074ba;
        color: #fff;
    }

    .bg-verified {
        background-color: #f0ec26;
        color: #000 !important;
    }

    .bg-approved {
        background-color: #23c260;
        color: #fff;
    }

    .bg-in_verification {
        background-color: #ff6b6b;
        color: #fff;
    }
</style>
@section('content')
    <div class="main-content container-fluid">
        <section class="section">
            <div class="card" id="training-demand">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                <iconify-icon icon="material-symbols-light:flowsheet-outline"></iconify-icon>
                                {{ __("app.lockout_management") }}
                            </h4>
                           <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($lockouts) }}</b> {{ __('app.items') }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                            <a href="{{ route('lockouts.download-pdf', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <iconify-icon icon="streamline:download-file"></iconify-icon>
                                {{ __("lockouts.links.blank_lockout_sheet") }}
                            </a>
                            @if(Auth::user()->is_lockout_resp)
                            <a href="{{ route('lockouts.create', [$locale]) }}" class="btn btn-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <iconify-icon icon="tabler:plus"></iconify-icon>
                                {{ __("app.add") }}
                            </a>
                            @endif
                            <a href="{{ route('dashboard', $locale) }}" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9">{{ __('app.back') }}</a>
                        </div>
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th class="sticky-search-button table-actions">{{ __("app.actions") }}</th>
                                <th>{{ __("lockouts.table.id") }}</th>
                                <th>{{ __("lockouts.table.equipment_id") }}</th>
                                <th>{{ __("lockouts.table.equipment_description") }}</th>
                                <th>{{ __("lockouts.table.equipment_image") }}</th>
                                <th>{{ __("lockouts.table.title") }}</th>
                                <th>{{ __("lockouts.table.status") }}</th>
                                <th>{{ __("lockouts.date_de_creation") }}</th>
                                <th>{{ __("lockouts.table.lieu_division") }}</th>
                                <th>{{ __("lockouts.table.department") }}</th>
                                <th>{{ __("lockouts.table.sub_department") }}</th>
                                <th>{{ __("lockouts.table.created_by") }}</th>
                            </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($lockouts as $lockout)
                                    <tr>
                                        <td class="sticky-search-button table-actions">
                                            <a href="{{ route('lockouts.show', [$locale, 'lockout' => $lockout]) }}" class="text-primary view" title="{{ __('lockouts.button.title_show') }}">
                                                <i class="ti ti-eye fs-5"></i>
                                            </a>
                                            @if(Auth::user()->is_lockout_resp)
                                            <a href="{{ route('lockouts.edit', [$locale, 'lockout' => $lockout]) }}" class="text-primary check" title="{{ __('lockouts.button.title_edit') }}">
                                                <i class="ti ti-edit fs-5 text-success"></i>
                                            </a>
                                            <a href="{{ route('lockouts.configure', [$locale, 'lockout' => $lockout]) }}" class="text-primary check" title="{{ __('lockouts.button.title_configure') }}">
                                                <i class="ti ti-settings fs-5 text-primary"></i>
                                            </a>
                                            @endif
                                            <a href="{{ route('lockouts.print', [$locale, 'lockout' => $lockout]) }}" class="text-primary check" title="{{ __('lockouts.button.title_print') }}">
                                                <i class="ti ti-printer fs-5 text-success"></i>
                                            </a>
                                            @if(Auth::user()->is_lockout_resp)
                                            <a href="{{ route('lockouts.copy', [$locale, 'lockout' => $lockout]) }}" class="text-primary check" title="{{ __('lockouts.button.title_copy') }}">
                                                <i class="ti ti-copy fs-5 text-success"></i>
                                            </a>
                                            <a href="{{ route('lockouts.link', [$locale, 'lockout' => $lockout]) }}" class="text-primary check" title="{{ __('lockouts.button.title_link') }}">
                                                <i class="ti ti-link fs-5 text-success"></i>
                                            </a>
                                            <a href="{{ route('lockouts.merge', [$locale, 'lockout' => $lockout]) }}" class="text-primary check" title="{{ __('lockouts.button.title_merge') }}">
                                                <i class="ti ti-plus fs-5 text-success"></i>
                                            </a>
                                            <form action="{{ route('lockouts.destroy', [$locale, 'lockout' => $lockout]) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link p-0" onclick="return confirm('{{ __('lockouts.message.confirm_delete') }}')">
                                                    <i class="ti ti-trash fs-5 text-danger" title="{{ __('lockouts.button.title_delete') }}"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </td>
                                        <td>{{ $lockout->id }}</td>
                                        <td>{{ $lockout->equipment_id }}</td>
                                        <td>
                                            {{ $lockout->equipment_description }}
                                        <br>
                                            @if($lockout->linkedLockout)
                                                <div class="d-flex align-items-center gap-2">
                                                    <a href="{{ route('lockouts.show', [$locale, $lockout->linkedLockout]) }}" class="text-primary">
                                                        {{ $lockout->linkedLockout->code }} - {{ $lockout->linkedLockout->title }}
                                                    </a>

                                                    @if(Auth::user()->is_lockout_resp)
                                                        <form action="{{ route('lockouts.unlink', [$locale, $lockout]) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-link p-0" onclick="return confirm('{{ __('lockouts.message.confirm.unlink') }}')">
                                                                <i class="ti ti-link-off fs-5 text-danger" title="{{ __('lockouts.button.title.unlink') }}"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <img src="{{ $lockout->equipment_image_filepath }}"
                                                 alt="{{ $lockout->equipment_description }}"
                                                 title="{{ $lockout->equipment_description }}"
                                                 class="img-thumbnail"
                                                 style="max-width: 64px;">
                                        </td>
                                        <td>{{ $lockout->title }}</td>
                                        <td>
                                            <span class="badge bg-{{ $lockout->status }}">{{ __("lockouts.status.$lockout->status") }}</span>
                                        </td>
                                        <td>{{ $lockout->created_at }}</td>
                                        <td>{{ $lockout->location?->name }}</td>
                                        <td>{{ $lockout->department->name }}</td>
                                        <td>{{ $lockout->subDepartment->name }}</td>
                                        <td>{{ $lockout->createdBy->fname . ' ' . $lockout->createdBy->lname }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $lockouts->links() }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
