@extends('layouts.app-bo')
@section('title', __('other.guides') . ' - ' . (!$id ? __("other.create_guide") : $guide->label))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-0 mb-md-0">
                        @if (!$id)
                        <h4 class="card-title">
                            <iconify-icon icon="solar:question-circle-linear"></iconify-icon>
                            {{ __("other.create_guide") }}
                        </h4>
                        @else
                        <h4 class="card-title">
                            <iconify-icon icon="solar:question-circle-linear"></iconify-icon>
                            {{ __("other.update_guide") }}
                        </h4>
                        <div class="mb-3 card-subtitle"><b>{{ __('other.name') }} : </b> {{ $guide->label }}</div>
                        @endif
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="{{ route('guide.list', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            <i class="ti ti-arrow-back-up fs-4"></i>
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <form action="{{ route('guide.store', $locale) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $id }}" />
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="label" name="label" placeholder="{{ __('app.label') }}" value="{{ $guide->label ?? '' }}" required/>
                                <label for="label">{{ __('app.name') }}</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="description" name="description" placeholder="{{ __('app.description') }}" style="height: 200px;">{{ $guide->description ?? '' }}</textarea>
                                <label for="description">{{ __('app.description') }}</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form mb-3">
                                <label for="role_id">{{ __('other.concerned_role') }}</label>
                                <select class="form-select select2" id="role_id" name="role_id[]" aria-label="{{ __('other.concerned_role') }}" multiple="multiple" required>
                                    <option value="">{{ __('app.select') }} ...</option>
                                    @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" {{ in_array($role->id, array_keys(@unserialize($guide->authorized_role) ?: [])) || $role->id == 1 ? 'selected' : '' }}>{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="url" name="url" placeholder="{{ __('other.link_to') }}" value="{{ $guide->url ?? '' }}"/>
                                <label for="label">{{ __('other.link_to') }}</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form mb-3">
                                <label class="form-label" for="dropzone-documents">{{ __('other.file') }}</label>
                                @foreach ($filename as $key => $val)
                                <span class="ms-3">
                                    {{ $key }}
                                    <a href="{{ route('guide.media-delete', [$locale, 'filename', $guide->id]) }}" class="text-danger" data-bs-toggle-tooltip="{{ __('app.delete') }}">
                                        <b>X</b>
                                    </a>
                                </span>
                                @endforeach
                                <input class="form-control" name="filename" type="file" accept=".pdf,.ppt,.pptx,.doc,.docx,.xls,.xlsx,.txt,.md,.zip,.rar,.7z,.mp3,.wav,.ogg" placeholder="{{ __('app.select_file') }}" />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form mb-3">
                                <label class="form-label" for="dropzone-documents">{{ __('other.video') }}</label>
                                @foreach ($videoname as $key => $val)
                                <span class="ms-3">
                                    {{ $key }}
                                    <a href="{{ route('guide.media-delete', [$locale, 'videoname', $guide->id]) }}" class="text-danger" data-bs-toggle-tooltip="{{ __('app.delete') }}">
                                        <b>X</b>
                                    </a>
                                </span>
                                @endforeach
                                <input class="form-control" name="videoname" type="file" accept="video/*" placeholder="{{ __('app.select_file') }}" />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form mb-3">
                                <label class="form-label" for="dropzone-documents">{{ __('other.photo') }}</label>
                                @foreach ($photoname as $key => $val)
                                <span class="ms-3">
                                    {{ $key }}
                                    <a href="{{ route('guide.media-delete', [$locale, 'photoname', $guide->id]) }}" class="text-danger" data-bs-toggle-tooltip="{{ __('app.delete') }}">
                                        <b>X</b>
                                    </a>
                                </span>
                                @endforeach
                                <input class="form-control" name="photoname" type="file" accept="image/jpeg,image/png,image/gif,image/webp" placeholder="{{ __('app.select_file') }}" />
                                <small class="text-muted">{{ __('other.recommended_image_size') }}</small>
                                @error('photoname')<div class="alert alert-danger mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <br />
                    <div class="form-actions text-center">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy fs-4"></i>
                            {{ __('app.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection