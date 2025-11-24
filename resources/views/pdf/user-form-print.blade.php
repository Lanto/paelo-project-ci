@extends('layouts.app-pdf')
@section('title', $title)
@section('content')
<div style="text-align: center; border: solid 2px; background-color: #ccecfe;">
    <h2 class="mb-0 text-white">{{ $form->name }}</h2>
</div>
<br>
<table width="100%" style="border: 1px solid #ccc; border-collapse: collapse;">
    @if (isset($assigned_training) && $assigned_training)
    @php $trainee = $assigned_training->user; @endphp
    <tr>
        <td style="padding: 10px; border: 1px solid #ccc;"><b>{{ __('app.trainee') }}</b></td>
        <td style="padding: 10px; border: 1px solid #ccc;">[{{ $trainee->uid }}] {{ $trainee->fname }} {{ $trainee->lname }}</td>
    </tr>
    @endif
    @foreach ($form_fields as $i => $form_field)
        @php $answer = isset($user_form) && array_key_exists($form_field->field, $user_form->answers) ? $user_form->answers[$form_field->field] : '' @endphp
        <tr>
            <td style="padding: 10px; border: 1px solid #ccc;"><b>{{ $form_field->field }}</b></td>
            <td style="padding: 10px; border: 1px solid #ccc;">{{ $answer }}</td>
        </tr>
    @endforeach
</table>
@endsection