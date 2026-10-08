<?php

namespace App\Services;

use App\Helper\Times;
use App\Models\AssignedTraining;
use App\Models\Category;
use App\Models\Department;
use App\Models\Employer;
use App\Models\Location;
use App\Models\Platform;
use App\Models\Subdepartment;
use App\Models\Team;
use App\Models\Training;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportV2Service
{
    /**
     * Génère les données du rapport v2
     */
    public static function generate(array $params, int $companyId): array
    {
        $dateFrom = $params['date_from'] ?? null;
        $dateTo = $params['date_to'] ?? null;
        $metrics = $params['metrics'] ?? ['trainings'];
        $types = $params['types'] ?? [];
        $filters = $params['filters'] ?? [];
        $mode = $params['mode'] ?? 'instant';
        $trainingIds = $params['training_ids'] ?? [];

        // Requête de base des assignations (alignée sur v1)
        $query = AssignedTraining::query()
            ->where('assigned_training.company_id', $companyId)
            ->join('users', 'users.id', '=', 'assigned_training.user_id')
            ->join('training', 'training.id', '=', 'assigned_training.training_id')
            ->where('users.is_deleted', 0)
            ->distinct();

        // Filtre par période sur start_date (comme v1 : 'between')
        if ($dateFrom && $dateTo) {
            $query->whereBetween('assigned_training.start_date', [$dateFrom, $dateTo]);
        } elseif ($dateFrom) {
            $query->where('assigned_training.start_date', '>=', $dateFrom);
        } elseif ($dateTo) {
            $query->where('assigned_training.start_date', '<=', $dateTo);
        }

        // Filtre par catégories/types de formation ET/OU formations spécifiques.
        // Pour chaque catégorie|plateforme cochée, si des formations précises sont
        // choisies dans $trainingIds pour cette combinaison, on restreint à ces
        // formations ; sinon on prend toutes les formations de la combinaison.
        if (!empty($types)) {
            // Normaliser $trainingIds : clé "category_id|platform_id" => [ids]
            $specificByType = [];
            foreach ($trainingIds as $typeKey => $ids) {
                $ids = array_filter((array) $ids);
                if (!empty($ids)) {
                    $specificByType[$typeKey] = $ids;
                }
            }

            $query->where(function ($q) use ($types, $specificByType) {
                foreach ($types as $type) {
                    $parts = explode('|', $type);
                    if (count($parts) == 2) {
                        $q->orWhere(function ($sub) use ($parts, $type, $specificByType) {
                            $sub->where('training.category_id', $parts[0])
                                ->where('training.platform_id', $parts[1]);
                            // Restreindre aux formations spécifiques choisies pour cette catégorie
                            if (isset($specificByType[$type])) {
                                $sub->whereIn('training.id', $specificByType[$type]);
                            }
                        });
                    }
                }
            });
        }

        // Appliquer les filtres avancés
        $query = self::applyFilters($query, $filters);

        // Récupérer les données
        $assignations = $query->select(
            'assigned_training.id',
            'assigned_training.user_id',
            'assigned_training.training_id',
            'assigned_training.user_training_id',
            'assigned_training.start_date',
            'assigned_training.due_date',
            'assigned_training.status',
            'assigned_training.completed',
            'users.fname',
            'users.lname',
            'users.uid',
            'users.department_id',
            'users.subdepartment_id',
            'users.employer_id',
            'users.location_id',
            'users.team_id',
            'users.sex',
            'users.lang',
            'users.section_id',
            'users.work_id',
            'users.subjob_id',
            'users.job_family_id',
            'users.employe_category_id',
            'users.supervisor',
            'users.job_status',
            'users.status as user_status',
            'training.name as training_name',
            'training.prefix as training_prefix',
            'training.category_id',
            'training.platform_id',
            'training.duration_th',
            'training.duration_pr'
        )->get();

        // Calculer les KPIs
        $kpis = self::calculateKPIs($assignations, $metrics);

        // Calculer les résultats par filtre
        $filterResults = self::buildFilterResults($assignations, $filters, $companyId, $metrics);

        // Construire le tableau détaillé
        $tableResult = self::buildTableData($assignations, $filters, $companyId, $metrics);

        return [
            'kpis' => $kpis,
            'filter_results' => $filterResults,
            'table_data' => $tableResult['rows'],
            'dynamic_columns' => $tableResult['dynamic_columns'],
            'total_assigned' => count($assignations),
            'total_completed' => $assignations->where('completed', 1)->count(),
            'period' => ['from' => $dateFrom, 'to' => $dateTo],
            'metrics' => $metrics,
            'filters_applied' => $filters,
            'mode' => $mode,
        ];
    }

    /**
     * Calcule les KPIs
     */
    protected static function calculateKPIs($assignations, array $metrics): array
    {
        $total = count($assignations);
        $completed = $assignations->where('completed', 1)->count();
        $notCompleted = $total - $completed;
        $users = $assignations->pluck('user_id')->unique()->count();
        $performance = $total > 0 ? round(($completed / $total) * 100, 1) : 0;

        $kpis = [
            'users' => $users,
            'assigned' => $total,
            'completed' => $completed,
            'completed_pct' => $performance,
            'not_completed' => $notCompleted,
            'not_completed_pct' => $total > 0 ? round(($notCompleted / $total) * 100, 1) : 0,
        ];

        if (in_array('hours_scheduled', $metrics)) {
            $totalMinutes = $assignations->sum(function ($a) {
                return ($a->duration_th ?? 0) + ($a->duration_pr ?? 0);
            });
            $kpis['hours_scheduled'] = Times::minute_to_time($totalMinutes);
            $kpis['hours_scheduled_raw'] = $totalMinutes;
        }

        if (in_array('hours_real', $metrics)) {
            // Heures réelles = temps en ligne (track_record) + temps présentiel (activities)
            $userTrainingIds = $assignations->pluck('user_training_id')->filter()->unique();
            $assignedTrainingIds = $assignations->pluck('id')->filter()->unique();
            $realSeconds = self::computeRealSeconds($userTrainingIds, $assignedTrainingIds);
            $kpis['hours_real'] = Times::sec_to_time_full($realSeconds);
            $kpis['hours_real_raw'] = $realSeconds;
        }

        return $kpis;
    }

    /**
     * Calcule les secondes réelles passées :
     *  - formations en ligne : somme de track_record.duration (par user_training_id)
     *  - formations présentielles : somme de activities.duration (par assigned_training_id)
     */
    protected static function computeRealSeconds($userTrainingIds, $assignedTrainingIds): int
    {
        $online = 0;
        if ($userTrainingIds->isNotEmpty()) {
            $online = (int) DB::table('track_record')
                ->whereIn('user_training_id', $userTrainingIds->all())
                ->sum('duration');
        }

        $presentiel = 0;
        if ($assignedTrainingIds->isNotEmpty()) {
            // activities.duration est en secondes
            $presentiel = (int) DB::table('activities')
                ->whereIn('assigned_training_id', $assignedTrainingIds->all())
                ->sum('duration');
        }

        return $online + $presentiel;
    }

    /**
     * Construit les résultats par filtre pour le graphique à barres
     * Affiche toujours les dimensions principales, même sans sélection de filtre
     */
    protected static function buildFilterResults($assignations, array $filters, int $companyId, array $metrics): array
    {
        $results = [];

        // Toujours afficher la catégorie de formation en premier
        $categoryDimension = self::getDimensionData('category', $assignations, $companyId, $metrics);
        if ($categoryDimension && count($categoryDimension['items']) > 0) {
            $results[] = $categoryDimension;
        }

        // Sans filtre sélectionné : n'afficher QUE la catégorie de formation (déjà ajoutée).
        // Avec filtres : afficher uniquement les dimensions filtrées.
        $activeFilters = array_filter($filters, fn($v) => !empty($v));
        $dimensionsToShow = !empty($activeFilters) ? array_keys($activeFilters) : [];

        // Ajouter les dimensions parentes automatiquement
        if (in_array('subdepartment_id', $dimensionsToShow) && !in_array('department_id', $dimensionsToShow)) {
            array_unshift($dimensionsToShow, 'department_id');
        }
        if (in_array('subjob_id', $dimensionsToShow) && !in_array('work_id', $dimensionsToShow)) {
            $pos = array_search('subjob_id', $dimensionsToShow);
            array_splice($dimensionsToShow, $pos, 0, ['work_id']);
        }

        foreach ($dimensionsToShow as $filterKey) {
            // Éviter de dupliquer category
            if ($filterKey === 'category') continue;
            
            $dimension = self::getDimensionData($filterKey, $assignations, $companyId, $metrics);
            if ($dimension && count($dimension['items']) > 0) {
                $results[] = $dimension;
            }
        }

        return $results;
    }

    /**
     * Retourne les données d'une dimension de filtre
     */
    protected static function getDimensionData(string $filterKey, $assignations, int $companyId, array $metrics): ?array
    {
        $groupField = self::getGroupField($filterKey);
        if (!$groupField) {
            return null;
        }

        $labels = self::getFilterLabels($filterKey, $companyId);

        // Cas spécial : grouper par catégorie + plateforme
        if ($groupField['field'] === 'category_platform') {
            $grouped = $assignations->groupBy(function ($item) {
                return $item->category_id . '|' . $item->platform_id;
            });
            // Construire les labels pour chaque combo
            $comboLabels = [];
            foreach ($grouped->keys() as $key) {
                $parts = explode('|', $key);
                $catId = $parts[0] ?? null;
                $platId = $parts[1] ?? null;
                $catLabel = $labels[$catId] ?? '';
                $platform = $platId ? Platform::find($platId) : null;
                $comboLabels[$key] = $catLabel . ($platform ? ' ' . $platform->type : '');
            }
            $labels = $comboLabels;
        } elseif ($groupField['field'] === 'lang') {
            // Normaliser les valeurs de langue (ID ou code -> code normalisé)
            $langMap = \App\Models\Langs::all();
            $idToCode = $langMap->pluck('code', 'id')->toArray(); // 1=>en, 3=>fr
            $grouped = $assignations->groupBy(function ($item) use ($idToCode) {
                $val = $item->lang;
                // Si c'est un ID numérique, convertir en code
                if (is_numeric($val) && isset($idToCode[$val])) {
                    return $idToCode[$val];
                }
                return $val;
            });
            // Reconstruire les labels avec les codes
            $codeToName = $langMap->pluck('name', 'code')->toArray(); // en=>English, fr=>Français
            $labels = $codeToName;
        } elseif ($groupField['field'] === 'sex') {
            // Normaliser le sexe : 0 => Homme, 1 => Femme, tout le reste (-1, null, '') => Autre
            $grouped = $assignations->groupBy(function ($item) {
                $val = $item->sex;
                if ((string) $val === '0') return '0';
                if ((string) $val === '1') return '1';
                return 'other';
            });
            $labels = [
                '0' => __('users.male'),
                '1' => __('users.female'),
                'other' => __('app.other'),
            ];
        } else {
            $grouped = $assignations->groupBy($groupField['field']);
        }

        $items = [];
        foreach ($grouped as $key => $group) {
            if ($key === null || $key === '') continue;
            $total = count($group);
            $completed = $group->where('completed', 1)->count();
            $notCompleted = $total - $completed;
            $perf = $total > 0 ? round(($completed / $total) * 100, 1) : 0;

            $item = [
                'name' => $labels[$key] ?? $key,
                'assigned' => $total,
                'completed' => $completed,
                'not_completed' => $notCompleted,
                'performance' => $perf,
            ];

            if (in_array('hours_scheduled', $metrics)) {
                $item['hours_scheduled'] = Times::minute_to_time($group->sum(fn($a) => ($a->duration_th ?? 0) + ($a->duration_pr ?? 0)));
            }
            if (in_array('hours_real', $metrics)) {
                $utIds = $group->pluck('user_training_id')->filter()->unique();
                $atIds = $group->pluck('id')->filter()->unique();
                $secs = self::computeRealSeconds($utIds, $atIds);
                $item['hours_real'] = Times::sec_to_time_full($secs);
            }

            $items[] = $item;
        }

        // Trier par performance décroissante
        usort($items, fn($a, $b) => $b['performance'] <=> $a['performance']);

        return [
            'dimension' => $groupField['label'],
            'count' => count($items),
            'items' => $items,
        ];
    }

    /**
     * Construit le tableau détaillé des formations
     */
    protected static function buildTableData($assignations, array $filters, int $companyId, array $metrics): array
    {
        // Déterminer les colonnes dynamiques à afficher
        $activeFilters = array_filter($filters, fn($v) => !empty($v));
        
        // Colonnes possibles avec leur champ et label
        $allDynamicCols = [
            'department_id' => ['field' => 'department_id', 'label' => __('app.department')],
            'subdepartment_id' => ['field' => 'subdepartment_id', 'label' => __('app.subdepartment')],
            'employer_id' => ['field' => 'employer_id', 'label' => __('app.employer')],
            'location_id' => ['field' => 'location_id', 'label' => __('app.location_division')],
            'team_id' => ['field' => 'team_id', 'label' => __('app.team')],
            'section_id' => ['field' => 'section_id', 'label' => __('users.section')],
            'work_id' => ['field' => 'work_id', 'label' => __('users.job')],
            'subjob_id' => ['field' => 'subjob_id', 'label' => __('users.sub_posts')],
            'job_family_id' => ['field' => 'job_family_id', 'label' => __('users.job_family')],
            'job_status' => ['field' => 'job_status', 'label' => __('users.job_status')],
        ];

        // Si filtres actifs, n'afficher que ceux sélectionnés ; sinon afficher les principaux
        if (!empty($activeFilters)) {
            $dynamicCols = array_intersect_key($allDynamicCols, $activeFilters);
            
            // Ajouter les colonnes parentes automatiquement
            if (isset($dynamicCols['subdepartment_id']) && !isset($dynamicCols['department_id'])) {
                $dynamicCols = ['department_id' => $allDynamicCols['department_id']] + $dynamicCols;
            }
            if (isset($dynamicCols['subjob_id']) && !isset($dynamicCols['work_id'])) {
                $dynamicCols = array_slice($dynamicCols, 0, array_search('subjob_id', array_keys($dynamicCols)), true)
                    + ['work_id' => $allDynamicCols['work_id']]
                    + array_slice($dynamicCols, array_search('subjob_id', array_keys($dynamicCols)), null, true);
            }
        } else {
            // Aucun filtre sélectionné : ne pas afficher de colonnes dynamiques
            // (département, sous-département, équipe, poste, etc.)
            $dynamicCols = [];
        }

        // Charger les labels pour chaque colonne dynamique
        $colLabels = [];
        foreach ($dynamicCols as $key => $col) {
            $colLabels[$key] = self::getFilterLabels($key, $companyId);
        }

        $grouped = $assignations->groupBy('training_id');
        $rows = [];

        foreach ($grouped as $trainingId => $group) {
            $first = $group->first();
            $total = count($group);
            $completed = $group->where('completed', 1)->count();
            $notCompleted = $total - $completed;
            $perf = $total > 0 ? round(($completed / $total) * 100, 1) : 0;

            $category = Category::find($first->category_id);
            $platform = Platform::find($first->platform_id);

            $catName = '';
            if ($category) {
                $catName = $category->code ? __('menus.' . $category->code) : $category->new_name;
            }

            $row = [
                'training_id' => $trainingId,
                'name' => $first->training_name,
                'prefix' => $first->training_prefix,
                'category' => $catName . ($platform ? ' | ' . $platform->type : ''),
            ];

            // Ajouter les colonnes dynamiques (valeur la plus fréquente pour cette formation)
            foreach ($dynamicCols as $key => $col) {
                $fieldValues = $group->pluck($col['field'])->filter()->countBy();
                if ($fieldValues->isNotEmpty()) {
                    $topValue = $fieldValues->sortDesc()->keys()->first();
                    $row['dynamic_' . $key] = $colLabels[$key][$topValue] ?? $topValue;
                } else {
                    $row['dynamic_' . $key] = '-';
                }
            }

            $row['assigned'] = $total;
            $row['completed'] = $completed;
            $row['not_completed'] = $notCompleted;
            $row['performance'] = $perf;

            if (in_array('hours_scheduled', $metrics)) {
                $row['hours_scheduled'] = Times::minute_to_time($group->sum(fn($a) => ($a->duration_th ?? 0) + ($a->duration_pr ?? 0)));
            }
            if (in_array('hours_real', $metrics)) {
                $utIds = $group->pluck('user_training_id')->filter()->unique();
                $atIds = $group->pluck('id')->filter()->unique();
                $secs = self::computeRealSeconds($utIds, $atIds);
                $row['hours_real'] = Times::sec_to_time_full($secs);
            }

            $rows[] = $row;
        }

        // Trier par nombre d'assignations décroissant
        usort($rows, fn($a, $b) => $b['assigned'] <=> $a['assigned']);

        return ['rows' => $rows, 'dynamic_columns' => $dynamicCols];
    }

    /**
     * Applique les filtres avancés à la requête
     */
    protected static function applyFilters($query, array $filters)
    {
        $mapping = [
            'department_id' => 'users.department_id',
            'subdepartment_id' => 'users.subdepartment_id',
            'employer_id' => 'users.employer_id',
            'location_id' => 'users.location_id',
            'team_id' => 'users.team_id',
            'employe_category_id' => 'users.employe_category_id',
            'job_status' => 'users.job_status',
            'section_id' => 'users.section_id',
            'work_id' => 'users.work_id',
            'subjob_id' => 'users.subjob_id',
            'job_family_id' => 'users.job_family_id',
            'sex' => 'users.sex',
            'lang' => 'users.lang',
            'training_department_id' => 'training.department_id',
            'training_subdepartment_id' => 'training.subdepartment_id',
            'training_location_id' => 'training.location_id',
        ];

        foreach ($filters as $key => $values) {
            if (!empty($values) && isset($mapping[$key])) {
                if ($key === 'lang') {
                    // Le champ lang peut contenir un ID ou un code — matcher les deux
                    $langValues = (array) $values;
                    $allLangs = \App\Models\Langs::all();
                    $expandedValues = [];
                    foreach ($langValues as $val) {
                        $expandedValues[] = $val;
                        // Si c'est un ID, ajouter aussi le code
                        $lang = $allLangs->firstWhere('id', $val);
                        if ($lang) {
                            $expandedValues[] = $lang->code;
                        }
                        // Si c'est un code, ajouter aussi l'ID
                        $lang = $allLangs->firstWhere('code', $val);
                        if ($lang) {
                            $expandedValues[] = (string) $lang->id;
                        }
                    }
                    $query->whereIn($mapping[$key], array_unique($expandedValues));
                } else {
                    $query->whereIn($mapping[$key], (array) $values);
                }
            }
        }

        // Filtre superviseur
        if (!empty($filters['supervisor_id'])) {
            foreach ((array) $filters['supervisor_id'] as $supId) {
                $query->whereRaw('FIND_IN_SET(?, users.supervisor)', [$supId]);
            }
        }

        // Filtre statut utilisateur
        if (!empty($filters['user_status'])) {
            $status = $filters['user_status'];
            if ($status === 'active') {
                $query->whereIn('users.status', User::STATUSES_ACTIVE);
            } elseif ($status === 'inactive') {
                $query->whereIn('users.status', User::STATUSES_INACTIVE);
            }
        }

        return $query;
    }

    /**
     * Retourne le champ de groupement pour un filtre
     */
    protected static function getGroupField(string $filterKey): ?array
    {
        $fields = [
            'department_id' => ['field' => 'department_id', 'label' => __('app.department')],
            'subdepartment_id' => ['field' => 'subdepartment_id', 'label' => __('app.subdepartment')],
            'employer_id' => ['field' => 'employer_id', 'label' => __('app.employer')],
            'location_id' => ['field' => 'location_id', 'label' => __('app.location_division')],
            'team_id' => ['field' => 'team_id', 'label' => __('app.team')],
            'sex' => ['field' => 'sex', 'label' => __('users.sex')],
            'lang' => ['field' => 'lang', 'label' => __('users.lang')],
            'category' => ['field' => 'category_platform', 'label' => __('app.training_category')],
            'employe_category_id' => ['field' => 'employe_category_id', 'label' => __('app.employee_category')],
            'section_id' => ['field' => 'section_id', 'label' => __('users.section')],
            'work_id' => ['field' => 'work_id', 'label' => __('users.job')],
            'subjob_id' => ['field' => 'subjob_id', 'label' => __('users.sub_posts')],
            'job_family_id' => ['field' => 'job_family_id', 'label' => __('users.job_family')],
            'job_status' => ['field' => 'job_status', 'label' => __('users.job_status')],
            'supervisor_id' => ['field' => 'supervisor', 'label' => __('users.supervisor')],
            'user_status' => ['field' => 'status', 'label' => __('app.status')],
        ];

        return $fields[$filterKey] ?? null;
    }

    /**
     * Retourne les labels pour les valeurs d'un filtre
     */
    protected static function getFilterLabels(string $filterKey, int $companyId): array
    {
        switch ($filterKey) {
            case 'department_id':
                return Department::where('company_id', $companyId)->pluck('name', 'id')->toArray();
            case 'subdepartment_id':
                return Subdepartment::where('company_id', $companyId)->pluck('name', 'id')->toArray();
            case 'employer_id':
                return Employer::where('company_id', $companyId)->pluck('name', 'id')->toArray();
            case 'location_id':
                return Location::where('company_id', $companyId)->pluck('name', 'id')->toArray();
            case 'team_id':
                return Team::where('company_id', $companyId)->pluck('name', 'id')->toArray();
            case 'category':
                $allCategories = Category::get(['id', 'new_name', 'code']);
                $labels = [];
                foreach ($allCategories as $cat) {
                    $labels[$cat->id] = $cat->code ? __('menus.' . $cat->code) : $cat->new_name;
                }
                return $labels;
            case 'sex':
                return [
                    '0' => __('users.male'),
                    '1' => __('users.female'),
                    '-1' => __('app.other'),
                    'other' => __('app.other'),
                ];
            case 'lang':
                // Le champ users.lang peut contenir un ID numérique (1,2,3,4) ou un code (en,es,fr,pt)
                $langs = \App\Models\Langs::all();
                $labels = [];
                foreach ($langs as $lang) {
                    $labels[$lang->id] = $lang->name;     // 1 => English, 3 => Français
                    $labels[$lang->code] = $lang->name;   // en => English, fr => Français
                }
                return $labels;
            case 'employe_category_id':
                return \App\Models\EmployeCategory::where('company_id', $companyId)->pluck('name', 'id')->toArray();
            case 'section_id':
                return \App\Models\Section::where('company_id', $companyId)->pluck('name', 'id')->toArray();
            case 'work_id':
                return \App\Models\Work::where('company_id', $companyId)->pluck('name', 'id')->toArray();
            case 'subjob_id':
                return \App\Models\Subjob::where('company_id', $companyId)->pluck('name', 'id')->toArray();
            case 'job_family_id':
                return \App\Models\JobFamily::where('company_id', $companyId)->pluck('name', 'id')->toArray();
            case 'job_status':
                $statuses = \App\Models\WorkStatus::where('company_id', $companyId)->get();
                if ($statuses->isEmpty()) {
                    $statuses = \App\Models\WorkStatus::where('company_id', 1)->get();
                }
                return $statuses->pluck('name', 'id')->toArray();
            default:
                return [];
        }
    }

    /**
     * Retourne les options de filtres disponibles pour le builder
     */
    public static function getFilterOptions(int $companyId): array
    {
        // Statuts de travail : utiliser ceux de la compagnie, sinon ceux par défaut (company_id=1)
        $workStatuses = \App\Models\WorkStatus::where('company_id', $companyId)->get(['id', 'name']);
        if ($workStatuses->isEmpty()) {
            $workStatuses = \App\Models\WorkStatus::where('company_id', 1)->get(['id', 'name']);
        }

        return [
            'departments' => Department::where('company_id', $companyId)->orderBy('name')->get(['id', 'name']),
            'subdepartments' => Subdepartment::where('company_id', $companyId)->orderBy('name')->get(['id', 'name']),
            'employers' => Employer::where('company_id', $companyId)->orderBy('name')->get(['id', 'name']),
            'locations' => Location::where('company_id', $companyId)->orderBy('name')->get(['id', 'name']),
            'teams' => Team::where('company_id', $companyId)->orderBy('name')->get(['id', 'name']),
            'categories' => Category::orderBy('cat_num')->get(['id', 'new_name', 'code']),
            'platforms' => Platform::get(['id', 'type']),
            'sections' => \App\Models\Section::where('company_id', $companyId)->orderBy('name')->get(['id', 'name']),
            'works' => \App\Models\Work::where('company_id', $companyId)->orderBy('name')->get(['id', 'name']),
            'subjobs' => \App\Models\Subjob::where('company_id', $companyId)->orderBy('name')->get(['id', 'name']),
            'job_families' => \App\Models\JobFamily::where('company_id', $companyId)->orderBy('name')->get(['id', 'name']),
            'supervisors' => User::where('company_id', $companyId)
                ->whereIn('status', User::STATUSES_ACTIVE)
                ->where('is_deleted', 0)
                ->orderBy('lname')
                ->get(['id', 'fname', 'lname']),
            'employe_categories' => \App\Models\EmployeCategory::where('company_id', $companyId)->orderBy('name')->get(['id', 'name']),
            'work_statuses' => $workStatuses,
        ];
    }

    /**
     * Retourne les types de formation disponibles (catégorie|plateforme)
     */
    public static function getTrainingTypes(int $companyId): array
    {
        $types = Training::where('company_id', $companyId)
            ->where('active', 1)
            ->select('category_id', 'platform_id')
            ->distinct()
            ->with(['category:id,new_name,code', 'platform:id,type'])
            ->get();

        $result = [];
        foreach ($types as $t) {
            $key = $t->category_id . '|' . $t->platform_id;
            $catName = ($t->category && $t->category->code) ? __('menus.' . $t->category->code) : ($t->category->new_name ?? '');
            $platName = $t->platform->type ?? '';
            $label = $catName . ' | ' . $platName;
            $result[$key] = $label;
        }

        return $result;
    }

    /**
     * Construit le contenu CSV (chaîne) du tableau détaillé d'un rapport.
     */
    public static function buildCsvContent(array $results): string
    {
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, "\xEF\xBB\xBF"); // BOM UTF-8

        $header = [__('app.training'), __('app.category')];
        foreach ($results['dynamic_columns'] as $col) {
            $header[] = $col['label'];
        }
        $header[] = __('app.assigned');
        $header[] = __('app.completed');
        $header[] = __('app.not_completed');
        $header[] = __('app.performance') . ' %';
        if (in_array('hours_scheduled', $results['metrics'])) $header[] = __('app.scheduled_hours');
        if (in_array('hours_real', $results['metrics'])) $header[] = __('app.hours_real');
        fputcsv($handle, $header, ';');

        foreach ($results['table_data'] as $row) {
            $line = [
                ($row['prefix'] ? $row['prefix'] . ' - ' : '') . $row['name'],
                $row['category'],
            ];
            foreach ($results['dynamic_columns'] as $colKey => $col) {
                $line[] = $row['dynamic_' . $colKey] ?? '-';
            }
            $line[] = $row['assigned'];
            $line[] = $row['completed'];
            $line[] = $row['not_completed'];
            $line[] = $row['performance'] . '%';
            if (in_array('hours_scheduled', $results['metrics'])) $line[] = $row['hours_scheduled'] ?? '';
            if (in_array('hours_real', $results['metrics'])) $line[] = $row['hours_real'] ?? '';
            fputcsv($handle, $line, ';');
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return $content;
    }

    /**
     * Construit le contenu Excel (XLSX) binaire du tableau détaillé.
     */
    public static function buildExcelContent(array $results): string
    {
        $spreadSheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadSheet->getActiveSheet();
        $sheet->setTitle(mb_substr(__('app.training_report'), 0, 31));

        $headers = [__('app.training'), __('app.category')];
        foreach ($results['dynamic_columns'] as $col) {
            $headers[] = $col['label'];
        }
        $headers[] = __('app.assigned');
        $headers[] = __('app.completed');
        $headers[] = __('app.not_completed');
        $headers[] = __('app.performance') . ' %';
        if (in_array('hours_scheduled', $results['metrics'])) $headers[] = __('app.scheduled_hours');
        if (in_array('hours_real', $results['metrics'])) $headers[] = __('app.hours_real');

        foreach ($headers as $col => $header) {
            $sheet->setCellValue([$col + 1, 1], $header);
        }
        $sheet->getStyle('1:1')->getFont()->setBold(true);

        $rowIdx = 2;
        foreach ($results['table_data'] as $data) {
            $col = 1;
            $sheet->setCellValue([$col++, $rowIdx], ($data['prefix'] ? $data['prefix'] . ' - ' : '') . $data['name']);
            $sheet->setCellValue([$col++, $rowIdx], $data['category']);
            foreach ($results['dynamic_columns'] as $colKey => $colDef) {
                $sheet->setCellValue([$col++, $rowIdx], $data['dynamic_' . $colKey] ?? '-');
            }
            $sheet->setCellValue([$col++, $rowIdx], $data['assigned']);
            $sheet->setCellValue([$col++, $rowIdx], $data['completed']);
            $sheet->setCellValue([$col++, $rowIdx], $data['not_completed']);
            $sheet->setCellValue([$col++, $rowIdx], $data['performance'] . '%');
            if (in_array('hours_scheduled', $results['metrics'])) $sheet->setCellValue([$col++, $rowIdx], $data['hours_scheduled'] ?? '');
            if (in_array('hours_real', $results['metrics'])) $sheet->setCellValue([$col++, $rowIdx], $data['hours_real'] ?? '');
            $rowIdx++;
        }

        foreach (range(1, count($headers)) as $col) {
            $sheet->getColumnDimensionByColumn($col)->setAutoSize(true);
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadSheet);
        $tmp = tempnam(sys_get_temp_dir(), 'rv2xlsx');
        $writer->save($tmp);
        $content = file_get_contents($tmp);
        @unlink($tmp);

        return $content;
    }

    /**
     * Construit le contenu PDF binaire du rapport (via la vue d'export HTML).
     */
    public static function buildPdfContent(array $results, array $params, $company, ?string $colorTheme = null): string
    {
        $html = view('reporting-v2.export', array_merge([
            'results' => $results,
            'params' => $params,
            'company' => $company,
        ], self::exportThemeData($company, $colorTheme)))->render();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)->setPaper('a4', 'landscape');

        return $pdf->output();
    }

    /**
     * Palettes des thèmes prédéfinis de l'application (identiques à styles.css).
     * primary / secondary en hexadécimal.
     */
    public const COLOR_THEMES = [
        'Blue_Theme'   => ['#009efb', '#963BF1'],
        'Aqua_Theme'   => ['#0074ba', '#47d7bc'],
        'Purple_Theme' => ['#763ebd', '#95cfd5'],
        'Green_Theme'  => ['#0a7ea4', '#ccda4e'],
        'Cyan_Theme'   => ['#01c0c8', '#fb9678'],
        'Orange_Theme' => ['#fa896b', '#0074ba'],
    ];

    /**
     * Résout le thème de couleur choisi par une entreprise.
     *
     * Le thème est stocké par utilisateur (users_settings.color_theme) mais
     * l'option "Appliquer à tous les utilisateurs" réplique le thème via le
     * compte de référence strainer1 de l'entreprise. On lit donc en priorité
     * le réglage de strainer1 ; à défaut, celui de n'importe quel utilisateur
     * de l'entreprise.
     */
    public static function resolveCompanyColorTheme($company): ?string
    {
        if (!$company) {
            return null;
        }

        // Thème appliqué à l'entreprise via le compte de référence strainer1
        $theme = \App\Models\UserSetting::query()
            ->join('users', 'users.id', '=', 'users_settings.user_id')
            ->where('users.company_id', $company->id)
            ->where('users.username', 'strainer1')
            ->value('users_settings.color_theme');

        if ($theme) {
            return $theme;
        }

        // Repli : thème d'un utilisateur quelconque de l'entreprise
        $theme = \App\Models\UserSetting::query()
            ->join('users', 'users.id', '=', 'users_settings.user_id')
            ->where('users.company_id', $company->id)
            ->whereNotNull('users_settings.color_theme')
            ->value('users_settings.color_theme');

        return $theme ?: null;
    }

    /**
     * Prépare les couleurs du thème et les logos pour la vue d'export
     * (utilisée aussi pour le PDF des rapports programmés).
     *
     * Le thème est résolu à partir du thème sélectionné dans les réglages
     * ($colorTheme : Blue_Theme, Aqua_Theme, ..., ou Custom_Theme), avec
     * repli sur le thème personnalisé de l'entreprise puis sur le thème bleu.
     */
    public static function exportThemeData($company, ?string $colorTheme = null): array
    {
        // Si aucun thème explicite fourni, résoudre celui choisi par l'entreprise.
        if (!$colorTheme) {
            $colorTheme = self::resolveCompanyColorTheme($company);
        }

        // Par défaut : thème bleu de l'application
        $primary = '#009efb';
        $secondary = '#963BF1';

        if ($colorTheme === 'Custom_Theme' && $company && !empty($company->custom_theme_colors)) {
            // Thème personnalisé de l'entreprise : "primary,secondary"
            $parts = array_map('trim', explode(',', $company->custom_theme_colors));
            if (!empty($parts[0])) $primary = $parts[0];
            if (!empty($parts[1])) $secondary = $parts[1];
        } elseif ($colorTheme && isset(self::COLOR_THEMES[$colorTheme])) {
            // Thème prédéfini sélectionné dans les réglages
            [$primary, $secondary] = self::COLOR_THEMES[$colorTheme];
        } elseif ($company && !empty($company->custom_theme_colors)) {
            // Repli : thème personnalisé de l'entreprise si défini
            $parts = array_map('trim', explode(',', $company->custom_theme_colors));
            if (!empty($parts[0])) $primary = $parts[0];
            if (!empty($parts[1])) $secondary = $parts[1];
        }

        return [
            'theme_primary' => $primary,
            'theme_secondary' => $secondary,
            'theme_primary_rgb' => self::hexToRgb($primary),
            'theme_secondary_rgb' => self::hexToRgb($secondary),
            'paelo_logo' => url('assets/images/logos/dark-logo.svg'),
            'company_logo' => ($company && $company->logo) ? \Illuminate\Support\Facades\Storage::url($company->logo) : null,
        ];
    }

    /**
     * Convertit une couleur hexadécimale en triplet "r, g, b".
     */
    protected static function hexToRgb(string $hex): string
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if (strlen($hex) !== 6) {
            return '0, 158, 251';
        }
        return hexdec(substr($hex, 0, 2)) . ', ' . hexdec(substr($hex, 2, 2)) . ', ' . hexdec(substr($hex, 4, 2));
    }

    /**
     * Retourne les formations regroupées par type (catégorie|plateforme)
     * pour permettre la sélection individuelle dans le builder.
     * Résultat : ['category_id|platform_id' => [ ['id'=>, 'name'=>, 'prefix'=>], ... ]]
     */
    public static function getTrainingsByType(int $companyId): array
    {
        $trainings = Training::where('company_id', $companyId)
            ->where('active', 1)
            ->select('id', 'name', 'prefix', 'category_id', 'platform_id')
            ->orderBy('name')
            ->get();

        $result = [];
        foreach ($trainings as $t) {
            $key = $t->category_id . '|' . $t->platform_id;
            if (!isset($result[$key])) {
                $result[$key] = [];
            }
            $result[$key][] = [
                'id' => $t->id,
                'name' => $t->name,
                'prefix' => $t->prefix,
            ];
        }

        return $result;
    }

    /**
     * Retourne le détail des assignations d'une formation (données brutes),
     * en respectant la période et les filtres du rapport.
     */
    public static function getAssignmentDetails(int $trainingId, array $params, int $companyId): array
    {
        $dateFrom = $params['date_from'] ?? null;
        $dateTo = $params['date_to'] ?? null;
        $filters = $params['filters'] ?? [];

        // Déterminer les colonnes organisationnelles à afficher dans la liste
        // des utilisateurs : UNIQUEMENT celles réellement filtrées.
        // Un filtre n'est "actif" que s'il contient au moins une valeur réelle.
        $orgColumnMap = [
            'department_id' => 'department',
            'subdepartment_id' => 'subdepartment',
            'employer_id' => 'employer',
            'team_id' => 'team',
            'work_id' => 'work',
        ];

        $activeOrgKeys = [];
        foreach ($orgColumnMap as $filterKey => $colKey) {
            $fv = $filters[$filterKey] ?? null;
            $hasValue = false;
            if (is_array($fv)) {
                $hasValue = !empty(array_filter($fv, fn($x) => $x !== '' && $x !== null));
            } elseif ($fv !== '' && $fv !== null) {
                $hasValue = true;
            }
            if ($hasValue) {
                $activeOrgKeys[$filterKey] = $colKey;
            }
        }

        // Ajouter la colonne parente automatiquement (sous-département -> département).
        if (isset($activeOrgKeys['subdepartment_id']) && !isset($activeOrgKeys['department_id'])) {
            $activeOrgKeys = ['department_id' => 'department'] + $activeOrgKeys;
        }

        // Liste ordonnée des colonnes org. à afficher (ex: ['department', 'team']).
        $orgColumns = array_values($activeOrgKeys);
        $hasFilters = !empty($orgColumns);

        $query = AssignedTraining::query()
            ->where('assigned_training.company_id', $companyId)
            ->join('users', 'users.id', '=', 'assigned_training.user_id')
            ->join('training', 'training.id', '=', 'assigned_training.training_id')
            ->where('users.is_deleted', 0)
            ->where('assigned_training.training_id', $trainingId)
            ->distinct();

        if ($dateFrom && $dateTo) {
            $query->whereBetween('assigned_training.start_date', [$dateFrom, $dateTo]);
        } elseif ($dateFrom) {
            $query->where('assigned_training.start_date', '>=', $dateFrom);
        } elseif ($dateTo) {
            $query->where('assigned_training.start_date', '<=', $dateTo);
        }

        $query = self::applyFilters($query, $filters);

        $rows = $query->select(
            'assigned_training.id',
            'assigned_training.start_date',
            'assigned_training.due_date',
            'assigned_training.attest_date',
            'assigned_training.status',
            'assigned_training.completed',
            'users.fname',
            'users.lname',
            'users.uid',
            'users.department_id',
            'users.subdepartment_id',
            'users.employer_id',
            'users.team_id',
            'users.work_id',
            'training.name as training_name',
            'training.prefix as training_prefix'
        )->get();

        // Labels
        $deptLabels = Department::where('company_id', $companyId)->pluck('name', 'id')->toArray();
        $subdeptLabels = Subdepartment::where('company_id', $companyId)->pluck('name', 'id')->toArray();
        $employerLabels = Employer::where('company_id', $companyId)->pluck('name', 'id')->toArray();
        $teamLabels = Team::where('company_id', $companyId)->pluck('name', 'id')->toArray();
        $workLabels = \App\Models\Work::where('company_id', $companyId)->pluck('name', 'id')->toArray();

        $completedLabel = __('app.completed');
        $notCompletedLabel = __('app.not_completed');

        $details = [];
        $completedCount = 0;
        foreach ($rows as $r) {
            $isCompleted = (int) $r->completed === 1;
            if ($isCompleted) {
                $completedCount++;
            }
            $details[] = [
                'matricule' => $r->uid ?? '-',
                'fname' => $r->fname ?? '',
                'lname' => $r->lname ?? '',
                'department' => $deptLabels[$r->department_id] ?? '-',
                'subdepartment' => $subdeptLabels[$r->subdepartment_id] ?? '-',
                'employer' => $employerLabels[$r->employer_id] ?? '-',
                'team' => $teamLabels[$r->team_id] ?? '-',
                'work' => $workLabels[$r->work_id] ?? '-',
                'assign_date' => $r->start_date ? Carbon::parse($r->start_date)->format('d/m/Y') : '-',
                'completion_date' => ($isCompleted && $r->attest_date) ? Carbon::parse($r->attest_date)->format('d/m/Y') : '-',
                'completed' => $isCompleted,
                // Libellé de statut traduit (utilisé pour l'affichage ET la recherche)
                'status_label' => $isCompleted ? $completedLabel : $notCompletedLabel,
            ];
        }

        $trainingName = $rows->first()
            ? (($rows->first()->training_prefix ? $rows->first()->training_prefix . ' - ' : '') . $rows->first()->training_name)
            : '';

        return [
            'training_id' => $trainingId,
            'training_name' => $trainingName,
            'total' => count($details),
            'completed' => $completedCount,
            'not_completed' => count($details) - $completedCount,
            'has_filters' => $hasFilters,
            // Colonnes organisationnelles à afficher (uniquement celles filtrées)
            'org_columns' => $orgColumns,
            'rows' => $details,
        ];
    }
}
