<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class LangMergeClean extends Command
{
    protected $signature = 'lang:merge-clean {file : Nom du fichier (ex: app.php) ou "all"} {--fill-others : Compléter EN/ES/PT à partir de FR}';
    protected $description = 'Fusion FR->FR (compléter depuis EN/ES/PT) ou FR->EN/ES/PT (avec --fill-others). "all" parcourt tous les fichiers.';

    public function handle(): int
    {
        $file = $this->argument('file');

        $fillOthers = (bool) $this->option('fill-others');

        if ($file === 'all') {
            $files = $this->getAllRelativeLangFiles(['fr', 'en', 'es', 'pt']);
            if (empty($files)) {
                $this->warn('Aucun fichier de langue trouvé.');
                return self::SUCCESS;
            }
            foreach ($files as $relative) {
                $this->line("→ " . $relative);
                if ($fillOthers) {
                    $this->processFillOthers($relative);
                } else {
                    $this->processOne($relative);
                }
            }
            $this->info('Terminé: traitement de tous les fichiers.');
            return self::SUCCESS;
        }

        if ($fillOthers) {
            $this->processFillOthers($file);
        } else {
            $this->processOne($file);
        }
        return self::SUCCESS;
    }

    private function processOne(string $file): void
    {
        $locales = ['fr', 'en', 'es', 'pt'];
        $paths = [];
        foreach ($locales as $locale) {
            $paths[$locale] = resource_path("lang/{$locale}/{$file}");
        }

        $translationsByLocale = [];
        foreach ($paths as $locale => $path) {
            $translationsByLocale[$locale] = $this->safeLoadLangArray($path);
            $this->line(sprintf('%s: %s (%d clés)', strtoupper($locale), is_file($path) ? 'OK' : 'manquant', $this->countKeysRecursive($translationsByLocale[$locale])));
        }

        $merged = $this->mergeWithPriority(
            $translationsByLocale['fr'],
            $translationsByLocale['en'],
            $translationsByLocale['es'],
            $translationsByLocale['pt']
        );

        $export = $this->exportShortArray($merged);

        $targetPath = $paths['fr'];
        if (!is_dir(dirname($targetPath))) {
            @mkdir(dirname($targetPath), 0777, true);
        }
        if (is_file($targetPath)) {
            @copy($targetPath, $targetPath . '.bak.' . date('Ymd_His'));
        }
        $php = "<?php\n\nreturn " . $export . ";\n";
        file_put_contents($targetPath, $php);

        $this->info(sprintf('Écrit: %s (%d clés)', $targetPath, $this->countKeysRecursive($merged)));
    }

    /**
     * Complète EN/ES/PT à partir de FR pour un fichier donné.
     */
    private function processFillOthers(string $file): void
    {
        $locales = ['fr', 'en', 'es', 'pt'];
        $paths = [];
        foreach ($locales as $locale) {
            $paths[$locale] = resource_path("lang/{$locale}/{$file}");
        }

        // Charger FR d'abord
        $fr = $this->safeLoadLangArray($paths['fr']);
        $this->line(sprintf('FR: %s (%d clés)', is_file($paths['fr']) ? 'OK' : 'manquant', $this->countKeysRecursive($fr)));

        foreach (['en', 'es', 'pt'] as $locale) {
            $current = $this->safeLoadLangArray($paths[$locale]);
            $this->line(sprintf('%s avant: %s (%d clés)', strtoupper($locale), is_file($paths[$locale]) ? 'OK' : 'manquant', $this->countKeysRecursive($current)));

            // Conserver les valeurs existantes du locale cible, compléter avec FR
            $merged = $this->mergeWithPriority($current, $fr);

            $export = $this->exportShortArray($merged);
            $targetPath = $paths[$locale];
            if (!is_dir(dirname($targetPath))) {
                @mkdir(dirname($targetPath), 0777, true);
            }
            if (is_file($targetPath)) {
                @copy($targetPath, $targetPath . '.bak.' . date('Ymd_His'));
            }
            $php = "<?php\n\nreturn " . $export . ";\n";
            file_put_contents($targetPath, $php);

            $this->info(sprintf('%s écrit: %s (%d clés)', strtoupper($locale), $targetPath, $this->countKeysRecursive($merged)));
        }
    }

    /**
     * Retourne la liste des chemins relatifs (depuis la racine d'une locale) de tous les fichiers .php
     * trouvés sous les dossiers de langues fournis (union des fichiers FR/EN/ES/PT).
     */
    private function getAllRelativeLangFiles(array $locales): array
    {
        $set = [];
        foreach ($locales as $locale) {
            $base = resource_path("lang/{$locale}");
            if (!is_dir($base)) {
                continue;
            }
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($base, \FilesystemIterator::SKIP_DOTS)
            );
            foreach ($iterator as $fileInfo) {
                if (!$fileInfo->isFile()) {
                    continue;
                }
                if (strtolower($fileInfo->getExtension()) !== 'php') {
                    continue;
                }
                $fullPath = $fileInfo->getPathname();
                $relative = ltrim(substr($fullPath, strlen($base)), '\\/');
                $set[$relative] = true;
            }
        }
        $files = array_keys($set);
        sort($files);
        return $files;
    }

    /**
     * Charge un fichier de langue qui retourne un tableau. Retourne [] si absent ou invalide.
     */
    private function safeLoadLangArray(string $path): array
    {
        if (!is_file($path)) {
            return [];
        }
        try {
            $data = @include $path;
            return is_array($data) ? $data : [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Compte récursivement le nombre total de clés (feuilles + nœuds) pour information.
     */
    private function countKeysRecursive(array $arr): int
    {
        $count = 0;
        foreach ($arr as $value) {
            $count++;
            if (is_array($value)) {
                $count += $this->countKeysRecursive($value);
            }
        }
        return $count;
    }

    /**
     * Fusion récursive en conservant les valeurs du tableau prioritaire.
     * Ajoute uniquement les clés manquantes depuis les autres tableaux.
     */
    private function mergeWithPriority(array $primary, array ...$others): array
    {
        $result = $primary;
        foreach ($others as $other) {
            foreach ($other as $key => $value) {
                if (!array_key_exists($key, $result)) {
                    $result[$key] = $value;
                } elseif (is_array($result[$key]) && is_array($value)) {
                    $result[$key] = $this->mergeWithPriority($result[$key], $value);
                }
            }
        }
        // Optionnel: trier les clés pour stabilité
        ksort($result);
        foreach ($result as $k => $v) {
            if (is_array($v)) {
                $result[$k] = $this->sortRecursive($v);
            }
        }
        return $result;
    }

    private function sortRecursive(array $arr): array
    {
        ksort($arr);
        foreach ($arr as $k => $v) {
            if (is_array($v)) {
                $arr[$k] = $this->sortRecursive($v);
            }
        }
        return $arr;
    }

    /**
     * Export en syntaxe [] (propre) sans affecter les chaînes.
     */
    private function exportShortArray($value, int $indentLevel = 0): string
    {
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
            $lines[] = $padInner . $keyPart . $this->exportShortArray($item, $indentLevel + 1) . ',';
        }
        return "[\n" . implode("\n", $lines) . "\n" . $pad . "]";
    }
}


