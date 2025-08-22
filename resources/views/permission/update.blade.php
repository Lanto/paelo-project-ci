<section class="section">
    <div class="card">
        <div class="card-body">
            <div class="{{ $setting->table_div_class }}">
                <table class="{{ $setting->table_class }}">
                    <thead class="{{ $setting->table_thead_class }}">
                        <tr>
                            <th style="display: none;">#</th>
                            <th>{{ __("other.number") }}</th>
                            <th>{{ __("other.description") }}</th>
                            <th>{{ __("other.concerned_role") }}</th>
                            <th>{{ __("other.date") }}</th>
                            <th>{{ __("other.file") }}</th>
                        </tr>
                    </thead>
                    <tbody class="{{ $setting->table_tbody_class }}">
                        @foreach ($updates as $update)
                        <tr>
                            <td style="display: none;">{{ $update->id }}</td>
                            <td>{{ $update->number }}</td>
                            <td>{{ $update->description }}</td>
                            <td>@foreach ($update->roles as $role) {{ $role->role->name }} <br/> @endforeach</td>
                            <td>{{ $update->date }}</td>
                            <td>{{ $update->file }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>