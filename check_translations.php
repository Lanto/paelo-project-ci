<?php

// Script pour vérifier les traductions manquantes dans app.php

function extractKeys($filePath) {
    if (!file_exists($filePath)) {
        return [];
    }
    
    $content = file_get_contents($filePath);
    $keys = [];
    
    // Recherche des clés avec regex
    preg_match_all('/^[[:space:]]*"([^"]+)"[[:space:]]*=>/m', $content, $matches);
    
    if (isset($matches[1])) {
        $keys = $matches[1];
    }
    
    return array_unique($keys);
}

function compareTranslations() {
    $languages = ['en', 'fr', 'es', 'pt'];
    $translations = [];
    
    // Extraire les clés pour chaque langue
    foreach ($languages as $lang) {
        $filePath = "resources/lang/{$lang}/app.php";
        $translations[$lang] = extractKeys($filePath);
    }
    
    // Clés de référence (anglais)
    $referenceKeys = $translations['en'];
    
    echo "=== ANALYSE DES TRADUCTIONS MANQUANTES ===\n\n";
    echo "Nombre total de clés en anglais (référence): " . count($referenceKeys) . "\n\n";
    
    $report = [];
    
    // Vérifier chaque langue
    foreach (['fr', 'es', 'pt'] as $lang) {
        echo "=== LANGUE: " . strtoupper($lang) . " ===\n";
        
        $missingKeys = array_diff($referenceKeys, $translations[$lang]);
        $extraKeys = array_diff($translations[$lang], $referenceKeys);
        
        echo "Clés présentes: " . count($translations[$lang]) . "\n";
        echo "Clés manquantes: " . count($missingKeys) . "\n";
        echo "Clés supplémentaires: " . count($extraKeys) . "\n\n";
        
        $report[$lang] = [
            'missing' => $missingKeys,
            'extra' => $extraKeys,
            'total' => count($translations[$lang])
        ];
        
        if (!empty($missingKeys)) {
            echo "CLÉS MANQUANTES (" . count($missingKeys) . "):\n";
            foreach ($missingKeys as $key) {
                echo "  - \"{$key}\"\n";
            }
            echo "\n";
        }
        
        echo "---\n\n";
    }
    
    return $report;
}

// Exécuter l'analyse et sauvegarder le rapport
$report = compareTranslations();

// Sauvegarder le rapport dans un fichier
file_put_contents('rapport_traductions.txt', print_r($report, true));
echo "Rapport sauvegardé dans rapport_traductions.txt\n";
