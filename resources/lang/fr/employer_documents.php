<?php

return [
    // Menu and titles
    'menu_title' => 'Documents Employeur',
    'create_document' => 'Créer un Document Employeur',
    'edit_document' => 'Modifier le Document Employeur',
    'document_details' => 'Détails du Document Employeur',
    'document_list' => 'Liste des Documents Employeur',
    'waiting_approval' => 'En attente d\'approbation',

    // Form fields
    'document' => 'Document',
    'employer' => 'Employeur',
    'establishment' => 'Établissement',
    'date' => 'Date',
    'validity' => 'Date de validité',
    'proof' => 'Justificatif',
    'status' => 'Statut',
    'approval_status' => 'Statut d\'approbation',
    'notification_status' => 'Statut de notification',

    // Help messages
    'select_document' => 'Sélectionnez un document',
    'select_employer' => 'Sélectionnez un employeur',
    'select_establishment' => 'Sélectionnez un établissement',
    'upload_proof' => 'Téléchargez un justificatif (PDF, JPG, PNG)',
    'validity_help' => 'La date de validité doit être postérieure à la date du document',

    // Buttons and actions
    'create' => 'Créer',
    'edit' => 'Modifier',
    'delete' => 'Supprimer',
    'approve' => 'Approuver',
    'reject' => 'Rejeter',
    'refuse' => 'Refuser',
    'validate' => 'Valider',
    'toggle_notification' => 'Basculer la notification',
    'back' => 'Retour',
    'save' => 'Enregistrer',
    'cancel' => 'Annuler',

    // Status messages
    'approved' => 'Approuvé',
    'pending' => 'En attente',
    'notified' => 'Notifié',
    'not_notified' => 'Non notifié',
    'no_proof' => 'Aucun justificatif',
    'view_proof' => 'Voir le justificatif',

    // Success messages
    'created_success' => 'Le document employeur a été créé avec succès.',
    'updated_success' => 'Le document employeur a été mis à jour avec succès.',
    'deleted_success' => 'Le document employeur a été supprimé avec succès.',
    'approved_success' => 'Le document employeur a été approuvé avec succès.',
    'notification_updated' => 'Le statut de notification a été mis à jour avec succès.',

    // Error messages
    'creation_failed' => 'La création du document employeur a échoué.',
    'update_failed' => 'La mise à jour du document employeur a échoué.',
    'deletion_failed' => 'La suppression du document employeur a échoué.',
    'approval_failed' => 'L\'approbation du document employeur a échoué.',
    'notification_update_failed' => 'La mise à jour du statut de notification a échoué.',

    // Confirmation messages
    'confirm_delete' => 'Êtes-vous sûr de vouloir supprimer ce document ?',
    'confirm_approve' => 'Êtes-vous sûr de vouloir approuver ce document ?',

    // Validation messages
    'document_required' => 'Le document est requis.',
    'invalid_document' => 'Le document sélectionné est invalide.',
    'employer_required' => 'L\'employeur est requis.',
    'invalid_employer' => 'L\'employeur sélectionné est invalide.',
    'establishment_required' => 'L\'établissement est requis.',
    'invalid_establishment' => 'L\'établissement sélectionné est invalide.',
    'date_required' => 'La date est requise.',
    'invalid_date' => 'La date est invalide.',
    'validity_required' => 'La date de validité est requise.',
    'invalid_validity' => 'La date de validité est invalide.',
    'validity_after_date' => 'La date de validité doit être postérieure à la date du document.',
    'proof_required' => 'Le justificatif est requis.',
    'invalid_proof' => 'Le justificatif est invalide.',
    'invalid_proof_type' => 'Le type de fichier du justificatif n\'est pas autorisé. Utilisez PDF, JPG ou PNG.',
    'proof_too_large' => 'Le justificatif est trop volumineux. Taille maximale : 2 Mo.',

    // Table columns
    'document_name' => 'Document',
    'employer_name' => 'Employeur',
    'establishment_name' => 'Établissement',
    'document_date' => 'Date',
    'validity_date' => 'Date de validité',
    'created_by' => 'Créé par',
    'approved_by' => 'Approuvé par',
    'created_at' => 'Créé le',
    'updated_at' => 'Mis à jour le',
    'actions' => 'Actions',
]; 