@extends('layouts.app-bo')  {{-- ← this was wrong --}}
@section('title', __('users.import'))

@section('content')
<div class="users-select">

    <h1>{{ __('users.import') }}</h1>

    <form id="importForm" method="POST" action="{{ route('management.users.import-api-nomadis', ['locale' => app()->getLocale()]) }}">
        @csrf

        <div class="form-group">
            <a href="{{ route('management.users.cancel-api-nomadis', ['locale' => app()->getLocale()]) }}" class="btn btn-danger">
                {{ __('users.cancel') }}
            </a>
            <button type="submit" class="btn btn-primary"
                onclick="return confirm('{{ __('users.nomadis_import_verification') }}')">
                {{ __('users.import') }}
            </button>
            <button type="button" class="btn btn-warning pull-right" onclick="unselectAll()">{{ __('users.unselect_all') }}</button>
            <button type="button" class="btn btn-info pull-right" onclick="selectAll()" style="margin-left:5px;">{{ __('users.select_all') }}</button>
        </div>

        <div class="alert alert-success">
            <h3>{{ __('users.total_new_users') }}: {{ $created }}</h3>
            <p>
                @foreach ($toBeCreated as $u)
                    <label>
                        <input type="checkbox" name="users[]" value="{{ $u['matricule_id'] }}">
                        [{{ $u['matricule_id'] }}] {{ $u['lname'] }}, {{ $u['fname'] }}
                    </label><br>
                @endforeach
            </p>
        </div>

        <div class="alert alert-info">
            <h3>{{ __('users.total_existing_users') }}: {{ $updated }}</h3>
            <p>
                @foreach ($toBeUpdated as $u)
                    <label>
                        <input type="checkbox" name="users[]" value="{{ $u['matricule_id'] }}">
                        [{{ $u['matricule_id'] }}] {{ $u['lname'] }}, {{ $u['fname'] }}
                    </label><br>
                @endforeach
            </p>
        </div>

        <div class="form-group">
            <a href="{{ route('management.users.cancel-api-nomadis', ['locale' => app()->getLocale()]) }}" class="btn btn-danger">
                {{ __('users.cancel') }}
            </a>
            <button type="submit" class="btn btn-primary"
                onclick="return confirm('{{ __('The selected users will be imported. This action is NOT reversible! Do you want to proceed?') }}')">
                {{ __('users.import') }}
            </button>
            <button type="button" class="btn btn-warning pull-right" onclick="unselectAll()">{{ __('users.unselect_all') }}</button>
            <button type="button" class="btn btn-info pull-right" onclick="selectAll()" style="margin-left:5px;">{{ __('users.select_all') }}</button>
        </div>

    </form>
</div>
@endsection

@section('scripts')
<script>
    function selectAll() {
        document.querySelectorAll('input[name="users[]"]').forEach(cb => cb.checked = true);
    }
    function unselectAll() {
        document.querySelectorAll('input[name="users[]"]').forEach(cb => cb.checked = false);
    }
</script>
@endsection