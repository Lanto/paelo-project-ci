<section class="section">
    <div class="card">
        <div class="card-body">
            <div class="{{ $setting->table_div_class }}">
                <table class="{{ $setting->table_class }}">
                    <thead class="{{ $setting->table_thead_class }}">
                        <tr>
                            <th>#</th>
                            <th>{{ __("permission.name") }}</th>
                        </tr>
                    </thead>
                    <tbody class="{{ $setting->table_tbody_class }}">
                        @foreach ($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>{{ $role->name }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>