<?php

return [
    'create_lockout' => 'Create lockout',
    'lockout_configuration' => 'Lockout configuration',
    'lockout_filename' => 'Fiche de consignation',
    'table' => [
        'id' => 'FCH',
        'equipment_id' => 'Fiche équipement',
        'equipment_description' => 'Eq. Description',
        'equipment_localisation' => 'Eq. Localisation',
        'title' => 'Titre',
        'state' => 'Etat',
        'created_at' => 'Créé',
        'lieu_division' => 'Lieu-Division',
        'department' => 'Département',
        'sub_department' => 'Sous departement',
        'created_by' => 'Créer par',
        'code' => 'Code',
        'version' => 'Version',
    ],
    'form' => [
        'label' => [
            'equipment_id' => 'Fiche équipement',
            'equipment_description' => 'Description',
            'equipment_location' => 'Localisation',
            'equipment_image' => 'Image',
            'code' => 'Code',
            'version' => 'Version',
            'title' => 'Titre',
            'department' => 'Département',
            'sub_department' => 'Sous-département',
            'location' => 'Lieu-Division',
        ]
    ],
    'links' => [
        'blank_lockout_sheet' => 'Fiche de consignation vierge',
    ],
    'sections' => [
        'header' => 'Entête',
        'control' => 'Controle',
        'required_equipment' => 'Materiel requis',
        'business' => 'Metier',
        'preparation_shutdown' => 'Preparation et arret',
        'lockout' => 'Consignation',
        'release' => 'Deconsignation',
        'deficiencies' => 'Deficiences',
    ],
    'status' => [
        'draft' => 'Brouillon',
        'validated' => 'Validé',
    ],
    'message' => [
        'delete_lockout_success' => 'Consignation supprimée avec succès',
        'create_lockout_success' => 'Consignation créée avec succès',
        'update_lockout_success' => 'Consignation modifiée avec succès',
        'add_note_success' => 'Note ajoutée avec succès',
        'delete_note_success' => 'Note supprimée avec succès',
        'add_trade_success' => 'Métier ajouté avec succès',
        'delete_trade_success' => 'Métier supprimé avec succès',
    ]
];
