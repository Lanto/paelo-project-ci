@extends('layouts.app-bo')
@section('title', __('groups.index_title'))

@section('content')
<style>
    /* General page styles */
    .main-content {
        padding: 2rem;
    }

    /* Header styles */
    .fs-6 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #2c3e50;
    }

    /* Button styles */
    .btn {
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background-color: #4361ee;
        border-color: #4361ee;
    }

    .btn-success {
        background-color: #2ea44f;
        border-color: #2ea44f;
    }

    /* Table styles */
    .table-container {
        overflow-x: auto;
        margin: 1rem 0;
        border-radius: 8px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.05);
    }

    table {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
    }

    th, td {
        padding: 12px 16px;
        border: 1px solid #e9ecef;
        text-align: left;
        font-size: 0.9rem;
    }

    th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #2c3e50;
    }

    tbody tr:hover {
        background-color: #f8f9fa;
        transition: background-color 0.3s ease;
    }

    /* Form control styles */
    .form-control {
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 0.9rem;
        transition: border-color 0.3s ease;
    }

    .form-control:focus {
        border-color: #4361ee;
        box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
    }

    /* Action button styles */
    .icon {
        padding: 6px;
        margin: 0 2px;
    }

    /* Status indicators */
    .active {
        color: #2ea44f;
        font-weight: 600;
    }

    .inactive {
        color: #e74c3c;
        font-weight: 600;
    }

    #default_order_length {
        padding: 10px;
    }

    #default_order_filter {
        padding: 10px;
    }

    th:nth-child(2), td:nth-child(2) { position: sticky; left: 0; z-index: 8; }
    th:nth-child(3), td:nth-child(3) { position: sticky; left: 184px; z-index: 8; }
    th:nth-child(4), td:nth-child(4) { position: sticky; left: 368px; z-index: 8; }
    th:nth-child(5), td:nth-child(5) { position: sticky; left: 552px; z-index: 8; }
</style>

<div class="main-content container-fluid">
    <div class="d-md-flex align-items-center justify-content-between mb-7">
        <div class="mb-4 mb-md-0">
            <h4 class="fs-6 mb-0">{{ __('groups.index_title') }}</h4>
            <p class="mt-2 text-sm text-gray-700">{{ __('groups.index_description') }}</p>
        </div>
        <div class="d-flex align-items-center justify-content-between gap-6">
            <a href="{{ route('user-groups.create', ['locale' => app()->getLocale()]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                <i class="ti ti-plus fs-4"></i>
                {{ __('groups.create') }}
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <div class="d-flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="default_order" class="table table-striped display text-nowrap">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th class="sticky-search-button">{{ __('groups.name') }}</th>
                                <th class="sticky-search-button">{{ __('groups.description') }}</th>
                                <th>{{ __('groups.group_users') }}</th>                                
                                <th class="table-actions sticky-search-button">{{ __('groups.actions') }}</th>
                               
                            </tr>
                            <tr class="no-sort">                                  
                                <th></th>                              
                                <th class="sticky-search-button"><input type="text" class="form-control" placeholder="{{ __('groups.search_placeholder') }}"></th>
                                <th class="sticky-search-button"><input type="text" class="form-control" placeholder="{{ __('groups.search_placeholder') }}"></th>
                                <th class="table-actions sticky-search-button"><input type="text" class="form-control" placeholder="{{ __('groups.search_placeholder') }}"></th>
                                
                                
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($groups as $group)
                                <tr>
                                    <td>{{ $group->id }}</td>
                                    <td class="sticky-search-button">{{ $group->name }}</td>
                                    <td class="sticky-search-button">{{ Str::limit($group->description, 50) }}</td>
                                    <td class="sticky-search-button">
                                        @if($group->users->count() > 0)
                                            <ul class="list-unstyled mb-0">
                                                @foreach($group->users as $user)
                                                    <li><i class="ti ti-user fs-4 me-2"></i>{{ $user->lname }} {{ $user->fname }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="text-muted">{{ __('groups.no_users') }}</span>
                                        @endif
                                    </td>
                                    <td class="sticky-search-button">
                                        <a href="{{ route('user-groups.edit', ['locale' => app()->getLocale(), 'id' => $group->id]) }}" class="btn icon btn-warning" title="{{ __('groups.edit') }}">
                                            <i class="ti ti-edit fs-5"></i>
                                        </a>
                                        <form action="{{ route('user-groups.destroy', ['locale' => app()->getLocale(), 'id' => $group->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('groups.delete_confirm') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn icon btn-danger" title="{{ __('groups.delete') }}">
                                                <i class="ti ti-trash fs-5"></i>
                                            </button>
                                        </form>
                                    </td>
                                    
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">{{ __('groups.no_groups') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Vérifier si la table est déjà initialisée
        
    /*    if (!$.fn.DataTable.isDataTable('#default_order')) {
            let table = $('#default_order').DataTable({
                language: {
                    url: "{{ asset('js/datatables/' . app()->getLocale() . '.json') }}"
                },
                dom: '<"top"lf>rt<"bottom"ip>',
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "{{ __('app.all') }}"]],
                order: [[0, 'asc']],
                columnDefs: [
                    { orderable: false, targets: [4] } // Désactiver le tri sur la colonne des actions
                ],
                searching: false
                
            });

            // Gérer la recherche dans les colonnes
            table.columns().every(function() {
                var column = this;
                $('input', this.header()).on('keyup change clear', function() {
                    if (column.search() !== this.value) {
                        column.search(this.value).draw();
                    }
                });
            });
        }
    */
   }); 
</script>
@endsection 