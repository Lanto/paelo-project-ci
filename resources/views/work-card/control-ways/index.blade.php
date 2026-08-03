@extends('work-card.base')

@section('title', __('work_card.control-ways.title'))

@section('work-card-content')
@include('work-card.partials.header', [
    'title' => __('work_card.control-ways.title'),
    'counter' => __('work_card.control-ways.count', ['count' => $controlWays->total()]),
    'icon' => 'tabler:route-square',
])

    <div class="row px-3 mb-3">
        <div class="col text-end">
            <a href="{{ route('work-card.control-ways.create', ['locale' => app()->getLocale()]) }}" class="btn btn-primary">
                <iconify-icon icon="tabler:plus"></iconify-icon> <span
                    class="d-none d-md-inline ms-2">{{ __('work_card.control-ways.create') }}</span>
            </a>
            <a href="{{ route('work-card.index', app()->getLocale()) }}" class="btn btn-secondary">
                <iconify-icon icon="tabler:arrow-left"></iconify-icon> <span
                    class="d-none d-md-inline ms-2">{{ __('app.back') }}</span>
            </a>
        </div>
    </div>

    <div class="row px-3 mb-3">
        <div class="accordion" id="search-advanced">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button collapsed {{ request()->has('name') ? 'show' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                        aria-expanded="true" aria-controls="collapseOne">
                        {{ __('app.search') }}
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse {{ request()->has('name') ? 'show' : '' }}" aria-labelledby="headingOne"
                    data-bs-parent="search-advanced">
                    <div class="accordion-body">
                        <form method="GET" class="row g-3 align-items-end">
                            <div class="col-12 col-md-6 col-lg-8">
                                <label for="name" class="form-label">{{ __('app.name') }}</label>
                                <input type="text" name="name" id="name" value="{{ request('name') }}"
                                    class="form-control" placeholder="{{ __('work_card.control-ways.name') }}">
                            </div>
                            <div class="col-12 col-md-6 col-lg-4 text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter"></i> {{ __('app.filter') }}
                                </button>
                                <a href="{{ route('work-card.control-ways.index', app()->getLocale()) }}" class="btn btn-link">
                                    {{ __('app.reset') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row px-3">
        <div class="col-12">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th width="60%">{{ __('app.name') }}</th>
                        <th class="text-center">{{ __('app.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($controlWays as $controlWay)
                        <tr>
                            <td>{{ $controlWay->name }}</td>
                            <td class="text-center">
                                <a href="{{ route('work-card.control-ways.edit', ['locale' => app()->getLocale(), 'controlWay' => $controlWay]) }}"
                                    class="btn btn-primary">
                                    <iconify-icon icon="tabler:edit"></iconify-icon> <span
                                        class="d-none d-md-inline ms-2">{{ __('app.edit') }}</span>
                                </a>
                                @php
                                    $action = route('work-card.control-ways.destroy', ['locale' => app()->getLocale(), 'controlWay' => $controlWay]);
                                    $id = $controlWay->id;
                                    $name = $controlWay->name;
                                    $content = __('Voulez-vous vraiment supprimer le matériel "') . $name . __('" ?');
                                    $message_question = __('message.confirmation_delete_item');
                                    $message_warning = '';
                                @endphp
                                <a href="javascript:void(0)"
                                onclick="set_data_delete('{{ $action }}', '{{ $id }}', '{{ addslashes($name) }}', '{{ $message_warning }}', '{{ $message_question }}')"
                                data-bs-toggle="modal"
                                data-bs-target="#modal-dialog-delete"
                                class="btn btn-danger">
                                 <iconify-icon icon="tabler:trash"></iconify-icon>
                                 <span class="d-none d-md-inline ms-2">{{ __('app.delete') }}</span>
                             </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center">{{ __('work_card.control-ways.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="text-end">
                            {{ $controlWays->links() }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
