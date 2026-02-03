@extends('layouts.app-bo')
@section('title', __('menus.training_purchase'))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="vaadin:book-dollar"></iconify-icon>
                            {{ __("menus.training_purchase") }}
                        </h4>
                        @if (!$company->is_admin_paid_training)
                        <div class="card-subtitle">
                            <span class="@if ($available_credit) text-success @else text-warning @endif">
                                <b>{{ __('app.number_of_credits_available') }} : </b> <b>{{ $available_credit }}</b> 
                            </span>
                            @if (!$company->is_admin_paid_training)
                            <span class="ms-3 text-default"><b>|</b></span>
                            <span class="@if ($used_credit) text-warning @else text-success @endif ms-3">
                                <b>{{ __('app.number_of_credits_used') }} : </b> <b>{{ $used_credit }}</b> 
                            </span>
                            @endif
                        </div>
                        @endif
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('training-purchase.history-adding-credit', [$locale]) }}" class="btn btn-primary">
                            <i class="ti ti-file-dollar fs-4"></i>
                            {{ __("app.purchase_history_or_adding_credits") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="text-center">
                    <h5 class="card-title">
                        {{ __("app.use_credits_to_assign_trainings") }}
                    </h5>
                </div>
                @if (!$company->is_admin_paid_training)
                <form action="{{ route('training-purchase.select-trainees', [$locale]) }}" method="GET" class="needs-validation" novalidate>
                    <div class="row mb-4 mt-4">
                        <div class="col-md-12">
                            <div class="form-floating select2-auto-height">
                                <select class="form-select select2" id="training_id" name="training_id" aria-label="{{ __('app.training') }}" required>
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($trainings as $training)
                                    <option value="{{ $training->id }}" @if ($available_credit < $training->cost) disabled @endif>
                                        {{ $training->name }} [{{ $training->prefix }}] - {{ $training->cost }}
                                    </option>
                                    @endforeach
                                </select>
                                <label for="training_id">{{ __('app.training') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 text-center mb-3" title="@if (!$available_credit) {{ __('app.no_available_credit') }} @endif" data-bs-toggle="tooltip">
                            <button class="btn btn-success @if (!$available_credit) disabled @endif">
                                <i class="ti ti-user-plus fs-4"></i>
                                {{ __("app.select_participants") }}
                            </button>
                        </div>
                    </div>
                </form>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="text-center">
                    <h5 class="card-title">
                        {{ __("app.credits_usage_history") }}
                    </h5>
                </div>
                <div class="mt-3">
                    @if ($training_credit_usages->total() <= $training_credit_usages->perPage())
                    <p>{{ __('pagination.Showing') }} {{ $training_credit_usages->total() }} {{ __('pagination.results') }}</p>
                    @else
                    {{ $training_credit_usages->appends(request()->query())->links() }}
                    @endif
                </div>
                <div class="{{ $setting->table_div_class }}">
                    <table class="{{ $setting->table_class }}">
                        <thead class="{{ $setting->table_thead_class }}">
                            <tr>
                                <th>{{ __("app.date") }}</th>
                                @if ($company->is_admin_paid_training)
                                <th>{{ __("app.company") }}</th>
                                @endif
                                <th>{{ __("app.user_who_use_credits") }}</th>
                                <th>{{ __("app.training_name") }}</th>
                                <th class="text-center">{{ __("app.credits_amount") }}</th>
                                <th>{{ __('app.trainees') }}</th>
                                <th class="table-actions sticky-search-button">{{ __("app.actions") }}</th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($training_credit_usages as $training_credit_usage)
                            @php
                            $action = route('training-purchase.destroy', [$locale]);
                            $id = $training_credit_usage->id;
                            $name = $training_credit_usage->training->name . " (" . $training_credit_usage->company->name . ")";
                            $message_question = __('message.confirmation_delete_item');
                            $message_warning = '';
                            @endphp
                            <tr>
                                <td>{{ $training_credit_usage->date }}</td>
                                @if ($company->is_admin_paid_training)
                                <td>{{ $training_credit_usage->company->name }}</td>
                                @endif
                                <td>{{ $training_credit_usage->user->fname }} {{ $training_credit_usage->user->lname }}</td>
                                <td>{{ $training_credit_usage->training->name }}</td>
                                <td class="text-center">{{ $training_credit_usage->credit }}</td>
                                <td>
                                    @foreach ($training_credit_usage->getTraineesList($training_credit_usage->trainees) as $trainee)
                                    <div>[{{ $trainee->uid}}] {{ $trainee->fname}} {{ $trainee->lname}}</div>
                                    @endforeach
                                </td>
                                <td class="table-actions sticky-search-button">
                                    @if ($company->is_admin_paid_training && in_array($user->role_user->role_id, [1]))
                                    <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                        <i class="ti ti-trash fs-5"></i>
                                    </a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                            @if (!count($training_credit_usages))
                            <tr>
                                <td colspan="5">
                                    {{ __('app.no_results_found') }}
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        
    });
</script>
@endsection