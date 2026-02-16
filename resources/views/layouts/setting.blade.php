<style>
    .index {
        z-index: 1001;
    }
    .label-color-picker {
        width: 160px;
    }
    .color-picker {
        width: 123px;
    }
</style>

@if (auth()->user()->company->custom_theme_colors)
@php 
$custom_theme_colors = auth()->user()->company->custom_theme_colors;
list($bs_primary, $bs_secondary) = explode(',', $custom_theme_colors);
$bs_primary_rgb = hex_to_rgb($bs_primary);
$bs_secondary_rgb = hex_to_rgb($bs_secondary);
@endphp
<style>
    [data-bs-theme=light][data-color-theme=Custom_Theme]:root,
    [data-bs-theme=dark][data-color-theme=Custom_Theme]:root {
        --bs-primary: {{ $bs_primary }};
        --bs-primary-rgb: {{ $bs_primary_rgb }};
        --bs-light-primary: rgba({{ $bs_primary_rgb }}, 0.1);
        --bs-primary-bg-subtle: rgba({{ $bs_primary_rgb }}, 0.1);
        --bs-secondary: {{ $bs_secondary }};
        --bs-secondary-rgb: {{ $bs_secondary_rgb }};
        --bs-light-secondary: rgba({{ $bs_secondary_rgb }}, 0.1);
        --bs-secondary-bg-subtle: rgba({{ $bs_secondary_rgb }}, 0.1);
    }

    [data-bs-theme=light][data-color-theme=Custom_Theme]:root .btn-primary,
    [data-bs-theme=dark][data-color-theme=Custom_Theme]:root .btn-primary {
        --bs-btn-bg: {{ $bs_primary }};
        --bs-btn-border-color: {{ $bs_primary }};
        --bs-btn-hover-bg: {{ $bs_primary }};
        --bs-btn-hover-border-color: {{ $bs_primary }};
    }

    [data-bs-theme=light][data-color-theme=Custom_Theme]:root .btn-secondary,
    [data-bs-theme=dark][data-color-theme=Custom_Theme]:root .btn-secondary {
        --bs-btn-bg: {{ $bs_secondary }};
        --bs-btn-border-color: {{ $bs_secondary }};
        --bs-btn-hover-bg: {{ $bs_secondary }};
        --bs-btn-hover-border-color: {{ $bs_secondary }};
    }

    .customizer-box.color-pallete label .color-box.skin-7 {
        background-color: {{ $bs_primary }};
    }
</style>
@endif

@if (in_array(auth()->user()->role_user->role_id, [1, 7]))
<button id="themesetup" class="btn btn-primary p-3 rounded-circle d-flex align-items-center justify-content-center customizer-btn index" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
    <i class="icon ti ti-settings fs-7"></i>
</button>
@endif

