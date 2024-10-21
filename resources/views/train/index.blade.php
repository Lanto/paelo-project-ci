@extends('layouts.app-bo')
@section('title', __('app.my_training'))
@section('content')

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-md-flex align-items-center justify-content-between">
                    <div class="mb-4 mb-md-0">
                        <h4 class="card-title">
                            {{ $user->fname }} {{ $user->lname }}
                        </h4>
                        <div class="mb-3 card-subtitle">{{ __("menus.$category->code") }}</div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-6">
                        <a href="#" class="btn bg-primary-subtle text-primary d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __("app.watch_the_training_tutorial") }}
                        </a>
                        <a href="{{ route('admin.dashboard', [$locale]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                            {{ __("app.back") }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    @foreach ($user_trainings as $user_training)
                    @php
                    $images = $user_training->training->image;
                    $image_name = '';
                    $image_path = 'assets/images/backgrounds/active-bg.png';
                    foreach ($images as $key => $val)
                    {
                    $image_name = $key;
                    $image_path = $val;
                    }
                    @endphp
                    <div class="col-lg-4 col-md-6 card-hover">
                        <div class="card" style="cursor: pointer;">
                            <div class="card-header text-bg-primary">
                                <h4 class="mb-0 text-white card-title">{{ $user_training->training->name }}</h4>
                            </div>
                            <div class="h-200px">
                                @if ($image_name)
                                <img class="card-img-top img-responsive w-100 h-200px" src="{{ Storage::url($image_path) }}" alt="{{ $image_name }}">
                                @else
                                <img class="card-img-top img-responsive w-100 h-200px" src="{{ url($image_path) }}">
                                @endif
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div>
                                            <b>{{ __('app.department') }} : </b>
                                            <span>{{ $user_training->training->department->name ? : '-' }}</span>
                                        </div>
                                        <div>
                                            <b>{{ __('app.prefix') }} : </b>
                                            <span>{{ $user_training->training->prefix ? : '-' }}</span>
                                        </div>
                                        <div>
                                            <b>{{ __('app.revision') }} : </b>
                                            <span>{{ $user_training->training->rev ? : '-' }}</span>
                                        </div>
                                        <div>
                                            <b>{{ __('app.renewal_date') }} : </b>
                                            <span>{{ 'xxxx' ? : '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div>
                                            <b>{{ __('app.time_taken') }} : </b>
                                            <span>{{ $user_training->track_record_duration }}</span>
                                        </div>
                                        <div>
                                            @if (!$user_training->track_record_duration_second)
                                            <a href="{{ route('track-record.view', [$locale, $user_training->id]) }}" class="btn btn-md btn-success align-items-center gap-1 fs-3">
                                                <i class="ti ti-player-play fs-4"></i>
                                                {{ __('app.start') }}
                                            </a>
                                            @else
                                            <a href="{{ route('track-record.view', [$locale, $user_training->id]) }}" class="btn btn-md btn-danger d-flex align-items-center gap-1 fs-3">
                                                {{ __('app.completed') }}
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-1"></div>
                                    <div class="col-md-10 text-center">
                                        <a class="btn btn-xs btn-warning align-items-center gap-1 fs-3" data-id="{{ $user_training->training->id }}" data-bs-toggle="modal" data-bs-target="#modal-dialog-details-training" id="details-training">
                                            {{ __('app.details') }}
                                        </a>
                                    </div>
                                    <div class="col-md-1"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>

<div id="modal-dialog-details-training" class="modal fade" tabindex="-1" aria-labelledby="modal-dialog-details-training-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-colored-header bg-info text-white">
                <h4 class="modal-title text-white" id="modal-dialog-details-training-label">
                    {{ __('app.details') }}
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="id" value="0">
                <div id="details">
                    {{ __('app.details') }} ...
                </div>
            </div>
            <hr />
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="ti ti-circle-x fs-4"></i>
                    {{ __('app.close') }}
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Javascript -->
<script type="text/javascript">
    $(function() {
        $("a#details-training").click(function() {
            var id = $(this).data("id");
            $.ajax({
                url: '{{ route("train-user.training.get", [$locale]) }}',
                type: 'GET',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    model: 'Training'
                },
                dataType: 'json',
                success: function(training) {
                    if (training) {
                        var details = training.details;
                        details = details.replace(/(?:\r\n|\r|\n)/g, '<br/>');
                        $("#modal-dialog-details-training #modal-dialog-details-training-label").html(training.name);
                        $("#modal-dialog-details-training #id").val(training.id);
                        $("#modal-dialog-details-training #details").html(details);
                    }
                }
            });
        });
    });
</script>
@endsection