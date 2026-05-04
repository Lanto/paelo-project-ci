@extends('emails.base')

<!-- API Error - UKG --> 
 
@section('header-title')
    Erreur API - UKG / API Error - UKG
@endsection

@section('content')
<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">   
    <div style="font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
        @foreach ($data as $key => $val)
        <p><b>@php print_r($key) @endphp</b></p>
        <p>@php print_r($val) @endphp</p>
        <br/><br/>
        @endforeach
    </div>
</div>
@endsection