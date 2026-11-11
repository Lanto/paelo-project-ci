@php
    $isSupervisor = $canEditSupervisorFields ?? false;
    $questions = collect($questions ?? [])->values();
    $tasks = collect($workCard?->tasks ?? [])->values();
    $rules = collect($rules ?? [])->values();
    $risks = collect($risks ?? [])->values();
    $controlWays = collect($controlWays ?? [])->values();
    $exchanges = old('exchanges', $workCard?->exchanges);
    $comment = old('exchanges_comment', $workCard?->exchanges_comment);
    $selectedRule = old('rule_id', $workCard?->rule_id);
    $planOnSite = old('plan_on_site', $workCard?->plan_on_site ?? \App\Models\WorkCards::PLAN_ON_SITE_NA);
    $selectedRuleName = $rules->first(fn ($rule) => (string) $rule->id === (string) $selectedRule)?->name;

    $rows = old('lines');
    if (! is_array($rows)) {
        $rows = $workCard?->planningLines?->map(fn ($line) => [
            'task_id' => $line->work_card_task_id,
            'question_id' => $line->work_card_question_id,
            'risk_id' => $line->risk_id,
            'control_way_id' => $line->control_way_id,
            'control_way_name' => '',
            'task_number' => $line->task_number,
            'question_number' => $line->question_number,
            'risk_name' => $line->risk_name,
            'control_name' => $line->control_way_name,
        ])->all() ?? [];
    }
    if ($rows === []) {
        $rows = [[]];
    }

    $lineErrors = collect($errors->getMessages())
        ->filter(fn ($messages, $key) => $key === 'lines' || str_starts_with((string) $key, 'lines.'))
        ->flatten();

    $ynLabel = function (?string $value): string {
        return match ($value) {
            \App\Models\WorkCards::FITNESS_YES => __('app.yes'),
            \App\Models\WorkCards::FITNESS_NO => __('app.no'),
            \App\Models\WorkCards::PLAN_ON_SITE_NA => __('work_card.form.na'),
            default => __('work_card.form.pending'),
        };
    };
@endphp

<h2 class="h5 my-3 pb-2 border-bottom border-3 border-primary">{{ __('work_card.planning.title') }}</h2>

@if ($workCard === null)
    <p class="text-muted mb-0">{{ __('work_card.planning.save_first') }}</p>
