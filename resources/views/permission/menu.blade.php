<section class="section">
    <div class="card">
        <div class="card-body">
            <div class="{{ $setting->table_div_class }}">
                <table class="{{ $setting->table_class }}">
                    <thead class="{{ $setting->table_thead_class }}">
                        <tr>
                            <th style="display: none;">#</th>
                            <th>{{ __("permission.position") }}</th>
                            <th>{{ __("permission.number") }}</th>
                            <th>{{ __("permission.level1") }}</th>
                            <th>{{ __("permission.level2") }}</th>
                            <th>{{ __("permission.level3") }}</th>
                            <th>{{ __("permission.link") }}</th>
                            <th>{{ __("permission.icon") }}</th>
                        </tr>
                    </thead>
                    <tbody class="{{ $setting->table_tbody_class }}">
                        @foreach ($menus as $menu)
                        <tr>
                            <td style="display: none;">{{ $menu->id }}</td>
                            <td>{{ $menu->position }}</td>
                            <td>{{ $menu->number }}</td>
                            <td>{{ $menu->menu_level1 }}</td>
                            <td>{{ $menu->menu_level2 }}</td>
                            <td>{{ $menu->menu_level3 }}</td>
                            <td>{{ $menu->link }}</td>
                            <td>{{ $menu->icon }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>