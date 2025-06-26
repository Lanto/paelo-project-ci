@php
    $menus_left = $menus['menus_left'];
    $menus_icon = $menus['menus_icon'];
    $menus_active = $menus['menus_active'];
@endphp

<style>
        .menu-item-multiline {
        white-space: pre-line;
    }
</style>

<aside class="left-sidebar with-horizontal">
    <!-- Sidebar scroll-->
    <div>
        <!-- Sidebar navigation-->
        <nav id="sidebarnavh" class="sidebar-nav scroll-sidebar container-fluid" >
            <ul id="sidebarnav" >
                <!-- multi level -->
                @foreach ($menus_left as $key_level1 => $val_level1)
                    @if (is_string($val_level1))
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="{{ $val_level1 }}" aria-expanded="false">
                                <span class="rounded-3">
                                    <iconify-icon icon="{{ $menus_icon[$key_level1] }}" class="ti"></iconify-icon>
                                </span>
                                <span class="hide-menu menu-item-multiline ">{{ __("menus.".$key_level1) }}</span>
                            </a>
                        </li>
                    @else
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                                <span class="rounded-3">
                                    <iconify-icon icon="{{ $menus_icon[$key_level1] }}" class="ti"></iconify-icon>
                                </span>
                                <span class="hide-menu menu-item-multiline ">{{ __("menus.".$key_level1) }}</span>
                            </a>
                            <ul aria-expanded="false" class="collapse first-level">
                                @foreach ($val_level1 as $key_level2 => $val_level2)
                                    @if (is_string($val_level2))
                                        <li class="sidebar-item">
                                            <a href="{{ $val_level2 }}" class="sidebar-link">
                                                <iconify-icon icon="{{ $menus_icon[$key_level1.$key_level2] }}" class="ti"></iconify-icon>
                                                <span class="hide-menu menu-item-multiline ">{{ __("menus.".$key_level2) }}</span>
                                            </a>
                                        </li>
                                    @else
                                        <li class="sidebar-item">
                                            <a href="javascript:void(0)" class="sidebar-link has-arrow">
                                                <iconify-icon icon="{{ $menus_icon[$key_level1.$key_level2] }}" class="ti"></iconify-icon>
                                                <span class="hide-menu menu-item-multiline ">{{ __("menus.".$key_level2) }}</span>
                                            </a>
                                            <ul aria-expanded="false" class="collapse second-level">
                                                @foreach ($val_level2 as $key_level3 => $val_level3)
                                                    @if (is_string($val_level3))
                                                        <li class="sidebar-item">
                                                            <a href="{{ $val_level3 }}" class="sidebar-link">
                                                                <iconify-icon icon="{{ $menus_icon[$key_level1.$key_level2.$key_level3] }}" class="ti"></iconify-icon>
                                                                <span class="hide-menu menu-item-multiline ">{{ __("menus.".$key_level3) }}</span>
                                                            </a>
                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </li>
                                    @endif
                                @endforeach     
                            </ul>
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>