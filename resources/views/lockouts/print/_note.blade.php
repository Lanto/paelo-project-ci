@if (trim(strip_tags((string) ($note->label_fr ?? ''))) !== '')
    <div class="note-line">{!! $note->label_fr !!}</div>
@endif
@if (trim(strip_tags((string) ($note->label_en ?? ''))) !== '')
    <div class="note-line">{!! $note->label_en !!}</div>
@endif
@php
    $noteImage = $note->getRawOriginal('image');
@endphp
@if ($noteImage)
    <div class="note-image">
        @include('lockouts.print._image', [
            'src' => \App\Models\Notes::PUBLIC_STORAGE.$noteImage,
            'alt' => '',
            'max' => 160,
            'style' => 'max-width:70px; max-height:70px;',
        ])
    </div>
@endif
