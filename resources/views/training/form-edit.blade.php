@extends('layouts.app-bo')
@section('title', !isset($form) ? __("app.create_form") : (__('app.update_form') . ' : ' . $form->name))
@section('content')
@php use Illuminate\Support\Facades\Storage; @endphp

<div class="main-content container-fluid">
    <section class="section">
        <form action="{{ route('form.store', $locale) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            @csrf
            <input type="hidden" name="id" value="{{ isset($form) ? $form->id : '' }}" />
            <input type="hidden" name="company_id" value="{{ $company->id }}" />
            <input type="hidden" name="category_id" value="{{ $category->id }}" />
            <div class="card">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                @if (isset($form))
                                {{ __("app.update_form") }} : {{ $form->name }}
                                @else
                                {{ __("app.create_form") }}
                                @endif
                            </h4>
                            <div class="mb-3 card-subtitle"><b>{{ __('app.category') }} : </b> {{ __('menus.' . $category->code) }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6">
                            <a href="{{ route('training.index', [$locale]) . '#' . $category->code }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <i class="ti ti-arrow-back-up fs-4"></i>
                                {{ __("app.back") }}
                            </a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') ? : (isset($form) ? $form->name : '') }}" placeholder="{{ __('app.name') }}" required />
                                <label for="name">{{ __('app.name') }}</label>
                                @error('name')<div class="alert alert-danger">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="contractor_assign" name="contractor_assign" value="1" placeholder="{{ __('app.can_be_assigned_by_a_contractor') }} ?" {{ old('contractor_assign') ? 'checked' : (isset($form) && $form->contractor_assign ? 'checked' : '') }}>
                                <label class="form-check-label" for="contractor_assign">{{ __('app.can_be_assigned_by_a_contractor') }} ?</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="presentiel" name="presentiel" value="1" placeholder="{{ __('app.is_this_a_presentiel_training_form') }} ?" {{ old('presentiel') ? 'checked' : (isset($form) && $form->presentiel ? 'checked' : '') }}>
                                <label class="form-check-label" for="presentiel">{{ __('app.is_this_a_presentiel_training_form') }} ?</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="is_supervisor" name="is_supervisor" value="1" placeholder="{{ __('app.supervisor_s_form') }} ?" {{ old('is_supervisor') ? 'checked' : (isset($form) && $form->is_supervisor ? 'checked' : '') }}>
                                <label class="form-check-label" for="is_supervisor">{{ __('app.supervisor_s_form') }} ?</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="is_meeting" name="is_meeting" value="1" placeholder="{{ __('app.is_this_a_meeting_form') }} ?" {{ old('is_meeting') ? 'checked' : (isset($form) && $form->is_meeting ? 'checked' : '') }}>
                                <label class="form-check-label" for="is_meeting">{{ __('app.is_this_a_meeting_form') }} ?</label>
                            </div>
                        </div>
                    </div>
                    <div class="row div_training_id">
                        <div class="col-md-12">
                            <div class="form-floating mb-3 select2-auto-height">
                                <select class="form-select select2" id="training_id" name="training_id" aria-label="{{ __('app.training') }}">
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($trainings as $training)
                                    <option value="{{ $training->id }}" {{ old('training_id') ? 'selected' : (isset($form) && $training->id == $form->training_id ? 'selected' : '') }}>[{{ $training->prefix }}] {{ $training->name }}</option>
                                    @endforeach
                                </select>
                                <label for="training_id">{{ __('app.training') }}</label>
                            </div>
                        </div>
                    </div>
                    <br/>
                    <div class="form-actions">
                        <div class="card-body border-top text-center">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy fs-4"></i>
                                {{ __('app.save') }}
                            </button>
                            <a href="{{ route('training.index', [$locale]) . '#' . $category->code }}" class="btn bg-danger-subtle text-danger ms-6">
                                <i class="ti ti-circle-x fs-4"></i>
                                {{ __('app.cancel') }}
                            </a>
                        </div>
                    </div>
                    @if ($has_assign_to_user)
                    <div class="text-center">
                        <span class="mb-3 badge bg-primary-subtle text-primary text-wrap" style="line-height: 2;font-size: 0.85rem;padding: 20px;width: 100%;text-align: center;--bs-badge-color: #000;">
                            {{ __('app.assign_to_user_text_warning') }}
                        </span>
                    </div>
                    @endif
                </div>
            </div>
            @if (isset($form))
            <div class="card">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                {{ __('app.form_fields') }}
                            </h4>
                            <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($form_fields) }}</b> {{ __('app.items') }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6">
                            <a href="{{ route('form-field.create', [$locale, $form->id]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9" id="create-form-field">
                                <i class="ti ti-plus fs-4"></i>
                                {{ __("app.add_new") }}
                            </a>
                        </div>
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}" id="form-field-list">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th class="table-reference">#</th>
                                    <th class="table-reference">{{ __("app.order") }}</th>
                                    <th>{{ __("app.field") }}</th>
                                    <th>{{ __("app.type") }}</th>
                                    <th>{{ __("app.required") }}</th>
                                    <th class="table-actions">{{ __("app.actions") }}</th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @foreach ($form_fields as $form_field)
                                @php
                                $action = route('form-field.destroy', [$locale, $form->id]);
                                $id = $form_field->id;
                                $name = $form_field->field;
                                $message_question = __('message.confirmation_delete_item');
                                $message_warning = "";
                                @endphp
                                <tr data-id="{{ $form_field->id }}" class="line">
                                    <td class="table-reference">{{ $form_field->id }}</td>
                                    <td class="table-reference drag-handle" style="cursor: move;" data-bs-toggle-tooltip="{{ __('title.up_down') }}"><i class="ti ti-arrows-up-down fs-5"></i></td>
                                    <td>{{ $form_field->field }}</td>
                                    <td>{{ __('app.' . $form_field_types[$form_field->type]) }}</td>
                                    <td>
                                        @if ($form_field->required == 1)
                                        <i class="ti ti-square-rounded-check fs-5 text-success"></i>
                                        @elseif ($form_field->required == 0)
                                        <i class="ti ti-square-rounded-x fs-5 text-danger"></i>
                                        @else
                                        <i class="ti ti-square-rounded fs-5 text-muted"></i>
                                        @endif
                                    </td>
                                    <td class="table-actions">
                                        <a href="{{ route('form-field.edit', [$locale, $form->id, $form_field->id]) }}" class="text-primary edit form-form-field-edit" data-id="{{ $form_field->id }}" data-bs-toggle-tooltip="{{ __('title.edit') }}">
                                            <i class="ti ti-edit fs-5"></i>
                                        </a>
                                        <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                                            <i class="ti ti-trash fs-5"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                {{ __('app.images_form') }}
                            </h4>
                            <div class="mb-3 card-subtitle">{{ __('app.Total') }} <b>{{ count($form_images ?? []) }}</b> {{ __('app.items') }}</div>
                        </div>
                        <a href="{{ route('form-image.index', [$locale, $form->id]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-photo-plus fs-4"></i>
                            {{ __('app.manage_images') }}
                        </a>
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        <table class="{{ $setting->table_class }}">
                            <thead class="{{ $setting->table_thead_class }}">
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('app.preview') }}</th>
                                    <th>{{ __('app.order') }}</th>
                                    <th>{{ __('app.margins') }}</th>
                                    <th>URL</th>
                                    <th class="table-actions">{{ __('app.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="{{ $setting->table_tbody_class }}">
                                @forelse ($form_images as $form_image)
                                <tr>
                                    <td class="table-reference">{{ $form_image->id }}</td>
                                    <td style="width: 140px;">
                                        <img src="{{ Storage::url($form_image->image_path) }}" alt="form-image-{{ $form_image->id }}" class="img-fluid rounded border" style="max-height: 90px; object-fit: contain;">
                                    </td>
                                    <td>{{ $form_image->order }}</td>
                                    <td class="small text-muted">
                                        T: {{ $form_image->margin_top }}px /
                                        R: {{ $form_image->margin_right }}px /
                                        B: {{ $form_image->margin_bottom }}px /
                                        L: {{ $form_image->margin_left }}px
                                    </td>
                                    <td class="text-truncate" style="max-width: 220px;">
                                        <a href="{{ Storage::url($form_image->image_path) }}" target="_blank">{{ Storage::url($form_image->image_path) }}</a>
                                    </td>
                                    <td class="table-actions">
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('form-image.index', [$locale, $form->id]) . '?image_id=' . $form_image->id }}" class="btn btn-sm btn-primary d-flex align-items-center gap-1">
                                                <i class="ti ti-edit"></i>
                                            </a>
                                            <form action="{{ route('form-image.destroy', [$locale, $form->id]) }}" method="POST" onsubmit="return confirm('{{ __('message.confirmation_delete_item') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="id" value="{{ $form_image->id }}">
                                                <input type="hidden" name="form_id" value="{{ $form->id }}">
                                                <button type="submit" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        {{ __('app.no_images_yet') }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </form>
    </section>
</div>

<script type="text/javascript">
    // Dropzone.autoDiscover = false;
    $(function() {
        const exclusiveCheckboxes = ["#contractor_assign", "#presentiel", "#is_supervisor", "#is_meeting"];

        function applyExclusiveState() {
            let active = null;

            exclusiveCheckboxes.forEach(function(id) {
                if (active === null && $(id).is(":checked")) {
                    active = id;
                }
            });

            exclusiveCheckboxes.forEach(function(id) {
                if (active && id !== active) {
                    $(id).prop("disabled", true);
                } else {
                    $(id).prop("disabled", false);
                }
            });

            if (active === "#presentiel") {
                $("div.div_training_id").show();
                $("#training_id").prop("required", true);
            } else {
                $("div.div_training_id").hide();
                $("#training_id").val("").trigger("change");
                $("#training_id").prop("required", false);
            }
        }

        exclusiveCheckboxes.forEach(function(id) {
            $(id).change(applyExclusiveState);
        });

        applyExclusiveState();

        $("table#form-field-list tbody").sortable({
            handle: ".drag-handle",
            items: "tr.line",
            cursor: "move",
            placeholder: "ui-state-highlight",
            start: function(e, ui) {
                ui.placeholder.height(ui.item.height());
            },
            update: function(event, ui) {
                var elements = $(this).sortable('toArray', {
                    attribute: 'data-id'
                });
                $.ajax({
                    url: '{{ route("form-field.update.order", [$locale]) }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        form_id: '{{ isset($form) ? $form->id : 0 }}',
                        ids: elements
                    },
                    dataType: 'json',
                    success: function() {
                        toastr.success(
                            "success",
                            "{{ __('message.order_updated') }}", {
                                showMethod: "fadeIn",
                                hideMethod: "fadeOut",
                                timeOut: 1000,
                                closeButton: true
                            }
                        );
                    }
                });
            }
        });
        $("#table#module-task-list tbody").disableSelection();
    });
</script>

@endsection