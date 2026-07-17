@extends('layouts.app-bo')
@section('title', __('app.training_details'))
@section('content')

<style>
    #user-form-report .period-badge {
        background: var(--bs-primary-bg-subtle, #eef5ff);
        color: var(--bs-primary);
        border-radius: .5rem;
        padding: .65rem 1rem;
        font-size: .9rem;
    }
    #user-form-report .form-type-badge {
        font-size: .78rem;
        font-weight: 500;
        white-space: nowrap;
    }
    #user-form-report .matricule-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: .8rem;
        letter-spacing: .02em;
    }
    #user-form-report .legend-item {
        display: flex;
        align-items: center;
        gap: .6rem;
        padding: .5rem .75rem;
        border-radius: .5rem;
        background: var(--bs-light, #f8f9fa);
    }
    #user-form-report .legend-swatch {
        width: 1rem;
        height: 1rem;
        border-radius: .25rem;
        flex-shrink: 0;
    }
    #user-form-report tbody td {
        vertical-align: middle;
    }
    #user-form-report .supervisor-badge {
        font-size: .75rem;
        font-weight: 500;
    }
</style>

<div class="main-content container-fluid" id="user-form-report">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between gap-3">
                    <div class="mb-3 mb-md-0">
                        <h4 class="card-title d-flex align-items-center gap-2 mb-2">
                            <iconify-icon icon="fluent:notepad-edit-16-regular" width="28"></iconify-icon>
                            {{ __('app.training_details') }}
                        </h4>
                        <div class="card-subtitle d-flex flex-wrap align-items-center gap-2">
                            <span class="badge text-bg-light border">{{ __('menus.' . $type) }}</span>
                            <span class="badge text-bg-primary">{{ $user_forms->total() }} {{ __('app.items') }}</span>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="{{ route('statistic.user-form.export', array_merge(['locale' => $locale], request()->all())) }}" class="btn btn-secondary d-flex align-items-center gap-1">
                            <i class="ti ti-file-export"></i>
                            {{ __("app.export") }}
                        </a>
                        <a href="{{ route('training-report.list', $locale) }}" class="btn btn-info d-flex align-items-center gap-1">
                            <i class="ti ti-arrow-back-up"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>

                <div class="row g-2 mt-2">
                    <div class="col-md-6">
                        <div class="period-badge d-flex align-items-center gap-2">
                            <i class="ti ti-calendar-event"></i>
                            <span><strong>{{ __('app.start_date') }}</strong> — {{ $start_date }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="period-badge d-flex align-items-center gap-2">
                            <i class="ti ti-calendar-check"></i>
                            <span><strong>{{ __('app.end_date') }}</strong> — {{ $end_date ?? '—' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body p-0">
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }} mb-0" id="user-form-list">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th>{{ __("app.matricule") }}</th>
                                <th>{{ __("app.trainee") }}</th>
                                <th class="text-center">{{ __("app.status") }}</th>
                                <th class="text-center">{{ __("app.date") }}</th>
                                <th>{{ __("app.form_name") }}</th>
                                <th>{{ __("app.form_type") }}</th>
                                <th>{{ __("app.supervisor") }}</th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @forelse ($user_forms as $user_form)
                            @php
                            $form = $user_form->form;
                            if (!$form->name) continue;

                            $trainee = $user_form->getStatisticTrainee();
                            $assigning_supervisor = $user_form->getAssigningSupervisor();
                            $form_status = $user_form->getFormStatus();
                            $attest_date = $user_form->getStatisticAttestDate();
                            $cert_date = $user_form->getStatisticCertDate();

                            if ($form_status === 'completed') {
                                $status_badge = 'bg-success-subtle text-success';
                            } elseif ($form_status === 'in_progress') {
                                $status_badge = 'bg-warning-subtle text-warning';
                            } else {
                                $status_badge = 'bg-danger-subtle text-danger';
                            }

                            if ($form->is_supervisor == 1) {
                                $form_type = __('app.supervisor_s_form');
                                $form_type_badge = 'bg-info-subtle text-info';
                            } elseif ($form->is_meeting == 1) {
                                $form_type = __('app.meeting_form');
                                $form_type_badge = 'bg-warning-subtle text-warning';
                            } else {
                                $form_type = __('app.simple_form');
                                $form_type_badge = 'bg-secondary-subtle text-secondary';
                            }
                            @endphp
                            <tr>
                                <td>
                                    <span class="badge matricule-badge text-bg-light border">{{ $trainee->uid ?: '—' }}</span>
                                </td>
                                <td class="fw-medium">{{ $trainee->lname }} {{ $trainee->fname }}</td>
                                <td class="text-center">
                                    <span class="badge rounded-pill {{ $status_badge }}">{{ $user_form->getFormStatusLabel() }}</span>
                                </td>
                                <td class="text-center">
                                    @if ($attest_date)
                                    <div>
                                        <i class="ti ti-circle-check fs-4"></i>
                                        <br />
                                        {{ $attest_date }}
                                    </div>
                                    @endif
                                    @if ($cert_date)
                                    <div>
                                        <i class="ti ti-star fs-4"></i>
                                        <br />
                                        {{ $cert_date }}
                                    </div>
                                    @endif
                                    @if (!$attest_date && !$cert_date)
                                    <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $form->name }}</td>
                                <td>
                                    <span class="badge rounded-pill form-type-badge {{ $form_type_badge }}">{{ $form_type }}</span>
                                </td>
                                <td>
                                    @if ($assigning_supervisor)
                                    <span class="badge supervisor-badge text-bg-light border">{{ $assigning_supervisor->lname }} {{ $assigning_supervisor->fname }}</span>
                                    @else
                                    <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="ti ti-file-off fs-1 d-block mb-2"></i>
                                    {{ __('app.no_results_found') }}
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($user_forms->hasPages())
            <div class="card-footer bg-transparent border-top">
                {{ $user_forms->appends(request()->query())->links() }}
            </div>
            @endif
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title mb-3">{{ __('app.memo') }}</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <p class="text-muted small mb-2">{{ __('app.status') }}</p>
                        <div class="d-flex flex-wrap gap-2">
                            <div class="legend-item">
                                <span class="badge rounded-pill bg-success-subtle text-success">{{ __('app.completed') }}</span>
                            </div>
                            <div class="legend-item">
                                <span class="badge rounded-pill bg-warning-subtle text-warning">{{ __('app.in_progress') }}</span>
                            </div>
                            <div class="legend-item">
                                <span class="badge rounded-pill bg-danger-subtle text-danger">{{ __('app.not_started_yet') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-2">{{ __('app.date') }}</p>
                        <div class="d-flex flex-wrap gap-2">
                            <div class="legend-item">
                                <i class="ti ti-circle-check text-success"></i>
                                <span>{{ __('app.attestation') }}</span>
                            </div>
                            <div class="legend-item">
                                <i class="ti ti-star text-warning"></i>
                                <span>{{ __('app.certification') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
