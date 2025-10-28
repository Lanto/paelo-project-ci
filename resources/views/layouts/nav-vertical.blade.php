@php
$menus_left = $menus['menus_left'];
$menus_top = $menus['menus_top'];
$menus_icon = $menus['menus_icon'];
$menus_active = $menus['menus_active'];
@endphp
<!-- Sidebar Start -->
<style>
    .index {
        z-index: 1001;
    }

    .btn-link-block {
        display: block;
        text-decoration: none;
    }

    .btn-link-bloc:hover {
        transform: none;
    }

    aside.left-sidebar ul#sidebarnav li.sidebar-item {
        width: auto;
    }

    .menu-item-multiline {
        white-space: pre-line;
    }
</style>
<aside class="left-sidebar with-vertical">
    <!-- ---------------------------------- -->
    <!-- Start Vertical Layout Sidebar -->
    <!-- ---------------------------------- -->
    <div>
        <div class="brand-logo d-flex align-items-center">
            <a href="{{ route('admin.dashboard', $locale) }}" class="text-nowrap logo-img">
                <img src="{{ url('assets/images/logos/dark-logo.svg') }}" alt="Logo" class="dark-logo" width="100px" style="padding-top: 5px;"/>
                <img src="{{ url('/assets/images/logos/light-logo.svg') }}" alt="Logo" class="light-logo" width="100px" style="padding-top: 5px;"/>
            </a>
        </div>

        <!-- ---------------------------------- -->
        <!-- Dashboard -->
        <!-- ---------------------------------- -->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar>
            <a href="#" id="get-url" style="display: none;">get-url</a>
            <ul class="sidebar-menu" id="sidebarnav">
                <!-- Company Profile-->
                <li>
                    <!-- Company profile -->
                    <div class="user-profile position-relative pt-2 mt-1 ms-4">
                        <!-- Company profile image -->
                        <div class="m-auto" data-bs-toggle-tooltip="{{ $company->name }}">
                            <img
                                src="{{ $company && $company->logo ? Storage::url($company->logo) : url('assets/images/logos/dark-logo.svg') }}"
                                alt="Logo" style="max-height: 65px; max-width: 250px;"
                                class="dark-logo img-fluid" />
                            <img
                                src="{{ $company && $company->logo2 ? Storage::url($company->logo2) : url('assets/images/logos/light-logo.svg') }}"
                                alt="Logo" style="max-height: 65px; max-width: 250px;"
                                class="light-logo img-fluid" />
                        </div>
                    </div>
                    <!-- End Company profile text-->
                </li>
                <!-- Company Profile-->
                @foreach ($menus_left as $key_level1 => $val_level1)
                <li class="nav-small-cap btn btn-link btn-link-block" data-bs-toggle="collapse" data-bs-target="#{{ $key_level1 }}">
                    <iconify-icon icon="solar:menu-dots-linear" class="mini-icon"></iconify-icon>
                    <span class="hide-menu">{{ __("menus.".$key_level1) }}</span>
                </li>
                @if (is_string($val_level1))
                <li class="sidebar-item collapse" id="{{ $key_level1 }}">
                    <a href="{{ $val_level1 }}" class="sidebar-link">
                        <iconify-icon icon="{{ $menus_icon[$key_level1] }}"></iconify-icon>
                        <span class="hide-menu menu-item-multiline">{{ __("menus.".$key_level1) }}</span>
                    </a>
                </li>
                @else
                @foreach ($val_level1 as $key_level2 => $val_level2)
                @if (is_string($val_level2))
                <li class="sidebar-item collapse" id="{{ $key_level1 }}">
                    <a class="sidebar-link " href="{{ $val_level2 }}">
                        <iconify-icon icon="{{ $menus_icon[$key_level1.$key_level2] }}"></iconify-icon>
                        <span class="hide-menu menu-item-multiline">{{ __("menus.".$key_level2) }}</span>
                    </a>
                </li>
                @else
                <li class="sidebar-item collapse" id="{{ $key_level1 }}">
                    <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                        <iconify-icon icon="{{ $menus_icon[$key_level1.$key_level2] }}"></iconify-icon>
                        <span class="hide-menu menu-item-multiline">{{ __("menus.".$key_level2) }}</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
                        @foreach ($val_level2 as $key_level3 => $val_level3)
                        @if (is_string($val_level3))
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="{{ $val_level3 }}">
                                <iconify-icon icon="{{ $menus_icon[$key_level1.$key_level2.$key_level3] }}"></iconify-icon>
                                <span class="hide-menu menu-item-multiline">{{ __("menus.".$key_level3) }}</span>
                            </a>
                        </li>
                        @endif
                        @endforeach
                    </ul>
                </li>
                @endif
                @endforeach
                @endif
                @endforeach
            </ul>
        </nav>
 <!-- item
    <div class="sidebar-footer hide-menu">
           
            @if (optional(optional($user->role_user)->role)->name == 'Administrator')
            <a href="{{ route('permission.index', $locale) }}" class="link" data-bs-toggle="tooltip" data-bs-placement="top" title="Settings"><iconify-icon icon="solar:settings-linear"></iconify-icon></a>
            @else
            <a href="{{ route('profile.edit', $locale) }}" class="link" data-bs-toggle="tooltip" data-bs-placement="top" title="Settings"><iconify-icon icon="solar:user-linear"></iconify-icon></a>
            @endif
           
            <a href="{{ route('other.info', $locale) }}" class="link" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('menus.info') }}"><iconify-icon icon="solar:info-circle-line-duotone"></iconify-icon></a>
           
            <a href="{{ $menus_top['logout'] }}" class="link" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('menus.logout') }}"><iconify-icon icon="solar:power-bold"></iconify-icon></a>
        </div>
    </div>
    !-->
</aside>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let activeItem = document.querySelector(".sidebar-item .active");
        if (activeItem) {
            let parent = activeItem.closest(".collapse");
            while (parent) {
                parent.classList.add("show");
                Array.from(parent.parentElement.children).forEach(child => {
                    if (parent.id == child.id) {
                        child.classList.add("show");
                    }
                });
                let parentLink = document.querySelector(`[data-bs-target="#${parent.id}"]`);
                if (parentLink) {
                    parentLink.classList.add("active");
                }
                parent = parent.parentElement.closest(".collapse");
            }
        } else {
            let homeItem = document.querySelector(".sidebar-item#home");
            if (homeItem) {
                let parent = homeItem.closest(".collapse");
                parent.classList.add("show");
            }
        }
    });
</script>