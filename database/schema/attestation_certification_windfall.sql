
-- Mise à jour des view pour l'attestation et la certification
UPDATE `companies` 
SET 
    `pdf_attestation` = 'pdf.user-training-attestation-windfall',
    `pdf_certification` = 'pdf.user-training-certification-windfall'
WHERE `companies`.`name` = 'Groupe Minier Windfall';