@else
    @if ($isSupervisor)
        <form method="POST" action="{{ route('work-card.update-planning', ['locale' => app()->getLocale(), 'workCard' => $workCard]) }}">
            @csrf
            @method('PUT')
    @endif

    <div class="mb-3">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-2">
            <label for="input-exchanges" class="form-label mb-0">{{ __('work_card.planning.exchanges') }}</label>
            @if ($isSupervisor)
                @include('work-card.partials.yn-choice', [
                    'name' => 'exchanges',
                    'id' => 'exchanges',
                    'aria' => __('work_card.planning.exchanges'),
                    'selected' => $exchanges,
                ])
            @else
                <p class="mb-0">{{ $ynLabel($exchanges) }}</p>
            @endif
        </div>
        @error('exchanges')
            <div class="text-danger small mb-1">{{ $message }}</div>
        @enderror
        @if ($isSupervisor)
            <textarea class="form-control" id="input-exchanges" name="exchanges_comment" rows="2" placeholder="{{ __('work_card.planning.exchanges_placeholder') }}">{{ $comment }}</textarea>
        @else
            <p class="mb-0" id="input-exchanges">{{ filled($comment) ? $comment : __('work_card.form.pending') }}</p>
        @endif
        @error('exchanges_comment')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-6">
            <label for="input-gold-rule" class="form-label">{{ __('work_card.planning.gold_rule') }}</label>
            @if ($isSupervisor)
                <select class="form-select" id="input-gold-rule" name="rule_id">
                    <option value="">{{ __('work_card.planning.choose_gold_rule') }}</option>
                    @foreach ($rules as $rule)
                        <option value="{{ $rule->id }}" @selected((string) $selectedRule === (string) $rule->id)>{{ $rule->name }}</option>
                    @endforeach
                </select>
            @else
                <p class="mb-0" id="input-gold-rule">{{ $selectedRuleName ?: __('work_card.form.pending') }}</p>
            @endif
            @error('rule_id')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12 col-md-6">
            <label class="form-label d-block">{{ __('work_card.planning.plan_on_site') }}</label>
            @if ($isSupervisor)
                @include('work-card.partials.yn-choice', [
                    'name' => 'plan_on_site',
                    'id' => 'plan-on-site',
                    'aria' => __('work_card.planning.plan_on_site'),
                    'withNa' => true,
                    'selected' => $planOnSite,
                ])
            @else
                <p class="mb-0">{{ $ynLabel($planOnSite) }}</p>
            @endif
            @error('plan_on_site')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

    @if ($isSupervisor)
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
        </div>
        </form>
    @endif

    <p class="text-muted small mb-2">{{ __('work_card.planning.legend') }}</p>

    @if ($lineErrors->isNotEmpty())
        <div class="text-danger small mb-2">{{ $lineErrors->first() }}</div>
    @endif

    @if ($isSupervisor)
        @if ($workCard->planningLines->isEmpty())
            <p class="text-muted">{{ __('work_card.planning.empty_rows') }}</p>
        @else
            <div class="table-responsive mb-4">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('work_card.planning.task_number') }}</th>
                            <th scope="col">{{ __('work_card.planning.risk_number') }}</th>
                            <th scope="col" class="table-danger">{{ __('work_card.risks.title') }}</th>
                            <th scope="col" class="table-success">{{ __('work_card.control-ways.title') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($workCard->planningLines as $line)
                            <tr>
                                <td>T{{ $line->task_number }}</td>
                                <td>R{{ $line->question_number }}</td>
                                <td>{{ $line->risk_name }}</td>
                                <td>{{ $line->control_way_name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @else
        <form method="POST" action="{{ route('work-card.update-planning-worker', ['locale' => app()->getLocale(), 'workCard' => $workCard]) }}">
            @csrf
            @method('PUT')

            <div id="planif-rows" class="d-flex flex-column gap-3">
                @foreach ($rows as $index => $row)
                    @php
                        $controlName = trim((string) ($row['control_way_name'] ?? ''));
                        $controlValue = $controlName !== '' ? 'autre' : ($row['control_way_id'] ?? '');
                    @endphp
                    <div class="row g-2 align-items-end" data-planif-row>
                        <div class="col-12 col-md-6 col-lg-3">
                            <label class="form-label" for="planif-task-{{ $index }}">{{ __('work_card.planning.task_number') }}</label>
                            <select class="form-select" id="planif-task-{{ $index }}" data-planif-name="task_id" name="lines[{{ $index }}][task_id]">
                                <option value="">{{ __('work_card.planning.choose') }}</option>
                                @foreach ($tasks as $task)
                                    <option value="{{ $task->id }}" @selected((string) ($row['task_id'] ?? '') === (string) $task->id)>T{{ $loop->iteration }} - {{ $task->description }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <label class="form-label" for="planif-question-{{ $index }}">{{ __('work_card.planning.risk_number') }}</label>
                            <select class="form-select" id="planif-question-{{ $index }}" data-planif-name="question_id" name="lines[{{ $index }}][question_id]">
                                <option value="">{{ __('work_card.planning.choose') }}</option>
                                @foreach ($questions as $question)
                                    <option value="{{ $question->id }}" @selected((string) ($row['question_id'] ?? '') === (string) $question->id)>R{{ $loop->iteration }} - {{ $question->label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <label class="form-label" for="planif-risk-{{ $index }}">{{ __('work_card.risks.title') }}</label>
                            <select class="form-select" id="planif-risk-{{ $index }}" data-planif-name="risk_id" name="lines[{{ $index }}][risk_id]">
                                <option value="">{{ __('work_card.planning.choose') }}</option>
                                @foreach ($risks as $risk)
                                    <option value="{{ $risk->id }}" @selected((string) ($row['risk_id'] ?? '') === (string) $risk->id)>{{ $risk->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3">
                            <label class="form-label" for="planif-control-{{ $index }}">{{ __('work_card.control-ways.title') }}</label>
                            <div class="d-flex align-items-start gap-2">
                                <div class="flex-grow-1">
                                    <select class="form-select" id="planif-control-{{ $index }}" data-planif-name="control_way_id" data-control-select name="lines[{{ $index }}][control_way_id]">
                                        <option value="">{{ __('work_card.planning.choose') }}</option>
                                        @foreach ($controlWays as $way)
                                            <option value="{{ $way->id }}" @selected((string) $controlValue === (string) $way->id)>{{ $way->name }}</option>
                                        @endforeach
                                        <option value="autre" @selected($controlValue === 'autre')>{{ __('work_card.planning.other') }}</option>
                                    </select>
                                    <input type="text" class="form-control mt-2 {{ $controlName === '' ? 'd-none' : '' }}" data-planif-name="control_way_name" data-control-name name="lines[{{ $index }}][control_way_name]" value="{{ $controlName }}" placeholder="{{ __('work_card.planning.specify') }}" maxlength="255">
                                </div>
                                <button type="button" class="btn btn-outline-danger" data-remove-row aria-label="{{ __('app.delete') }}">
                                    <iconify-icon icon="tabler:trash"></iconify-icon>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="button" class="btn btn-outline-primary mt-3" id="planif-add-row">
                <iconify-icon icon="tabler:plus"></iconify-icon>
                <span class="ms-2">{{ __('work_card.planning.add_row') }}</span>
            </button>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
            </div>
        </form>

        <template id="planif-row-template">
            <div class="row g-2 align-items-end" data-planif-row>
                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label">{{ __('work_card.planning.task_number') }}</label>
                    <select class="form-select" data-planif-name="task_id">
                        <option value="">{{ __('work_card.planning.choose') }}</option>
                        @foreach ($tasks as $task)
                            <option value="{{ $task->id }}">T{{ $loop->iteration }} - {{ $task->description }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label">{{ __('work_card.planning.risk_number') }}</label>
                    <select class="form-select" data-planif-name="question_id">
                        <option value="">{{ __('work_card.planning.choose') }}</option>
                        @foreach ($questions as $question)
                            <option value="{{ $question->id }}">R{{ $loop->iteration }} - {{ $question->label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label">{{ __('work_card.risks.title') }}</label>
                    <select class="form-select" data-planif-name="risk_id">
                        <option value="">{{ __('work_card.planning.choose') }}</option>
                        @foreach ($risks as $risk)
                            <option value="{{ $risk->id }}">{{ $risk->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label class="form-label">{{ __('work_card.control-ways.title') }}</label>
                    <div class="d-flex align-items-start gap-2">
                        <div class="flex-grow-1">
                            <select class="form-select" data-planif-name="control_way_id" data-control-select>
                                <option value="">{{ __('work_card.planning.choose') }}</option>
                                @foreach ($controlWays as $way)
                                    <option value="{{ $way->id }}">{{ $way->name }}</option>
                                @endforeach
                                <option value="autre">{{ __('work_card.planning.other') }}</option>
                            </select>
                            <input type="text" class="form-control mt-2 d-none" data-planif-name="control_way_name" data-control-name value="" placeholder="{{ __('work_card.planning.specify') }}" maxlength="255">
                        </div>
                        <button type="button" class="btn btn-outline-danger" data-remove-row aria-label="{{ __('app.delete') }}">
                            <iconify-icon icon="tabler:trash"></iconify-icon>
                        </button>
                    </div>
                </div>
            </div>
        </template>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const list = document.getElementById('planif-rows');
                const template = document.getElementById('planif-row-template');
                const addButton = document.getElementById('planif-add-row');
                if (!list || !template || !addButton) {
                    return;
                }

                function syncControl(select) {
                    const name = select.parentElement.querySelector('[data-control-name]');
                    const isOther = select.value === 'autre';
                    name?.classList.toggle('d-none', !isOther);
                    if (!isOther && name) {
                        name.value = '';
                    }
                }

                function reindex() {
                    list.querySelectorAll('[data-planif-row]').forEach(function (row, index) {
                        row.querySelectorAll('[data-planif-name]').forEach(function (field) {
                            const key = field.getAttribute('data-planif-name');
                            field.name = 'lines[' + index + '][' + key + ']';
                            field.id = 'planif-' + key + '-' + index;
                        });
                    });
                }

                list.querySelectorAll('[data-control-select]').forEach(syncControl);
                list.addEventListener('change', function (event) {
                    if (event.target.matches('[data-control-select]')) {
                        syncControl(event.target);
                    }
                });
                addButton.addEventListener('click', function () {
                    list.appendChild(template.content.cloneNode(true));
                    reindex();
                });
                list.addEventListener('click', function (event) {
                    const button = event.target.closest('[data-remove-row]');
                    if (!button) {
                        return;
                    }
                    button.closest('[data-planif-row]')?.remove();
                    reindex();
                });
                reindex();
            });
        </script>
    @endif
@endif
