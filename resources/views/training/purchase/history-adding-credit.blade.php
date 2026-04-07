@extends('layouts.app-bo')
@section('title', __('app.purchase_history_or_adding_credits'))
@section('content')
<style>
    .card-border {
        margin-top: 10px;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
    }
</style>
@php $all_paid = 1; @endphp
<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            <iconify-icon icon="vaadin:book-dollar"></iconify-icon>
                            {{ __("app.purchase_history_or_adding_credits") }}
                        </h4>
                        @if (!$company->is_admin_paid_training)
                        <div class="card-subtitle @if ($available_credit) text-success @else text-warning @endif">
                            <b>{{ __('app.number_of_credits_available') }} : </b> <b>{{ $available_credit }} @if ($unpaid_credit) <span class="text-danger">({{ __('app.unpaid') }} : {{ $unpaid_credit }})</span> @endif</b> 
                        </div>
                        @endif
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        @if (in_array($user->role_user->role_id, [1]))
                            @if (!$company->is_admin_paid_training)
                            <span
                                class="d-inline-block"
                                data-bs-toggle="tooltip"
                                title="cette fonctionnalité n'est pas encore disponible"
                                style="cursor: not-allowed;"
                            >
                                <button type="button" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9" disabled>
                                    <i class="ti ti-file-dollar fs-4"></i>
                                    {{ __("app.buy_credits_by_bank_card") }}
                                </button>
                            </span>
                            @endif
                            @if (Auth::user()->username == 'strainer1' && $company->is_admin_paid_training)
                            <a href="#" class="btn btn-warning d-flex align-items-center gap-1 fs-3 py-2 px-9" data-bs-toggle="modal" data-bs-target="#modal-dialog-add-credits" id="dialog-add-credits">
                                <i class="ti ti-credit-card fs-4"></i>
                                {{ __("app.add_credits") }}
                            </a>
                            @endif
                            @if (!$company->is_admin_paid_training)
                            <a href="#" class="btn btn-secondary d-flex align-items-center gap-1 fs-3 py-2 px-9" data-bs-toggle="modal" data-bs-target="#modal-dialog-request-quote-credits" id="dialog-request-quote-credits">
                                <i class="ti ti-mail-dollar fs-4"></i>
                                {{ __("app.request_quote_for_adding_credits") }}
                            </a>
                            @endif
                        @endif
                        <a href="{{ route('training-purchase.index', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
                @if (session('payment_url'))
                <div class="text-center mt-3">
                    <div class="card-border badge border-info">
                        <h5 class="text-info mt-2 ms-3 me-3">{{ __('message.stripe_payment_in_progress') }}</h5>
                    </div>
                </div>
                @endif
                <div class="mt-3">
                    @if ($training_credit_purchases->total() <= $training_credit_purchases->perPage())
                    <p>{{ __('pagination.Showing') }} {{ $training_credit_purchases->total() }} {{ __('pagination.results') }}</p>
                    @else
                    {{ $training_credit_purchases->appends(request()->query())->links() }}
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
                                <th class="text-center">{{ __("app.number_of_credits") }}</th>
                                <th class="text-center">{{ __("app.credit_amounts") }}</th>
                                <th>{{ __("app.invoice") }}</th>
                                <th class="text-center">{{ __("app.paid") }}</th>
                                <th class="table-actions sticky-search-button">{{ __("app.actions") }}</th>
                            </tr>
                        </thead>
                        <tbody class="{{ $setting->table_tbody_class }}">
                            @foreach ($training_credit_purchases as $training_credit_purchase)
                            @php
                            $action = route('training-purchase.destroy-payment', [$locale]);
                            $id = $training_credit_purchase->id;
                            $name = $training_credit_purchase->credit . ' ' . __('app.credits') . " (" . $training_credit_purchase->company->name . ")";
                            $message_question = __('message.confirmation_delete_item');
                            $message_warning = '';
                            if (!$training_credit_purchase->paid) $all_paid = 0;
                            @endphp
                            <tr>
                                <td>{{ $training_credit_purchase->date }}</td>
                                @if ($company->is_admin_paid_training)
                                <td>{{ $training_credit_purchase->company->name }}</td>
                                @endif
                                <td class="text-center">{{ $training_credit_purchase->credit }}</td>
                                <td class="text-center">$ {{ $training_credit_purchase->amount }}</td>
                                <td>{{ $training_credit_purchase->invoice_id ? '[Stripe]' : '[Paelo]' }} {{ $training_credit_purchase->invoice_number }}</td>
                                <td class="text-center">
                                    @if ($training_credit_purchase->paid)
                                    <i class="ti ti-check fs-6 text-success"></i>
                                    @else
                                    <i class="ti ti-x fs-6 text-danger"></i>
                                    @endif
                                </td>
                                <td class="table-actions sticky-search-button">
                                    @if ($company->is_admin_paid_training && !$training_credit_purchase->paid && false)
                                    <a href="#" class="text-success" data-id="{{ $training_credit_purchase->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-confirm-payment" id="dialog-confirm-payment" title="{{ __('app.validate_payment') }}">
                                        <i class="ti ti-check fs-4"></i>
                                    </a>
                                    @endif
                                    @if ($training_credit_purchase->payment_url)
                                    <a href="{{ $training_credit_purchase->payment_url }}" class="text-primary" target="__blank" data-bs-toggle="tooltip" title="{{ __('app.go_to_invoice_payment_page') }}">
                                        <i class="ti ti-link fs-5"></i>
                                    </a>
                                    @endif
                                    @if ($training_credit_purchase->invoice_url)
                                    <a href="{{ $training_credit_purchase->invoice_url }}" class="text-primary" download="{{ $training_credit_purchase->invoice_number }}" data-bs-toggle="tooltip" title="{{ __('app.download_the_invoice') }}">
                                        <i class="ti ti-cloud-down fs-5"></i>
                                    </a>
                                    @endif
                                    @if (!$training_credit_purchase->paid && in_array($user->role_user->role_id, [1]))
                                    <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete">
                                        <i class="ti ti-trash fs-5"></i>
                                    </a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                            @if (!count($training_credit_purchases))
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

