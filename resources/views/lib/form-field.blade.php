@php
    // Les champs de type 1, 2, 11, 12, 13, 14, 15 sont des champs de présentation, pas de saisie
    // Ils ne doivent jamais être required car ce sont des inputs hidden
    $is_presentation_field = in_array($form_field->type, array(1, 2, 11, 12, 13, 14, 15));
    $required = (!$is_presentation_field && $form_field->required) ? 'required' : '';
@endphp
@php $disabled = isset($is_view) && $is_view == true ? 'disabled' : ''; @endphp
{{-- @php $answer = isset($user_form) && array_key_exists($form_field->field, $user_form->answers) ? $user_form->answers[$form_field->field] : '' @endphp --}}
@php 
    $answer = '';
    if (isset($user_form) && $user_form && is_array($user_form->answers)) {
        $fid = $form_field->id;
        $is_pres = in_array($form_field->type, [1, 2, 11, 12, 13, 14, 15]);
        // Champs présentation : clé fixe preset[id] (évite apostrophes/accents dans le libellé)
        if ($is_pres) {
            if (array_key_exists("preset[{$fid}]", $user_form->answers)) {
                $answer = $user_form->answers["preset[{$fid}]"];
            } elseif (array_key_exists($form_field->field, $user_form->answers)) {
                $answer = $user_form->answers[$form_field->field];
            }
        } else {
            // Clé par ID (indépendante du libellé)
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
@endphp

@if ($is_presentation_field)
    <input type="hidden" name="preset[{{ $form_field->id }}]" value="{{ $answer }}"/>
@endif
@switch($form_field->type)
    @case(1)
        <h4 class="section-title">{{ $form_field->field }}</h4>
        @break
    @case(2)
        <hr/>
        @break
    @case(3)
        <div class="form-section-cell-horizontal">
            <div class="form-field-label-horizontal">{{ $form_field->field }} @if($required)<span class="text-danger">*</span>@endif</div>
            <div class="form-field-input-container">
                <textarea
                    class="form-textarea js-auto-resize-textarea"
                    name="field[{{ $form_field->id }}]"
                    rows="2"
                    style="min-height: 56px; white-space: pre-wrap; overflow-wrap: anywhere;"
                    {{ $required }}
                    {{ $disabled }}
                >{{ $answer }}</textarea>
            </div>
        </div>
        <script>
            (function() {
                const textareas = document.querySelectorAll('.js-auto-resize-textarea');
                textareas.forEach(function(textarea) {
                    const resize = function() {
                        textarea.style.height = 'auto';
                        textarea.style.height = textarea.scrollHeight + 'px';
                    };

                    if (!textarea.dataset.autoResizeBound) {
                        textarea.addEventListener('input', resize);
                        textarea.dataset.autoResizeBound = '1';
                    }

                    resize();
                });
            })();
        </script>
        @break
    @case(4)
        <div class="form-section-cell-horizontal">
            <div class="form-field-label-horizontal">{{ $form_field->field }} @if($required)<span class="text-danger">*</span>@endif</div>
            <div class="form-field-input-container">
                <input type="number" class="form-field-input" name="field[{{ $form_field->id }}]" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
            </div>
        </div>
        @break
    @case(5)
        <div class="form-section-cell-horizontal">
            <div class="form-field-label-horizontal">{{ $form_field->content }} @if($required)<span class="text-danger">*</span>@endif</div>
            <div class="form-field-input-container">
                <select class="form-select-style" name="field[{{ $form_field->id }}]" {{ $required }} {{ $disabled }}>
                    <option value=""></option>
                    @foreach ($form_field->list as $value)
                        @php 
                            $selected = '';
                            if (trim($answer) == trim($value) || $answer === $value) {
                                $selected = 'selected';
                            }
                        @endphp
                        <option value="{{ $value }}" {{ $selected }}>{{ $value }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        @break
    @case(6)
        <div class="form-section-cell-horizontal">
            <div class="form-field-label-horizontal">{{ $form_field->field }} @if($required)<span class="text-danger">*</span>@endif</div>
            <div class="form-field-input-container">
                <input type="tel" class="form-field-input" name="field[{{ $form_field->id }}]" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
            </div>
        </div>
        @break
    @case(7)
        <div class="form-section-cell-horizontal">
            <div class="form-field-label-horizontal">{{ $form_field->field }} @if($required)<span class="text-danger">*</span>@endif</div>
            <div class="form-field-input-container">
                <input type="email" class="form-field-input" name="field[{{ $form_field->id }}]" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
            </div>
        </div>
        @break
    @case(8)
        <div class="form-section-cell-horizontal">
            <div class="form-field-label-horizontal">{{ $form_field->field }} @if($required)<span class="text-danger">*</span>@endif</div>
            <div class="form-field-input-container">
                <div class="form-check">
                    @php
                        $is_checked = $answer === 1 || $answer === '1' || $answer === true || (is_string($answer) && strtolower($answer) === 'true');
                        $checked = $is_checked ? 'checked' : '';
                    @endphp
                    {{-- name par ID pour permettre plusieurs cases avec le même libellé --}}
                    <input type="checkbox" class="form-check-input" name="field[{{ $form_field->id }}]" value="1" {{ $checked }} {{ $required }} {{ $disabled }} aria-label="{{ $form_field->field }}"/>
                </div>
            </div>
        </div>
        @break
    @case(9)
        <div class="form-section-cell-horizontal">
            <div class="form-field-label-horizontal">{{ $form_field->field }} @if($required)<span class="text-danger">*</span>@endif</div>
            <div class="form-field-input-container">
                <input type="date" class="form-field-input" name="field[{{ $form_field->id }}]" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
            </div>
        </div>
        @break
    @case(10)
        <div class="form-section-cell-horizontal">
            <div class="form-field-label-horizontal">{{ $form_field->field }} @if($required)<span class="text-danger">*</span>@endif</div>
            <div class="form-field-input-container">
                <input type="number" class="form-field-input" name="field[{{ $form_field->id }}]" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
            </div>
        </div>
        @break
    @case(11)
        <h5 class="section-title" style="font-size: 17px; padding: 14px 24px; margin: 24px 0 20px 0; background: linear-gradient(135deg, #7b8cde 0%, #6c7dd6 100%); opacity: 0.95;">{{ $form_field->field }}</h5>
        @break
    @case(12)
        <div class="mb-4 badge bg-light" style="border: 2px solid #e3e8ef; padding: 22px 28px; width: 100%; text-align: left; color: #2c3e50; font-weight: 500; border-radius: 10px; display: block; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03); white-space: pre-wrap; overflow-wrap: anywhere; word-break: break-word; line-height: 1.9; letter-spacing: 0.2px;">
            <i class="ti ti-info-circle me-2" style="color: #6c757d; margin-right: 10px;"></i>{!! nl2br(e($form_field->content)) !!}
        </div>
        @break
    @case(13)
        <div class="mb-4 badge bg-primary-subtle text-primary" style="padding: 22px 28px; width: 100%; text-align: left; color: #5d87ff; font-weight: 500; border-radius: 10px; display: block; border: 2px solid rgba(93, 135, 255, 0.2); box-shadow: 0 2px 6px rgba(93, 135, 255, 0.08); white-space: pre-wrap; overflow-wrap: anywhere; word-break: break-word; line-height: 1.9; letter-spacing: 0.2px;">
            <i class="ti ti-info-circle me-2" style="margin-right: 10px;"></i>{!! nl2br(e($form_field->content)) !!}
        </div>
        @break
    @case(14)
        <div class="mb-4 badge bg-warning-subtle text-warning" style="padding: 22px 28px; width: 100%; text-align: left; color: #f59f00; font-weight: 500; border-radius: 10px; display: block; border: 2px solid rgba(245, 159, 0, 0.2); box-shadow: 0 2px 6px rgba(245, 159, 0, 0.08); white-space: pre-wrap; overflow-wrap: anywhere; word-break: break-word; line-height: 1.9; letter-spacing: 0.2px;">
            <i class="ti ti-alert-triangle me-2" style="margin-right: 10px;"></i>{!! nl2br(e($form_field->content)) !!}
        </div>
        @break
    @case(15)
        <div class="mb-4 badge bg-danger-subtle text-danger" style="padding: 22px 28px; width: 100%; text-align: left; color: #e74c3c; font-weight: 500; border-radius: 10px; display: block; border: 2px solid rgba(231, 76, 60, 0.2); box-shadow: 0 2px 6px rgba(231, 76, 60, 0.08); white-space: pre-wrap; overflow-wrap: anywhere; word-break: break-word; line-height: 1.9; letter-spacing: 0.2px;">
            <i class="ti ti-alert-circle me-2" style="margin-right: 10px;"></i>{!! nl2br(e($form_field->content)) !!}
        </div>
        @break
    @case(16)
        @php $signature_name = 'signature'; @endphp
        @include('lib.form-field-signature')
        @break
    @case(17)
        @php $signature_name = 'signature_i'; @endphp
        @include('lib.form-field-signature')
        @break
    @case(18)
        @php $signature_name = 'signature_s'; @endphp
        @include('lib.form-field-signature')
        @break
    @case(19)
        <div class="form-section-cell-horizontal">
            <div class="form-field-label-horizontal">{{ __("app.Assign to User") }} @if($required)<span class="text-danger">*</span>@endif</div>
            <div class="form-field-input-container">
                <select class="form-select-style assign-user-select2" name="field[{{ $form_field->id }}]" {{ $required }} {{ $disabled }}>
                    <option value=""></option>
                    @foreach ($assign_users as $assign_user)
                        @php $selected = $answer == $assign_user->id ? 'selected' : ''; @endphp;
                        <option value="{{ $assign_user->id }}" {{ $selected }}>{{ $assign_user->fname }} {{ $assign_user->lname }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        @break
    @case(20)
        @php
            $rows = intval($form_field->rows_number ?? 4);
            if ($rows <= 0) {
                $rows = 4;
            }
            $field_id = 'textarea_' . str_replace(' ', '_', $form_field->field) . '_' . $form_field->id;
            $canvas_id = 'canvas_' . str_replace(' ', '_', $form_field->field) . '_' . $form_field->id;
            // Charger la valeur du dessin si elle existe
            $drawing_answer = '';
            if (isset($user_form) && is_array($user_form->answers)) {
                $fid = $form_field->id;
                $drawing_key_by_id = 'field_drawing[' . $fid . ']';
                $drawing_field_with_space = $form_field->field . ' drawing';
                $drawing_field_with_underscore = str_replace(' ', '_', $form_field->field) . '_drawing';
                if (array_key_exists($drawing_key_by_id, $user_form->answers)) {
                    $drawing_answer = $user_form->answers[$drawing_key_by_id];
                } elseif (array_key_exists($drawing_field_with_space, $user_form->answers)) {
                    $drawing_answer = $user_form->answers[$drawing_field_with_space];
                } elseif (array_key_exists($drawing_field_with_underscore, $user_form->answers)) {
                    $drawing_answer = $user_form->answers[$drawing_field_with_underscore];
                }
            }
        @endphp
        <div class="form-section-cell">
            @if ($form_field->content)
                <div class="form-field-label" style="background-color: #e7f3ff; color: #0066cc;">
                    {!! nl2br(e($form_field->content)) !!}
                </div>
            @endif
            <div class="form-field-label">{{ $form_field->field }}</div>

            <!-- Barre d'outils pour basculer entre texte et dessin -->
            <div class="mb-2 d-flex gap-2 flex-wrap">
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="switchToTextMode('{{ $field_id }}', '{{ $canvas_id }}')">
                    <i class="ti ti-keyboard"></i> Texte
                </button>
                <button type="button" class="btn btn-sm btn-outline-success" onclick="switchToDrawMode('{{ $field_id }}', '{{ $canvas_id }}')">
                    <i class="ti ti-pencil"></i> Dessin/Stylet
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearCanvas('{{ $canvas_id }}')" id="btn-clear-{{ $canvas_id }}" style="display: none;">
                    <i class="ti ti-eraser"></i> Effacer
                </button>
            </div>

            <!-- Textarea pour le texte (nom par ID pour permettre plusieurs champs avec le même libellé) -->
            <textarea id="{{ $field_id }}" class="form-textarea" name="field[{{ $form_field->id }}]" rows="{{ $rows }}" {{ $required }} {{ $disabled }}>{{ $answer }}</textarea>

            <!-- Canvas pour le dessin/écriture au stylet -->
            <div id="canvas-container-{{ $canvas_id }}" style="display: none; margin-top: 10px; position: relative;">
                <div style="border: 2px solid #ddd; border-radius: 4px; background: white; padding: 5px;">
                    <canvas id="{{ $canvas_id }}" style="display: block; cursor: crosshair; background: white; width: 100%; max-width: 100%; touch-action: none;"></canvas>
                </div>
                <small class="text-muted d-block mt-2">
                    <i class="ti ti-info-circle"></i> Utilisez votre souris, votre doigt ou un stylet pour dessiner/écrire
                </small>
            </div>
            <!-- Champ caché pour le dessin (nom par ID pour permettre plusieurs champs avec le même libellé) -->
            <input type="hidden" id="{{ $canvas_id }}_data" name="field_drawing[{{ $form_field->id }}]" value="{{ $drawing_answer }}">
        </div>

        <style>
            #{{ $canvas_id }} {
                touch-action: none;
            }
        </style>

        <script>
            (function() {
                const canvasId = '{{ $canvas_id }}';
                const textareaId = '{{ $field_id }}';
                let isDrawing = false;
                let canvas, ctx;
                let lastX = 0;
                let lastY = 0;

                function initCanvas() {
                    canvas = document.getElementById(canvasId);
                    if (!canvas) return;

                    ctx = canvas.getContext('2d');

                    // Définir la taille du canvas de manière responsive
                    function resizeCanvas() {
                        const container = canvas.parentElement;
                        const containerWidth = container.offsetWidth;
                        const displayWidth = containerWidth > 0 ? containerWidth : 800;
                        const displayHeight = 400;

                        // Ajuster la taille d'affichage
                        canvas.style.width = displayWidth + 'px';
                        canvas.style.height = displayHeight + 'px';

                        // Définir la résolution interne (pour qualité)
                        const scale = window.devicePixelRatio || 1;
                        canvas.width = displayWidth * scale;
                        canvas.height = displayHeight * scale;

                        // Ajuster le contexte pour la haute résolution
                        ctx.scale(scale, scale);

                        // Style du pinceau (ajusté pour le scale)
                        ctx.strokeStyle = '#000000';
                        ctx.lineWidth = 2;
                        ctx.lineCap = 'round';
                        ctx.lineJoin = 'round';
                    }

                    resizeCanvas();

                    // Recalculer la taille si la fenêtre change
                    window.addEventListener('resize', resizeCanvas);

                    // Charger une image sauvegardée si elle existe
                    const savedData = document.getElementById(canvasId + '_data').value;
                    if (savedData) {
                        const img = new Image();
                        img.onload = function() {
                            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                        };
                        img.src = savedData;
                    }

                    // Gestionnaires d'événements pour souris
                    canvas.addEventListener('mousedown', startDrawing);
                    canvas.addEventListener('mousemove', draw);
                    canvas.addEventListener('mouseup', stopDrawing);
                    canvas.addEventListener('mouseout', stopDrawing);

                    // Gestionnaires d'événements pour tactile (stylet/touch)
                    canvas.addEventListener('touchstart', handleTouch, { passive: false });
                    canvas.addEventListener('touchmove', handleTouch, { passive: false });
                    canvas.addEventListener('touchend', stopDrawing);
                    canvas.addEventListener('touchcancel', stopDrawing);
                }

                function getCoordinates(e) {
                    const rect = canvas.getBoundingClientRect();
                    const scaleX = canvas.width / rect.width;
                    const scaleY = canvas.height / rect.height;
                    return {
                        x: (e.clientX - rect.left) * scaleX,
                        y: (e.clientY - rect.top) * scaleY
                    };
                }

                function getTouchCoordinates(touch) {
                    const rect = canvas.getBoundingClientRect();
                    const scaleX = canvas.width / rect.width;
                    const scaleY = canvas.height / rect.height;
                    return {
                        x: (touch.clientX - rect.left) * scaleX,
                        y: (touch.clientY - rect.top) * scaleY
                    };
                }

                function startDrawing(e) {
                    isDrawing = true;
                    const coords = getCoordinates(e);
                    lastX = coords.x;
                    lastY = coords.y;
                }

                function draw(e) {
                    if (!isDrawing) return;

                    const coords = getCoordinates(e);
                    const currentX = coords.x;
                    const currentY = coords.y;

                    ctx.beginPath();
                    ctx.moveTo(lastX, lastY);
                    ctx.lineTo(currentX, currentY);
                    ctx.stroke();

                    lastX = currentX;
                    lastY = currentY;

                    // Sauvegarder le dessin
                    saveDrawing();
                }

                function handleTouch(e) {
                    e.preventDefault();
                    const touch = e.touches[0] || e.changedTouches[0];
                    const coords = getTouchCoordinates(touch);

                    if (e.type === 'touchstart') {
                        isDrawing = true;
                        lastX = coords.x;
                        lastY = coords.y;
                    } else if (e.type === 'touchmove' && isDrawing) {
                        ctx.beginPath();
                        ctx.moveTo(lastX, lastY);
                        ctx.lineTo(coords.x, coords.y);
                        ctx.stroke();
                        lastX = coords.x;
                        lastY = coords.y;
                        saveDrawing();
                    }
                }

                function stopDrawing() {
                    isDrawing = false;
                }

                function saveDrawing() {
                    if (!canvas) return;
                    const dataURL = canvas.toDataURL('image/png');
                    const drawingInput = document.getElementById(canvasId + '_data');
                    if (drawingInput && dataURL) {
                        drawingInput.value = dataURL;
                    }
                }

                // Fonction pour gérer l'attribut required selon la visibilité du textarea
                function manageRequiredAttributeForField(fieldId) {
                    const textarea = document.getElementById(fieldId);
                    if (!textarea) return;

                    if (textarea.style.display === 'none' && textarea.hasAttribute('required')) {
                        // Sauvegarder l'état required et le retirer si masqué
                        textarea.setAttribute('data-required', 'true');
                        textarea.removeAttribute('required');
                    } else if (textarea.style.display !== 'none' && textarea.hasAttribute('data-required')) {
                        // Remettre l'attribut required si visible et qu'il était requis
                        textarea.setAttribute('required', 'required');
                        textarea.removeAttribute('data-required');
                    }
                }

                // Fonctions globales
                window.switchToTextMode = function(fieldId, canvasId) {
                    const textarea = document.getElementById(fieldId);
                    const drawingInput = document.getElementById(canvasId + '_data');
                    const canvasEl = document.getElementById(canvasId);

                    if (textarea) {
                        textarea.style.display = 'block';
                        textarea.disabled = false;
                        // Remettre l'attribut required si le champ était requis initialement
                        if (textarea.hasAttribute('data-required')) {
                            textarea.setAttribute('required', 'required');
                            textarea.removeAttribute('data-required');
                        }
                    }

                    // Vider le champ de dessin quand on passe en mode texte
                    if (drawingInput) {
                        drawingInput.value = '';
                    }
                    if (canvasEl) {
                        const ctxEl = canvasEl.getContext('2d');
                        ctxEl.clearRect(0, 0, canvasEl.width, canvasEl.height);
                    }

                    document.getElementById('canvas-container-' + canvasId).style.display = 'none';
                    document.getElementById('btn-clear-' + canvasId).style.display = 'none';
                    const btnInsert = document.getElementById('btn-insert-' + canvasId);
                    if (btnInsert) btnInsert.style.display = 'none';
                };

                window.switchToDrawMode = function(fieldId, canvasId) {
                    const textarea = document.getElementById(fieldId);
                    const drawingInput = document.getElementById(canvasId + '_data');

                    if (textarea) {
                        // Vider le textarea quand on passe en mode dessin
                        textarea.value = '';
                        // Sauvegarder l'état required avant de le masquer
                        if (textarea.hasAttribute('required')) {
                            textarea.setAttribute('data-required', 'true');
                            textarea.removeAttribute('required');
                        }
                        textarea.style.display = 'none';
                    }
                    // S'assurer que le champ dessin sera envoyé à la soumission (au cas où il avait été disabled en mode texte)
                    if (drawingInput) {
                        drawingInput.disabled = false;
                    }

                    document.getElementById('canvas-container-' + canvasId).style.display = 'block';
                    document.getElementById('btn-clear-' + canvasId).style.display = 'inline-block';
                    const btnInsert = document.getElementById('btn-insert-' + canvasId);
                    if (btnInsert) btnInsert.style.display = 'inline-block';
                    
                    // Initialiser le canvas si pas déjà fait
                    if (!canvas) {
                        setTimeout(initCanvas, 100);
                    }
                };

                window.clearCanvas = function(canvasId) {
                    const canvasEl = document.getElementById(canvasId);
                    if (canvasEl) {
                        const ctxEl = canvasEl.getContext('2d');
                        ctxEl.clearRect(0, 0, canvasEl.width, canvasEl.height);
                        document.getElementById(canvasId + '_data').value = '';
                    }
                };


                // Sauvegarder automatiquement le dessin avant la soumission du formulaire
                function ensureDrawingSaved() {
                    const canvasEl = document.getElementById(canvasId);
                    const drawingInput = document.getElementById(canvasId + '_data');
                    if (canvasEl && drawingInput) {
                        try {
                            const dataURL = canvasEl.toDataURL('image/png');
                            if (dataURL) {
                                drawingInput.value = dataURL;
                            }
                        } catch (err) {
                            console.warn('ensureDrawingSaved:', err);
                        }
                    }
                }

                // Intercepter la soumission du formulaire pour sauvegarder le dessin
                const form = document.getElementById(canvasId)?.closest('form');
                if (form) {
                    // Utiliser once: true pour éviter les doublons si plusieurs champs de type 20 existent
                    const submitHandler = function(e) {
                        const textarea = document.getElementById(textareaId);
                        const drawingInput = document.getElementById(canvasId + '_data');
                        const canvasContainer = document.getElementById('canvas-container-' + canvasId);

                        // Vérifier quel mode est actif
                        const isTextMode = textarea && textarea.style.display !== 'none';
                        const isDrawMode = canvasContainer && canvasContainer.style.display !== 'none';

                        if (isTextMode) {
                            // Mode texte : vider le champ de dessin et le désactiver pour qu'il ne soit pas envoyé
                            if (drawingInput) {
                                drawingInput.value = '';
                                drawingInput.disabled = true;
                            }
                            if (textarea) {
                                textarea.disabled = false;
                            }
                        } else if (isDrawMode) {
                            // Mode dessin : s'assurer que le champ dessin est envoyé, sauvegarder le dessin, désactiver le textarea
                            if (drawingInput) {
                                drawingInput.disabled = false;
                            }
                            ensureDrawingSaved();
                            if (textarea) {
                                textarea.value = '';
                                textarea.disabled = true;
                            }
                        }

                        // Retirer l'attribut required de tous les textareas masqués pour éviter l'erreur de validation
                        if (textarea && textarea.style.display === 'none' && textarea.hasAttribute('required')) {
                            textarea.setAttribute('data-required', 'true');
                            textarea.removeAttribute('required');
                        }

                        // Retirer aussi l'attribut required de tous les autres textareas masqués dans le formulaire
                        const allTextareas = form.querySelectorAll('textarea[required]');
                        allTextareas.forEach(function(ta) {
                            if (ta.style.display === 'none') {
                                ta.setAttribute('data-required', 'true');
                                ta.removeAttribute('required');
                            }
                        });
                    };

                    // Vérifier si l'événement a déjà été ajouté
                    if (!form.hasAttribute('data-submit-handler-added-' + canvasId)) {
                        form.addEventListener('submit', submitHandler, false);
                        form.setAttribute('data-submit-handler-added-' + canvasId, 'true');
                    }
                }

                // Sauvegarder aussi quand on quitte le mode dessin
                const originalSwitchToTextMode = window.switchToTextMode;
                window.switchToTextMode = function(fieldId, canvasIdParam) {
                    if (canvasIdParam === canvasId) {
                        // Vider le champ de dessin quand on passe en mode texte
                        const drawingInput = document.getElementById(canvasId + '_data');
                        const canvasEl = document.getElementById(canvasId);
                        if (drawingInput) {
                            drawingInput.value = '';
                        }
                        if (canvasEl) {
                            const ctxEl = canvasEl.getContext('2d');
                            ctxEl.clearRect(0, 0, canvasEl.width, canvasEl.height);
                        }
                    }
                    if (typeof originalSwitchToTextMode === 'function') {
                        originalSwitchToTextMode(fieldId, canvasIdParam);
                    } else {
                        const textarea = document.getElementById(fieldId);
                        const drawingInput = document.getElementById(canvasIdParam + '_data');
                        const canvasEl = document.getElementById(canvasIdParam);

                        if (textarea) {
                            textarea.style.display = 'block';
                            // Remettre l'attribut required si le champ était requis initialement
                            if (textarea.hasAttribute('data-required')) {
                                textarea.setAttribute('required', 'required');
                                textarea.removeAttribute('data-required');
                            }
                        }

                        // Vider le champ de dessin
                        if (drawingInput) {
                            drawingInput.value = '';
                        }
                        if (canvasEl) {
                            const ctxEl = canvasEl.getContext('2d');
                            ctxEl.clearRect(0, 0, canvasEl.width, canvasEl.height);
                        }

                        document.getElementById('canvas-container-' + canvasIdParam).style.display = 'none';
                        document.getElementById('btn-clear-' + canvasIdParam).style.display = 'none';
                        const btnInsert = document.getElementById('btn-insert-' + canvasIdParam);
                        if (btnInsert) btnInsert.style.display = 'none';
                    }
                };

                // Initialiser le canvas au chargement si nécessaire
                if (document.getElementById(canvasId)) {
                    setTimeout(initCanvas, 100);
                }

                // Vérifier au chargement si le textarea est masqué et retirer required si nécessaire
                // Et déterminer quel mode initialiser selon le type de réponse
                function checkAndManageRequiredOnLoad() {
                    const textarea = document.getElementById(textareaId);
                    const drawingInput = document.getElementById(canvasId + '_data');

                    if (textarea && textarea.style.display === 'none' && textarea.hasAttribute('required')) {
                        textarea.setAttribute('data-required', 'true');
                        textarea.removeAttribute('required');
                    }

                    // Vérifier le type de réponse pour initialiser le bon mode
                    const textValue = textarea ? textarea.value.trim() : '';
                    const drawingValue = drawingInput ? drawingInput.value.trim() : '';

                    // Si c'est une image (data URL), passer en mode dessin
                    if (textValue.startsWith('data:image/')) {
                        // C'est une image dans le textarea, passer en mode dessin
                        if (textarea) {
                            drawingInput.value = textValue;
                            textarea.value = '';
                            textarea.style.display = 'none';
                            if (textarea.hasAttribute('required')) {
                                textarea.setAttribute('data-required', 'true');
                                textarea.removeAttribute('required');
                            }
                        }
                        document.getElementById('canvas-container-' + canvasId).style.display = 'block';
                        document.getElementById('btn-clear-' + canvasId).style.display = 'inline-block';
                        const btnInsert = document.getElementById('btn-insert-' + canvasId);
                        if (btnInsert) btnInsert.style.display = 'inline-block';
                        // Charger l'image dans le canvas
                        setTimeout(function() {
                            if (canvas && drawingInput.value) {
                                const img = new Image();
                                img.onload = function() {
                                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                                };
                                img.src = drawingInput.value;
                            }
                        }, 200);
                    } else if (drawingValue && !textValue) {
                        // Il y a un dessin mais pas de texte, passer en mode dessin
                        if (textarea) {
                            textarea.style.display = 'none';
                            if (textarea.hasAttribute('required')) {
                                textarea.setAttribute('data-required', 'true');
                                textarea.removeAttribute('required');
                            }
                        }
                        document.getElementById('canvas-container-' + canvasId).style.display = 'block';
                        document.getElementById('btn-clear-' + canvasId).style.display = 'inline-block';
                        const btnInsert = document.getElementById('btn-insert-' + canvasId);
                        if (btnInsert) btnInsert.style.display = 'inline-block';
                        // Charger l'image dans le canvas
                        setTimeout(function() {
                            if (canvas && drawingInput.value) {
                                const img = new Image();
                                img.onload = function() {
                                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                                };
                                img.src = drawingInput.value;
                            }
                        }, 200);
                    } else if (textValue && !drawingValue) {
                        // Il y a du texte mais pas de dessin, rester en mode texte
                        if (drawingInput) {
                            drawingInput.value = '';
                        }
                    } else if (textValue && drawingValue) {
                        // Texte et dessin présents (ex. ancienne donnée) : priorité au texte, vider le dessin pour cohérence
                        if (drawingInput) {
                            drawingInput.value = '';
                        }
                    } else {
                        // Aucune réponse, rester en mode texte par défaut
                        if (drawingInput) {
                            drawingInput.value = '';
                        }
                    }
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', checkAndManageRequiredOnLoad);
                } else {
                    checkAndManageRequiredOnLoad();
                }
            })();
        </script>
        @break
    @case(21)
        @php
            $field_image_id = 'field_image_' . $form_field->id;
            $image_position = $form_field->image_position ?? 'right'; // Par défaut: droite
            $upload_col_order = ($image_position == 'left') ? 'order-2' : 'order-1';
            $preview_col_order = ($image_position == 'left') ? 'order-1' : 'order-2';
        @endphp
        <div class="row mb-4">
            <div class="col-md-12">
                <label class="form-label mb-3"><strong>{{ $form_field->field }}</strong></label>
                <div class="card border">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 {{ $upload_col_order }}">
                                <div class="mb-3">
                                    <label class="form-label">{{ __('app.upload_image') }}</label>
                                    <input type="file" class="form-control" id="image_{{ $field_image_id }}" name="field_image[{{ $form_field->id }}]" accept="image/*" {{ $required }} {{ $disabled }} onchange="previewImage(this, 'preview_{{ $field_image_id }}', 'placeholder_{{ $field_image_id }}')"/>
                                    <small class="form-text text-muted">{{ __('app.image_upload_hint') }}</small>
                                </div>
                            </div>
                            <div class="col-md-6 {{ $preview_col_order }}">
                                <div class="text-center">
                                    <label class="form-label">{{ __('app.image_preview') }}</label>
                                    <div class="border rounded p-3" style="min-height: 200px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa;">
                                        @if ($answer)
                                            <img id="preview_{{ $field_image_id }}" src="{{ $answer }}" alt="{{ $form_field->field }}" class="img-fluid" style="max-width: 100%; max-height: 300px; border-radius: 4px;" />
                                            <div id="placeholder_{{ $field_image_id }}" style="display: none;" class="text-muted">
                                                <i class="ti ti-photo fs-1"></i>
                                                <p class="mt-2">{{ __('app.no_image_selected') }}</p>
                                            </div>
                                        @else
                                            <img id="preview_{{ $field_image_id }}" src="" alt="" class="img-fluid" style="max-width: 100%; max-height: 300px; border-radius: 4px; display: none;" />
                                            <div id="placeholder_{{ $field_image_id }}" class="text-muted">
                                                <i class="ti ti-photo fs-1"></i>
                                                <p class="mt-2">{{ __('app.no_image_selected') }}</p>
                                            </div>
                                        @endif
                                    </div>
                                    @if ($answer)
                                        <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeImage('{{ $field_image_id }}')" {{ $disabled }}>
                                            <i class="ti ti-trash"></i> {{ __('app.remove_image') }}
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            function previewImage(input, previewId, placeholderId) {
                const file = input.files[0];
                const preview = document.getElementById(previewId);
                const placeholder = document.getElementById(placeholderId);

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                        if (placeholder) placeholder.style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.src = '';
                    preview.style.display = 'none';
                    if (placeholder) placeholder.style.display = 'block';
                }
            }

            function removeImage(fieldImageId) {
                const input = document.getElementById('image_' + fieldImageId);
                const preview = document.getElementById('preview_' + fieldImageId);
                const placeholder = document.getElementById('placeholder_' + fieldImageId);

                if (input) input.value = '';
                if (preview) {
                    preview.src = '';
                    preview.style.display = 'none';
                }
                if (placeholder) placeholder.style.display = 'block';
            }
        </script>
        @break
    @default
        <p>{{ $form_field->field }}</p>
@endswitch