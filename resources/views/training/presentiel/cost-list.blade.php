<div class="{{ $setting->table_div_class }}">
    <table class="{{ $setting->table_class }}" id="training-module-list">
        <thead class="{{ $setting->table_thead_class }}">
            <tr>
                <th class="table-reference" style="display: none;">#</th>
                <th>{{ __("app.type") }}</th>
                <th>{{ __("app.amount") }}</th>
                <th>{{ __("app.date") }}</th>
                <th>{{ __("app.notes") }}</th>
                <th class="table-actions">{{ __("app.actions") }}</th>
            </tr>
        </thead>
        <tbody class="{{ $setting->table_tbody_class }}">
            @foreach ($training_costs as $training_cost)
            @php
            $action = route('training-cost.destroy', [$locale]);
            $id = $training_cost->id;
            $name = $training_cost->notes;
            $message_question = __('message.confirmation_delete_item');
            $message_warning = '';
            @endphp
            <tr data-id="{{ $training_cost->id }}">
                <td class="table-reference" style="display: none;">{{ $training_cost->id }}</td>
                <td>{{ $training_cost->cost_type->name }}</td>
                <td>{{ $training_cost->cost }}</td>
                <td>{{ $training_cost->date }}</td>
                <td>{{ $training_cost->notes }}</td>
                <td class="table-actions sticky-search-button">
                    <a href="#" onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')" data-bs-toggle="modal" data-bs-target="#modal-dialog-delete" class="text-danger delete" data-bs-toggle-tooltip="{{ __('title.delete') }}">
                        <i class="ti ti-trash fs-5 text-danger"></i>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>