<!-- Modal modal-dialog-buy-credits -->
<form action="{{ route('training-purchase.store', $locale) }}" method="POST" id="modal-form-dialog-buy-credits" class="needs-validation" novalidate>
    @csrf
    <div id="modal-dialog-buy-credits" class="modal fade" tabindex="-1" aria-labelledby="modal-buy-credits-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-success text-white">
                    <h4 class="modal-title text-white" id="modal-buy-credits-label">
                        {{ __('app.buy_credits_by_bank_card') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        @if ($stripe_type == 'company')
                        <div class="alert alert-success w-100 p-3">{{ __('app.message_stripe_customer_account_company') }}</div>
                        @elseif ($stripe_type == 'user')
                        <div class="alert alert-warning w-100 p-3">{{ __('app.message_stripe_customer_account_personal') }}</div>
                        @else 
                        <div class="alert alert-danger w-100 p-3">{{ __('app.message_stripe_customer_account_not_found') }}</div>
                        @endif
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="amount_credit" name="amount_credit" value="" placeholder="{{ __('app.number_of_credits_you_wish_to_purchase') }}" required />
                                <label for="amount">{{ __('app.number_of_credits_you_wish_to_purchase') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="amount_dollar" name="amount_dollar" value="" placeholder="{{ __('app.amount_of_credit_in_canadian_dollars') }}" required readonly />
                                <label for="amount">{{ __('app.amount_of_credit_in_canadian_dollars') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="card-border">
                        <span style="font-size:16px;">🔒</span>
                        <strong>{{ __('app.secure_payment_via_stripe') }}</strong><br>
                        <span class="ms-4">{{ __('app.your_banking_information_protected_processed_securely') }}</span>
                    </div>
                </div>
                <div class="modal-footer form-actions">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary" id="amount_pay">
                        <i class="ti ti-brand-stripe fs-4"></i>
                        {{ __('app.proceed_to_payment') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
 </form>

<!-- Modal modal-dialog-request-quote-credits -->
<form action="{{ route('training-purchase.request-quote-credits', $locale) }}" method="POST" id="modal-form-dialog-request-quote-credits" class="needs-validation" novalidate>
    @csrf
    <div id="modal-dialog-request-quote-credits" class="modal fade" tabindex="-1" aria-labelledby="modal-request-quote-credits-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-secondary text-white">
                    <h4 class="modal-title text-white" id="modal-request-quote-credits-label">
                        {{ __('app.request_quote_for_adding_credits') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="name" name="name" value="{{ $user->fname }} {{ $user->lname }}" placeholder="{{ __('app.applicant_name') }}" required />
                                <label for="name">{{ __('app.applicant_name') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="amount" name="amount" value="" placeholder="{{ __('app.purchase_credit_dollar_amounts') }}" required />
                                <label for="amount">{{ __('app.purchase_credit_dollar_amounts') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="message" name="message" placeholder="{{ __('app.applicant_message') }}" style="height: 115px;" required></textarea>
                                <label for="message">{{ __('app.applicant_message') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer form-actions">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary">
                        <i class="ti ti-mail fs-4"></i>
                        {{ __('app.send') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal modal-dialog-add-credits -->
<form action="{{ route('training-purchase.add-credits', $locale) }}" method="POST" id="modal-form-dialog-add-credits" class="needs-validation" enctype="multipart/form-data" novalidate>
    @csrf
    <div id="modal-dialog-add-credits" class="modal fade" tabindex="-1" aria-labelledby="modal-add-credits-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-warning text-white">
                    <h4 class="modal-title text-white" id="modal-add-credits-label">
                        {{ __('app.add_credits') }}
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if (Auth::user()->username == 'strainer1' && Auth::user()->company->is_admin_paid_training)
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="company_id" name="company_id" aria-label="{{ __('app.company') }}" required>
                                    <option value="">{{ __('app.select') }}...</option>
                                    @foreach ($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                    @endforeach
                                </select>
                                <label for="company_id">{{ __('app.company') }}</label>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="add_amount_credit" name="amount_credit" value="" placeholder="{{ __('app.number_of_credits') }}" required />
                                <label for="amount">{{ __('app.number_of_credits') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="invoice_number" name="invoice_number" value="" placeholder="{{ __('app.applicant_name') }}" required />
                                <label for="name">{{ __('app.invoice_number') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form mb-3">
                                <label class="form-label" for="invoice">{{ __('app.upload_invoice') }}</label>
                                <input class="form-control" type="file" id="invoice_file" name="invoice_file" accept="application/pdf,image/*" placeholder="{{ __('app.select_file') }}">
                            </div>
                        </div>
                    </div>
                    <!--
                    <div class="card-border">
                        <span style="font-size:16px;">⚠️</span>
                        <span>{{ __('app.message_add_credits') }}</span>
                    </div>
                    -->
                </div>
                <div class="modal-footer form-actions">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-primary-subtle text-primary">
                        <i class="ti ti-credit-card fs-4"></i>
                        {{ __('app.add') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Confirm Modal --> 
<form action="{{ route('training-purchase.confirm-payment', $locale) }}" method="POST" id="modal-form-dialog-confirm-payment" class="needs-validation" novalidate>
    @csrf
    <input type="hidden" value="" name="id" id="confirm-payment-id" />
    <div class="modal fade" id="modal-dialog-confirm-payment" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-warning text-white">
                    <h4 class="modal-title text-white">{{ __('app.confirmation_add_credit') }}</h4>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="font-size:20px;" class="mt-0">
                    {{ __('app.confirmation_add_credit_message') }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ti ti-circle-x fs-4"></i>
                        {{ __('app.cancel') }}
                    </button>
                    <button type="submit" class="btn bg-success-subtle text-success">
                        <i class="ti ti-check fs-4"></i>
                        {{ __('app.ok') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        $("#amount_credit").on("change keyup input", function() {
            let amount_credit = $(this).val();
            let rate = <?= $rate ?>;
            $("#amount_dollar").val(amount_credit * rate);
        }).change();

        $("#dialog-confirm-payment").click(function() {
            let id = $("#dialog-confirm-payment").data('id');
            $("#confirm-payment-id").val(id);
        });

        var payment_url = "{{ session('payment_url') }}";
        if (payment_url) {
            window.open(payment_url, "_blank");
        }

        var all_paid = "{{ $all_paid }}";
        if (all_paid == "0") {
           setInterval(function() {
                window.location.reload();
            }, 300000);
        }
    });
</script>
@endsection