<div class="offcanvas customizer offcanvas-end" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
    <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
        <h4 class="offcanvas-title fw-semibold" id="offcanvasExampleLabel">
            {{ __('setting.settings') }}
        </h4>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body" data-simplebar style="height: calc(100vh - 80px)">
        <h6 class="fw-semibold fs-4 mb-2">{{ __('setting.theme') }}</h6>

        <div class="d-flex flex-row gap-3 customizer-box" role="group">
            <input type="radio" class="btn-check light-layout" name="theme-layout" id="light-layout" autocomplete="off" />
            <label class="btn p-9 btn-outline-primary rounded-2" for="light-layout">
                <i class="icon ti ti-brightness-up fs-7 me-2"></i>
                {{ __('setting.light') }}
            </label>

            <input type="radio" class="btn-check dark-layout" name="theme-layout" id="dark-layout" autocomplete="off" />
            <label class="btn p-9 btn-outline-primary rounded-2" for="dark-layout">
                <i class="icon ti ti-moon fs-7 me-2"></i>
                {{ __('setting.dark') }}
            </label>
        </div>
        <span style="display:none">
            <h6 style="display:none" class="mt-5 fw-semibold fs-4 mb-2">{{ __('setting.theme_direction') }}</h6>
            <div style="display:none" class="d-flex flex-row gap-3 customizer-box" role="group">
                <input type="radio" class="btn-check" name="direction-l" id="ltr-layout" autocomplete="off" />
                <label class="btn p-9 btn-outline-primary rounded-2" for="ltr-layout">
                    <i class="icon ti ti-text-direction-ltr fs-7 me-2"></i>{{ __('setting.ltr') }}
                </label>

                <input type="radio" class="btn-check" name="direction-l" id="rtl-layout" autocomplete="off" />
                <label class="btn p-9 btn-outline-primary rounded-2" for="rtl-layout">
                    <i class="icon ti ti-text-direction-rtl fs-7 me-2"></i>{{ __('setting.rtl') }}
                </label>
            </div>
        </span>


        <h6 class="mt-5 fw-semibold fs-4 mb-2">{{ __('setting.theme_colors') }}</h6>

        <div class="d-flex flex-row flex-wrap gap-3 customizer-box color-pallete" role="group">
            <input type="radio" class="btn-check" name="color-theme-layout" id="Blue_Theme" autocomplete="off" />
            <label class="btn p-9 btn-outline-primary rounded-2 d-flex align-items-center justify-content-center" onclick="handleColorTheme('Blue_Theme')" for="Blue_Theme" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('setting.BLUE_THEME') }}">
                <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-1">
                    <i class="ti ti-check text-white d-flex icon fs-5"></i>
                </div>
            </label>

            <input type="radio" class="btn-check" name="color-theme-layout" id="Aqua_Theme" autocomplete="off" />
            <label class="btn p-9 btn-outline-primary rounded-2 d-flex align-items-center justify-content-center" onclick="handleColorTheme('Aqua_Theme')" for="Aqua_Theme" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('setting.AQUA_THEME') }}">
                <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-2">
                    <i class="ti ti-check text-white d-flex icon fs-5"></i>
                </div>
            </label>

            <input type="radio" class="btn-check" name="color-theme-layout" id="Purple_Theme" autocomplete="off" />
            <label class="btn p-9 btn-outline-primary rounded-2 d-flex align-items-center justify-content-center" onclick="handleColorTheme('Purple_Theme')" for="Purple_Theme" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('setting.PURPLE_THEME') }}">
                <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-3">
                    <i class="ti ti-check text-white d-flex icon fs-5"></i>
                </div>
            </label>

            <input type="radio" class="btn-check" name="color-theme-layout" id="Green_Theme" autocomplete="off" />
            <label class="btn p-9 btn-outline-primary rounded-2 d-flex align-items-center justify-content-center" onclick="handleColorTheme('Green_Theme')" for="Green_Theme" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('setting.GREEN_THEME') }}">
                <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-4">
                    <i class="ti ti-check text-white d-flex icon fs-5"></i>
                </div>
            </label>

            <input type="radio" class="btn-check" name="color-theme-layout" id="Cyan_Theme" autocomplete="off" />
            <label class="btn p-9 btn-outline-primary rounded-2 d-flex align-items-center justify-content-center" onclick="handleColorTheme('Cyan_Theme')" for="Cyan_Theme" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('setting.CYAN_THEME') }}">
                <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-5">
                    <i class="ti ti-check text-white d-flex icon fs-5"></i>
                </div>
            </label>

            <input type="radio" class="btn-check" name="color-theme-layout" id="Orange_Theme" autocomplete="off" />
            <label class="btn p-9 btn-outline-primary rounded-2 d-flex align-items-center justify-content-center" onclick="handleColorTheme('Orange_Theme')" for="Orange_Theme" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('setting.ORANGE_THEME') }}">
                <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-6">
                    <i class="ti ti-check text-white d-flex icon fs-5"></i>
                </div>
            </label>

            @if (auth()->user()->company->custom_theme_colors)
            <input type="radio" class="btn-check" name="color-theme-layout" id="Custom_Theme" autocomplete="off" />
            <label class="btn p-9 btn-outline-primary rounded-2 d-flex align-items-center justify-content-center" onclick="handleColorTheme('Custom_Theme')" for="Custom_Theme" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('setting.CUSTOM_THEME') }}">
                <div class="color-box rounded-circle d-flex align-items-center justify-content-center skin-7" id="skin-7">
                    <i class="ti ti-check text-white d-flex icon fs-5"></i>
                </div>
            </label>
            @endif
        </div>

        <form method="POST" action="{{ route('other.save-custom-color', $locale) }}" class="mt-3">
            @csrf
            <div class="input-group mb-2">
                <span class="input-group-text label-color-picker text-primary">{{ __('setting.primary_color') }}</span>
                <input type="text" class="form-control color-picker" value="{{ $bs_primary ?? '#5d87ff' }}" id="color-picker-primary" name="color-picker-primary" title="{{ __('setting.choose_color') }}" data-bs-toggle="tooltip" data-position="right top"/>
            </div>
            <div class="input-group mb-2">
                <span class="input-group-text label-color-picker text-secondary">{{ __('setting.secondary_color') }}</span>
                <input type="text" class="form-control color-picker" value="{{ $bs_secondary ?? '#49beff' }}" id="color-picker-secondary" name="color-picker-secondary" title="{{ __('setting.choose_color') }}" data-bs-toggle="tooltip" data-position="right bottom"/>
            </div>
            <div class="text-center mt-3">
                <button type="submit" class="btn btn-secondary save_and_apply" style="cursor: not-allowed;" disabled>
                    <i class="ti ti-device-floppy fs-3"></i>
                    {{ __('setting.save_and_apply') }}
                </button>
            </div>
        </form>

        <h6 class="mt-5 fw-semibold fs-4 mb-2">{{ __('setting.layout_type') }}</h6>
        <div class="d-flex flex-row gap-3 customizer-box" role="group">
            <div>
                <input type="radio" class="btn-check" name="page-layout" id="vertical-layout" autocomplete="off" />
                <label class="btn p-9 btn-outline-primary rounded-2" for="vertical-layout">
                    <i class="icon ti ti-layout-sidebar-right fs-7 me-2"></i>
                    {{ __('setting.vertical') }}
                </label>
            </div>
            <div>
                <input type="radio" class="btn-check" name="page-layout" id="horizontal-layout" autocomplete="off" />
                <label class="btn p-9 btn-outline-primary rounded-2" for="horizontal-layout">
                    <i class="icon ti ti-layout-navbar fs-7 me-2"></i>
                    {{ __('setting.horizontal') }}
                </label>
            </div>
        </div>

        <h6 class="mt-5 fw-semibold fs-4 mb-2">{{ __('setting.container_option') }}</h6>

        <div class="d-flex flex-row gap-3 customizer-box" role="group">
            <input type="radio" class="btn-check" name="layout" id="boxed-layout" autocomplete="off" />
            <label class="btn p-9 btn-outline-primary rounded-2" for="boxed-layout">
                <i class="icon ti ti-layout-distribute-vertical fs-7 me-2"></i>
                {{ __('setting.boxed') }}
            </label>

            <input type="radio" class="btn-check" name="layout" id="full-layout" autocomplete="off" />
            <label class="btn p-9 btn-outline-primary rounded-2" for="full-layout">
                <i class="icon ti ti-layout-distribute-horizontal fs-7 me-2"></i>
                {{ __('setting.full') }}
            </label>
        </div>

        <h6 class="fw-semibold fs-4 mb-2 mt-5">{{ __('setting.sidebar_type') }}</h6>
        <div class="d-flex flex-row gap-3 customizer-box" role="group">
            <a href="javascript:void(0)" class="fullsidebar">
                <input type="radio" class="btn-check" name="sidebar-type" id="full-sidebar" autocomplete="off" />
                <label class="btn p-9 btn-outline-primary rounded-2" for="full-sidebar">
                    <i class="icon ti ti-layout-sidebar-right fs-7 me-2"></i>
                    {{ __('setting.full') }}
                </label>
            </a>
            <div>
                <input type="radio" class="btn-check" name="sidebar-type" id="mini-sidebar" autocomplete="off" />
                <label class="btn p-9 btn-outline-primary rounded-2" for="mini-sidebar">
                    <i class="icon ti ti-layout-sidebar fs-7 me-2"></i>
                    {{ __('setting.collapse') }}
                </label>
            </div>
        </div>
        <span style="display:none">
            <h6 style="display:none" class="mt-5 fw-semibold fs-4 mb-2">{{ __('setting.card_with') }}</h6>

            <div style="display:none" class="d-flex flex-row gap-3 customizer-box" role="group">
                <input type="radio" class="btn-check" name="card-layout" id="card-with-border" autocomplete="off" />
                <label class="btn p-9 btn-outline-primary rounded-2" for="card-with-border">
                    <i class="icon ti ti-border-outer fs-7 me-2"></i>
                    {{ __('setting.border') }}
                </label>

                <input type="radio" class="btn-check" name="card-layout" id="card-without-border" autocomplete="off" />
                <label class="btn p-9 btn-outline-primary rounded-2" for="card-without-border">
                    <i class="icon ti ti-border-none fs-7 me-2"></i>
                    {{ __('setting.shadow') }}
                </label>
            </div>
        </span>
    </div>

    <div class="offcanvas-footer border-top p-3 text-center">
        <button id="themesetup_apply_btn" class="btn btn-primary" type="button" onclick="apply_setting()">
            <i class="ti ti-checks fs-5"></i>
            {{ __('setting.apply_to_all_users') }}
        </button>
        <div id="themesetup_apply_processing" class="badge text-primary fs-3" style="display: none;">
            <strong>
                {{ __('message.message_processing') }}
            </strong>
        </div>
        <div id="themesetup_apply_success" class="badge text-success fs-3" style="display: none;">
            <strong>
                {{ __('setting.apply_to_all_users_success') }}
            </strong>
        </div>
    </div>
