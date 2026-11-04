{{-- Liste des modules (catégorie LMS) — rendu "accordéon" façon maquette PAELO.
     Toute la logique métier (états, liens démarrer/examen/randomize, déblocage
     séquentiel des tâches, options disable/exam_locked) est conservée. --}}
@php
    $tv_j = 0;

    // -------------------------------------------------------------------
    // VERROUILLAGE GLOBAL "Désactiver la formation après son achèvement"
    // (option training->disable). Quand cette option est cochée ET que
    // TOUS les modules de la formation sont complétés, AUCUN bouton ne doit
    // être cliquable (ni théorie/exercice, ni examen). On calcule donc ici
    // si l'ENSEMBLE de la formation est achevée.
    // -------------------------------------------------------------------
    $all_modules_completed = count($status_modules) > 0;
    foreach ($status_modules as $st_module) {
        if (empty($st_module['completed'])) {
            $all_modules_completed = false;
            break;
        }
    }
    $disable_lock = $user_training->training && $user_training->training->disable && $all_modules_completed;

    // -------------------------------------------------------------------
    // FORMATION COMMENCÉE ? Une formation est "commencée" dès qu'AU MOINS une
    // tâche a une progression réelle (réponse enregistrée, durée, ou lecture).
    // $track_record_id_here pointe toujours sur la 1re tâche non répondue, donc
    // il ne suffit PAS à conclure que la formation a commencé. Tant qu'elle n'a
    // pas commencé, le module/la 1re tâche doivent afficher "À faire"/"Démarrer"
    // (et non "En cours"/"Continuer").
    // -------------------------------------------------------------------
    $tv_started = false;
    foreach ($user_training->track_records as $tv_tr) {
        if ($tv_tr->answer_points != -1 || $tv_tr->duration || $tv_tr->trainee) {
            $tv_started = true;
            break;
        }
    }

    // -------------------------------------------------------------------
    // DÉBLOCAGE SÉQUENTIEL PAR MODULE : un module n'est accessible que si
    // TOUS les modules précédents (dans l'ordre d'affichage) sont terminés.
    // $tv_prev_modules_done reste vrai tant qu'aucun module précédent n'est
    // incomplet ; dès qu'un module n'est pas terminé, les suivants sont
    // verrouillés (leurs boutons "Démarrer" deviennent non cliquables).
    // -------------------------------------------------------------------
    $tv_prev_modules_done = true;
