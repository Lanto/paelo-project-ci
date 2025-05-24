<?php

return [
    //convert to french
    'create_lockout' => 'Créer une consignation',
    'lockout_configuration' => 'Configuration de la consignation',
    'lockout_filename' => 'Fiche de consignation',
    'select_location' => 'Sélectionner la localisation',
    'select_user' => 'Sélectionner l\'utilisateur',
    'lockout_blank_filename' => 'Fiche de consignation vierge',
    'table' => [
        'id' => 'FCH',
        'equipment_id' => 'Fiche équipement',
        'equipment_description' => 'Eq. Description',
        'equipment_localisation' => 'Eq. Localisation',
        'title' => 'Titre',
        'state' => 'Etat',
        'created_at' => 'Créé',
        'location' => 'Lieu-Division',
        'department' => 'Département',
        'sub_department' => 'Sous departement',
        'created_by' => 'Créer par',
        'code' => 'Code',
        'version' => 'Version',
        'location' => 'Localisation',
        'status' => 'Etat',
        'equipment_location' => 'Localisation équipement',
        'linked_lockout' => 'Consignation liée',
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
            'linked_lockout' => 'Consignation liée',
            'current_lockout' => 'Consignation courante',
        ],
        'select' => [
            'linked_lockout' => 'Consignation liée',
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
        'linked_lockout' => 'Consignation liée'
    ],
    'status' => [
        'draft' => 'Brouillon',
        'writed' => 'En écriture',
        'verified' => 'Validé',
        'approved' => 'Approuvé',
        'in_verification' => 'En vérification',
    ],
    'message' => [
        'delete_lockout_success' => 'Consignation supprimée avec succès',
        'create_lockout_success' => 'Consignation créée avec succès',
        'update_lockout_success' => 'Consignation modifiée avec succès',
        'add_note_success' => 'Note ajoutée avec succès',
        'delete_note_success' => 'Note supprimée avec succès',
        'add_trade_success' => 'Métier ajouté avec succès',
        'delete_trade_success' => 'Métier supprimé avec succès',
        'link_lockout_success' => 'Consignation liée avec succès',
        'unlink_lockout_success' => 'Liaison de consignation supprimée avec succès',
        'confirm' => [
            'unlink' => 'Êtes-vous sûr de vouloir supprimer la liaison avec cette consignation ?'
        ]
    ],
    'label' => [
        'printed_at' => 'Imprimé le',
        'version' => 'Version',
    ],
];
