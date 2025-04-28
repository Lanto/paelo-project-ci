<div class="qr-container mb-4">
    <img src="{{ $qrCode }}" alt="QR Code">
</div>
<div class="d-flex gap-2 justify-content-center">
    <a href="{{ route('users.downloadQrCode', [$locale, $id]) }}" class="btn btn-primary">
        {{ __('app.download') }}
    </a>
</div>

<style>
    .qr-container {
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
        display: inline-block;
    }

    .qr-container img {
        max-width: 100%;
        height: auto;
    }
</style> 