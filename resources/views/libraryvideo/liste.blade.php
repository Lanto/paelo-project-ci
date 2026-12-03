@extends('layouts.app-bo')

@section('title', __('menus.video_library'))

@section('content')
<div class="main-content container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>{{ __('menus.video_library') }}</h3>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <a class="btn btn-outline-success" href="{{ route('training-library_video.create', [$locale, $category->id])  }}">{{ __('videolibrary.add_video') }}</a>
                <a href="{{ route('training-library_video.index', [$locale, $category->id]) }}" class="btn btn-secondary">{{ __("users.back") }}</a>
            </div>

            <div class="card-body">
                <div class="mt-3 ms-2 me-2">
                    @if ($libraryVideos->hasPages())
                        {{ $libraryVideos->appends(request()->query())->withPath(route('training-library_video.list', ['locale' => $locale, 'category_id' => $category->id]))->links() }}
                    @else
                        <div class="mb-3 text-muted">
                            {{ __('pagination.Showing') }} {{ $libraryVideos->firstItem() }} 
                            {{ __('pagination.to') }} {{ $libraryVideos->lastItem() }}
                            {{ __('pagination.of') }} {{ $libraryVideos->total() }} {{ __('pagination.results') }}
                        </div>
                    @endif
                </div>

                <!-- filters inside table header -->
                <form action="{{ route('training-library_video.list', [$locale, $category->id]) }}" method="GET" id="form-search">
                <div class="table-responsive" id="table-library">
                    <table class="table table-striped table-bordered text-nowrap">
                        <thead>

                            <tr>
                                <th>#</th>
                                <th>{{ __('other.action') }}</th>
                                <th>{{ __('videolibrary.order_display') }}</th>
                                <th>{{ __('menus.name_video') }}</th>
                                <th>{{ __('menus.departments') }}</th>
                                <th>{{ __('menus.jobs') }}</th>
                                <th>{{ __('users.Date_of_issue') }}</th>
                                <th>{{ __('other.file') }}</th>
                                <th>{{ __('other.image') }}</th>
                            </tr>
                                <tr class="bg-light">
                                <th><!-- empty for id --></th>
                                <th class="p-1">
                                    <a href="{{ route('training-library_video.list', [$locale, $category->id]) }}" class="btn bg-danger-subtle text-danger"><i class="ti ti-filter-off fs-4"></i></a>
                                    <button type="submit" class="btn bg-success-subtle text-success"><i class="ti ti-search fs-4"></i></button>
                                </th> 
                                
                                <th><!-- order_display has no filter --></th>
                                <th class="p-1">
                                    <input type="text" name="videoName" class="form-control form-control-sm" placeholder="{{ __('menus.name_video') }}" value="{{ request('videoName') }}">
                                </th>
                                <th class="p-1">
                                    <select name="department" class="form-select form-select-sm">
                                        <option value="">&mdash;</option>
                                        @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th class="p-1">
                                    <select name="job" class="form-select form-select-sm">
                                        <option value="">&mdash;</option>
                                        @foreach($works as $work)
                                        <option value="{{ $work->id }}" {{ request('job') == $work->id ? 'selected' : '' }}>{{ $work->name }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th class="p-1">
                                    <input type="date" name="creationDate" class="form-control form-control-sm" value="{{ request('creationDate') }}">
                                </th>
                                <th><!-- actions column --></th>
                                <th><!-- image column --></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($libraryVideos as $location)
                            <tr>
                                <td>{{ $location->id }}</td>
                            <td>
                                <div class="btn-location">
                                    @php
                                        $firstId = $video->first();
                                        $lastId = $video->last();
                                    @endphp
                                    @if ($location->id !== $firstId)
                                    <!-- Up Arrow -->
                                    <form action="{{ route('training-library_video.reorder', [$locale, $category->id, $location->id]) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="direction" value="up">
                                        <button type="submit" class="btn icon btn-info" title="{{ __('app.move_up') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                <path d="M7 14l5-5 5 5z"/>
                                            </svg>
                                        </button>
                                    </form>
                                    @endif
                                    @if ($location->id !== $lastId)
                                    <!-- Down Arrow -->
                                    <form action="{{ route('training-library_video.reorder', [$locale, $category->id, $location->id]) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="direction" value="down">
                                        <button type="submit" class="btn icon btn-info" title="{{ __('app.move_down') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                                <path d="M7 10l5 5 5-5z"/>
                                            </svg>
                                        </button>
                                    </form>
                                    @endif
                                    <!-- Edit Button -->
                                    <a href="javascript:void(0)" class="btn icon btn-warning open-edit-modal"
                                        data-id="{{ $location->id }}"
                                        data-name="{{ $location->name }}"
                                        data-department_id="{{ $location->department_id }}"
                                        data-work_id="{{ $location->work_id }}"
                                        data-date_creation="{{ $location->date_creation }}"
                                        data-url="{{ $location->url }}"
                                        data-display_order="{{ $location->display_order }}"

                                        data-bs-toggle="modal" data-bs-target="#edit-location-modal-{{ $location->id }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16">
                                            <path d="M20.71 7.04l-3.75-3.75c-.78-.78-2.05-.78-2.83 0L2.29 16.29c-.39.39-.6.91-.6 1.46v4.25c0 .41.34.75.75.75h4.25c.55 0 1.07-.21 1.46-.6L20.71 9.87c.39-.39.6-.91.6-1.46v-4.25c0-.41-.34-.75-.75-.75zm-13.16 12.52l-1.85.62.62-1.85 9.33-9.33 1.23 1.23-9.33 9.33z" />
                                        </svg>
                                    </a>
                                    <!-- Delete Button -->
                                    <form action="{{ route('training-library_video.destroy', ['locale' => app()->getLocale(), 'id' => $location->id]) }}" method="POST" style="display: inline;">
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
                            <td>{{ $location->display_order }}</td>
                            <td class="text-wrap" style="min-width: 200px; max-width: 350px; word-break: break-word;">{{ $location->name }}</td>
                            <td>{{ $location->department->name }}</td>
                            <td>{{ $location->work->name }}</td>
                            <td>{{ $location->date_creation }}</td>
                            <td>
                                @if (!empty($location->filename))
                                <span style="color: green;">&#10003;</span>
                                @else
                                <span style="color: red;">&#10060;</span>
                                @endif
                            </td>
                            <td>
                                @if (!empty($location->image))
                                <span style="color: green;">&#10003;</span>
                                @else
                                <span style="color: red;">&#10060;</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </form>
                <div class="mt-3">
                    @if ($libraryVideos->hasPages())
                        {{ $libraryVideos->appends(request()->query())->links() }}
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>

@foreach($libraryVideos as $location)
<!-- Edit Location Modal -->
<div class="modal fade" id="edit-location-modal-{{ $location->id }}" tabindex="-1" role="dialog" aria-labelledby="editLocationModalLabel-{{ $location->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title white" id="editLocationModalLabel-{{ $location->id }}">
                    {{ __('videolibrary.updatevideo') }}
                </h5>
                <button type="button" class="btn-close btn-close-red" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="edit-form-{{ $location->id }}" action="{{ route('training-library_video.update', ['locale' => app()->getLocale(), 'id' => $location->id]) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <!-- Colonne gauche -->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="name-{{ $location->id }}">{{ __("users.video_name") }}</label>
                                <input type="text" id="name-{{ $location->id }}" class="form-control" name="name" value="{{ old('name', $location->name) }}" maxlength="255">
                                @error('name')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="department_id-{{ $location->id }}">{{ __("users.department") }}</label>
                                <select id="department_id-{{ $location->id }}" class="form-control" name="department_id">
                                    <option value="">Sélectionner...</option>
                                    @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id', $location->department_id) == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="url-{{ $location->id }}">URL {{ __("other.video") }}</label>
                                <input type="url" id="url-{{ $location->id }}" class="form-control" name="url" value="{{ old('url', $location->url) }}" maxlength="512">
                                @error('url')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="video-{{ $location->id }}">{{ __("videolibrary.uploid") }}</label>
                                <input type="file" class="form-control" id="video-{{ $location->id }}" name="video" accept="video/*">
                                @error('video')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Colonne droite -->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="work_id-{{ $location->id }}">{{ __("users.job") }}</label>
                                <select id="work_id-{{ $location->id }}" class="form-control" name="work_id">
                                    <option value="">Sélectionner...</option>
                                    @foreach ($works as $work)
                                    <option value="{{ $work->id }}" {{ old('work_id', $location->work_id) == $work->id ? 'selected' : '' }}>
                                        {{ $work->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('work_id')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="image-{{ $location->id }}">{{ __("other.image") }}</label>
                                <input type="file" class="form-control" id="image-{{ $location->id }}" name="image" accept="image/*">
                                @error('image')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="date_creation-{{ $location->id }}">{{ __("users.Date_of_issue") }}</label>
                                <input type="date" id="date_creation-{{ $location->id }}" class="form-control" name="date_creation" value="{{ old('date_creation', $location->date_creation) }}">
                                @error('date_creation')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="display_order-{{ $location->id }}">{{ __("users.order_display") }}</label>
                                <input type="number" id="display_order-{{ $location->id }}" class="form-control" name="display_order" value="{{ old('display_order', $location->display_order) }}">
                                @error('display_order')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">{{ __('other.update') }}</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('other.close') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
<script>
 document.addEventListener('DOMContentLoaded', function () {
    // Gestionnaire d'événements pour le bouton "Modifier"
    document.querySelectorAll('.open-edit-modal').forEach(button => {
        button.addEventListener('click', function () {
            // Récupérer les données de l'élément cliqué
            const id = this.dataset.id;
            const name = this.dataset.name;
            const departmentId = this.dataset.department_id;
            const workId = this.dataset.work_id;
            const dateCreation = this.dataset.date_creation;
            const url = this.dataset.url;
            const displayOrder = this.dataset.display_order;

            // Remplir les champs du modal avec les données récupérées
            const modal = document.querySelector(`#edit-location-modal-${id}`);
            modal.querySelector('input[name="name"]').value = name;
            modal.querySelector('select[name="department_id"]').value = departmentId;
            modal.querySelector('select[name="work_id"]').value = workId;
            modal.querySelector('input[name="date_creation"]').value = dateCreation;
            modal.querySelector('input[name="url"]').value = url;
            modal.querySelector('input[name="display_order"]').value = displayOrder;

            // Initialiser le modal manuellement
            const modalInstance = new bootstrap.Modal(modal);
            modalInstance.show();

            // Gestionnaire pour le bouton "Close"
            modal.querySelector('[data-bs-dismiss="modal"]').addEventListener('click', function () {
                modalInstance.hide();
            });
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    // Écouter tous les modals pour gérer leur fermeture
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('hidden.bs.modal', function () {
            // Supprimer manuellement le backdrop si nécessaire
            const backdrop = document.querySelector('.modal-backdrop');
            if (backdrop) {
                backdrop.remove();
            }

            // Forcer le body à ne plus avoir la classe "modal-open"
            document.body.classList.remove('modal-open');
            document.body.style.paddingRight = ''; // Réinitialiser le padding-right ajouté par Bootstrap
        });
    });
});
</script>
@endsection