</div>

<script>
    function apply_setting(name, value) {
        $('#themesetup_apply_btn').hide();
        $('#themesetup_apply_processing').show();
        $('#themesetup_apply_success').hide();
        $.ajax({
            type: 'POST',
            url: "{{ route('other.apply-setting', $locale) }}",
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(data) {
                $('#themesetup_apply_processing').hide();
                $('#themesetup_apply_success').show();
                setTimeout(function() {
                    $('#themesetup_apply_btn').show();
                    $('#themesetup_apply_success').hide();
                }, 2500);
                var infoModal = new bootstrap.Modal(document.getElementById('infoModal'));
                document.getElementById('infoModalMessage').innerText = "{{ __('setting.apply_to_all_users_success') }}";
                infoModal.show();
                setTimeout(function(){infoModal.hide()}, 2500);
            },
            error: function(xhr, status, error) {
                $('#themesetup_apply_btn').show();
                $('#themesetup_apply_processing').hide();
                $('#themesetup_apply_success').hide();
            }
        });
    }

    $(function() {
        $(".color-picker").each(function() {
            $(this).minicolors({
                control: $(this).attr("data-control") || "hue",
                defaultValue: $(this).attr("data-defaultValue") || "",
                format: $(this).attr("data-format") || "hex",
                keywords: $(this).attr("data-keywords") || "",
                inline: $(this).attr("data-inline") === "true",
                letterCase: $(this).attr("data-letterCase") || "lowercase",
                opacity: $(this).attr("data-opacity"),
                position: $(this).attr("data-position") || "bottom left",
                swatches: $(this).attr("data-swatches") ? $(this).attr("data-swatches").split("|") : [],
                change: function(value, opacity) {
                    if (!value) return;
                    if (opacity) value += ", " + opacity;
                    if (typeof console === "object") {
                        console.log(value);
                    }
                },
                theme: "bootstrap",
            });
        });

        $("#color-picker-primary").change(function() {
            var color_picker_primary = $(this).val();
            $("#skin-7").css("background-color", color_picker_primary);
            handleColorTheme('Custom_Theme');
        });

        $("input.color-picker").change(function() {
            $(".save_and_apply").removeAttr("disabled");
            $(".save_and_apply").css("cursor", "");
        });
    });
</script>

@php 
function hex_to_rgb($hex) 
{
    $hex = ltrim($hex, '#');

    if (strlen($hex) == 3) 
    {
        $hex = $hex[0].$hex[0] . $hex[1].$hex[1] . $hex[2].$hex[2];
    }
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));

    return "$r, $g, $b";
}
@endphp
