@extends('layouts.app-bo')
@section('title', __('app.archived_forms') ?? 'Formulaires archivés')
@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h4 class="mb-3 mb-md-0">{{ __('app.archived_forms') ?? 'Formulaires archivés' }}</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('train-user.index', [$locale, $category_id]) }}" class="btn btn-secondary">
                <i class="ti ti-arrow-left me-1"></i> {{ __('app.back') ?? 'Retour' }}
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="{{ $setting->table_div_class ?? 'table-responsive' }}">
                <table class="table mb-0 text-nowrap">
                    <thead class="{{ $setting->table_thead_class ?? '' }}">
                        <tr>
                            <th class="text-center">{{ __('app.completed') ?? 'Complété' }}</th>
                            <th>{{ __('app.name') ?? 'Nom' }}</th>
                            <th class="table-actions">{{ __('app.actions') ?? 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="{{ $setting->table_tbody_class ?? '' }}">
                        @forelse ($archived_user_forms as $user_form)
                        <tr>
                            <td class="text-center" width="20%">
                                <i class="ti ti-circle-check fs-5 text-success"></i>
                                <span>&nbsp;{{ $user_form->completed_date }}</span>
                            </td>
                            <td>{{ $user_form->form->name }}</td>
                            <td class="table-actions">
                                <a href="{{ route('user-form.print', [$locale, $user_form->id]) }}" class="text-primary" title="{{ __('app.download') ?? 'Télécharger' }}" target="_blank">
                                    <i class="ti ti-download fs-5"></i>
                                </a>
                                <a href="{{ route('user-form.unarchive', [$locale, $user_form->id]) }}" class="text-success" title="{{ __('app.unarchive') ?? 'Désarchiver' }}"
                                    onclick="return confirm('{{ __('message.confirmation_unarchive_item') ?? 'Voulez-vous désarchiver ce formulaire ?' }}');">
                                    <i class="ti ti-archive-off fs-5"></i>
                                </a>
                                @php
                                    $action = route('user-form.destroy-id', [$locale, $user_form->id]);
                                    $id = $user_form->id;
                                    $name = $user_form->form->name;
                                    $message_question = __('message.confirmation_delete_item') ?? 'Êtes-vous sûr de vouloir supprimer ce formulaire ?';
                                    $message_warning = "";
                                @endphp
                                <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ $name }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger" title="{{ __('app.delete') ?? 'Supprimer' }}">
                                    <i class="ti ti-trash fs-5"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">{{ __('app.no_results_found') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('layouts.modal')
@endsection

