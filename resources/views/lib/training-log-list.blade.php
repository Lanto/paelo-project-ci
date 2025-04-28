<div class="{{ $setting->table_div_class }}">
    <table class="{{ $setting->table_class }}" id="training-log-list">
        <thead class="{{ $setting->table_thead_class }}">
            <tr>
                <th class="table-reference">#</th>
                <th>{{ __("app.date") }}</th>
                <th>{{ __("app.comments") }}</th>
            </tr>
        </thead>
        <tbody class="{{ $setting->table_tbody_class }}">
            @foreach ($training_logs as $training_log)
            <tr data-id="{{ $training_log->id }}">
                <td class="table-reference">{{ $training_log->id }}</td>
                <td>{{ $training_log->created_at }}</td>
                <td>{{ $training_log->comment }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<script>
    $(function() {
        $("#training-log-name").html('{{ $training->name }}');
    });
</script>