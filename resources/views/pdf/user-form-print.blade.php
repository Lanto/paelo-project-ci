@extends('layouts.app-pdf')
@section('title', $title)
@php use Illuminate\Support\Facades\Storage; @endphp
@php
    if (!function_exists('userFormPrintImageSrc')) {
        function userFormPrintImageSrc($value) {
            if (!$value) {
                return null;
            }
            if (strpos($value, 'data:image') === 0) {
                // Pour DomPDF, les très grandes images base64 peuvent causer des problèmes
                // Sauvegarder temporairement l'image sur le disque pour DomPDF
                try {
                    // Extraire le type MIME et les données base64
                    if (preg_match('/data:image\/(\w+);base64,(.+)/', $value, $matches)) {
                        $mimeType = $matches[1];
                        $base64Data = $matches[2];
                        
                        // Décoder les données base64
                        $imageData = base64_decode($base64Data);
                        
                        if ($imageData !== false) {
                            // Créer un nom de fichier unique
                            $filename = 'temp_drawing_' . uniqid() . '.' . $mimeType;
                            $tempPath = 'temp/drawings/' . $filename;
                            
                            // Créer le dossier s'il n'existe pas
                            $fullPath = storage_path('app/public/' . $tempPath);
                            $dir = dirname($fullPath);
                            if (!file_exists($dir)) {
                                mkdir($dir, 0755, true);
                            }
                            
                            // Sauvegarder temporairement dans le storage public
                            file_put_contents($fullPath, $imageData);
                            
                            // Retourner le chemin absolu pour DomPDF
                            return $fullPath;
                        }
                    }
                } catch (\Exception $e) {
                    // En cas d'erreur, retourner l'image base64 originale
                    \Log::warning('Erreur lors de la sauvegarde temporaire de l\'image: ' . $e->getMessage());
                }
                
                // Fallback : retourner l'image base64 originale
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
                    // Pour DomPDF, retourner le chemin absolu plutôt que base64
                    // Cela évite les problèmes avec les grandes images
                    return $path;
                }
            }

            return $value;
        }
    }
