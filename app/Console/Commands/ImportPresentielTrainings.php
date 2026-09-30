<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Training;
use App\Models\UserTraining;
use App\Models\AssignedTraining;
use App\Models\Activity;
use App\Models\ActivityPresentiel;
use App\Models\Trainer;
use App\Models\UserTrainingModule;
use App\Models\Presentiel;
use App\Http\Controllers\User\TrackRecordController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Carbon\Carbon;

class ImportPresentielTrainings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'training:import-presentiel 
                            {file : Le chemin vers le fichier Excel}
                            {--company_id= : L\'ID de la société (optionnel)}
                            {--sheet=0 : Le numéro de la feuille à lire (0 pour la première)}
                            {--profile-col=0 : Le numéro de colonne contenant les matricules (0 pour la première)}
                            {--header-row=0 : Le numéro de ligne contenant les en-têtes (0 pour la première)}
';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Importe les données des formations présentielles depuis un fichier Excel';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = $this->argument('file');
        $companyId = $this->option('company_id');
        $sheetIndex = (int) $this->option('sheet');
        $profileCol = (int) $this->option('profile-col');
        $headerRow = (int) $this->option('header-row');

        // Vérifier que le fichier existe
        if (!file_exists($filePath)) {
            $this->error("Le fichier n'existe pas : {$filePath}");
            return 1;
        }

        $this->info("Lecture du fichier : {$filePath}");

        try {
            // Charger le fichier Excel
            $spreadsheet = IOFactory::load($filePath);
            $sheet = $spreadsheet->getSheet($sheetIndex);
            
            // Lire les données - toArray() retourne un tableau indexé numériquement
            // On utilisera getCell() pour lire les dates correctement plus tard
            $data = $sheet->toArray();

            if (empty($data)) {
                $this->error("Le fichier Excel est vide ou la feuille sélectionnée n'a pas de données.");
                return 1;
            }

            // Récupérer les en-têtes (codes de formation)
            // Par défaut, chercher à la ligne 3 (index 2) si header-row n'est pas spécifié
            $headers = [];
            $foundHeaderRow = false;
            $detectedHeaderRow = $headerRow;
            
            // Si header-row est 0 (par défaut), essayer d'abord la ligne 3 (index 2)
            if ($headerRow == 0) {
                $headerRow = 2; // Ligne 3 en index 0-based
                $this->info("Recherche des en-têtes à la ligne 3 (par défaut)...");
            }
            
            // Essayer la ligne spécifiée d'abord
            if (isset($data[$headerRow])) {
                $testHeaders = $data[$headerRow];
                // Vérifier si cette ligne ressemble à des en-têtes (contient des codes comme GEN-002, OPE-004, etc.)
                $hasTrainingCodes = false;
                $trainingCodeCount = 0;
                $nonEmptyCount = 0;
                $alphaHeaderCount = 0;
                $usableTrainingHeaders = 0;
                foreach ($testHeaders as $colIndex => $header) {
                    $headerStr = trim($header ?? '');
                    if ($headerStr !== '') {
                        $nonEmptyCount++;
                    }
                    if (preg_match('/[A-Za-z]/', $headerStr)) {
                        $alphaHeaderCount++;
                    }
                    if ($this->isTrainingHeaderCode($headerStr)) {
                        $hasTrainingCodes = true;
                        $trainingCodeCount++;
                    }
                    if ($headerStr !== '' && preg_match('/[A-Za-z]/', $headerStr) && $colIndex !== $profileCol) {
                        $usableTrainingHeaders++;
                    }
                }
                if ((($hasTrainingCodes && $trainingCodeCount >= 1) || ($nonEmptyCount >= 3 && $alphaHeaderCount >= 1))
                    && $usableTrainingHeaders >= 1) {
                    $headers = $testHeaders;
                    $detectedHeaderRow = $headerRow;
                    $foundHeaderRow = true;
                    $this->info("En-têtes trouvés à la ligne " . ($headerRow + 1) . " avec {$trainingCodeCount} codes de formation");
                }
            }
            
            // Si pas trouvé, chercher autour de la ligne spécifiée (±2 lignes)
            if (!$foundHeaderRow) {
                $searchStart = max(0, $headerRow - 2);
                $searchEnd = min(count($data), $headerRow + 5);
                
                for ($i = $searchStart; $i < $searchEnd; $i++) {
                    $testHeaders = $data[$i];
                    $hasTrainingCodes = false;
                    $trainingCodeCount = 0;
                    $nonEmptyCount = 0;
                    $alphaHeaderCount = 0;
                    $usableTrainingHeaders = 0;
                    
                    // Ignorer les lignes qui sont clairement des titres
                    $firstCell = trim($testHeaders[0] ?? '');
                    $isTitle = preg_match('/^\d+-.*formations.*compétences/i', $firstCell) || 
                               preg_match('/^formations.*compétences/i', $firstCell) ||
                               preg_match('/^profils.*formation/i', $firstCell);
                    
                    if ($isTitle) {
                        continue; // Ignorer cette ligne, c'est un titre
                    }
                    
                    foreach ($testHeaders as $colIndex => $header) {
                        $headerStr = trim($header ?? '');
                        if (!empty($headerStr)) {
                            $nonEmptyCount++;
                            if (preg_match('/[A-Za-z]/', $headerStr)) {
                                $alphaHeaderCount++;
                            }
                            // Chercher des codes de formation (format GEN-002, OPE-004, etc.)
                            if ($this->isTrainingHeaderCode($headerStr)) {
                                $hasTrainingCodes = true;
                                $trainingCodeCount++;
                            }
                            if ($colIndex != $profileCol && preg_match('/[A-Za-z]/', $headerStr)) {
                                $usableTrainingHeaders++;
                            }
                        }
                    }
                    
                    // Accepte soit le format "code standard", soit une ligne d'en-têtes métier variés.
                    if (($hasTrainingCodes && ($trainingCodeCount >= 2 || ($trainingCodeCount >= 1 && $nonEmptyCount >= 3)))
                        || ($nonEmptyCount >= 3 && $alphaHeaderCount >= 1 && $usableTrainingHeaders >= 1)) {
                        $headers = $testHeaders;
                        $detectedHeaderRow = $i;
                        $foundHeaderRow = true;
                        $this->info("En-têtes trouvés à la ligne " . ($i + 1) . " avec {$trainingCodeCount} codes de formation");
                        break;
                    }
                }
            }
            
            if (empty($headers) || !$foundHeaderRow) {
                $this->error("Impossible de trouver les en-têtes. Vérifiez que la ligne contient les codes de formation (ex: GEN-002, OPE-004).");
                return 1;
            }

            // Mettre à jour headerRow avec la ligne détectée
            $headerRow = $detectedHeaderRow;

            // Identifier les colonnes de formation (toutes sauf la colonne de matricule)
            $trainingColumns = [];
            foreach ($headers as $colIndex => $header) {
                $headerStr = trim($header ?? '');
                if ($colIndex != $profileCol && !empty($headerStr)) {
                    // Ignorer les en-têtes génériques comme "Formations", "Préfixe", etc.
                    $ignoreHeaders = ['formations', 'formation', 'préfixe', 'prefixe', 'prefix', 'code', 'codes', 'profils de formation', 'compétences'];
                    $headerLower = strtolower($headerStr);
                    
                    // Vérifier si c'est un code de formation (format GEN-002, OPE-004, PMC-001, SST-001, CLI-001, etc.)
                    // Format plus flexible : 2-4 lettres, tiret, 2-4 chiffres
                    $isTrainingCode = $this->isTrainingHeaderCode($headerStr);
                    
                    // Vérifier si ce n'est pas un en-tête générique à ignorer
                    $shouldIgnore = false;
                    foreach ($ignoreHeaders as $ignore) {
                        if (strpos($headerLower, $ignore) !== false) {
                            $shouldIgnore = true;
                            break;
                        }
                    }
                    
                    // Ignorer aussi les titres comme "05-Formations et compétences"
                    if (preg_match('/^\d+-.*formations/i', $headerLower)) {
                        $shouldIgnore = true;
                    }
                    
                    // Accepte les préfixes variés (pas uniquement AAA-123), mais exige au moins une lettre
                    // pour éviter de prendre les dates/valeurs purement numériques.
                    if (!$shouldIgnore && (preg_match('/[A-Za-z]/', $headerStr) || $isTrainingCode)) {
                        $trainingColumns[$colIndex] = $headerStr;
                    }
                }
            }
            
            if (empty($trainingColumns)) {
                $this->error("\nAucune colonne de formation détectée. En-têtes trouvés à la ligne " . ($detectedHeaderRow + 1) . " :");
                foreach ($headers as $colIndex => $header) {
                    $headerStr = trim($header ?? '');
                    if (!empty($headerStr)) {
                        $this->info("  Colonne " . ($colIndex + 1) . ": '" . $headerStr . "'");
                    }
                }
                return 1;
            }

            $this->info("Nombre de formations trouvées : " . count($trainingColumns));
            $this->info("Formations : " . implode(', ', array_values($trainingColumns)));

            // Statistiques
            $stats = [
                'processed' => 0,
                'created' => 0,
                'updated' => 0,
                'skipped' => 0,
                'errors' => 0,
                'presentiel_sessions' => 0,
            ];

            // Structure pour collecter les données par formation
            // Format: $trainingData[training_code][date][user_id] = user
            $trainingData = [];

            // Traiter chaque ligne (en commençant après la ligne d'en-tête)
            $startRow = $headerRow + 1;
            $totalRows = count($data);

            $this->info("\nCollecte des données...");
            $progressBar = $this->output->createProgressBar($totalRows - $startRow);
            $progressBar->start();

            // Première passe : collecter toutes les données
            for ($rowIndex = $startRow; $rowIndex < $totalRows; $rowIndex++) {
                $row = $data[$rowIndex] ?? [];
                
                // Récupérer le matricule utilisateur (uid) depuis la colonne de profil
                $matricule = isset($row[$profileCol]) ? trim((string) $row[$profileCol]) : null;

                // Lire le matricule depuis la cellule Excel formatée pour préserver les zéros de tête.
                try {
                    $excelProfileCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($profileCol + 1);
                    $excelProfileRow = $rowIndex + 1;
                    $profileCell = $sheet->getCell($excelProfileCol . $excelProfileRow);
                    $formattedMatricule = trim((string) $profileCell->getFormattedValue());
                    if ($formattedMatricule !== '') {
                        $matricule = $formattedMatricule;
                    }
                } catch (\Exception $e) {
                    // En cas d'erreur, garder la valeur déjà lue depuis le tableau.
                }
                
                if (empty($matricule)) {
                    $progressBar->advance();
                    continue;
                }

                // Trouver l'utilisateur par matricule (uid) ou par ID si c'est numérique
                $user = null;
                
                // Si c'est numérique, essayer d'abord par ID (plus rapide)
                if (is_numeric($matricule)) {
                    $user = User::find((int)$matricule);
                    // Vérifier que l'utilisateur appartient à la bonne société si spécifiée
                    if ($user && $companyId && $user->company_id != $companyId) {
                        $user = null;
                    }
                }
                
                // Si pas trouvé, essayer par matricule (uid)
                if (!$user) {
                    $query = User::where('uid', $matricule);
                    if ($companyId) {
                        $query->where('company_id', $companyId);
                    }
                    $user = $query->first();
                }
                
                // Si toujours pas trouvé, essayer avec le matricule comme string
                if (!$user && is_numeric($matricule)) {
                    $query = User::where('uid', (string)$matricule);
                    if ($companyId) {
                        $query->where('company_id', $companyId);
                    }
                    $user = $query->first();
                }
                
                if (!$user) {
                    $stats['skipped']++;
                    // Ne pas afficher d'avertissement pour chaque ligne pour éviter le spam
                    $progressBar->advance();
                    continue;
                }

                // Si company_id est spécifié, vérifier qu'il correspond
                if ($companyId && $user->company_id != $companyId) {
                    $stats['skipped']++;
                    $progressBar->advance();
                    continue;
                }

                // Traiter chaque colonne de formation
                foreach ($trainingColumns as $colIndex => $trainingCode) {
                    // Lire la valeur de la cellule depuis le tableau
                    $cellValueRaw = isset($row[$colIndex]) ? $row[$colIndex] : null;
                    
                    // Obtenir la cellule Excel directement pour une meilleure conversion des dates
                    // Les colonnes Excel commencent à 1 (A=1, B=2, etc.)
                    // Les lignes Excel commencent à 1 (ligne 1, ligne 2, etc.)
                    // $rowIndex est l'index dans le tableau (commence à $startRow)
                    // Donc la ligne Excel = $rowIndex + 1 (car Excel commence à 1)
                    $excelCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
                    $excelRow = $rowIndex + 1; // Convertir l'index du tableau (0-based) en ligne Excel (1-based)
                    
                    try {
                        $cell = $sheet->getCell($excelCol . $excelRow);
                    } catch (\Exception $e) {
                        // Si erreur lors de la lecture de la cellule, utiliser la valeur brute
                        $cell = null;
                    }
                    
                    // Essayer d'obtenir la valeur calculée (pour les dates Excel)
                    $cellValue = null;
                    if ($cell) {
                        try {
                            // Vérifier d'abord si c'est un nombre (timestamp Excel)
                            // Les dates Excel sont souvent stockées comme nombres (ex: 44927 pour 01/01/2023)
                            $calculatedValue = $cell->getCalculatedValue();
                            
                            // Si c'est déjà un DateTime/Carbon, l'utiliser directement
                            if ($calculatedValue instanceof \DateTime || $calculatedValue instanceof Carbon) {
                                $cellValue = Carbon::instance($calculatedValue)->format('Y-m-d');
                            } 
                            // Si c'est un nombre et que c'est probablement une date Excel (entre 1 et 100000)
                            elseif (is_numeric($calculatedValue) && $calculatedValue > 1 && $calculatedValue < 100000) {
                                try {
                                    // Convertir depuis le timestamp Excel
                                    $excelDate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($calculatedValue);
                                    $cellValue = Carbon::instance($excelDate)->format('Y-m-d');
                                } catch (\Exception $e) {
                                    // Si la conversion échoue, essayer la valeur formatée
                                    $cellValue = $cell->getFormattedValue();
                                    if (empty($cellValue)) {
                                        $cellValue = $cellValueRaw;
                                    }
                                }
                            } 
                            // Sinon, utiliser la valeur formatée ou brute
                            else {
                                $cellValue = $cell->getFormattedValue();
                                if (empty($cellValue)) {
                                    $cellValue = $cellValueRaw;
                                }
                            }
                        } catch (\Exception $e) {
                            // En cas d'erreur, utiliser la valeur brute
                            $cellValue = $cellValueRaw;
                        }
                    } else {
                        // Si la cellule n'a pas pu être lue, utiliser la valeur brute
                        $cellValue = $cellValueRaw;
                    }
                    
                    // Nettoyer la valeur
                    if ($cellValue !== null) {
                        $cellValue = is_string($cellValue) ? trim($cellValue) : $cellValue;
                    }
                    
                    // Ignorer les cellules vides
                    if (empty($cellValue)) {
                        continue;
                    }

                    // Si on a déjà une date au format Y-m-d (depuis getCalculatedValue), l'utiliser directement
                    // Sinon, parser la valeur
                    $attestDate = null;
                    if (is_string($cellValue) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $cellValue)) {
                        // Déjà au bon format
                        $attestDate = $cellValue;
                    } else {
                        // Vérifier si c'est une date (format DD/MM/YYYY ou similaire)
                        $attestDate = $this->parseDate($cellValue);
                    }
                    
                    // Si ce n'est pas une date valide, ignorer cette cellule
                    if (!$attestDate) {
                        continue;
                    }

                    // Trouver la formation par son code (prefix)
                    $training = Training::where('prefix', $trainingCode)
                        ->where('company_id', $user->company_id)
                        ->where('active', 1)
                        ->first();

                    if (!$training) {
                        $this->warn("\nFormation non trouvée pour le code : {$trainingCode} (matricule {$matricule})");
                        $stats['skipped']++;
                        continue;
                    }

                    // Stocker les données UNIQUEMENT si on a une date valide
                    // Structure: $trainingData[trainingCode][date][userId]
                    if (!isset($trainingData[$trainingCode])) {
                        $trainingData[$trainingCode] = [];
                    }
                    if (!isset($trainingData[$trainingCode][$attestDate])) {
                        $trainingData[$trainingCode][$attestDate] = [];
                    }
                    
                    // Stocker l'utilisateur avec sa date d'attestation pour cette formation
                    // Si l'utilisateur existe déjà pour cette date, on garde la date la plus récente
                    if (!isset($trainingData[$trainingCode][$attestDate][$user->id]) || 
                        $attestDate > $trainingData[$trainingCode][$attestDate][$user->id]['attest_date']) {
                        $trainingData[$trainingCode][$attestDate][$user->id] = [
                            'user' => $user,
                            'training' => $training,
                            'attest_date' => $attestDate,
                        ];
                    }
                }

                $progressBar->advance();
            }

            $progressBar->finish();
            $this->newLine(2);

            // Vérifier le nombre de formations collectées
            $totalTrainingsCollected = count($trainingData);
            $this->info("Nombre de formations avec données collectées : {$totalTrainingsCollected}");
            
            if ($totalTrainingsCollected == 0) {
                $this->warn("Aucune donnée n'a été collectée. Vérifiez :");
                $this->warn("  - Que les utilisateurs existent dans la base de données");
                $this->warn("  - Que les codes de formation correspondent aux préfixes dans la base");
                $this->warn("  - Que les dates sont au bon format (DD/MM/YYYY ou similaire)");
                return 1;
            }

            // Deuxième passe : créer les UserTraining, AssignedTraining et sessions Presentiel
            $this->info("\nCréation des formations et sessions présentielles...");
            $totalSessions = count($trainingData); // Une session par formation
            $progressBar2 = $this->output->createProgressBar($totalSessions);
            $progressBar2->start();

            foreach ($trainingData as $trainingCode => $dates) {
                try {
                    DB::beginTransaction();

                    // Prendre le premier utilisateur pour obtenir les infos communes
                    $firstDate = array_key_first($dates);
                    $firstUserData = reset($dates[$firstDate]);
                    $training = $firstUserData['training'];
                    $companyId = $firstUserData['user']->company_id;

                    // Collecter TOUS les utilisateurs de cette formation (toutes dates confondues)
                    // IMPORTANT: Seuls les utilisateurs avec une date valide sont dans $dates
                    $allUsersForTraining = [];
                    $earliestDate = null;
                    $latestDate = null;
                    
                    foreach ($dates as $attestDate => $usersData) {
                        // Trouver la date la plus petite et la plus grande
                        if (!$earliestDate || $attestDate < $earliestDate) {
                            $earliestDate = $attestDate;
                        }
                        if (!$latestDate || $attestDate > $latestDate) {
                            $latestDate = $attestDate;
                        }
                        
                        // Ajouter tous les utilisateurs de cette date
                        // Si un utilisateur apparaît plusieurs fois avec des dates différentes,
                        // on garde la date la plus récente
                        foreach ($usersData as $userId => $userData) {
                            if (!isset($allUsersForTraining[$userId])) {
                                $allUsersForTraining[$userId] = $userData;
                            } else {
                                // Si l'utilisateur existe déjà, garder la date la plus récente
                                if ($attestDate > $allUsersForTraining[$userId]['attest_date']) {
                                    $allUsersForTraining[$userId] = $userData;
                                }
                            }
                        }
                    }
                    
                    // Vérification: s'assurer qu'on a au moins une date
                    if (!$earliestDate || !$latestDate) {
                        $this->warn("  → Aucune date valide trouvée pour {$trainingCode}, session ignorée");
                        DB::rollBack();
                        $progressBar2->advance();
                        continue;
                    }

                    $this->info("\nFormation {$trainingCode}: " . count($allUsersForTraining) . " utilisateurs trouvés");
                    $this->info("  → Date de début (plus petite): {$earliestDate}");
                    $this->info("  → Date de fin (plus grande): {$latestDate}");

                    // Créer ou récupérer UNE SEULE session Presentiel pour cette formation
                    // Utiliser la date la plus ancienne comme start_date et la plus récente comme end_date
                    $presentiel = Presentiel::where('training_id', $training->id)
                        ->where('company_id', $companyId)
                        ->first();

                    if (!$presentiel) {
                        // Trouver un formateur par défaut
                        $trainer = Trainer::where('company_id', $companyId)
                            ->where('lname', $training->platform->type ?? '')
                            ->first();
                        
                        $trainerId = $trainer ? $trainer->id : 0;

                        // Créer la session Presentiel avec requête SQL brute pour éviter les problèmes de taille
                        $duration = ($training->duration_th ?? 0) + ($training->duration_pr ?? 0);
                        $documentsSerialized = serialize([]);
                        $traineesSerialized = serialize([]);
                        
                        // Utiliser une requête SQL brute pour éviter que Laravel charge tout en mémoire
                        $presentielId = DB::table('presentiel')->insertGetId([
                            'company_id' => $companyId,
                            'training_id' => $training->id,
                            'start_date' => $earliestDate,
                            'end_date' => $latestDate,
                            'trainer_id' => $trainerId,
                            'completed' => 1,
                            'followup' => 0,
                            'duration' => $duration,
                            'cost' => 0,
                            'comments' => 'Importé depuis Excel',
                            'documents' => $documentsSerialized,
                            'trainees' => $traineesSerialized,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        
                        // Charger l'objet après création
                        $presentiel = Presentiel::find($presentielId);

                        $stats['presentiel_sessions']++;
                        $this->info("  → Session créée pour {$trainingCode}");
                        $this->info("  → Dates enregistrées: début={$earliestDate}, fin={$latestDate}");
                    } else {
                        $this->info("  → Session existante trouvée pour {$trainingCode}, ajout des stagiaires");
                        
                        // Mettre à jour les dates si nécessaire (utiliser les dates les plus larges)
                        $needsUpdate = false;
                        $updateData = [];
                        
                        if (!$presentiel->start_date || $earliestDate < $presentiel->start_date) {
                            $updateData['start_date'] = $earliestDate;
                            $needsUpdate = true;
                        }
                        if (!$presentiel->end_date || $latestDate > $presentiel->end_date) {
                            $updateData['end_date'] = $latestDate;
                            $needsUpdate = true;
                        }
                        
                        if ($needsUpdate) {
                            DB::table('presentiel')
                                ->where('id', $presentiel->id)
                                ->update($updateData);
                            $this->info("  → Dates mises à jour: début={$earliestDate}, fin={$latestDate}");
                        } else {
                            $this->info("  → Dates conservées: début={$presentiel->start_date}, fin={$presentiel->end_date}");
                        }
                    }

                    // Collecter tous les IDs des utilisateurs pour cette session
                    $traineeIds = array_keys($allUsersForTraining);
                    $existingTrainees = [];
                    
                    // Lire les stagiaires existants directement depuis la base avec une requête SQL brute
                    // pour éviter de charger tout le modèle en mémoire
                    try {
                        $result = DB::selectOne(
                            "SELECT trainees FROM presentiel WHERE id = ?",
                            [$presentiel->id]
                        );
                        
                        if ($result && !empty($result->trainees)) {
                            $existingTrainees = unserialize($result->trainees);
                            if (!is_array($existingTrainees)) {
                                $existingTrainees = [];
                            }
                        }
                    } catch (\Exception $e) {
                        $this->warn("  → Erreur lors de la lecture des stagiaires existants: " . $e->getMessage());
                        $existingTrainees = [];
                    }
                    
                    $allTrainees = array_unique(array_merge($existingTrainees, $traineeIds));
                    
                    // Sérialiser et vérifier la taille
                    $serialized = serialize($allTrainees);
                    $sizeInBytes = strlen($serialized);
                    $sizeInMB = round($sizeInBytes / 1024 / 1024, 2);
                    
                    // Utiliser PDO directement pour éviter les problèmes de session Laravel
                    // Cela évite que Laravel/Eloquent ne charge tout le modèle en mémoire
                    try {
                        $connection = DB::connection();
                        $pdo = $connection->getPdo();
                        
                        // Préparer la requête avec des paramètres bindés
                        $stmt = $pdo->prepare("UPDATE presentiel SET trainees = ?, updated_at = ? WHERE id = ?");
                        $stmt->bindParam(1, $serialized, \PDO::PARAM_LOB);
                        $stmt->bindValue(2, now()->format('Y-m-d H:i:s'), \PDO::PARAM_STR);
                        $stmt->bindValue(3, $presentiel->id, \PDO::PARAM_INT);
                        $stmt->execute();
                        
                    } catch (\Exception $e) {
                        $this->error("  → Erreur lors de la mise à jour: " . $e->getMessage());
                        $this->error("  → Taille des données: {$sizeInMB} MB");
                        $this->error("  → Nombre de stagiaires: " . count($allTrainees));
                        throw $e; // Relancer l'exception pour que la transaction soit rollback
                    }
                    
                    $this->info("  → Total stagiaires dans la session: " . count($allTrainees) . " (taille: {$sizeInMB} MB)");

                    // Créer ou récupérer les ActivityPresentiel pour cette session (Theory/Practice)
                    $activitiesPresentielByType = $this->ensureActivitiesPresentiel($presentiel, $training);

                    // Créer UserTraining et AssignedTraining pour chaque utilisateur
                    foreach ($allUsersForTraining as $userId => $userData) {
                        $user = $userData['user'];
                        $attestDate = $userData['attest_date'];

                        // Vérifier si UserTraining existe déjà
                        $userTraining = UserTraining::where('user_id', $user->id)
                            ->where('training_id', $training->id)
                            ->first();

                        $isNew = false;

                        if (!$userTraining) {
                            // Créer UserTraining
                            $isNew = true;
                            $userTraining = $this->createUserTraining($user, $training, $attestDate);
                            $stats['created']++;
                        } else {
                            // Mettre à jour UserTraining
                            $this->updateUserTraining($userTraining, $attestDate);
                            $stats['updated']++;
                        }

                        // Vérifier si AssignedTraining existe
                        $assignedTraining = AssignedTraining::where('user_id', $user->id)
                            ->where('training_id', $training->id)
                            ->where('user_training_id', $userTraining->id)
                            ->first();

                        if (!$assignedTraining) {
                            // Créer AssignedTraining lié à la session Presentiel
                            $assignedTraining = $this->createAssignedTraining($user, $training, $userTraining, $attestDate, $presentiel->id, $earliestDate, $activitiesPresentielByType);
                        } else {
                            // Mettre à jour AssignedTraining et le lier à la session
                            $this->updateAssignedTraining($assignedTraining, $attestDate, $presentiel->id, $earliestDate, $activitiesPresentielByType);
                        }

                        $stats['processed']++;
                    }

                    DB::commit();
                    $progressBar2->advance();

                } catch (\Exception $e) {
                    DB::rollBack();
                    $stats['errors']++;
                    $this->error("\nErreur lors de la création de la session pour {$trainingCode}: " . $e->getMessage());
                    Log::error("Erreur création session présentielle", [
                        'training_code' => $trainingCode,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    $progressBar2->advance();
                }
            }

            $progressBar2->finish();
            $this->newLine(2);

            // Afficher les statistiques
            $this->info("=== Statistiques d'import ===");
            $this->info("Formations traitées : {$stats['processed']}");
            $this->info("Formations créées : {$stats['created']}");
            $this->info("Formations mises à jour : {$stats['updated']}");
            $this->info("Sessions présentielles créées : {$stats['presentiel_sessions']}");
            $this->info("Lignes ignorées : {$stats['skipped']}");
            $this->info("Erreurs : {$stats['errors']}");

            return 0;

        } catch (\Exception $e) {
            $this->error("Erreur lors de la lecture du fichier : " . $e->getMessage());
            Log::error("Erreur import Excel formations présentielles", [
                'file' => $filePath,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }

    /**
     * Parse une date depuis différentes formats
     */
    private function parseDate($value)
    {
        if (empty($value)) {
            return null;
        }

        // Si c'est déjà un objet DateTime ou Carbon
        if ($value instanceof \DateTime || $value instanceof Carbon) {
            return Carbon::instance($value)->format('Y-m-d');
        }

        // Si c'est un timestamp Excel (les dates Excel sont stockées comme nombres)
        // Les dates Excel commencent à 1 (1 janvier 1900) et augmentent de 1 par jour
        // Une date récente (2020+) serait autour de 44000-45000
        if (is_numeric($value)) {
            $numValue = (float)$value;
            // Vérifier si c'est probablement une date Excel (entre 1 et 100000)
            if ($numValue > 1 && $numValue < 100000) {
                try {
                    $date = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($numValue);
                    return Carbon::instance($date)->format('Y-m-d');
                } catch (\Exception $e) {
                    // Continuer avec les autres formats si la conversion échoue
                }
            }
        }

        // Essayer différents formats de date
        $formats = [
            'd/m/Y',
            'Y-m-d',
            'd-m-Y',
            'm/d/Y',
            'Y/m/d',
        ];

        foreach ($formats as $format) {
            try {
                $date = Carbon::createFromFormat($format, $value);
                if ($date) {
                    return $date->format('Y-m-d');
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        // Essayer avec strtotime
        try {
            $timestamp = strtotime($value);
            if ($timestamp !== false) {
                return date('Y-m-d', $timestamp);
            }
        } catch (\Exception $e) {
            // Ignorer
        }

        return null;
    }

    /**
     * Détermine si une cellule d'en-tête ressemble à un code de formation.
     * Exemples acceptés: GEN-002, OPE-004, F-ESS-013, F-ABC-DEF-GHI-001.
     */
    private function isTrainingHeaderCode(string $value): bool
    {
        $value = trim($value);
        if ($value === '') {
            return false;
        }

        // Au moins une lettre obligatoire pour ne pas confondre avec des dates type 10-04-2010.
        // Autorise plusieurs segments séparés par des tirets avant le suffixe numérique final.
        return (bool) preg_match('/^(?=.*[A-Z])[A-Z0-9]+(?:-[A-Z0-9]+)*-\d{2,4}$/i', $value);
    }

    /**
     * La formation délivre une certification (result = 2) plutôt qu'une attestation (result = 1).
     */
    private function trainingIssuesCertification(Training $training): bool
    {
        return (int) $training->result === 2;
    }

    /**
     * Créer un UserTraining
     */
    private function createUserTraining(User $user, Training $training, string $attestDate)
    {
        $userTraining = new UserTraining();
        $userTraining->cat_name = $training->category->cat_name ?? '';
        $userTraining->cat_num = $training->category->cat_num ?? '';
        $userTraining->category_id = $training->category_id;
        $userTraining->training_id = $training->id;
        $userTraining->name = $training->name;
        $userTraining->user_id = $user->id;
        $userTraining->fname = $user->fname;
        $userTraining->lname = $user->lname;
        $userTraining->platform_id = $training->platform_id ?? 1;
        $userTraining->activate_on = $attestDate;
        $userTraining->company_id = $user->company_id ?? $training->company_id;
        $userTraining->survey_id = 0;
        $userTraining->progress = 100;
        $userTraining->assigned_date = $attestDate;

        // La date de la cellule est la date du résultat : certification ou attestation selon la formation.
        if ($this->trainingIssuesCertification($training)) {
            $userTraining->certification = 1;
            $userTraining->cert_date = $attestDate;
            $userTraining->cert_assigner = $user->id;
            $userTraining->attestation = 0;
            $userTraining->attest_date = null;
        } else {
            $userTraining->attestation = 1;
            $userTraining->attest_date = $attestDate;
            $userTraining->attest_assigner = $user->id;
        }

        // refresh_date = date du résultat + période de renouvellement de la formation
        $refreshYears = (int) ($training->refresh ?? 0);
        if ($refreshYears > 0) {
            $userTraining->refresh_date = Carbon::parse($attestDate)->addYears($refreshYears)->format('Y-m-d');
        } else {
            $userTraining->refresh_date = null;
        }

        $userTraining->save();

        // Créer les modules si nécessaire
        $modules = $training->modules()->get();
        if ($modules && $modules->count() > 0) {
            foreach ($modules as $module) {
                $userTrainingModule = new UserTrainingModule();
                $userTrainingModule->user_training_id = $userTraining->id;
                $userTrainingModule->module_id = $module->id;
                $userTrainingModule->type = $module->type;
                $userTrainingModule->score = -1;
                $userTrainingModule->save();

                // Charger les tâches du module
                $tasks = $module->tasks()->get();
                if ($tasks && $tasks->count() > 0) {
                    foreach ($tasks as $task) {
                        TrackRecordController::create_track_record($userTraining, $module, $task);
                    }
                }
            }
        }

        return $userTraining;
    }

    /**
     * Mettre à jour un UserTraining
     */
    private function updateUserTraining(UserTraining $userTraining, string $attestDate)
    {
        $updated = false;
        $training = $userTraining->training;
        $isCertification = $training && $this->trainingIssuesCertification($training);

        if ($isCertification) {
            // Date de certification si elle est plus récente, absente, ou encore stockée comme attestation.
            if (!$userTraining->cert_date || $attestDate > $userTraining->cert_date) {
                $userTraining->certification = max(1, ((int) ($userTraining->certification ?? 0)) + 1);
                $userTraining->cert_date = $attestDate;
                if (!$userTraining->cert_assigner) {
                    $userTraining->cert_assigner = $userTraining->user_id;
                }
                if (!$userTraining->assigned_date || $attestDate > $userTraining->assigned_date) {
                    $userTraining->assigned_date = $attestDate;
                }
                $userTraining->progress = 100;
                $updated = true;
            }
            if ($userTraining->attestation || $userTraining->attest_date) {
                $userTraining->attestation = 0;
                $userTraining->attest_date = null;
                $updated = true;
            }
            $dateForRefresh = $userTraining->cert_date ?: $attestDate;
        } else {
            // Mettre à jour la date d'attestation si elle est plus récente ou si elle n'existe pas
            if (!$userTraining->attest_date || $attestDate > $userTraining->attest_date) {
                $userTraining->attestation = ($userTraining->attestation ?? 0) + 1;
                $userTraining->attest_date = $attestDate;
                if (!$userTraining->assigned_date || $attestDate > $userTraining->assigned_date) {
                    $userTraining->assigned_date = $attestDate;
                }
                $userTraining->progress = 100;
                $updated = true;
            }
            $dateForRefresh = $userTraining->attest_date;
        }

        if ($training && $dateForRefresh) {
            $refreshYears = (int) ($training->refresh ?? 0);
            if ($refreshYears > 0) {
                $userTraining->refresh_date = Carbon::parse($dateForRefresh)->addYears($refreshYears)->format('Y-m-d');
            } else {
                $userTraining->refresh_date = null;
            }
            $updated = true;
        }
        if ($updated) {
            $userTraining->save();
        }
    }

    /**
     * Créer un AssignedTraining
     */
    private function createAssignedTraining(User $user, Training $training, UserTraining $userTraining, string $attestDate, $presentielId = null, string $sessionStartDate = null, array $activitiesPresentielByType = [])
    {
        // Trouver un formateur par défaut
        $trainer = Trainer::where('company_id', $user->company_id ?? $training->company_id)
            ->where('lname', $training->platform->type ?? '')
            ->first();
        
        $trainerId = $trainer ? $trainer->id : 0;

        $assignedTraining = new AssignedTraining();
        $assignedTraining->platform_id = $training->platform_id ?? 1;
        $assignedTraining->category_id = $training->category_id;
        $assignedTraining->training_id = $training->id;
        $assignedTraining->user_id = $user->id;
        $assignedTraining->trainer_id = $trainerId;
        // start_date = date la plus petite pour chaque colonne (date de début de session)
        $assignedTraining->start_date = $sessionStartDate;
        // due_date = null pour les formations présentielles importées
        $assignedTraining->due_date = null;
        // Date de la cellule : certification ou attestation selon le résultat de la formation
        if ($this->trainingIssuesCertification($training)) {
            $assignedTraining->cert_date = $attestDate;
            $assignedTraining->attest_date = null;
        } else {
            $assignedTraining->attest_date = $attestDate;
        }
        // refresh_date = date du résultat + refresh (en années) si la formation a une période de renouvellement
        if ($training->refresh && $training->refresh > 0) {
            $refreshDate = Carbon::parse($attestDate)->addYears($training->refresh)->format('Y-m-d');
            $assignedTraining->refresh_date = $refreshDate;
        } else {
            $assignedTraining->refresh_date = null;
        }
        $assignedTraining->status = 'Completed';
        $assignedTraining->completed = 1;
        $assignedTraining->training_passed = 1;
        $assignedTraining->user_training_id = $userTraining->id;
        $assignedTraining->company_id = $user->company_id ?? $training->company_id;
        $assignedTraining->survey_id = 0;
        // comments = commentaire pour les formations présentielles importées
        $assignedTraining->comments = 'Importé depuis Excel';
        
        // Lier à la session Presentiel si fournie
        if ($presentielId) {
            $assignedTraining->presentiel_id = $presentielId;
        }
        
        $assignedTraining->save();

        // Créer les activités de la formation (Theory/Practice), liées à ActivityPresentiel, tout terminé
        $this->createActivitiesFromTraining($assignedTraining, $training, $attestDate, $trainerId, $activitiesPresentielByType);

        return $assignedTraining;
    }

    /**
     * Mettre à jour un AssignedTraining
     */
    private function updateAssignedTraining(AssignedTraining $assignedTraining, string $attestDate, $presentielId = null, string $sessionStartDate = null, array $activitiesPresentielByType = [])
    {
        $training = $assignedTraining->training;
        $isCertification = $training && $this->trainingIssuesCertification($training);
        $currentResultDate = $isCertification ? $assignedTraining->cert_date : $assignedTraining->attest_date;
        $shouldUpdateDate = !$currentResultDate || $attestDate > $currentResultDate;
        $shouldClearWrongAttest = $isCertification && $assignedTraining->attest_date;

        // Mettre à jour si la date du résultat est plus récente, absente, ou encore stockée comme attestation
        if ($shouldUpdateDate || $shouldClearWrongAttest) {
            if ($isCertification) {
                if ($shouldUpdateDate) {
                    $assignedTraining->cert_date = $attestDate;
                }
                $assignedTraining->attest_date = null;
            } else {
                $assignedTraining->attest_date = $attestDate;
            }
            // start_date = date la plus petite pour chaque colonne (date de début de session)
            if ($sessionStartDate && (!$assignedTraining->start_date || $sessionStartDate < $assignedTraining->start_date)) {
                $assignedTraining->start_date = $sessionStartDate;
            }
            // due_date = null pour les formations présentielles importées
            $assignedTraining->due_date = null;
            // refresh_date = date du résultat + refresh (en années)
            $dateForRefresh = $isCertification
                ? ($assignedTraining->cert_date ?: $attestDate)
                : $attestDate;
            if ($shouldUpdateDate && $training && $training->refresh && $training->refresh > 0) {
                $refreshDate = Carbon::parse($dateForRefresh)->addYears($training->refresh)->format('Y-m-d');
                $assignedTraining->refresh_date = $refreshDate;
            } elseif ($shouldUpdateDate) {
                $assignedTraining->refresh_date = null;
            }
            // comments = commentaire pour les formations présentielles importées
            $assignedTraining->comments = 'Importé depuis Excel';
            $assignedTraining->status = 'Completed';
            $assignedTraining->completed = 1;
            $assignedTraining->training_passed = 1;
            
            // Lier à la session Presentiel si fournie et pas déjà lié
            if ($presentielId && !$assignedTraining->presentiel_id) {
                $assignedTraining->presentiel_id = $presentielId;
            }
            
            $assignedTraining->save();
            
            $training = $assignedTraining->training;
            if ($training) {
                $this->createActivitiesFromTraining($assignedTraining, $training, $attestDate, $assignedTraining->trainer_id ?? 0, $activitiesPresentielByType);
            }
        }
    }

    /**
     * Créer ou récupérer les ActivityPresentiel pour une session (Theory/Practice). Utilisé pour l'affichage dans présentiel/view.
     */
    private function ensureActivitiesPresentiel(Presentiel $presentiel, Training $training): array
    {
        $presentiel->load('activities_presentiel');
        $byType = [];
        foreach ($presentiel->activities_presentiel as $ap) {
            $byType[$ap->type] = $ap;
        }

        $trainerId = (int) ($presentiel->trainer_id ?? 0);
        $startDate = $presentiel->start_date;

        if ($training->requires_theory && !isset($byType['Theory'])) {
            $ap = new ActivityPresentiel();
            $ap->presentiel_id = $presentiel->id;
            $ap->name = $training->name;
            $ap->date = $startDate;
            $ap->type = 'Theory';
            $ap->completed = 1;
            $ap->trainer_id = $trainerId;
            $ap->duration = (int) ($training->duration_th ?? 0);
            $ap->status = 'Completed';
            $ap->notes = null;
            $ap->save();
            $byType['Theory'] = $ap;
        }
        if ($training->requires_practice && !isset($byType['Practice'])) {
            $ap = new ActivityPresentiel();
            $ap->presentiel_id = $presentiel->id;
            $ap->name = $training->name;
            $ap->date = $startDate;
            $ap->type = 'Practice';
            $ap->completed = 1;
            $ap->trainer_id = $trainerId;
            $ap->duration = (int) ($training->duration_pr ?? 0);
            $ap->status = 'Completed';
            $ap->notes = null;
            $ap->save();
            $byType['Practice'] = $ap;
        }

        return $byType;
    }

    /**
     * Créer les activités (Theory/Practice) à partir de la formation, liées à ActivityPresentiel, tout terminé.
     */
    private function createActivitiesFromTraining(AssignedTraining $assignedTraining, Training $training, string $attestDate, int $trainerId, array $activitiesPresentielByType = []): void
    {
        $types = [];
        if ($training->requires_theory) {
            $types['Theory'] = (int) ($training->duration_th ?? 0);
        }
        if ($training->requires_practice) {
            $types['Practice'] = (int) ($training->duration_pr ?? 0);
        }

        foreach ($types as $type => $durationMinutes) {
            $durationSeconds = $durationMinutes * 60;
            $activityPresentielId = isset($activitiesPresentielByType[$type]) ? $activitiesPresentielByType[$type]->id : null;
            Activity::updateOrCreate(
                [
                    'assigned_training_id' => $assignedTraining->id,
                    'type' => $type,
                ],
                [
                    'date' => $attestDate,
                    'trainer_id' => $trainerId,
                    'duration' => $durationSeconds,
                    'status' => 'Completed',
                    'completed' => 1,
                    'notes' => null,
                    'activity_presentiel_id' => $activityPresentielId,
                ]
            );
        }
    }
}

