@extends('work-card.base')

@section('title', __('work_card.questions.title'))

@section('work-card-content')
@include('work-card.partials.header', [
    'title' => __('work_card.questions.title'),
    'counter' => __('work_card.questions.count', ['count' => $questions->total()]),
    'icon' => 'tabler:list-check',
])

    <div class="row px-3 mb-3">
        <div class="col-12 d-flex flex-column flex-md-row gap-2 justify-content-md-end">
            <a href="{{ route('work-card.questions.create', ['locale' => app()->getLocale()]) }}" class="btn btn-primary">
                <iconify-icon icon="tabler:plus"></iconify-icon>
                <span class="d-none d-md-inline ms-2">{{ __('work_card.questions.create') }}</span>
            </a>
            <a href="{{ route('work-card.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary">
                <iconify-icon icon="tabler:arrow-left"></iconify-icon>
                <span class="d-none d-md-inline ms-2">{{ __('app.back') }}</span>
            </a>
        </div>
    </div>

    <div class="row px-3 mb-3">
        <div class="accordion" id="search-advanced">
            <div class="accordion-item">
                <h2 class="accordion-header" id="questions-search-heading">
                    <button class="accordion-button {{ request()->filled('label') || request()->filled('department_id') ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#questions-search" aria-expanded="{{ request()->filled('label') || request()->filled('department_id') ? 'true' : 'false' }}" aria-controls="questions-search">
                        {{ __('app.search') }}
                    </button>
                </h2>
                <div id="questions-search" class="accordion-collapse collapse {{ request()->filled('label') || request()->filled('department_id') ? 'show' : '' }}" aria-labelledby="questions-search-heading" data-bs-parent="#search-advanced">
                    <div class="accordion-body">
                        <form method="GET" class="row g-3 align-items-end">
                            <div class="col-12 col-md-6">
                                <label for="label" class="form-label">{{ __('work_card.questions.label') }}</label>
                                <input type="text" name="label" id="label" value="{{ request('label') }}" class="form-control">
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="department_id" class="form-label">{{ __('work_card.questions.department') }}</label>
                                <select name="department_id" id="department_id" class="form-select">
                                    <option value="">{{ __('work_card.questions.all_departments') }}</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}" @selected((string) request('department_id') === (string) $department->id)>{{ $department->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if (request()->filled('sort'))
                                <input type="hidden" name="sort" value="{{ request('sort') }}">
                                <input type="hidden" name="dir" value="{{ request('dir') }}">
                            @endif
                            <div class="col-12 text-md-end">
                                <button type="submit" class="btn btn-primary">{{ __('app.filter') }}</button>
                                <a href="{{ route('work-card.questions.index', ['locale' => app()->getLocale()]) }}" class="btn btn-link">{{ __('app.reset') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row px-3">
        <div class="col-12">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>
                                <a href="{{ route('work-card.questions.index', array_merge(request()->except('page'), ['locale' => app()->getLocale(), 'sort' => 'position', 'dir' => $sort === 'position' && $dir === 'asc' ? 'desc' : 'asc'])) }}">{{ __('work_card.questions.position') }}</a>
                            </th>
                            <th>
                                <a href="{{ route('work-card.questions.index', array_merge(request()->except('page'), ['locale' => app()->getLocale(), 'sort' => 'label', 'dir' => $sort === 'label' && $dir === 'asc' ? 'desc' : 'asc'])) }}">{{ __('work_card.questions.label') }}</a>
                            </th>
                            <th class="d-none d-md-table-cell">{{ __('work_card.questions.department') }}</th>
                            <th class="d-none d-md-table-cell">{{ __('work_card.questions.type') }}</th>
                            <th class="text-center">{{ __('app.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($questions as $question)
                            <tr>
                                <td>{{ $question->position }}</td>
                                <td class="{{ $question->is_highlighted ? 'fw-semibold' : '' }}">{{ $question->label }}</td>
                                <td class="d-none d-md-table-cell">{{ $question->department?->name }}</td>
                                <td class="d-none d-md-table-cell">{{ $question->type === \App\Models\WorkCardQuestion::TYPE_TEXT ? __('work_card.questions.type_text') : __('work_card.questions.type_yes_no') }}</td>
                                <td class="text-center">
                                    <div class="d-flex flex-wrap justify-content-center gap-2">
                                        <form method="POST" action="{{ route('work-card.questions.move', array_merge(['locale' => app()->getLocale(), 'question' => $question], request()->except('page'))) }}">
                                            @csrf
                                            <input type="hidden" name="direction" value="up">
                                            <button type="submit" class="btn btn-outline-secondary" aria-label="{{ __('work_card.questions.move_up') }}">
                                                <iconify-icon icon="tabler:arrow-up"></iconify-icon>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('work-card.questions.move', array_merge(['locale' => app()->getLocale(), 'question' => $question], request()->except('page'))) }}">
                                            @csrf
                                            <input type="hidden" name="direction" value="down">
                                            <button type="submit" class="btn btn-outline-secondary" aria-label="{{ __('work_card.questions.move_down') }}">
                                                <iconify-icon icon="tabler:arrow-down"></iconify-icon>
                                            </button>
                                        </form>
                                        <a href="{{ route('work-card.questions.edit', ['locale' => app()->getLocale(), 'question' => $question]) }}" class="btn btn-primary">
                                            <iconify-icon icon="tabler:edit"></iconify-icon>
                                            <span class="d-none d-md-inline ms-2">{{ __('app.edit') }}</span>
                                        </a>
                                        @php
                                            $action = route('work-card.questions.destroy', ['locale' => app()->getLocale(), 'question' => $question]);
                                            $message_question = __('message.confirmation_delete_item');
                                            $questionLabel = str_replace(["\r", "\n"], ' ', $question->label);
                                        @endphp
                                        <a href="javascript:void(0)"
                                            onclick="set_data_delete('{{ $action }}', '{{ $question->id }}', '{{ addslashes($questionLabel) }}', '', '{{ $message_question }}')"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modal-dialog-delete"
                                            class="btn btn-danger">
                                            <iconify-icon icon="tabler:trash"></iconify-icon>
                                            <span class="d-none d-md-inline ms-2">{{ __('app.delete') }}</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">{{ __('work_card.questions.empty') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $questions->links() }}
        </div>
    </div>
@endsection
