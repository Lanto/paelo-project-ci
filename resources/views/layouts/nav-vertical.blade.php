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

/* Conteneur du logo — dans la sidebar */
.sidebar-brand-container {
    width: 150px;
    height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 10;
}

.logo-circle-wrapper {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
    animation: pulseShadow 3s infinite;
   
}

body[data-bs-theme="dark"] .logo-circle-wrapper {
    background-color: #121212;
}

.logo-svg {
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
    object-position: center;
    display: block;
    
}

/* Animation */
@keyframes pulseShadow {
    0% {
        box-shadow: 0 0 0 0 var(--logo-shadow-color);
    }
    70% {
        box-shadow: 0 0 0 12px var(--logo-shadow-color-transparent);
    }
    100% {
        box-shadow: 0 0 0 0 var(--logo-shadow-color-transparent);
    }
}

:root {
    --logo-shadow-color: rgba(30, 144, 255, 0.4);
    --logo-shadow-color-transparent: rgba(30, 144, 255, 0);
}

body[data-bs-theme="dark"] {
    --logo-shadow-color: rgba(100, 181, 246, 0.4);
    --logo-shadow-color-transparent: rgba(100, 181, 246, 0);
}
/* Conteneur du logo entreprise — card rectangulaire */
.company-logo-container {
    width: 180px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-radius: 8px;
    transition: background-color 0.3s ease;
    /* Animation de pulsation */
    animation: pulseCompany 1.5s infinite ease-in-out;
}

body[data-bs-theme="dark"] .company-logo-container {
    background-color: #212529;
}

/* Image du logo — centrée, non déformée */
.company-logo-img {
    max-width: 95%;
    max-height: 70px;
    object-fit: contain;
    object-position: center;
    display: block;
    margin: auto;
    /* Pour que l'animation s'applique aussi à l'image */
    transition: transform 0.3s ease;
}

/* Animation : pulsation rapide avec double onde sinusoïdale */
@keyframes pulseCompany {
    0% {
        transform: scale(1);
        opacity: 0.9;
    }
    25% {
        transform: scale(1.03);
        opacity: 1;
    }
    50% {
        transform: scale(1);
        opacity: 0.9;
    }
    75% {
        transform: scale(1.03);
        opacity: 1;
    }
    100% {
        transform: scale(1);
        opacity: 0.9;
    }
}

/* Masquer les logos selon le thème */
.dark-logo {
    display: none;
}
body:not([data-bs-theme="dark"]) .dark-logo {
    display: block;
}
body[data-bs-theme="dark"] .light-logo {
    display: block;
}
body:not([data-bs-theme="dark"]) .light-logo {
    display: none;
}
/* Cacher les logos en mode mini-sidebar sur grand écran */
@media (min-width: 1300px) {
    body[data-sidebartype="mini-sidebar"] .brand-logo,
    body[data-sidebartype="mini-sidebar"] .company-logo-container {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        height: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
    }
}

</style>
<aside class="left-sidebar with-vertical">
    <!-- ---------------------------------- -->
    <!-- Start Vertical Layout Sidebar -->
    <!-- ---------------------------------- -->
    
    <div>
       <div class="brand-logo d-flex align-items-center justify-content-center py-3 logo-container">
            <a href="{{ route('admin.dashboard', $locale) }}" class="sidebar-brand-container">
                <div class="logo-circle-wrapper">
                    <img 
                        src="{{ url('assets/images/logos/dark-logo.svg') }}" 
                        alt="Logo"
                        class="logo-svg"
                    />
                </div>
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
                        @php
                            // Logo de la company parente du groupe si elle existe
                            $sidebar_company = $company;
                            if ($company->group_company_id) {
                                $parent = \App\Models\Company::where('group_company_id', $company->group_company_id)
                                    ->where('is_parent_company', 1)
                                    ->first();
                                if ($parent) $sidebar_company = $parent;
                            }
                        @endphp
                        <div class="company-logo-container m-auto logo-container" data-bs-toggle-tooltip="{{ $sidebar_company->name }}">
                            <img
                                src="{{ $sidebar_company->logo ? Storage::url($sidebar_company->logo) : url('assets/images/logos/dark-logo.svg') }}"
                                alt="{{ $sidebar_company->name }}"
                                class="dark-logo company-logo-img"
                            />
                            <img
                                src="{{ $sidebar_company->logo2 ? Storage::url($sidebar_company->logo2) : url('assets/images/logos/light-logo.svg') }}"
                                alt="{{ $sidebar_company->name }}"
                                class="light-logo company-logo-img"
                            />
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
    </div>
</aside>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // 1. Gestion de l'élément actif dans le menu (inchangé)
    let activeItem = document.querySelector(".sidebar-item .active");
    if (activeItem) {
        let parent = activeItem.closest(".collapse");
        while (parent) {
            parent.classList.add("show");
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
            if (parent) parent.classList.add("show");
        }
    }

    // 2. Gestion de la visibilité des logos (inchangé)
    const sidebar = document.querySelector('.left-sidebar');
    const brandLogo = document.querySelector('.brand-logo');
    const companyLogoContainer = sidebar ? sidebar.querySelector('.company-logo-container') : null;

    if (sidebar && brandLogo && companyLogoContainer) {
        function isSidebarVisible() {
            const rect = sidebar.getBoundingClientRect();
            return rect.width > 50;
        }
        function updateLogoVisibility() {
            const isVisible = isSidebarVisible();
            brandLogo.style.display = isVisible ? 'flex' : 'none';
            companyLogoContainer.style.display = isVisible ? 'flex' : 'none';
        }
        updateLogoVisibility();
        const resizeObserver = new ResizeObserver(updateLogoVisibility);
        resizeObserver.observe(sidebar);
    }

    // 3. ✅ CORRECTION : Gestion du menu mobile (offcanvas)
    const mobileOffcanvas = document.querySelector('#mobilenavbar');
    const hamburgerButton = document.querySelector('#headerCollapse'); // ou .sidebartoggler

    if (!mobileOffcanvas || !hamburgerButton) return;

    // Fermer en cliquant à l'extérieur
    document.addEventListener('click', function(e) {
        if (
            mobileOffcanvas.classList.contains('show') &&
            !mobileOffcanvas.contains(e.target) &&
            !hamburgerButton.contains(e.target)
        ) {
            const bsOffcanvas = bootstrap.Offcanvas.getInstance(mobileOffcanvas);
            if (bsOffcanvas) bsOffcanvas.hide();
        }
    });

    // Fermer en recliquant sur le hamburger
    hamburgerButton.addEventListener('click', function() {
        if (mobileOffcanvas.classList.contains('show')) {
            const bsOffcanvas = bootstrap.Offcanvas.getInstance(mobileOffcanvas);
            if (bsOffcanvas) bsOffcanvas.hide();
        }
    });
});
</script>