@endphp
@foreach ($type_modules as $type => $modules)
    <div class="tv-section-title {{ $type == 'exam' ? 'exam' : '' }}">
        <h2>{{ __("app.$type") }}</h2>
    </div>

    @foreach ($modules as $module)
        @php
            $is_completed = $status_modules[$module->id]['completed'];
            $is_validated = $status_modules[$module->id]['validated'];
            $completed_date = $status_modules[$module->id]['date'];
            $user_training_module = $user_training_modules[$module->id] ?? false;
            $score = $user_training_module ? ($user_training_module->score < 0 ? 0 : $user_training_module->score) : 0;
            $passing_threshold = ($user_training->training && $user_training->training->threshold > 0) ? (int) $user_training->training->threshold : 80;

            // Verrou séquentiel du MODULE : ce module est verrouillé si un module
            // précédent n'est pas terminé. On capture l'état AVANT de traiter ce module.
            $tv_module_locked = !$tv_prev_modules_done;

            // Déterminer l'état du module pour le style (done / current / todo)
            $module_passed = $is_completed && ($module->type != 'Exam' || $score >= $passing_threshold);
            // Le module est "en cours" si l'une de ses tâches est la tâche active
            // courante ET que la formation a réellement commencé. Sinon (formation
            // jamais commencée), le module reste "À faire".
            $module_is_current = false;
            foreach ($tasks[$module->id] as $t) {
                if ($track_records[$module->id][$t->id]->id == $track_record_id_here) {
                    $module_is_current = true;
                }
            }
            $module_is_current = $module_is_current && $tv_started;
            if ($module_passed) { $mod_class = 'done'; $mod_status_class = 'done'; $mod_status_label = __('app.completed'); }
            elseif ($module_is_current || ($is_completed && !$module_passed)) { $mod_class = 'current'; $mod_status_class = 'current'; $mod_status_label = __('app.in_progress'); }
            else { $mod_class = ''; $mod_status_class = ''; $mod_status_label = __('app.to_do'); }

            $module_label = $module->type == 'Exam' ? 'E' : $loop->parent->iteration . $loop->iteration;
        @endphp

        <section class="tv-module {{ $mod_class }} {{ $module_is_current ? 'open' : '' }}" data-tv-module>
            <button type="button" class="tv-module-toggle" aria-expanded="{{ $module_is_current ? 'true' : 'false' }}">
                <span class="tv-module-number">{{ $module->type == 'Exam' ? 'E' : $loop->iteration }}</span>
                <span class="tv-module-name">
                    <strong>{{ $module->name }}</strong>
                    {{-- Date de complétion + score (examen) affichés sous le nom du module --}}
                    @if ($is_completed)
                        @if ($module->type != 'Exam' || $score >= $passing_threshold)
                            <small class="tv-module-meta done">
                                @if ($module->type == 'Exam')({{ $score }}%) @endif{{ $completed_date }}
                            </small>
                        @else
                            <small class="tv-module-meta failed">
                                @if ($module->type == 'Exam')({{ $score }}%) @endif{{ $completed_date }}
                            </small>
                        @endif
                    @endif
                </span>
                <span class="tv-module-state">
                    <span class="tv-status {{ $mod_status_class }}">{{ $mod_status_label }}</span>
                    @if ($module->type == 'Exam' && $is_completed)
                        <span class="tv-status {{ $score >= $passing_threshold ? 'done' : '' }}">{{ $score }}%</span>
                    @endif
                    <span class="tv-chevron">⌄</span>
                </span>
            </button>

            <div class="tv-task-list">
                @foreach ($tasks[$module->id] as $i => $task)
                    @php
                        $track_record = $track_records[$module->id][$task->id];
                        $is_exam = $track_record->module->type == 'Exam';
                        $is_task_done = $track_record->answer_points > 0 && !$is_exam;
                        $is_task_current = $track_record->id == $track_record_id_here;
                        // Affichage "en cours/ici" seulement si la formation a commencé.
                        // Sinon la 1re tâche reste "À faire"/"Démarrer" (elle reste
                        // néanmoins accessible via $is_task_current pour l'action).
                        $is_task_current_display = $is_task_current && $tv_started;
                        if ($is_task_done) { $task_state = 'done'; }
                        elseif ($is_task_current_display) { $task_state = 'current'; }
                        else { $task_state = 'todo'; }

                        // ----------------------------------------------------------------
                        // Déterminer le lien d'action réel en reproduisant la logique
                        // d'origine (déblocage séquentiel par tâche + options training).
                        // $action_type : 'start' | 'continue' | 'review' | null (verrouillé)
                        // ----------------------------------------------------------------
                        $action_url = null; $action_label = __('app.start'); $action_class = 'start';
                        $exam_lock_applied = false; // vrai si bloqué par l'option "Bloquer l'examen après 1er essai"
                        $module_sequential_locked = false; // vrai si bloqué car module précédent non terminé

                        if ($is_task_done) {
                            // Tâche déjà complétée -> "Revoir" : ré-ouvre la tâche elle-même
                            $action_url = route('track-record.exam', [$locale, $track_record->id]);
                            $action_label = __('app.review'); $action_class = 'done';
                        }
                        elseif ($is_exam) {
                            // Une question d'examen est considérée "déjà faite" quand elle a été
                            // répondue (answer_points != -1) ou qu'elle a une durée enregistrée.
                            $exam_question_done = ($track_record->answer_points != -1) || $track_record->duration;
                            // Examen : accessible seulement si la théorie est complétée
                            if ($theory_completed) {
                                if ($user_training->training->randomize) {
                                    // Mode aléatoire
                                    if ($exam_attempt && $user_training->training->exam_locked == 0) {
                                        $action_url = route('track-record.randomize', [$locale, $track_record->id]);
                                    } elseif ($exam_attempt && $user_training->training->exam_locked == 1) {
                                        // VERROUILLAGE EXAMEN (aléatoire) : examen entièrement tenté
                                        // et option "Bloquer l'examen après 1er essai" cochée ->
                                        // aucune ré-ouverture possible.
                                        $action_url = null;
                                        $exam_lock_applied = true;
                                    } elseif (!$is_completed || ($is_validated && !$user_training->training->disable)) {
                                        if (!$user_training_module || !$user_training_module->completion_date) {
                                            $action_url = route('track-record.randomize', [$locale, $track_record->id]);
                                        }
                                    }
                                } else {
                                    if ($exam_attempt && $user_training->training->exam_locked == 0) {
                                        // Examen entièrement complété et rejouable (pas bloqué après 1er essai)
                                        $action_url = route('track-record.exam', [$locale, $track_record->id]);
                                    } elseif ($exam_attempt && $user_training->training->exam_locked == 1) {
                                        // VERROUILLAGE EXAMEN (option "Bloquer l'examen après 1er essai") :
                                        // l'examen a été entièrement tenté -> AUCUNE question d'examen
                                        // n'est ré-ouvrable (pas de bouton "Revoir" cliquable).
                                        // Seul l'examen est concerné ; la théorie/exercice reste accessible.
                                        $action_url = null;
                                        $exam_lock_applied = true;
                                    } else {
                                        // Déblocage SÉQUENTIEL des questions d'examen : on n'ouvre QUE
                                        // la question courante, ou une question déjà tentée / entamée.
                                        // Les questions suivantes restent verrouillées tant que la
                                        // précédente n'est pas faite (même logique que théorie/exercice).
                                        $can_access_exam = $is_task_current
                                            || ($track_record->answer_points != -1)
                                            || $track_record->duration;
                                        if ($can_access_exam && (!$user_training->training->disable || !$is_completed)) {
                                            $action_url = route('track-record.exam', [$locale, $track_record->id]);
                                        }
                                    }
                                }
                            }
                            // Libellé du bouton pour une question d'examen :
                            //  - "Continuer" si c'est la question courante,
                            //  - "Revoir" si la question a déjà été faite ET que l'accès est autorisé
                            //    (mode rejouable ou option disable non active),
                            //  - "Démarrer" sinon.
                            if ($is_task_current_display) {
                                $action_label = __('app.continue'); $action_class = 'current';
                            } elseif ($exam_question_done && $action_url) {
                                $action_label = __('app.review'); $action_class = 'done';
                            }
                        }
                        else {
                            // Théorie / Exercice : déblocage SÉQUENTIEL par ordre de tâche.
                            // On n'ouvre que la 1re tâche ($tv_j == 0), la tâche courante,
                            // les tâches déjà tentées (answer_points != -1) ou déjà entamées (duration).
                            $can_access = ($tv_j == 0)
                                || ($track_record->answer_points != -1)
                                || $is_task_current
                                || $track_record->duration;
                            if ($can_access && (!$user_training->training->disable || !$is_completed)) {
                                $action_url = route('track-record.exam', [$locale, $track_record->id]);
                            }
                            if ($is_task_current_display) { $action_label = __('app.continue'); $action_class = 'current'; }
                        }

                        // VERROUILLAGE GLOBAL (Exigence 2) : si l'option "Désactiver la
                        // formation après son achèvement" est cochée ET que toute la
                        // formation est achevée, on neutralise TOUT lien d'action :
                        // aucun bouton (théorie/exercice ou examen) n'est cliquable.
                        if ($disable_lock) {
                            $action_url = null;
                        }

                        // VERROUILLAGE SÉQUENTIEL PAR MODULE : tant qu'un module
                        // précédent n'est pas terminé, aucune tâche de ce module
                        // n'est accessible (bouton "Démarrer" non cliquable), comme
                        // pour l'ordre séquentiel de l'examen.
                        if ($tv_module_locked) {
                            $action_url = null;
                            $module_sequential_locked = true;
                        }
                        $tv_j++;
                    @endphp
                    <article class="tv-task {{ $is_task_current_display ? 'is-active' : '' }}">
                        <div class="tv-task-copy">
                            <div class="tv-task-kicker">
                                <span class="tv-state-icon {{ $task_state }}">{{ $task_state == 'done' ? '✓' : ($task_state == 'current' ? '→' : 'i') }}</span>
                                {{ $track_record->time_taken ?: '00:00:00' }}
                            </div>
                            <h3>{{ $task->title }}</h3>
                            <p class="tv-task-meta {{ $task_state == 'done' ? 'done' : '' }}">
                                @if ($task_state == 'done') {{ __('app.completed') }}
                                @elseif ($task_state == 'current') {{ __('app.here') }}
                                @else {{ __('app.to_do') }} @endif
                            </p>
                        </div>
                        @if ($action_url)
                            <a href="{{ $action_url }}" class="tv-task-action {{ $action_class }}">{{ $action_label }}</a>
                        @else
                            {{-- Tâche verrouillée. L'infobulle s'adapte au motif :
                                 - $disable_lock : option "Désactiver la formation après achèvement"
                                 - $exam_lock_applied : option "Bloquer l'examen après 1er essai"
                                 - sinon : déblocage séquentiel (questions non répondues) --}}
                            @php
                                if ($disable_lock) { $lock_title = __('app.disable_training_after_completion'); }
                                elseif ($exam_lock_applied) { $lock_title = __('app.exam_locked_after_the_first_attempt'); }
                                elseif ($module_sequential_locked) { $lock_title = __('message.you_have_not_answered_all_questions'); }
                                else { $lock_title = __('message.you_have_not_answered_all_questions'); }
                            @endphp
                            <span class="tv-task-action {{ $action_class }}" style="opacity:.5;cursor:not-allowed;" title="{{ $lock_title }}">{{ $action_label }}</span>
                        @endif
                    </article>
                @endforeach
                @if (!count($tasks[$module->id]))
                    <article class="tv-task"><div class="tv-task-copy"><p class="tv-task-meta">{{ __('app.no_results_found') }}</p></div></article>
                @endif
            </div>
        </section>
        @php
            // Mise à jour du verrou séquentiel : les modules SUIVANTS ne seront
            // accessibles que si CE module (et tous les précédents) est terminé.
            $tv_prev_modules_done = $tv_prev_modules_done && $is_completed;
        @endphp
    @endforeach
@endforeach

@if (!count($user_training->track_records))
    <section class="tv-module"><div class="tv-task-list"><article class="tv-task"><div class="tv-task-copy"><p class="tv-task-meta">{{ __('app.no_results_found') }}</p></div></article></div></section>
@endif
