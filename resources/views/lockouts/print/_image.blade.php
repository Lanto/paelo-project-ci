@php
    $encodedSrc = \App\Support\LockoutPrintImage::src($src ?? null, (int) ($max ?? 280));
@endphp
@if ($encodedSrc)
    <img
        src="{{ $encodedSrc }}"
        alt="{{ $alt ?? '' }}"
        @if (!empty($title)) title="{{ $title }}" @endif
        @if (!empty($style)) style="{{ $style }}" @endif
    >
@endif
