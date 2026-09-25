<a href="{{ route('lockouts.download-pdf', ['locale' => app()->getLocale()]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
    <iconify-icon icon="streamline:download-file"></iconify-icon>
    {{ __('lockouts.links.blank_lockout_sheet') }}
</a>
<div class="dropdown">
    <button class="btn btn-secondary dropdown-toggle d-flex align-items-center gap-1 fs-3 py-2 px-9"
            type="button"
            id="lockouts-configurations-dropdown"
            data-bs-toggle="dropdown"
            aria-expanded="false">
        <iconify-icon icon="tabler:settings"></iconify-icon>
        <span class="d-none d-md-inline ms-2">{{ __('lockouts.configurations') }}</span>
    </button>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="lockouts-configurations-dropdown">
        <li><a class="dropdown-item" href="{{ route('devices.index', ['locale' => app()->getLocale()]) }}">{{ __('devices.device_management') }}</a></li>
        <li><a class="dropdown-item" href="{{ route('mechanisms.index', ['locale' => app()->getLocale()]) }}">{{ __('mechanisms.mechanism_management') }}</a></li>
        <li><a class="dropdown-item" href="{{ route('notes.index', ['locale' => app()->getLocale()]) }}">{{ __('notes.notes_management') }}</a></li>
        <li><a class="dropdown-item" href="{{ route('energies.index', ['locale' => app()->getLocale()]) }}">{{ __('energies.energies_management') }}</a></li>
        <li><a class="dropdown-item" href="{{ route('trades.index', ['locale' => app()->getLocale()]) }}">{{ __('trades.trades_management') }}</a></li>
        <li><a class="dropdown-item" href="{{ route('positions.index', ['locale' => app()->getLocale()]) }}">{{ __('positions.position_management') }}</a></li>
        <li><a class="dropdown-item" href="{{ route('instructions.index', ['locale' => app()->getLocale()]) }}">{{ __('instructions.instruction_management') }}</a></li>
        <li><a class="dropdown-item" href="{{ route('device_icons.index', ['locale' => app()->getLocale()]) }}">{{ __('device_icons.device_icon_management') }}</a></li>
        @if(in_array(Auth::user()->role_user->role_id, App\Models\Role::CAN_ACCESS_LOCKOUTS_USER_ADMINISTRATION))
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="{{ route('lockouts.users', ['locale' => app()->getLocale()]) }}">{{ __('lockouts.users_management') }}</a></li>
        @endif
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="{{ route('lockouts.statistics', ['locale' => app()->getLocale()]) }}">{{ __('lockouts.statistics') }}</a></li>
        <li><a class="dropdown-item" href="{{ route('lockout_histories.index', ['locale' => app()->getLocale()]) }}">{{ __('lockouts.history_list') }}</a></li>
    </ul>
</div>
