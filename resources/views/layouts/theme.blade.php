<script>
        var userSettings = {
            Layout: "{{ $user_setting->layout }}", // vertical | horizontal
            SidebarType: "{{ $user_setting->sidebar_type }}", // full | mini-sidebar
            BoxedLayout: {{ $user_setting->boxed_layout }}, // true | false
            Direction: "{{ $user_setting->direction }}", // ltr | rtl
            Theme: "{{ $user_setting->theme }}", // light | dark
            ColorTheme: "{{ $user_setting->color_theme }}", // Blue_Theme | Aqua_Theme | Purple_Theme | Green_Theme | Cyan_Theme | Orange_Theme
            cardBorder: {{ $user_setting->card_border }}, // true | false
        };
    </script>