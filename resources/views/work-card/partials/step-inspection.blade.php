@php
    $questions = $questions ?? collect();
    $isSupervisor = $canEditSupervisorFields ?? false;
    $answers = $workCard?->inspectionAnswers ?? collect();
    $placeRows = old('places');
    if (! is_array($placeRows)) {
        $placeRows = $workCard?->places?->map(function ($place) {
            $time = (string) $place->visited_at;

            return [
                'place' => $place->place,
                'visited_at' => strlen($time) >= 5 ? substr($time, 0, 5) : $time,
                'initials' => $place->initials,
            ];
        })->all() ?? [];
    }
    $safeZone = old('safe_zone', $workCard?->safe_zone);
    $showSafeComment = $safeZone === \App\Models\WorkCards::FITNESS_NO;
@endphp

<h2 class="h5 my-3 pb-2 border-bottom border-3 border-danger">{{ __('work_card.inspection.title') }}</h2>

@if ($workCard === null)
    <p class="text-muted mb-0">{{ __('work_card.inspection.save_first') }}</p>
@else
    <form method="POST"
        action="{{ $isSupervisor
            ? route('work-card.update-inspection', ['locale' => app()->getLocale(), 'workCard' => $workCard])
            : route('work-card.update-inspection-worker', ['locale' => app()->getLocale(), 'workCard' => $workCard]) }}">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label" for="input-task-analyzed">{{ __('work_card.inspection.task_analyzed') }}</label>
                @if ($isSupervisor)
                    <p class="mb-0" id="input-task-analyzed">{{ filled($workCard->task_analyzed) ? $workCard->task_analyzed : __('work_card.form.pending') }}</p>
                @else
                    <textarea class="form-control" id="input-task-analyzed" name="task_analyzed" rows="3" required placeholder="{{ __('work_card.inspection.task_analyzed_placeholder') }}">{{ old('task_analyzed', $workCard->task_analyzed) }}</textarea>
                    @error('task_analyzed')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                @endif
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="input-task-observed">{{ __('work_card.inspection.task_observed') }}</label>
                @if ($isSupervisor)
                    <textarea class="form-control" id="input-task-observed" name="task_observed" rows="3" required placeholder="{{ __('work_card.inspection.task_observed_placeholder') }}">{{ old('task_observed', $workCard->task_observed) }}</textarea>
                    @error('task_observed')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                @else
                    <p class="mb-0" id="input-task-observed">{{ filled($workCard->task_observed) ? $workCard->task_observed : __('work_card.form.pending') }}</p>
                @endif
            </div>
        </div>

        <h3 class="h6 mt-4 mb-3">{{ __('work_card.inspection.risk_analysis') }}</h3>

        @forelse ($questions as $question)
            @include('work-card.partials.inspection-question', [
                'question' => $question,
                'number' => $loop->iteration,
                'workerAnswer' => $answers->first(fn ($answer) => (int) $answer->work_card_question_id === (int) $question->id && $answer->respondent === \App\Models\WorkCardInspectionAnswer::RESPONDENT_WORKER),
                'supervisorAnswer' => $answers->first(fn ($answer) => (int) $answer->work_card_question_id === (int) $question->id && $answer->respondent === \App\Models\WorkCardInspectionAnswer::RESPONDENT_SUPERVISOR),
                'isSupervisor' => $isSupervisor,
            ])
        @empty
            <p class="text-muted">{{ __('work_card.inspection.empty_questions') }}</p>
        @endforelse

        @if ($isSupervisor)
            <h3 class="h6 mt-4 mb-3">{{ __('work_card.inspection.safe_zone') }}</h3>
            <div data-safe-zone data-choice-feedback-root data-comment-trigger="no" data-highlighted="0">
                @include('work-card.partials.yn-choice', [
                    'name' => 'safe_zone',
                    'id' => 'safe-zone',
                    'aria' => __('work_card.inspection.safe_zone'),
                    'selected' => $safeZone,
                    'feedback' => true,
                    'nonConform' => $showSafeComment,
                ])
                @error('safe_zone')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
                @include('work-card.partials.choice-feedback', [
                    'show' => in_array((string) $safeZone, [\App\Models\WorkCards::FITNESS_YES, \App\Models\WorkCards::FITNESS_NO], true),
                    'nonConform' => $showSafeComment,
                ])
                <div class="mt-2 {{ $showSafeComment ? '' : 'd-none' }}" data-safe-zone-comment>
                    <label class="form-label" for="safe-zone-comment">{{ __('work_card.inspection.safe_zone_comment') }}</label>
                    <textarea class="form-control" id="safe-zone-comment" name="safe_zone_comment" rows="2" placeholder="{{ __('work_card.inspection.comment_placeholder') }}">{{ old('safe_zone_comment', $workCard->safe_zone_comment) }}</textarea>
                    @error('safe_zone_comment')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @elseif (filled($workCard->safe_zone))
            <h3 class="h6 mt-4 mb-3">{{ __('work_card.inspection.safe_zone') }}</h3>
            <p class="mb-1">
                {{ $workCard->safe_zone === \App\Models\WorkCards::FITNESS_YES ? __('app.yes') : __('app.no') }}
            </p>
            @if (filled($workCard->safe_zone_comment))
                <p class="mb-0">{{ $workCard->safe_zone_comment }}</p>
            @endif
        @endif

        <h3 class="h6 mt-4 mb-3">{{ __('work_card.inspection.places_title') }}</h3>

        @if ($isSupervisor)
            @if ($workCard->places->isEmpty())
                <p class="text-muted">{{ __('work_card.inspection.empty_places') }}</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">{{ __('work_card.inspection.place') }}</th>
                                <th scope="col">{{ __('work_card.inspection.time') }}</th>
                                <th scope="col">{{ __('work_card.inspection.initials') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($workCard->places as $place)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $place->place }}</td>
                                    <td>{{ strlen((string) $place->visited_at) >= 5 ? substr((string) $place->visited_at, 0, 5) : $place->visited_at }}</td>
                                    <td>{{ $place->initials ?: __('work_card.form.pending') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @else
            <div id="inspection-places" class="d-flex flex-column gap-3">
                @foreach ($placeRows as $index => $place)
                    <div class="row g-2 align-items-end" data-place-row>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="place-{{ $index }}">{{ __('work_card.inspection.place') }}</label>
                            <input type="text" class="form-control" id="place-{{ $index }}" name="places[{{ $index }}][place]" value="{{ $place['place'] ?? '' }}" maxlength="255">
                            @error('places.'.$index.'.place')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-8 col-md-3">
                            <label class="form-label" for="place-time-{{ $index }}">{{ __('work_card.inspection.time') }}</label>
                            <input type="time" class="form-control" id="place-time-{{ $index }}" name="places[{{ $index }}][visited_at]" value="{{ $place['visited_at'] ?? '' }}">
                            @error('places.'.$index.'.visited_at')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-4 col-md-3">
                            <div class="form-label d-none d-md-block">&nbsp;</div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="small text-muted">{{ $place['initials'] ?? '' }}</span>
                                <button type="button" class="btn btn-outline-danger" data-remove-place aria-label="{{ __('work_card.inspection.remove_place') }}">
                                    <iconify-icon icon="tabler:trash"></iconify-icon>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($placeRows === [])
                <p class="text-muted" id="inspection-places-empty">{{ __('work_card.inspection.empty_places') }}</p>
            @endif
            <button type="button" class="btn btn-outline-primary mt-3" id="inspection-add-place">
                <iconify-icon icon="tabler:plus"></iconify-icon>
                <span class="ms-2">{{ __('work_card.inspection.add_place') }}</span>
            </button>
        @endif

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
        </div>
    </form>

    @if (! $isSupervisor)
        <template id="inspection-place-template">
            <div class="row g-2 align-items-end" data-place-row>
                <div class="col-12 col-md-6">
                    <label class="form-label">{{ __('work_card.inspection.place') }}</label>
                    <input type="text" class="form-control" data-place-name="place" maxlength="255">
                </div>
                <div class="col-8 col-md-3">
                    <label class="form-label">{{ __('work_card.inspection.time') }}</label>
                    <input type="time" class="form-control" data-place-name="visited_at">
                </div>
                <div class="col-4 col-md-3">
                    <div class="form-label d-none d-md-block">&nbsp;</div>
                    <button type="button" class="btn btn-outline-danger" data-remove-place aria-label="{{ __('work_card.inspection.remove_place') }}">
                        <iconify-icon icon="tabler:trash"></iconify-icon>
                    </button>
                </div>
            </div>
        </template>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const list = document.getElementById('inspection-places');
                const empty = document.getElementById('inspection-places-empty');
                const template = document.getElementById('inspection-place-template');
                const addButton = document.getElementById('inspection-add-place');
                if (!list || !template || !addButton) {
                    return;
                }

                function reindex() {
                    const rows = list.querySelectorAll('[data-place-row]');
                    rows.forEach(function (row, index) {
                        row.querySelectorAll('[data-place-name], [name^="places["]').forEach(function (input) {
                            const field = input.getAttribute('data-place-name') || (input.name.includes('[place]') ? 'place' : 'visited_at');
                            input.name = 'places[' + index + '][' + field + ']';
                            input.id = 'place-' + field + '-' + index;
                        });
                    });
                    if (empty) {
                        empty.classList.toggle('d-none', rows.length > 0);
                    }
                }

                addButton.addEventListener('click', function () {
                    list.appendChild(template.content.cloneNode(true));
                    reindex();
                });

                list.addEventListener('click', function (event) {
                    const button = event.target.closest('[data-remove-place]');
                    if (!button) {
                        return;
                    }
                    button.closest('[data-place-row]')?.remove();
                    reindex();
                });
            });
        </script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const messages = {
                conform: @json(__('work_card.inspection.conformity_confirmed')),
                nonConform: @json(__('work_card.inspection.non_conformity')),
                critical: @json(__('work_card.inspection.non_conformity_critical')),
            };

            document.querySelectorAll('[data-choice-feedback-root]').forEach(function (root) {
                const sync = function () {
                    const trigger = root.dataset.commentTrigger || 'none';
                    const critical = root.dataset.highlighted === '1';
                    const selected = root.querySelector('input[type="radio"]:checked');
                    const value = selected ? selected.value : '';
                    const nonConform = (trigger === 'yes' && value === 'oui') || (trigger === 'no' && value === 'non');
                    const answered = value === 'oui' || value === 'non';

                    root.querySelectorAll('[data-yn-choice]').forEach(function (label) {
                        label.classList.remove('btn-outline-success', 'btn-outline-danger');
                        label.classList.add('btn-outline-muted');
                    });

                    if (selected && answered) {
                        const label = root.querySelector('label[for="' + CSS.escape(selected.id) + '"]');
                        if (label) {
                            label.classList.remove('btn-outline-muted');
                            label.classList.add(nonConform ? 'btn-outline-danger' : 'btn-outline-success');
                        }
                    }

                    const message = root.querySelector('[data-choice-feedback]');
                    if (message) {
                        message.classList.remove('text-success', 'text-danger', 'd-none');
                        if (!answered) {
                            message.textContent = '';
                            message.classList.add('d-none', 'text-success');
                        } else if (nonConform && critical) {
                            message.textContent = messages.critical;
                            message.classList.add('text-danger');
                        } else if (nonConform) {
                            message.textContent = messages.nonConform;
                            message.classList.add('text-danger');
                        } else {
                            message.textContent = messages.conform;
                            message.classList.add('text-success');
                        }
                    }

                    const comment = root.querySelector('[data-inspection-comment], [data-safe-zone-comment]');
                    if (comment) {
                        comment.classList.toggle('d-none', !nonConform);
                    }
                };

                root.addEventListener('change', sync);
                sync();
            });
        });
    </script>
@endif
