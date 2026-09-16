<?php

return [
    'export' => [
        'title' => 'Exporter les instructions',
        'format_csv' => 'CSV',
        'format_xlsx' => 'Excel (xlsx)',
    ],
    'create_instruction' => 'Créer une instruction',
    'edit_instruction' => 'Modifier les instructions',
    'form' => [
        'label' => [
            'label' => 'Libellé',
            'label_en' => 'Libellé EN',
            'label_fr' => 'Libellé FR',
        ],
        'label_one_required' => 'Renseignez au moins le libellé français ou anglais.',
    ],
    'validation' => [
        'label_required' => 'Renseignez au moins le libellé français ou anglais.',
    ],
    'instruction_management' => 'Gestion de l\'instruction',
    'items' => 'Éléments',
    'show_title' => 'Détails de l\'instruction',
    'table' => [
        'label_en' => 'Libellé EN',
        'label_fr' => 'Libellé FR',
        'id' => 'INST',
    ],
    'message' => [
        'empty_list' => 'Aucune instruction trouvée.',
        'confirm_delete' => 'Êtes-vous sûr de vouloir supprimer cette instruction ?',
    ],
    'alert_instruction_device' => 'Alerte de modification d\'instruction de dispositif',
    'alert_instruction_device_description' => 'Vous vous apprêtez à modifier l\'instruction de dispositif. Cette modification sera appliquée à <b>toutes les dispositifs</b> associées à cet instruction.',
];
