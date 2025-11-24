@extends('layouts.app-pdf')
@section('title', $title)
@php
    if (!function_exists('userFormPrintImageSrc')) {
        function userFormPrintImageSrc($value) {
            if (!$value) {
                return null;
            }
            if (strpos($value, 'data:image') === 0) {
                return $value;
            }

            $candidatePaths = [];

            if (filter_var($value, FILTER_VALIDATE_URL)) {
                $parsedPath = parse_url($value, PHP_URL_PATH);
                if ($parsedPath) {
                    $candidatePaths[] = public_path($parsedPath);
                }
            }

            $clean = ltrim($value, '/');
            $candidatePaths[] = public_path($clean);

            if (strpos($clean, 'storage/') === 0) {
                $candidatePaths[] = storage_path('app/public/' . substr($clean, strlen('storage/')));
            } else {
                $candidatePaths[] = storage_path('app/public/' . $clean);
            }

            foreach ($candidatePaths as $path) {
                if ($path && file_exists($path)) {
                    $mime = mime_content_type($path) ?: 'image/png';
                    $base64 = base64_encode(file_get_contents($path));
                    return "data:$mime;base64,$base64";
                }
            }

            return $value;
        }
    }
@endphp
@section('content')
<style>
    body {
        font-family: 'Inter', Arial, sans-serif;
        color: #1f2933;
        background-color: #f4f6fb;
        margin: 0;
    }
    .print-wrapper {
        padding: 25px 35px 40px;
    }
    .print-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.12);
        overflow: hidden;
        border: 1px solid rgba(99, 102, 241, 0.15);
    }
    .print-card__header {
        background: radial-gradient(circle at top, #7f7cff, #5d5fef);
        color: #fff;
        padding: 30px 35px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .print-card__title {
        font-size: 30px;
        font-weight: 700;
        letter-spacing: 1px;
        margin: 0;
    }
    .print-card__meta {
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        font-size: 13px;
        opacity: 0.85;
    }
    .badge {
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.2);
        font-weight: 600;
    }
    .fields-section {
        padding: 35px;
    }
    .fields-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 22px;
    }
    .field-card {
        background: #f9fafc;
        border-radius: 14px;
        padding: 18px 20px;
        border: 1px solid rgba(148, 163, 184, 0.35);
        min-height: 120px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .field-card.field-card--section {
        grid-column: 1 / -1;
        background: #eef2ff;
        border-color: #c7d2fe;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.7px;
        color: #4338ca;
    }
    .field-card__label {
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.3px;
        color: #4b5563;
        text-transform: uppercase;
    }
    .field-card__value {
        font-size: 15px;
        color: #111827;
        line-height: 1.5;
    }
    .field-card__placeholder {
        color: #9ca3af;
        font-style: italic;
    }
    .media-preview {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid rgba(99, 102, 241, 0.25);
        background: #fff;
        padding: 10px;
        text-align: center;
    }
    .media-preview img {
        max-width: 100%;
        max-height: 420px;
        object-fit: contain;
    }
    .signatures {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
        margin-top: 20px;
    }
    .signature-card {
        border: 1px dashed rgba(99, 102, 241, 0.35);
        border-radius: 12px;
        padding: 16px;
        background: #fdfbff;
        text-align: center;
    }
    .signature-card img {
        max-width: 220px;
        max-height: 110px;
        object-fit: contain;
        margin-bottom: 8px;
    }
    .signature-card__label {
        font-size: 12px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: #5b21b6;
        font-weight: 600;
    }
    .completed-chip {
        margin-top: 30px;
        text-align: right;
        font-size: 14px;
        font-weight: 600;
        color: #0f9d58;
    }
    @media print {
        .print-card {
            box-shadow: none;
            border: 2px solid #000;
        }
        .fields-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .field-card {
            page-break-inside: avoid;
        }
        .media-preview,
        .signature-card {
            page-break-inside: avoid;
        }
    }
</style>

<div class="print-wrapper">
    <div class="print-card">
        <div class="print-card__header">
            <h1 class="print-card__title">{{ $form->name }}</h1>
            <div class="print-card__meta">
                <span class="badge">{{ $form->category->name ?? __('app.category') }}</span>
                @if (isset($user_form) && $user_form->completed_date)
                    <span>{{ __('app.completed') }} : <strong>{{ $user_form->completed_date }}</strong></span>
                @endif
            </div>
        </div>

        <div class="fields-section">
            @if (isset($assigned_training) && $assigned_training)
                @php $trainee = $assigned_training->user; @endphp
                <div class="field-card trainee-card">
                    <div class="field-card__label">{{ __('app.trainee') }}</div>
                    <div class="field-card__value">
                        <strong>[{{ $trainee->ref }}]</strong> {{ $trainee->fname }} {{ $trainee->lname }}
                    </div>
                </div>
            @endif

            <div class="fields-grid">
                @foreach ($form_fields as $form_field)
                    @php 
                        $answer = isset($user_form) && array_key_exists($form_field->field, $user_form->answers) ? $user_form->answers[$form_field->field] : '';
                        $is_image_field = $form_field->type == 21;
                        $is_section_title = in_array($form_field->type, [1, 2]);
                    @endphp

                    @if ($is_section_title)
                        <div class="field-card field-card--section">
                            {{ $form_field->field }}
                        </div>
                    @else
                        <div class="field-card">
                            <div class="field-card__label">{{ $form_field->field }}</div>
                            <div class="field-card__value">
                                @if ($is_image_field && $answer)
                                    @php $imageSrc = userFormPrintImageSrc($answer); @endphp
                                    @if ($imageSrc)
                                        <div class="media-preview">
                                            <img src="{{ $imageSrc }}" alt="{{ $form_field->field }}">
                                        </div>
                                    @else
                                        <span class="field-card__placeholder">({{ __('app.image') ?? 'Image' }} {{ __('app.not_found') ?? 'introuvable' }})</span>
                                    @endif
                                @elseif ($answer)
                                    {!! nl2br(e($answer)) !!}
                                @else
                                    <span class="field-card__placeholder">—</span>
                                @endif
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            @if (isset($user_form) && $user_form && ($user_form->signature || $user_form->signature_i || $user_form->signature_s))
                <div class="signatures">
                    @if ($user_form->signature)
                        @php $sigSrc = userFormPrintImageSrc($user_form->signature); @endphp
                        <div class="signature-card">
                            @if ($sigSrc)
                                <img src="{{ $sigSrc }}" alt="Trainee Signature">
                            @endif
                            <span class="signature-card__label">{{ __('app.Trainee Signature') }}</span>
                        </div>
                    @endif
                    @if ($user_form->signature_i)
                        @php $sigSrc = userFormPrintImageSrc($user_form->signature_i); @endphp
                        <div class="signature-card">
                            @if ($sigSrc)
                                <img src="{{ $sigSrc }}" alt="Instructor Signature">
                            @endif
                            <span class="signature-card__label">{{ __('app.Instructor Signature') }}</span>
                        </div>
                    @endif
                    @if ($user_form->signature_s)
                        @php $sigSrc = userFormPrintImageSrc($user_form->signature_s); @endphp
                        <div class="signature-card">
                            @if ($sigSrc)
                                <img src="{{ $sigSrc }}" alt="Supervisor Signature">
                            @endif
                            <span class="signature-card__label">{{ __('app.Supervisor Signature') }}</span>
                        </div>
                    @endif
                </div>
            @endif

            @if (isset($user_form) && $user_form->completed_date)
                <div class="completed-chip">
                    {{ __('app.completed') }} : {{ $user_form->completed_date }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
