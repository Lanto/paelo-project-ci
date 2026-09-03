@if (file_exists(public_path('assets/css/bootstrap.css')))
<style>
{!! file_get_contents(public_path('assets/css/bootstrap.css')) !!}
</style>
@endif

<style>
    body {
        font-size: 0.85rem;
    }

    h2 {
        font-size: 1.2rem;
    }

    h3 {
        font-size: 1rem;
    }

    h4 {
        font-size: 0.95rem;
    }

    .page-break-before {
        page-break-before: always;
    }

    table.table {
        border-collapse: collapse;
    }

    table.table > :not(caption) > * > * {
        padding: 0.35rem 0.5rem;
    }

    table.table-bordered th,
    table.table-bordered td {
        border: 1px solid #333;
    }

    table.no-border,
    table.no-border th,
    table.no-border td {
        border: none !important;
    }

    .border-bottom {
        border-bottom: 1px solid #333 !important;
    }

    .note-label-full {
        white-space: normal !important;
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }

    .note-label-full p {
        margin: 0;
    }

    .note-label-full strong,
    .note-label-full em {
        font-weight: bold;
        font-style: italic;
    }

    .note-label-line {
        display: block !important;
        width: 100%;
        white-space: normal !important;
        margin-bottom: 0.35rem;
    }

    .note-label-line:last-child {
        margin-bottom: 0;
    }

    .note-label-lang {
        font-weight: 600;
    }

    .note-label-content p,
    .note-label-line p {
        display: inline;
        margin: 0;
    }
</style>
