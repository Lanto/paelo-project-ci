<?php

return [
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
    ]
];
