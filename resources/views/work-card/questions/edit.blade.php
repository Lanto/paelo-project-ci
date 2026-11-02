@extends('work-card.base')

@section('title', __('work_card.questions.edit'))

@section('work-card-content')
    <div class="row p-3">
        <div class="col-12">
            <h1 class="h4">{{ __('work_card.questions.edit') }}</h1>
        </div>
    </div>
    <div class="row px-3 mb-3">
        <div class="col-12">
            @include('work-card.questions.partials.form', [
                'action' => route('work-card.questions.update', ['locale' => app()->getLocale(), 'question' => $question]),
                'departments' => $departments,
                'question' => $question,
            ])
        </div>
    </div>
@endsection
