{{-- Liste des modules (catégorie LMS) — rendu "accordéon" façon maquette PAELO.
     Toute la logique métier (états, liens démarrer/examen/randomize) est conservée. --}}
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

            // Déterminer l'état du module pour le style (done / current / todo)
            $module_passed = $is_completed && ($module->type != 'Exam' || $score >= $passing_threshold);
            // Le module est "en cours" si l'une de ses tâches est la tâche active courante
            $module_is_current = false;
            foreach ($tasks[$module->id] as $t) {
                if ($track_records[$module->id][$t->id]->id == $track_record_id_here) {
                    $module_is_current = true;
                }
            }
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
                </span>
                <span class="tv-module-state">
                    <span class="tv-status {{ $mod_status_class }}">{{ $mod_status_label }}</span>
                    @if ($module->type == 'Exam' && $module_passed)
                        <span class="tv-status done">{{ $score }}%</span>
                    @endif
                    <span class="tv-chevron">⌄</span>
                </span>
            </button>

            <div class="tv-task-list">
                @foreach ($tasks[$module->id] as $i => $task)
                    @php
                        $track_record = $track_records[$module->id][$task->id];
                        $is_task_done = $track_record->answer_points > 0 && $track_record->module->type != 'Exam';
                        $is_task_current = $track_record->id == $track_record_id_here;
                        if ($is_task_done) { $task_state = 'done'; }
                        elseif ($is_task_current) { $task_state = 'current'; }
                        else { $task_state = 'todo'; }

                        // Déterminer le lien d'action réel (démarrer / examen / randomize / revoir)
                        $action_url = null; $action_label = __('app.start'); $action_class = 'start';
                        if ($is_task_done) {
                            // Tâche terminée -> bouton "Revoir" vers la revue du module
                            $action_url = route('track-record.review', [$locale, $user_training->id, $module->id]);
                            $action_label = __('app.review'); $action_class = 'done';
                        } elseif ($track_record->module->type == 'Exam') {
                            if ($theory_completed) {
                                if ($user_training->training->randomize && $user_training->training->exam_locked) {
                                    if (!$is_completed || ($is_validated && !$user_training->training->disable)) {
                                        if (!$user_training_module || !$user_training_module->completion_date) {
                                            $action_url = route('track-record.randomize', [$locale, $track_record->id]);
                                        }
                                    }
                                    if ($exam_attempt && $user_training->training->exam_locked == 0) {
                                        $action_url = route('track-record.randomize', [$locale, $track_record->id]);
                                    }
                                } else {
                                    if ($exam_attempt && $user_training->training->exam_locked == 0) {
                                        $action_url = route('track-record.exam', [$locale, $track_record->id]);
                                    } elseif ($track_record->answer_points == -1) {
                                        if (!$user_training->training->disable || !$is_completed) {
                                            $action_url = route('track-record.exam', [$locale, $track_record->id]);
                                        }
                                    }
                                }
                            }
                        } else {
                            if (!$user_training->training->disable || !$is_completed) {
                                $action_url = route('track-record.exam', [$locale, $track_record->id]);
                            }
                            if ($is_task_current) { $action_label = __('app.continue'); $action_class = 'current'; }
                        }
                    @endphp
                    <article class="tv-task {{ $is_task_current ? 'is-active' : '' }}">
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
                            <span class="tv-task-action {{ $action_class }}" style="opacity:.6;cursor:default;">{{ $action_label }}</span>
                        @endif
                    </article>
                @endforeach
                @if (!count($tasks[$module->id]))
                    <article class="tv-task"><div class="tv-task-copy"><p class="tv-task-meta">{{ __('app.no_results_found') }}</p></div></article>
                @endif
            </div>
        </section>
    @endforeach
@endforeach

@if (!count($user_training->track_records))
    <section class="tv-module"><div class="tv-task-list"><article class="tv-task"><div class="tv-task-copy"><p class="tv-task-meta">{{ __('app.no_results_found') }}</p></div></article></div></section>
@endif
