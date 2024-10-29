@extends('layouts.app-bo')

@section('title', __('users.create_users'))
@section('content')
<style>
    .dropzone {
        border: 2px dashed #007bff;
        border-radius: 5px;
        padding: 20px;
        text-align: center;
        color: #007bff;
    }
</style>
<div class="container" style="margin-top:20px;">
    <div class="library-video-create">
        <h1>{{ __("users.addvideo") }}</h1>

        <div class="library-video-form">
            <form id="w0" action="{{ route('training-library_video.store', ['locale' => app()->getLocale()]) }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <!-- Première colonne -->
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="name">{{ __("users.videoname") }}</label>
                            <input type="text" id="name" class="form-control" name="name" maxlength="255" required>
                            @error('name')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="department_id">{{ __("users.department") }}</label>
                            <select id="department_id" class="form-control" name="department_id">
                                <option value="">Sélectionner...</option>
                                @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                            @error('department_id')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="url">Url {{ __("other.video") }}</label>
                            <input type="text" id="url" class="form-control" name="url" maxlength="512" oninput="toggleVideoInput(this)">
                            @error('url')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="video_upload">{{ __("other.uploid") }}</label>
                            <input type="file" class="form-control" id="video_fr" name="video" accept="video/*" >
                            <div class="mb-3">
                                    <label for="video_fr" class="form-label">{{ __("other.video") }}</label>
                                    <div id="video_frDropzone" class="dropzone">Drag and drop the video here or click to upload</div>
                                    <input type="file" class="form-control" id="video_fr" name="video" accept="video/*" hidden>
                                </div>
                            @error('video')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Deuxième colonne -->
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="work_id">{{ __("users.job") }}</label>
                            <select id="work_id" class="form-control" name="work_id">
                                <option value="">Sélectionner...</option>
                                @foreach ($jobs as $job)
                                <option value="{{ $job->id }}">{{ $job->name }}</option>
                                @endforeach
                            </select>
                            @error('work_id')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="date_creation">{{ __("users.Date_of_issue") }}</label>
                            <input type="date" id="date_creation" class="form-control" name="date_creation">
                            @error('date_creation')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="image_upload">{{ __("other.select") }} {{ __("other.image") }}</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*" >
                            <div class="mb-3">
                                    <label for="image" class="form-label">{{ __("other.image") }}</label>
                                    <div id="imageDropzone" class="dropzone">Drag and drop the image here or click to upload</div>
                                    <input type="file" class="form-control" id="image" name="image" accept="image/*" hidden>
                                </div>
                            @error('image')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="display_order">{{ __("users.orderdisplay") }}</label>
                            <input type="number" id="display_order" class="form-control" name="display_order" required>
                            @error('display_order')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="alert alert-info">{{ __("users.url_video_and_uploid") }}</div>

                <div class="form-group d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">{{ __("other.save") }}</button>
                </div>
            </form>
        </div>

        <script>
            document.getElementById('video_upload').addEventListener('change', function(e) {
                let urlInput = document.getElementById('url');
                urlInput.disabled = e.target.files.length > 0;
            });
        </script>
    </div>
</div>
<script>
    // Ceci est pour le modal EDIT 
    document.addEventListener('DOMContentLoaded', function() {
        function initializeDropzones() {
            // Créer et Editer modals
            var dropzoneIds = [{
                    dropzoneId: 'imageDropzone',
                    inputId: 'image'
                },
                {
                    dropzoneId: 'video_frDropzone',
                    inputId: 'video_fr'
                },
                {
                    dropzoneId: 'video_enDropzone',
                    inputId: 'video_en'
                },
            ];

            dropzoneIds.forEach(function(ids) {
                var dropzone = document.getElementById(ids.dropzoneId);
                var fileInput = document.getElementById(ids.inputId);

                if (dropzone && fileInput) {
                    setupDropzone(dropzone, fileInput);
                }
            });

            // Edit modals
            document.querySelectorAll('[id^="editCategoryModal"]').forEach(function(modal) {
                var categoryId = modal.getAttribute('id').replace('editCategoryModal', '');

                var imageDropzone = document.getElementById('imageDropzone' + categoryId);
                var video_frDropzone = document.getElementById('video_frDropzone' + categoryId);
                var video_enDropzone = document.getElementById('video_enDropzone' + categoryId);

                var imageInput = document.getElementById('image' + categoryId);
                var video_frInput = document.getElementById('video_fr' + categoryId);
                var video_enInput = document.getElementById('video_en' + categoryId);

                if (imageDropzone && imageInput) {
                    setupDropzone(imageDropzone, imageInput);
                }
                if (video_frDropzone && video_frInput) {
                    setupDropzone(video_frDropzone, video_frInput);
                }
                if (video_enDropzone && video_enInput) {
                    setupDropzone(video_enDropzone, video_enInput);
                }
            });
        }

        function setupDropzone(dropzone, fileInput) {
            dropzone.addEventListener('dragover', function(event) {
                event.preventDefault();
                dropzone.classList.add('dragging');
            });

            dropzone.addEventListener('dragleave', function() {
                dropzone.classList.remove('dragging');
            });

            dropzone.addEventListener('drop', function(event) {
                event.preventDefault();
                dropzone.classList.remove('dragging');
                var files = event.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    dropzone.textContent = files[0].name; // Affiche le nom du fichier déposé
                }
            });

            dropzone.addEventListener('click', function() {
                fileInput.click();
            });

            fileInput.addEventListener('change', function() {
                var files = fileInput.files;
                if (files.length > 0) {
                    dropzone.textContent = files[0].name; // Affiche le nom du fichier sélectionné
                }
            });
        }

        initializeDropzones();
    });
</script>
@endsection
