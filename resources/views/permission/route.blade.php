<section class="section">
    <div class="card">
        <div class="card-body">
            <div class="{{ $setting->table_div_class }}">
                <table class="{{ $setting->table_class }}">
                    <thead class="{{ $setting->table_thead_class }}">
                        <tr>
                            <th style="display: none;">#</th>
                            <th>{{ __("permission.name") }}</th>
                            <th>{{ __("permission.method") }}</th>
                            <th>{{ __("permission.uri") }}</th>
                            <th>{{ __("permission.action") }}</th>
                        </tr>
                    </thead>
                    <tbody class="{{ $setting->table_tbody_class }}">
                        @foreach ($routes as $route)
                        <tr>
                            <td style="display: none;">{{ $route->id }}</td>
                            <td>{{ $route->name }}</td>
                            <td>{{ $route->method }}</td>
                            <td>{{ $route->uri }}</td>
                            <td>{{ $route->action }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>