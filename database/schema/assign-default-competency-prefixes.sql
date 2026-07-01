-- =============================================================================
-- Attribuer des préfixes par défaut aux compétences sans préfixe
-- Format : prefix001, prefix002, prefix003, … (par entreprise, ordre par id)
--
-- Compatible : MariaDB 10.2+ / MySQL 8+ (fenêtre ROW_NUMBER)
--
-- Usage :
--   1. Exécuter l'étape 1 (aperçu)
--   2. Exécuter l'étape 2 (vérifier les collisions)
--   3. Si aucune collision → exécuter l'étape 3 (mise à jour)
--
-- Pour une seule entreprise, décommenter la ligne :
--   AND company_id = 65
-- dans les 3 requêtes ci-dessous.
-- =============================================================================


-- -----------------------------------------------------------------------------
-- ÉTAPE 1 — Aperçu des changements (lecture seule)
-- -----------------------------------------------------------------------------
SELECT
    c.id,
    c.company_id,
    c.name,
    c.prefix AS ancien_prefix,
    CONCAT(
        'prefix',
        LPAD(
            cm.max_num + ROW_NUMBER() OVER (PARTITION BY c.company_id ORDER BY c.id),
            3,
            '0'
        )
    ) AS nouveau_prefix
FROM competency c
INNER JOIN (
    SELECT
        company_id,
        COALESCE(
            MAX(
                CASE
                    WHEN prefix REGEXP '^prefix[0-9]+$'
                    THEN CAST(SUBSTRING(prefix, 7) AS UNSIGNED)
                END
            ),
            0
        ) AS max_num
    FROM competency
    GROUP BY company_id
) cm ON cm.company_id <=> c.company_id
WHERE c.prefix IS NULL
   OR TRIM(IFNULL(c.prefix, '')) = ''
-- AND c.company_id = 65
ORDER BY c.company_id, c.id;


-- -----------------------------------------------------------------------------
-- ÉTAPE 2 — Détection de collisions avec des préfixes déjà existants
-- (doit retourner 0 ligne avant de lancer l'étape 3)
-- -----------------------------------------------------------------------------
SELECT
    preview.id,
    preview.company_id,
    preview.name,
    preview.nouveau_prefix,
    existing.id AS conflit_avec_id,
    existing.name AS conflit_avec_nom
FROM (
    SELECT
        c.id,
        c.company_id,
        c.name,
        CONCAT(
            'prefix',
            LPAD(
                cm.max_num + ROW_NUMBER() OVER (PARTITION BY c.company_id ORDER BY c.id),
                3,
                '0'
            )
        ) AS nouveau_prefix
    FROM competency c
    INNER JOIN (
        SELECT
            company_id,
            COALESCE(
                MAX(
                    CASE
                        WHEN prefix REGEXP '^prefix[0-9]+$'
                        THEN CAST(SUBSTRING(prefix, 7) AS UNSIGNED)
                    END
                ),
                0
            ) AS max_num
        FROM competency
        GROUP BY company_id
    ) cm ON cm.company_id <=> c.company_id
    WHERE c.prefix IS NULL
       OR TRIM(IFNULL(c.prefix, '')) = ''
    -- AND c.company_id = 65
) preview
INNER JOIN competency existing
    ON existing.company_id <=> preview.company_id
   AND existing.prefix = preview.nouveau_prefix
   AND existing.id <> preview.id;


-- -----------------------------------------------------------------------------
-- ÉTAPE 3 — Mise à jour (à exécuter uniquement si l'étape 2 est vide)
-- -----------------------------------------------------------------------------
START TRANSACTION;

UPDATE competency c
INNER JOIN (
    SELECT
        c.id,
        CONCAT(
            'prefix',
            LPAD(
                cm.max_num + ROW_NUMBER() OVER (PARTITION BY c.company_id ORDER BY c.id),
                3,
                '0'
            )
        ) AS nouveau_prefix
    FROM competency c
    INNER JOIN (
        SELECT
            company_id,
            COALESCE(
                MAX(
                    CASE
                        WHEN prefix REGEXP '^prefix[0-9]+$'
                        THEN CAST(SUBSTRING(prefix, 7) AS UNSIGNED)
                    END
                ),
                0
            ) AS max_num
        FROM competency
        GROUP BY company_id
    ) cm ON cm.company_id <=> c.company_id
    WHERE c.prefix IS NULL
       OR TRIM(IFNULL(c.prefix, '')) = ''
    -- AND c.company_id = 65
) src ON c.id = src.id
SET c.prefix = src.nouveau_prefix,
    c.updated_at = NOW();

-- Vérification rapide après mise à jour
SELECT
    COUNT(*) AS reste_sans_prefix
FROM competency
WHERE prefix IS NULL
   OR TRIM(IFNULL(prefix, '')) = '';

COMMIT;
-- En cas de problème : ROLLBACK;
