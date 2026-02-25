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
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #333; margin: 0; padding: 0; }
    .content { margin: 0 !important; padding: 0 !important; }
    .print-wrapper { padding: 12px 20px; }
    .sheet { border: 1px solid #ccc; background: #fff; }
    .sheet-header { padding: 12px 20px; background: #f0f0f0; border-bottom: 1px solid #ccc; }
    .sheet-header h1 { margin: 0; font-size: 18px; font-weight: bold; }
    .sheet-header small { display: block; margin-top: 4px; color: #666; font-size: 10px; }
    .form-body { padding: 16px 20px; }
    .trainee-info { padding: 10px 12px; margin-bottom: 16px; background: #f5f5f5; border: 1px solid #ddd; font-weight: bold; }
    table.field-row { width: 100%; border-collapse: collapse; margin-bottom: 12px; border: 1px solid #ddd; }
    table.field-row td { padding: 10px 14px; border: none; vertical-align: top; }
    td.label-cell { width: 35%; background: #f8f8f8; font-weight: bold; }
    td.value-cell { background: #fff; }
    .section-title { padding: 10px 14px; margin-bottom: 12px; background: #ddd; font-weight: bold; }
    .section-title-sub { padding: 8px 14px; margin-bottom: 12px; background: #e5e5e5; font-weight: bold; font-size: 13px; }
    .hr-line { height: 4px; background: #e0e0e0; margin: 12px 0; }
    .info-badge { padding: 10px 14px; margin-bottom: 12px; border: 1px solid #ddd; }
    .signature-row .label-cell { width: 35%; }
    .signature-row img { max-width: 160px; max-height: 80px; }
    .value-placeholder { color: #999; font-style: italic; }
    .form-footer { margin-top: 20px; padding-top: 12px; text-align: right; font-weight: bold; color: #2e7d32; }
    .images-section { margin-top: 20px; padding-top: 16px; border-top: 1px solid #ddd; }
    .images-section-title { font-weight: bold; margin-bottom: 10px; }
    .img-wrap { margin-bottom: 10px; border: 1px solid #ddd; padding: 4px; display: inline-block; }
    .img-wrap img { max-width: 140px; height: auto; display: block; }
</style>

@php $images_to_show = collect($form_images ?? $form->images ?? []); @endphp

<div class="print-wrapper">
    <div class="sheet">
        <div class="sheet-header">
            <h1>{{ $form->name }}</h1>
            <small>{{ __('app.completed') }} : {{ $user_form->completed_date ?? '—' }}</small>
        </div>

        <div class="form-body">
                    @if (isset($assigned_training) && $assigned_training)
                        @php $trainee = $assigned_training->user; @endphp
                        <div class="trainee-info">
                            {{ __('app.trainee') }} : <strong>[{{ $trainee->ref }}]</strong> {{ $trainee->fname }} {{ $trainee->lname }}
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
                                } elseif (array_key_exists("field_image[{$fid}]", $user_form->answers)) {
                                    $answer = $user_form->answers["field_image[{$fid}]"];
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
                            $drawing_key_by_id = 'field_drawing[' . $fid . ']';
                            $drawing_field_with_space = $form_field->field . ' drawing';
                            $drawing_field_with_underscore = str_replace(' ', '_', $form_field->field) . '_drawing';
                            if (isset($user_form) && is_array($user_form->answers)) {
                                if (array_key_exists($drawing_key_by_id, $user_form->answers)) {
                                    $drawing_data = $user_form->answers[$drawing_key_by_id];
                                } elseif (array_key_exists($drawing_field_with_space, $user_form->answers)) {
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

                    @if ($form_field->type == 1)
                        <div class="section-title">{{ $form_field->field }}</div>
                    @elseif ($form_field->type == 11)
                        <div class="section-title-sub">{{ $form_field->field }}</div>
                    @elseif ($form_field->type == 2)
                        <div class="hr-line"></div>
                    @elseif (in_array($form_field->type, [12,13,14,15]))
                        <div class="info-badge">{{ $form_field->content }}</div>
                    @elseif (in_array($form_field->type, [16, 17, 18]))
                        @php
                            $sig_attr = $form_field->type == 16 ? 'signature' : ($form_field->type == 17 ? 'signature_i' : 'signature_s');
                            $sig_value = isset($user_form) && $user_form ? ($user_form->$sig_attr ?? '') : '';
                            $sig_label = $form_field->field;
                        @endphp
                        <table class="field-row signature-row">
                            <tr>
                                <td class="label-cell">{{ $sig_label }}</td>
                                <td class="value-cell">
                                    @if ($sig_value)
                                        @php $sigSrc = userFormPrintImageSrc($sig_value); @endphp
                                        @if ($sigSrc)<img src="{{ $sigSrc }}" alt="">@else<span class="value-placeholder">—</span>@endif
                                    @else
                                        <span class="value-placeholder">—</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    @else
                        <table class="field-row">
                            <tr>
                                <td class="label-cell">{{ $form_field->field }}</td>
                                <td class="value-cell">
                                    @if ($form_field->type == 8)
                                        {{ $answer ? __('app.yes') : __('app.no') }}
                                    @elseif ($form_field->type == 19)
                                        {{ $assignValue ?? ($answer ?: '—') }}
                                    @elseif ($form_field->type == 21 && $answer)
                                        @php $imageSrc = userFormPrintImageSrc($answer); @endphp
                                        @if ($imageSrc)<img src="{{ $imageSrc }}" alt="" style="max-width:100%; max-height:140px;">@else<span class="value-placeholder">—</span>@endif
                                    @elseif ($form_field->type == 20)
                                        @if ($drawing_data && strpos($drawing_data, 'data:image') === 0)
                                            @php $drawingSrc = userFormPrintImageSrc($drawing_data); @endphp
                                            @if ($drawingSrc)<img src="{{ $drawingSrc }}" alt="" style="max-width:100%; max-height:200px;">@endif
                                        @endif
                                        @if (strlen(trim($answer ?? '')) > 0){!! nl2br(e($answer)) !!}@elseif (!$drawing_data)<span class="value-placeholder">—</span>@endif
                                    @elseif (strlen(trim($answer ?? '')) > 0)
                                        {!! nl2br(e($answer)) !!}
                                    @else
                                        <span class="value-placeholder">—</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    @endif
                    @endforeach

                    @if (isset($user_form) && $user_form->completed_date)
                        <div class="form-footer">{{ __('app.completed') }} : {{ $user_form->completed_date }}</div>
                    @endif

                    @if ($images_to_show->count() > 0)
                        <div class="images-section">
                            <div class="images-section-title">{{ __('app.images') ?? 'Images' }}</div>
                            @foreach ($images_to_show as $form_image)
                                @php $imageSrc = userFormPrintImageSrc(Storage::url($form_image->image_path)); @endphp
                                @if ($imageSrc)
                                    <div class="img-wrap">
                                        <img src="{{ $imageSrc }}" alt="">
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
        </div>
    </div>
</div>
@endsection