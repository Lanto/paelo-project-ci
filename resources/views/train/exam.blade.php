@extends('layouts.app-bo')
@section('title', $track_record->user_training->training->name)
@section('content')
<style>
    .exam {
        border: 1px solid black;
        border-radius: 8px;
        padding: 5px 5px 5px 20px;
        background-color: #FFF8DC;
    }
</style>
<div class="main-content container-fluid">
    <section class="section">
        <form action="" method="POST" enctype="multipart/form-data" class="needs-validation" id="form-track-record" novalidate>
            @csrf
            <input type="hidden" name="track_record_id" value="{{ $track_record->id }}" />
            <div class="card">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                {{ $track_record->user_training->training->name }}
                            </h4>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-6">
                            <a href="{{ route('track-record.view', [$locale, $track_record->user_training->id]) }}" class="btn btn-info d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                {{ __("app.back") }}
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 text-end">
                            {{ __('app.trainee_progress') }}
                        </div>
                        <div class="col-md-6">
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar text-bg-success" style="width: {{ $progress_bar }}%" role="progressbar">
                                    {{ $progress_bar }}%
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-end">

                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">
                        <b>{{ __("app.title") }} : </b> {{ $track_record->task->title }}
                    </h4>
                    <div class="row">
                        <div class="col-md-12 text-center">
                            @if ($task->data_type == 'image' && $data_path_name)
                            <img src="{{ $data_path }}" style="max-width:70%;height:auto;" title="{{ $data_path_name }}">
                            @endif
                            @if ($task->data_type == 'video' && $data_path_name)
                            <div class="ratio ratio-16x9">
                                <iframe class="embed-responsive-item" src="{{ $data_path }}" title="{{ $data_path_name }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                            @endif
                            @if ($task->data_type == 'url' && $data_path)
                            <div class="embed-responsive embed-responsive-16by9">
                                @if (strpos($data_path, 'iframe') !== false)
                                {!! $data_path !!}
                                @else
                                <div class="text-start mb-5">
                                    <label>{{ __('app.provided_url') }}</label>
                                    <div>{{ $data_path }}</div>
                                </div>
                                <!-- <iframe width="600" height="300" class="embed-responsive-item" src="{{ $data_path }}" title="{{ $task->name }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="mt-5 fs-5">
                        <b>{{ __('app.question') }} : </b>
                        <div class="exam">{{ $task->question ? : $track_record->task->title }}</div>
                    </div>
                    <div class="mt-5 fs-5">
                        <b>{{ __('app.select_the_correct_answer') }} : </b>
                        <div class="exam">
                            @if (count($task->answers))
                            @foreach ($task->answers as $answer)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="answer" id="answer-{{ $answer->id }}" value="{{ $answer->id }}">
                                <label class="form-check-label" for="answer-{{ $answer->id }}">
                                    {{ $answer->answer }}
                                </label>
                            </div>
                            @endforeach
                            @else
                            &nbsp;
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 text-center">
                            <button type="submit" class="btn btn-danger" id="stop_training">
                                <i class="ti ti-player-pause fs-4"></i>
                                {{ __('app.stop_training') }}
                            </button>
                        </div>
                        <div class="col-md-6 text-center">
                            @if ($is_last)
                            <button type="submit" class="btn btn-primary" id="submit_done">
                                <i class="ti ti-circle-check fs-4"></i>
                                {{ __('app.done') }}
                            </button>
                            @else
                            <button type="submit" class="btn btn-primary" id="submit_next">
                                <i class="ti ti-player-track-next fs-4"></i>
                                {{ __('app.submit_next') }}
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</div>

<script type="text/javascript">
    $(function() {
        var form_track_record = $("#form-track-record");
        $("button#stop_training").click(function() {
            form_track_record.attr("action", "{{ route('track-record.stop', [$locale]) }}");
        });
        $("button#submit_next").click(function() {
            form_track_record.attr("action", "{{ route('track-record.next', [$locale]) }}");
        });
        $("button#submit_done").click(function() {
            form_track_record.attr("action", "{{ route('track-record.done', [$locale]) }}");
        });
    });
</script>

@endsection