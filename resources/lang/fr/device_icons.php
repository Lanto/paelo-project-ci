<?php

return [
    'export' => [
        'title' => 'Exporter les icônes d\'équipement',
        'format_csv' => 'CSV',
        'format_xlsx' => 'Excel (xlsx)',
    ],
    'create_device_icon' => 'Créer une icône',
    'device_icon_management' => 'Gestion des icônes',
    'edit_device_icon' => 'Modifier une icône',
    'form' => [
        'label' => [
            'description' => 'Description',
            'description_en' => 'Description EN',
            'description_fr' => 'Description FR',
            'icon' => 'Icône',
        ],
        'description_one_required' => 'Renseignez au moins la description en français ou en anglais.',
    ],
    'validation' => [
        'description_required' => 'Renseignez au moins la description en français ou en anglais.',
    ],
    'items' => 'Éléments',
    'message' => [
        'empty_list' => 'Aucune icône trouvée.',
        'confirm' => [
            'delete' => 'Êtes-vous sûr de vouloir supprimer cette icône de dispositif ?',
        ],
        'success' => [
            'create' => 'Icône créée avec succès',
            'update' => 'L\'icône a été mise à jour avec succès',
            'delete' => 'Icône supprimée avec succès',
        ],
    ],
    'table' => [
        'description_en' => 'Description EN',
        'description_fr' => 'Description FR',
        'icon' => 'Icône',
        'id' => 'DICN',
    ],
    'alert_device_icon' => 'Alerte de modification d\'icône de dispositif',
    'alert_device_icon_description' => 'Vous vous apprêtez à modifier l\'icône de dispositif. Cette modification sera appliquée à <b>tous les dispositifs</b> associés à cette icône.',
];
