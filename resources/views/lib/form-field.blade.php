@php 
    // Les champs de type 1, 2, 11, 12, 13, 14, 15 sont des champs de présentation, pas de saisie
    // Ils ne doivent jamais être required car ce sont des inputs hidden
    $is_presentation_field = in_array($form_field->type, array(1, 2, 11, 12, 13, 14, 15));
    $required = (!$is_presentation_field && $form_field->required) ? 'required' : ''; 
@endphp
@php $disabled = isset($is_view) && $is_view == true ? 'disabled' : ''; @endphp
@php $answer = isset($user_form) && array_key_exists($form_field->field, $user_form->answers) ? $user_form->answers[$form_field->field] : '' @endphp
@if ($is_presentation_field)
    <input type="hidden" name="{{ $form_field->field }}" value="{{ $answer }}"/>
@endif
@switch($form_field->type)
    @case(1)
        <h4 class="section-title">{{ $form_field->field }}</h4>
        @break
    @case(2)
        <hr/>
        @break
    @case(3)
        <div class="form-section-cell">
            <div class="form-field-label">{{ $form_field->field }}</div>
            <input type="text" class="form-field-input" name="{{ $form_field->field }}" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
        </div>
        @break
    @case(4)
        <div class="form-section-cell">
            <div class="form-field-label">{{ $form_field->field }}</div>
            <input type="number" class="form-field-input" name="{{ $form_field->field }}" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
        </div>
        @break
    @case(5)
        <div class="form-section-cell">
            <div class="form-field-label">{{ $form_field->content }}</div>
            <select class="form-select-style" name="{{ $form_field->field }}" {{ $required }} {{ $disabled }}>
                <option value=""></option>
                @foreach ($form_field->list as $value)
                    @php $selected = $answer == $value ? 'selected' : ''; @endphp;
                    <option value="{{ $value }}" {{ $selected }}>{{ $value }}</option>
                @endforeach
            </select>
        </div>
        @break
    @case(6)
        <div class="form-section-cell">
            <div class="form-field-label">{{ $form_field->field }}</div>
            <input type="tel" class="form-field-input" name="{{ $form_field->field }}" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
        </div>
        @break
    @case(7)
        <div class="form-section-cell">
            <div class="form-field-label">{{ $form_field->field }}</div>
            <input type="email" class="form-field-input" name="{{ $form_field->field }}" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
        </div>
        @break
    @case(8)
        <div class="form-section-cell">
            <div class="form-field-label">{{ $form_field->field }}</div>
            <div class="text-center mt-2">
                @php $checked = $answer ? 'checked' : ''; @endphp
                <input type="checkbox" class="form-check-input" name="{{ $form_field->field }}" value="1" {{ $checked }} {{ $required }} {{ $disabled }}/>
            </div>
        </div>
        @break
    @case(9)
        <div class="form-section-cell">
            <div class="form-field-label">{{ $form_field->field }}</div>
            <input type="date" class="form-field-input" name="{{ $form_field->field }}" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
        </div>
        @break
    @case(10)
        <div class="form-section-cell">
            <div class="form-field-label">{{ $form_field->field }}</div>
            <input type="number" class="form-field-input" name="{{ $form_field->field }}" value="{{ $answer }}" {{ $required }} {{ $disabled }}/>
        </div>
        @break
    @case(11)
        <h5 class="section-title" style="font-size: 18px;">{{ $form_field->field }}</h5>
        @break
    @case(12)
        <span class="mb-3 badge  bg-default-subtle text-none" style="border: solid 1px #eee;padding: 20px;width: 100%;text-align: left;--bs-badge-color: #000;">
            {{ $form_field->content }}
        </span>
        @break
    @case(13)
        <span class="mb-3 badge  bg-primary-subtle text-primary" style="padding: 20px;width: 100%;text-align: left;--bs-badge-color: #000;">
            {{ $form_field->content }}
        </span>
        @break
    @case(14)
        <span class="mb-3 badge  bg-warning-subtle text-warning" style="padding: 20px;width: 100%;text-align: left;--bs-badge-color: #000;">
            {{ $form_field->content }}
        </span>
        @break
    @case(15)
        <span class="mb-3 badge  bg-danger-subtle text-danger" style="padding: 20px;width: 100%;text-align: left;--bs-badge-color: #000;">
            {{ $form_field->content }}
        </span>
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
        <div class="form-section-cell">
            <div class="form-field-label">{{ $form_field->field }}</div>
            <select class="form-select-style assign-user-select2" name="{{ $form_field->field }}" {{ $required }} {{ $disabled }}>
                <option value=""></option>
                @foreach ($assign_users as $assign_user)
                    @php $selected = $answer == $assign_user->id ? 'selected' : ''; @endphp;
                    <option value="{{ $assign_user->id }}" {{ $selected }}>{{ $assign_user->fname }} {{ $assign_user->lname }}</option>
                @endforeach
            </select>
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
            
            <!-- Textarea pour le texte -->
            <textarea id="{{ $field_id }}" class="form-textarea" name="{{ $form_field->field }}" rows="{{ $rows }}" {{ $required }} {{ $disabled }}>{{ $answer }}</textarea>
            
            <!-- Canvas pour le dessin/écriture au stylet -->
            <div id="canvas-container-{{ $canvas_id }}" style="display: none; margin-top: 10px; position: relative;">
                <div style="border: 2px solid #ddd; border-radius: 4px; background: white; padding: 5px;">
                    <canvas id="{{ $canvas_id }}" style="display: block; cursor: crosshair; background: white; width: 100%; max-width: 100%; touch-action: none;"></canvas>
                </div>
                <small class="text-muted d-block mt-2">
                    <i class="ti ti-info-circle"></i> Utilisez votre souris, votre doigt ou un stylet pour dessiner/écrire
                </small>
            </div>
            <!-- Champ caché pour le dessin - toujours présent dans le formulaire (en dehors du conteneur masqué) -->
            <!-- Le nom du champ utilise un underscore pour éviter la conversion en espace par le contrôleur -->
            <input type="hidden" id="{{ $canvas_id }}_data" name="{{ str_replace(' ', '_', $form_field->field) }}_drawing" value="">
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
                    if (drawingInput) {
                        // Ne sauvegarder que si ce n'est pas un canvas vide
                        const emptyCanvas = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';
                        if (dataURL && dataURL !== emptyCanvas) {
                            drawingInput.value = dataURL;
                            console.log('Dessin sauvegardé automatiquement');
                        }
                    }
                }
                
                // Fonctions globales
                window.switchToTextMode = function(fieldId, canvasId) {
                    document.getElementById(fieldId).style.display = 'block';
                    document.getElementById('canvas-container-' + canvasId).style.display = 'none';
                    document.getElementById('btn-clear-' + canvasId).style.display = 'none';
                    document.getElementById('btn-insert-' + canvasId).style.display = 'none';
                };
                
                window.switchToDrawMode = function(fieldId, canvasId) {
                    document.getElementById(fieldId).style.display = 'none';
                    document.getElementById('canvas-container-' + canvasId).style.display = 'block';
                    document.getElementById('btn-clear-' + canvasId).style.display = 'inline-block';
                    document.getElementById('btn-insert-' + canvasId).style.display = 'inline-block';
                    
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
                        const dataURL = canvasEl.toDataURL('image/png');
                        if (dataURL && dataURL !== 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==') {
                            drawingInput.value = dataURL;
                        }
                    }
                }
                
                // Intercepter la soumission du formulaire pour sauvegarder le dessin
                const form = document.getElementById(canvasId)?.closest('form');
                if (form) {
                    form.addEventListener('submit', function(e) {
                        ensureDrawingSaved();
                    });
                }
                
                // Sauvegarder aussi quand on quitte le mode dessin
                const originalSwitchToTextMode = window.switchToTextMode;
                window.switchToTextMode = function(fieldId, canvasIdParam) {
                    if (canvasIdParam === canvasId) {
                        ensureDrawingSaved();
                    }
                    if (typeof originalSwitchToTextMode === 'function') {
                        originalSwitchToTextMode(fieldId, canvasIdParam);
                    } else {
                        document.getElementById(fieldId).style.display = 'block';
                        document.getElementById('canvas-container-' + canvasIdParam).style.display = 'none';
                        document.getElementById('btn-clear-' + canvasIdParam).style.display = 'none';
                    }
                };
                
                // Initialiser le canvas au chargement si nécessaire
                if (document.getElementById(canvasId)) {
                    setTimeout(initCanvas, 100);
                }
            })();
        </script>
        @break
    @case(21)
        @php
            $field_name_html = str_replace(' ', '_', $form_field->field);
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
                                    <input type="file" class="form-control" id="image_{{ $field_name_html }}" name="{{ $field_name_html }}" accept="image/*" {{ $required }} {{ $disabled }} onchange="previewImage(this, 'preview_{{ $field_name_html }}', 'placeholder_{{ $field_name_html }}')"/>
                                    <small class="form-text text-muted">{{ __('app.image_upload_hint') }}</small>
                                </div>
                            </div>
                            <div class="col-md-6 {{ $preview_col_order }}">
                                <div class="text-center">
                                    <label class="form-label">{{ __('app.image_preview') }}</label>
                                    <div class="border rounded p-3" style="min-height: 200px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa;">
                                        @if ($answer)
                                            <img id="preview_{{ $field_name_html }}" src="{{ $answer }}" alt="{{ $form_field->field }}" class="img-fluid" style="max-width: 100%; max-height: 300px; border-radius: 4px;" />
                                            <div id="placeholder_{{ $field_name_html }}" style="display: none;" class="text-muted">
                                                <i class="ti ti-photo fs-1"></i>
                                                <p class="mt-2">{{ __('app.no_image_selected') }}</p>
                                            </div>
                                        @else
                                            <img id="preview_{{ $field_name_html }}" src="" alt="" class="img-fluid" style="max-width: 100%; max-height: 300px; border-radius: 4px; display: none;" />
                                            <div id="placeholder_{{ $field_name_html }}" class="text-muted">
                                                <i class="ti ti-photo fs-1"></i>
                                                <p class="mt-2">{{ __('app.no_image_selected') }}</p>
                                            </div>
                                        @endif
                                    </div>
                                    @if ($answer)
                                        <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeImage('{{ $field_name_html }}')" {{ $disabled }}>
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
            
            function removeImage(fieldName) {
                const input = document.getElementById('image_' + fieldName);
                const preview = document.getElementById('preview_' + fieldName);
                const placeholder = document.getElementById('placeholder_' + fieldName);
                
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