@extends('layouts.app-bo')
@section('title', __('app.bulk_edit_status'))
@section('content')
<div class="main-content container-fluid">
    <div class="d-md-flex align-items-center justify-content-between mb-7">
        <div class="mb-4 mb-md-0">
            <h4 class="fs-6 mb-0">{{ __('app.bulk_edit_status') }}</h4>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-body">
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('users.bulk-edit-status.store', $locale) }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="status" class="form-label">{{ __('app.status') }}</label>
                                <select id="status" class="form-select @error('status') is-invalid @enderror" name="status" required>
                                    <option value="">{{ __('app.select_status') }}</option>
                                    <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>{{ __('app.active') }}</option>
                                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>{{ __('app.inactive') }}</option>
                                </select>
                                @error('status')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Checkbox pour notification - visible seulement quand "active" est sélectionné -->
                    <div class="row" id="notification-row" style="display: none;">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="send_notification" name="send_notification" value="1" {{ old('send_notification') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="send_notification">
                                        {{ __('app.send_notification') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="matricules" class="form-label">{{ __('app.matricules') }}</label>
                                <textarea id="matricules" class="form-control @error('matricules') is-invalid @enderror" 
                                    name="matricules" rows="4" placeholder="{{ __('app.enter_matricules_comma_separated') }}" required>{{ old('matricules') }}</textarea>
                                @error('matricules')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('app.update_status') }}
                                </button>
                                <a href="{{ route('users.index', [$locale, 0]) }}" class="btn btn-secondary">
                                    {{ __('app.cancel') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('status');
    const notificationRow = document.getElementById('notification-row');
    const sendNotificationCheckbox = document.getElementById('send_notification');

    function toggleNotificationRow() {
        if (statusSelect.value === '1') {
            notificationRow.style.display = 'block';
        } else {
            notificationRow.style.display = 'none';
            sendNotificationCheckbox.checked = false; // Décocher le checkbox quand on change de statut
        }
    }

    // Écouter les changements du select
    statusSelect.addEventListener('change', toggleNotificationRow);

    // Vérifier l'état initial au chargement de la page
    toggleNotificationRow();
});
</script>
@endsection 