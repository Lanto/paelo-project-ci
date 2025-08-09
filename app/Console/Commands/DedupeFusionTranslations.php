<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DedupeFusionTranslations extends Command
{
    protected $signature = 'lang:dedupe-fusion {--path= : Chemin vers le fichier fusion.php}';
    protected $description = "Supprime les doublons d'index dans fusion.php en privilégiant les valeurs en français";

    public function handle(): int
    {
        $path = $this->option('path') ?: resource_path('lang/fusion.php');

        if (!is_file($path)) {
            $this->error("Fichier introuvable: {$path}");
            return self::FAILURE;
        }

        $content = file_get_contents($path);
        if ($content === false) {
            $this->error('Impossible de lire le fichier.');
            return self::FAILURE;
        }

        $lines = preg_split("/\r\n|\r|\n/", $content);
        if (!$lines) {
            $this->error('Contenu vide.');
            return self::FAILURE;
        }

        // Pile de contextes d'array. Chaque contexte a un identifiant de chemin lisible.
        $contextStack = ['__root__'];
        // Pour chaque contexte, on garde les meilleures occurrences par clé
        // Map: contextPath => [ key => ['line' => int, 'value' => string, 'isFrench' => bool] ]
        $bestByContext = [];
        // Lignes à supprimer (index 0-based)
        $linesToDrop = [];

        $currentContext = function () use (&$contextStack): string {
            return implode('>', $contextStack);
        };

        // Utilitaire: détecter si une valeur ressemble à du français
        $looksFrench = function (string $text): bool {
            // Heuristique simple: présence de diacritiques ou de mots fonctionnels FR
            $hasDiacritics = (bool) preg_match('/[éèêëàâäîïôöùûüçœÉÈÊËÀÂÄÎÏÔÖÙÛÜÇŒ]/u', $text);
            if ($hasDiacritics) {
                return true;
            }
            $lower = mb_strtolower($text, 'UTF-8');
            $common = [
                " l'", " d'", ' le ', ' la ', ' les ', ' des ', ' de ', ' du ', ' au ', ' aux ',
                ' et ', ' ou ', ' pour ', ' avec ', ' sans ', ' sur ', ' sous ', ' est ', ' sont ', ' ne '
            ];
            foreach ($common as $needle) {
                if (mb_strpos($lower, $needle) !== false) {
                    return true;
                }
            }
            return false;
        };

        // Expressions régulières
        $reOpenArray = "/^\s*(['\"][^'\"]+['\"])\s*=>\s*\[\s*$/"; // "key" => [
        $reCloseArray = "/^\s*\]\s*,?\s*$/"; // ] or ],
        // "key" => "value" with optional trailing comma
        $reKeyValue = "/^\s*(['\"])(?P<key>[^'\"]+)\\1\s*=>\s*(?P<value>(?:'[^']*'|\"[^\"]*\"))\s*,?\s*$/u";

        for ($i = 0; $i < count($lines); $i++) {
            $line = $lines[$i];

            // Ouvrir un sous-tableau: "key" => [
            if (preg_match($reOpenArray, $line, $m)) {
                // Extraire la clé du parent
                $parentKey = trim($m[1], "'\"");
                $contextStack[] = $parentKey;
                $ctx = $currentContext();
                if (!isset($bestByContext[$ctx])) {
                    $bestByContext[$ctx] = [];
                }
                continue;
            }

            // Fermer un tableau
            if (preg_match($reCloseArray, $line)) {
                array_pop($contextStack);
                if (empty($contextStack)) {
                    // Sécurité, ne jamais vider totalement
                    $contextStack = ['__root__'];
                }
                continue;
            }

            // Ligne clé => valeur (on ignore celles qui ouvrent un array au même temps)
            if (preg_match($reKeyValue, $line, $m)) {

                $key = $m['key'];
                $valueExpr = trim($m['value']);

                // Nettoyer la valeur pour le test FR
                $value = $valueExpr;
                if ($value[0] === '\'' || $value[0] === '"') {
                    $quote = $value[0];
                    $value = substr($value, 1, -1);
                }

                $ctx = $currentContext();
                if (!isset($bestByContext[$ctx])) {
                    $bestByContext[$ctx] = [];
                }

                $candidate = [
                    'line' => $i,
                    'value' => $value,
                    'isFrench' => $looksFrench($value),
                ];

                if (!isset($bestByContext[$ctx][$key])) {
                    $bestByContext[$ctx][$key] = $candidate;
                    continue;
                }

                $best = $bestByContext[$ctx][$key];

                // Décider qui garder: préférer la valeur FR
                if ($candidate['isFrench'] && !$best['isFrench']) {
                    // Supprimer l'ancienne ligne, garder la nouvelle
                    $linesToDrop[$best['line']] = true;
                    $bestByContext[$ctx][$key] = $candidate;
                } elseif (!$candidate['isFrench'] && $best['isFrench']) {
                    // Supprimer la nouvelle ligne
                    $linesToDrop[$i] = true;
                } else {
                    // Ni l'un ni l'autre (ou les deux FR): garder le premier rencontré
                    // On supprime la ligne actuelle (doublon)
                    $linesToDrop[$i] = true;
                }
            }
        }

        // Reconstruire en supprimant les lignes marquées
        $out = [];
        foreach ($lines as $idx => $ln) {
            if (!isset($linesToDrop[$idx])) {
                $out[] = $ln;
            }
        }

        $newContent = implode(PHP_EOL, $out) . PHP_EOL;

        if ($newContent === $content) {
            $this->info('Aucun changement nécessaire.');
            return self::SUCCESS;
        }

        $backup = $path . '.bak';
        if (!@copy($path, $backup)) {
            $this->warn("Impossible de créer la sauvegarde: {$backup}");
        } else {
            $this->info("Sauvegarde créée: {$backup}");
        }

        if (file_put_contents($path, $newContent) === false) {
            $this->error('Erreur lors de l\'écriture du fichier.');
            return self::FAILURE;
        }

        $this->info('Doublons supprimés avec priorité aux traductions françaises.');
        return self::SUCCESS;
    }
}