@endphp
@section('content')
<style>
    :root {
        --sheet-border: #5f6b7a;
        --sheet-accent: #0d468b;
        --sheet-muted: #e5e7eb;
    }

    body {
        font-family: 'Inter', Arial, sans-serif;
        background: #f5f6fa;
        color: #111827;
        margin: 0;
    }

    .print-wrapper {
        padding: 32px 40px;
    }

    .niobec-sheet {
        border: 3px solid var(--sheet-border);
        background: #fff;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.15);
    }

    .sheet-header {
        border-bottom: 3px solid var(--sheet-border);
        padding: 22px;
        text-align: center;
        background: #f8f9fb;
    }

    .sheet-header h1 {
        margin: 0;
        text-transform: uppercase;
        font-size: 22px;
        letter-spacing: 0.1em;
        color: var(--sheet-accent);
    }

    .sheet-header small {
        display: block;
        margin-top: 6px;
        color: #6b7280;
        letter-spacing: 0.2em;
    }

    .layout-row {
        display: flex;
        align-items: stretch;
    }

    .images-column {
        width: 170px;
        border-right: 2px solid var(--sheet-border);
        background: linear-gradient(180deg, #f8fafc, #ffffff);
        padding: 18px 12px;
    }

    .image-card {
        border: 1px solid #cbd5f5;
        border-radius: 10px;
        padding: 6px;
        background: #fff;
        margin-bottom: 14px;
    }

    .image-card img {
        width: 100%;
        height: auto;
    }

    .form-column {
        flex: 1;
        padding: 20px 24px;
    }

    .form-section-wrapper {
        border: 1px solid var(--sheet-muted);
        margin-bottom: 14px;
        border-radius: 4px;
        overflow: hidden;
    }

    .section-title {
        background: #e9ecef;
        padding: 12px;
        text-transform: uppercase;
        font-weight: 700;
        text-align: center;
        border-bottom: 2px solid var(--sheet-border);
        letter-spacing: 0.08em;
    }

    .form-section-cell {
        padding: 0;
    }

    .form-field-label {
        background: #f8f9fb;
        text-align: center;
        padding: 8px;
        border-bottom: 1px solid var(--sheet-muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .form-field-value {
        padding: 14px;
        min-height: 80px;
    }

    .form-field-value--textarea {
        background-image: repeating-linear-gradient(transparent, transparent 24px, #dfe6ef 25px);
    }

    .value-placeholder {
        color: #9ca3af;
        font-style: italic;
    }

    .info-badge {
        padding: 12px;
        text-align: center;
        font-weight: 600;
    }

    .signature-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
        margin-top: 12px;
    }

    .signature-card {
        border: 1px dashed #a3b1c6;
        text-align: center;
        padding: 12px;
        background: #f9fafb;
    }

    .signature-card img {
        max-width: 180px;
        max-height: 100px;
    }

    .form-actions {
        text-align: right;
        padding: 12px;
        font-weight: 600;
        color: #0f9d58;
    }

    .trainee-info {
        border: 1px solid #9ca3af;
        padding: 10px 14px;
        margin-bottom: 14px;
        background: #f8fafc;
        font-weight: 600;
    }

    @media print {
        body {
            background: #fff;
        }
        .print-wrapper {
            padding: 18px;
        }
        .niobec-sheet {
            box-shadow: none;
        }
        .form-section-wrapper {
            page-break-inside: avoid;
        }
        .signature-card,
        .image-card {
            page-break-inside: avoid;
        }
    }
</style>

@php
    $images_to_show = collect($form_images ?? $form->images ?? []);
@endphp

<div class="print-wrapper">
    <div class="niobec-sheet">
        <div class="sheet-header">
            <h1>{{ $form->name }}</h1>
            <small>{{ __('app.completed') }} : {{ $user_form->completed_date ?? '—' }}</small>
        </div>

        <div class="layout-row">
            <div class="images-column">
                @forelse ($images_to_show as $form_image)
                    @php
                        $imageSrc = userFormPrintImageSrc(Storage::url($form_image->image_path));
                    @endphp
                    @if ($imageSrc)
                        <div class="image-card">
                            <img src="{{ $imageSrc }}" alt="form-image-{{ $form_image->id }}">
                        </div>
                    @endif
                @empty
                    <div class="value-placeholder" style="text-align:center;">
                        {{ __('app.no_images_yet') ?? 'Aucune image' }}
                    </div>
                @endforelse
            </div>

            <div class="form-column">
                @if (isset($assigned_training) && $assigned_training)
                    @php $trainee = $assigned_training->user; @endphp
                    <div class="trainee-info">
                        {{ __('app.trainee') }} :
                        <strong>[{{ $trainee->ref }}]</strong> {{ $trainee->fname }} {{ $trainee->lname }}
                    </div>
                @endif

                @foreach ($form_fields as $form_field)
                    @php
                        // Résolution de la réponse : mêmes clés que le formulaire (preset[id], field[id], anciennes clés)
                        $answer = '';
                        if (isset($user_form) && is_array($user_form->answers)) {
                            $fid = $form_field->id;
                            $is_pres = in_array($form_field->type, [1, 2, 11, 12, 13, 14, 15]);
                            if ($is_pres) {
                                if (array_key_exists("preset[{$fid}]", $user_form->answers)) {
                                    $answer = $user_form->answers["preset[{$fid}]"];
                                } elseif (array_key_exists($form_field->field, $user_form->answers)) {
                                    $answer = $user_form->answers[$form_field->field];
                                }
                            } else {
                                if (array_key_exists("field[{$fid}]", $user_form->answers)) {
                                    $answer = $user_form->answers["field[{$fid}]"];
                                } elseif (array_key_exists(str_replace(' ', '_', $form_field->field) . '[' . $fid . ']', $user_form->answers)) {
                                    $answer = $user_form->answers[str_replace(' ', '_', $form_field->field) . '[' . $fid . ']'];
                                } elseif (array_key_exists($form_field->field, $user_form->answers)) {
                                    $answer = $user_form->answers[$form_field->field];
                                }
                            }
                        }
                        // Pour le type 20, vérifier aussi le champ de dessin
                        $drawing_data = '';
                        if ($form_field->type == 20) {
                            // Le contrôleur convertit les underscores en espaces, donc on cherche avec espace
                            $drawing_field_with_space = $form_field->field . ' drawing';
                            // Mais le nom du champ dans le formulaire utilise underscore
                            $drawing_field_with_underscore = str_replace(' ', '_', $form_field->field) . '_drawing';
                            // Vérifier les deux possibilités
                            if (isset($user_form) && is_array($user_form->answers)) {
                                if (array_key_exists($drawing_field_with_space, $user_form->answers)) {
                                    $drawing_data = $user_form->answers[$drawing_field_with_space];
                                } elseif (array_key_exists($drawing_field_with_underscore, $user_form->answers)) {
                                    $drawing_data = $user_form->answers[$drawing_field_with_underscore];
                                }
                            }
                        }
                        $assignValue = null;
                        if ($form_field->type == 19 && isset($assign_users)) {
                            foreach ($assign_users as $assign_user) {
                                if ($assign_user->id == $answer) {
                                    $assignValue = $assign_user->fname . ' ' . $assign_user->lname;
                                    break;
                                }
                            }
                        }
                    @endphp

                    <div class="form-section-wrapper">
                        @if (in_array($form_field->type, [1, 11]))
                            <div class="section-title">{{ $form_field->field }}</div>
                        @elseif ($form_field->type == 2)
                            <div style="height: 6px; background: #e5e7eb;"></div>
                        @elseif (in_array($form_field->type, [12,13,14,15]))
                            @php
                                $badgeColors = [
                                    12 => '#1f2937',
                                    13 => '#0d9488',
                                    14 => '#b45309',
                                    15 => '#b91c1c',
                                ];
                                $badgeBg = [
                                    12 => '#f3f4f6',
                                    13 => '#ecfdf5',
                                    14 => '#fff7ed',
                                    15 => '#fef2f2',
                                ];
                                $type = $form_field->type;
                            @endphp
                            <div class="info-badge" style="color: {{ $badgeColors[$type] }}; background: {{ $badgeBg[$type] }};">
                                {{ $form_field->content }}
                            </div>
                        @elseif (in_array($form_field->type, [16, 17, 18]))
                            @php
                                $sig_attr = $form_field->type == 16 ? 'signature' : ($form_field->type == 17 ? 'signature_i' : 'signature_s');
                                $sig_value = isset($user_form) && $user_form ? ($user_form->$sig_attr ?? '') : '';
                                $sig_label = $form_field->field;
                            @endphp
                            @if ($sig_value)
                                @php $sigSrc = userFormPrintImageSrc($sig_value); @endphp
                                <div class="signature-card" style="margin-bottom: 14px;">
                                    @if ($sigSrc)
                                        <img src="{{ $sigSrc }}" alt="{{ $sig_label }}" style="max-width: 180px; max-height: 100px;">
                                    @endif
                                    <div class="signature-card__label">{{ $sig_label }}</div>
                                </div>
                            @else
                                <div class="form-section-cell">
                                    <div class="form-field-label">{{ $sig_label }}</div>
                                    <div class="form-field-value"><span class="value-placeholder">—</span></div>
                                </div>
                            @endif
                        @else
                            <div class="form-section-cell">
                                <div class="form-field-label">{{ $form_field->field }}</div>
                                <div class="form-field-value {{ $form_field->type == 20 ? 'form-field-value--textarea' : '' }}">
                                    @if ($form_field->type == 8)
                                        <span style="border:2px solid #0d468b; width:14px; height:14px; display:inline-block; margin-right:8px; {{ $answer ? 'background:#0d468b;' : '' }}"></span>
                                        {{ $answer ? __('app.yes') : __('app.no') }}
                                    @elseif ($form_field->type == 19)
                                        {{ $assignValue ?? ($answer ?: '—') }}
                                    @elseif ($form_field->type == 21 && $answer)
                                        @php $imageSrc = userFormPrintImageSrc($answer); @endphp
                                        @if ($imageSrc)
                                            <div class="media-preview">
                                                <img src="{{ $imageSrc }}" alt="{{ $form_field->field }}" style="max-width:100%; max-height:160px;">
                                            </div>
                                        @else
                                            <span class="value-placeholder">({{ __('app.image') ?? 'Image' }} {{ __('app.not_found') ?? 'introuvable' }})</span>
                                        @endif
                                    @elseif ($form_field->type == 20)
                                        @if ($drawing_data && strpos($drawing_data, 'data:image') === 0)
                                            @php $drawingSrc = userFormPrintImageSrc($drawing_data); @endphp
                                            @if ($drawingSrc)
                                                <div class="mb-3" style="border: 1px solid #ddd; padding: 10px; background: white; border-radius: 4px; text-align: center;">
                                                    <img src="{{ $drawingSrc }}" alt="Dessin" style="max-width: 100%; max-height: 300px; height: auto; display: block; margin: 0 auto;">
                                                </div>
                                            @endif
                                        @endif
                                        @if (strlen(trim($answer ?? '')) > 0)
                                            <div style="margin-top: {{ $drawing_data ? '10px' : '0' }};">
                                                {!! nl2br(e($answer)) !!}
                                            </div>
                                        @elseif (!$drawing_data)
                                            <span class="value-placeholder">—</span>
                                        @endif
                                    @elseif (strlen(trim($answer ?? '')) > 0)
                                        {!! nl2br(e($answer)) !!}
                                    @else
                                        <span class="value-placeholder">—</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach

                @if (isset($user_form) && $user_form->completed_date)
                    <div class="form-actions">
                        {{ __('app.completed') }} : {{ $user_form->completed_date }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection