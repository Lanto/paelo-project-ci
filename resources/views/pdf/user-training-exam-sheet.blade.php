@extends('layouts.app-pdf')
@section('title', $title)
@section('content')
<style>
    .header-title {
        padding: 10px;
        border: 1px solid #ccc;
    }
    .body-title {
        padding: 5px;
        border: 1px solid #ccc;
    }
</style>

<table width="100%" style="border: 1px solid #ccc; border-collapse: collapse; background-color: yellow;">
    <tr>
        <td class="header-title" style="text-align: left; width: 25%;"><b>{{ $user_training->user->fname }} {{ $user_training->user->lname }}</b></td>
        <td class="header-title" style="text-align: center; width: 50%;"><b>{{ $training->name }}</b></td>
        <td class="header-title" style="text-align: right; width: 25%;"><b>{{ $user_training->progress }}%</b></td>
    </tr>
</table>

<br>

<table width="100%" style="border: 1px solid #ccc; border-collapse: collapse;">
    <tr style="background-color: green; color: white;">
        <th class="body-title" style="text-align: left;"><b>{{ __('app.module_name') }}</b></th>
        <th class="body-title" style="text-align: left;"><b>{{ __('app.question') }}</b></th>
        <th class="body-title" style="text-align: left;"><b>{{ __('app.answer') }}</b></th>
        <th class="body-title" style="text-align: center;"><b>{{ __('app.result') }}</b></th>
    </tr>
    @foreach ($user_training->track_records as $i => $track_record)
    <tr>
        <td class="body-title" style="text-align: left;">{{ $track_record->module->name }}</td>
        <td class="body-title" style="text-align: left;">{{ $track_record->task->question }}</td>
        <td class="body-title" style="text-align: left;">
            @php 
                $tr_answer = json_decode($track_record->answer);
                $tr_answers = is_array($tr_answer) ? $tr_answer : [$tr_answer];
            @endphp
            @foreach ($tr_answers as $tr_answer)
                @foreach ($track_record->task->answers as $answer)
                    @if (in_array($tr_answer, array($answer->id, $answer->answer)))
                        <div>{{ $answer->answer }}</div>
                    @endif
                @endforeach
            @endforeach
        </td>
        <td class="body-title" style="text-align: center;">{{ $track_record->answer_points > -1 ? 1 : 0 }}</td>
    </tr>
    @endforeach
</table>
@endsection