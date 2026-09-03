@extends('layouts.app-bo')
@section('title', __('app.lockout_management'))
    <style>
        .bg-color-draft {
            background-color: #d5cea9;
        }
        .bg-color-writed {
            background-color: #0074ba;
            color: #fff;
        }
        .bg-color-writed h3 {
            color: #fff !important;
        }
        .bg-color-verified {
            background-color: #f0ec26;
            color: #fff;
        }
        .bg-color-verified h3 {
            color: #000000 !important;
        }
        .bg-color-approved {
            background-color: #23c260;
            color: #fff;
        }
        .bg-color-approved h3 {
            color: #fff !important;
        }

        td.note-label-full,
        .note-label-full {
            white-space: normal !important;
        }

        .note-label-full {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .note-label-line {
            display: block !important;
            width: 100%;
            white-space: normal !important;
        }

        .note-label-content p,
        .note-label-line p {
            display: inline;
            margin: 0;
        }
    </style>
@section('content')

    <div class="main-content container-fluid">
        <section class="section">
            <div class="card" id="training-demand">
                <div class="card-body">
                    <div class="d-md-flex align-items-center justify-content-between">
                        <div class="mb-4 mb-md-0">
                            <h4 class="card-title">
                                <iconify-icon icon="material-symbols-light:flowsheet-outline"></iconify-icon>
                                {{ __("lockouts.lockout_configuration") }}
                            </h4>
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-6 mb-2">
                            <a href="{{ route('lockouts.print', [$locale, 'lockout' => $lockout]) }}" class="text-primary check" title="{{ __('app.button.title.print') }}">
                                <i class="ti ti-printer fs-5 text-success"></i>
                            </a>
                            <a href="{{ route('lockouts.index', [$locale]) }}" class="btn btn-success d-flex align-items-center gap-1 fs-3 py-2 px-9">
                                <iconify-icon icon="tabler:arrow-left"></iconify-icon>
                                {{ __("app.back") }}
                            </a>
                        </div>
                    </div>
                    <div class="{{ $setting->table_div_class }}">
                        @include('lockouts.configure.content')
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
