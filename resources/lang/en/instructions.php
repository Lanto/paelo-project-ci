<?php

return [
    'export' => [
        'title' => 'Export instructions',
        'format_csv' => 'CSV',
        'format_xlsx' => 'Excel (xlsx)',
    ],
    'create_instruction' => 'Create Instruction',
    'edit_instruction' => 'Edit Instruction',
    'form' => [
        'label' => [
            'label' => 'Label',
            'label_en' => 'Label EN',
            'label_fr' => 'Label FR',
        ],
        'label_one_required' => 'Fill in at least the French or English label.',
    ],
    'validation' => [
        'label_required' => 'Fill in at least the French or English label.',
    ],
    'instruction_management' => 'Instruction Management',
    'items' => 'Items',
    'show_title' => 'Instruction Details',
    'table' => [
        'label_en' => 'Label EN',
        'label_fr' => 'Label FR',
        'id' => 'INST',
    ],
    'message' => [
        'empty_list' => 'No instructions found.',
        'confirm_delete' => 'Are you sure you want to delete this instruction?',
    ],
    'alert_instruction_device' => 'Alert of instruction device modification',
    'alert_instruction_device_description' => 'You are about to modify the instruction of device. This modification will be applied to <b>all devices</b> associated with this instruction.',
];
