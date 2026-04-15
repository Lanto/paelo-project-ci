@extends('layouts.app-bo')
{{-- Changement : Titre de la page pour les équipements --}}
@section('title', __('users.equipment')) 
@section('content')
<div class="main-content container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                {{-- Changement : Titre principal --}}
                <h3>{{ __('users.equipment') }}</h3>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                {{-- Changement : Bouton de création, route et texte --}}
                <a class="btn btn-outline-success" href="#" data-bs-toggle="modal" data-bs-target="#createEquipmentModal">{{ __('users.create_equipment') }}</a>
            </div>
            <div class="card-body table-responsive">
                <table id="default_order" class="table table-striped table-bordered display text-nowrap">
                    <thead>
                        <tr>
                            <th style="display: none;">#</th>
                            <th>{{ __('other.name') }}</th>
                            <th style="display: none;">{{ __('users.company') }}</th>
                            <th class="text-center table-actions">{{ __('other.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Changement : Boucle sur la collection 'equipments' --}}
                        @foreach($equipments as $equipment)
                        <tr>
                            <td style="display: none;">{{ $equipment->id }}</td>
                            <td>{{ $equipment->name }}</td>
                            <td style="display: none;">{{ $equipment->company_id}}</td>
                            <td class="text-center table-actions">
                                <div class="btn-location" role="location" aria-label="Equipment Actions">
                                    {{-- Changement : Cible du modal d'édition --}}
                                    <a href="javascript:void(0)" class="btn icon btn-warning" data-bs-toggle-tooltip="{{ __('title.edit') }}" data-bs-toggle="modal" data-bs-target="#edit-equipment-modal-{{ $equipment->id }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                            <path d="M20.71 7.04l-3.75-3.75c-.78-.78-2.05-.78-2.83 0L2.29 16.29c-.39.39-.6.91-.6 1.46v4.25c0 .41.34.75.75.75h4.25c.55 0 1.07-.21 1.46-.6L20.71 9.87c.39-.39.6-.91.6-1.46v-4.25c0-.41-.34-.75-.75-.75zm-13.16 12.52l-1.85.62.62-1.85 9.33-9.33 1.23 1.23-9.33 9.33z" />
                                        </svg>
                                    </a>&nbsp;
                                    {{-- Changement : Route de suppression --}}
                                    <form action="{{ route('equipment.destroy', ['locale' => app()->getLocale(), 'id' => $equipment->id]) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn icon btn-danger" data-bs-toggle-tooltip="{{ __('title.delete') }}" onclick="return confirm('{{ __('message.confirmation_remove') }}');">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                <path d="M19 5h-4.2l-.8-1H9.97l-.8 1H5v2h14V5zm-3 12H8l-.6-7.6h10.3L16 17zm-2.25-8.75c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25zm-3.5 0c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25zm6.5 0c0 .41-.34.75-.75.75s-.75-.34-.75-.75V7c0-.41.34-.75.75-.75s.75.34.75.75v1.25z" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

{{-- Changement : Nom et ID du modal de création --}}
<!-- Create Equipment Modal -->
<div class="modal fade text-left" id="createEquipmentModal" tabindex="-1" role="dialog" aria-labelledby="createEquipmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title white" id="createEquipmentModalLabel">
                {{-- Changement : Titre du modal de création --}}
                {{ __('users.create_equipment') }}
                </h5>
                <button type="button" class="btn-close btn-close-red" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <div class="container" style="margin-top:20px;">
                    <div class="company-create">
                        <div class="company-form">
                            {{-- Changement : Route de soumission du formulaire de création --}}
                            <form id="create-equipment-form" action="{{ route('equipment.store', ['locale' => app()->getLocale()]) }}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        {{-- Changement : Utilisation d'un nom de classe générique si possible --}}
                                        <div class="form-group field-equipment_name required"> 
                                            <label class="control-label" for="name">{{ __('other.name') }}</label>
                                            <input type="text" id="name" class="form-control" name="name" maxlength="255" aria-required="true">
                                            <div class="help-block"></div>
                                            @error('name')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif
                                </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                {{ __('other.close') }}
                </button>
                <div class="form-group">
                    {{-- Changement : ID du bouton de création --}}
                    <button type="submit" id="create-equipment-button" class="btn btn-success">{{ __('other.save') }}</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Changement : Boucle sur la collection 'equipments' pour les modals d'édition --}}
@foreach($equipments as $equipment)
<!-- Edit Equipment Modal -->
<div class="modal fade" id="edit-equipment-modal-{{ $equipment->id }}" tabindex="-1" role="dialog" aria-labelledby="editEquipmentModalLabel-{{ $equipment->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                {{-- Changement : Titre du modal d'édition --}}
                <h5 class="modal-title white" id="editEquipmentModalLabel-{{ $equipment->id }}">
               {{ __('users.update_equipment') }}
                </h5>
                <button type="button" class="btn-close btn-close-red" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <div class="container" style="margin-top:20px;">
                    <div class="company-edit">
                        <div class="company-form">
                            {{-- Changement : Route de soumission du formulaire d'édition --}}
                            <form id="edit-equipment-form-{{ $equipment->id }}" action="{{ route('equipment.update', ['locale' => app()->getLocale(), 'id' => $equipment->id]) }}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-12">
                                        {{-- Changement : ID et valeur du champ de nom --}}
                                        <div class="form-group field-equipment_name required">
                                            <label class="control-label" for="edit-equipment-name-{{ $equipment->id }}"> {{ __('other.name') }}</label>
                                            <input type="text" id="edit-equipment-name-{{ $equipment->id }}" value="{{ old('name', $equipment->name) }}" class="form-control" name="name" maxlength="255" aria-required="true">
                                            <div class="help-block"></div>
                                            @error('name')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif
                                </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                {{ __('other.close') }}
                </button>
                <div class="form-group">
                    {{-- Changement : Nom de classe du bouton de mise à jour --}}
                    <button type="submit" class="btn btn-success update-equipment-button" data-equipment-id="{{ $equipment->id }}">{{ __('other.save') }}</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection


@push('scripts')
<script>
    $(document).ready(function() {
        if ($.fn.DataTable.isDataTable('#default_order')) {
            $('#default_order').DataTable().destroy();
        }
        
        var table = $('#default_order').DataTable({
            "order": [[1, "asc"]],
            "pageLength": 25,
            "language": {
                "search": "{{ __('app.search') }}",
                "lengthMenu": "{{ __('app.show') }} _MENU_ {{ __('app.entries') }}",
                "info": "{{ __('app.showing') }} _START_ {{ __('app.to') }} _END_ {{ __('app.of') }} _TOTAL_ {{ __('app.entries') }}",
                "infoEmpty": "{{ __('app.showing') }} 0 {{ __('app.to') }} 0 {{ __('app.of') }} 0 {{ __('app.entries') }}",
                "infoFiltered": "({{ __('app.filtered_from') }} _MAX_ {{ __('app.total_entries') }})",
                "zeroRecords": "{{ __('app.no_matching_records_found') }}",
                "paginate": {
                    "first": "{{ __('app.first') }}",
                    "last": "{{ __('app.last') }}",
                    "next": "{{ __('app.next') }}",
                    "previous": "{{ __('app.previous') }}"
                }
            }
        });
    });
</script>
@endpush 