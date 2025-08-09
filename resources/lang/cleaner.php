<?php
// cleaner.php
$fichier = 'fusion.php'; // <-- adapte si besoin
$contenu = file_get_contents($fichier);
if ($contenu === false) {
    die("Erreur : impossible de lire le fichier {$fichier}\n");
}

// Regex en nowdoc pour éviter les problèmes de quotes
$pattern = <<<'REG'
/
    (["'])                  # 1: quote d'ouverture pour la clé
    (                       # 2: contenu de la clé (gère les échappements)
        (?:\\.|(?!\1).)*?
    )
    \1
    \s*=>\s*
    (["'])                  # 3: quote d'ouverture pour la valeur
    (                       # 4: contenu de la valeur (gère échappements & multilignes)
        (?:\\.|(?!\3).)*?
    )
    \3
/sx
REG;

preg_match_all($pattern, $contenu, $matches, PREG_SET_ORDER);

$unique = [];
$duplicates = [];

foreach ($matches as $m) {
    $rawKey = $m[2];
    $rawValue = $m[4];

    // Dé-échapper (transforme \' en ' etc.)
    $key = stripcslashes($rawKey);
    $value = stripcslashes($rawValue);

    if (!array_key_exists($key, $unique)) {
        $unique[$key] = $value; // garde la première occurrence
    } else {
        $duplicates[] = $key;
    }
}

// Affichage des doublons trouvés
if (!empty($duplicates)) {
    echo "Clés en double trouvées :\n";
    foreach (array_unique($duplicates) as $d) {
        echo " - {$d}\n";
    }
} else {
    echo "Aucun doublon trouvé.\n";
}

// Export en syntaxe [] sans toucher aux parenthèses dans les chaînes
function exportShortArray($value, int $indentLevel = 0): string {
    if (!is_array($value)) {
        return var_export($value, true);
    }
    $indentUnit = '    ';
    $pad = str_repeat($indentUnit, $indentLevel);
    $padInner = str_repeat($indentUnit, $indentLevel + 1);
    if ($value === []) {
        return '[]';
    }
    $isAssoc = array_keys($value) !== range(0, count($value) - 1);
    $lines = [];
    foreach ($value as $key => $item) {
        $keyPart = $isAssoc ? var_export($key, true) . ' => ' : '';
        $lines[] = $padInner . $keyPart . exportShortArray($item, $indentLevel + 1) . ',';
    }
    return "[\n" . implode("\n", $lines) . "\n" . $pad . "]";
}

$export = exportShortArray($unique);

// Sauvegarde
$nouveauFichier = 'fichier_sans_doublons.php';
file_put_contents($nouveauFichier, "<?php\n\nreturn " . $export . ";\n");

echo "✅ Fichier nettoyé créé : {$nouveauFichier}\n";
