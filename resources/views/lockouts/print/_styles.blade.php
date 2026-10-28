<style>
    html, body {
        margin: 0;
        padding: 0;
        background: #fff;
        color: #000;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        line-height: 1.25;
    }

    body, p, td, th, div, span, label, small, h1, h2, h3, h4, li {
        color: #000;
    }

    p { margin: 0 0 4px; }

    img { vertical-align: middle; }

    .page-break-before {
        page-break-before: always;
        break-before: page;
    }

    .keep-together,
    .sign-block,
    .deficiency-item {
        page-break-inside: avoid;
        break-inside: avoid;
    }

    .section-banner {
        background: #009efb;
        color: #fff;
        font-weight: 700;
        text-align: center;
        font-size: 11px;
        line-height: 1.25;
        padding: 5px 8px;
        margin: 10px 0 0;
        page-break-after: avoid;
        break-after: avoid;
        page-break-inside: avoid;
        break-inside: avoid;
    }

    .section-banner,
    .section-banner * {
        color: #fff !important;
    }

    .block-title {
        font-weight: 700;
        font-size: 12px;
        margin: 10px 0 2px;
        page-break-after: avoid;
        break-after: avoid;
    }

    .role-bar {
        display: block;
        background: #FAAB34;
        color: #000;
        font-weight: 700;
        font-size: 11px;
        padding: 2px 4px;
        margin: 0 0 4px;
        page-break-after: avoid;
        break-after: avoid;
    }

    .hint {
        font-size: 9px;
        margin: 0 0 6px;
    }

    table.box,
    table.sheet,
    table.plain,
    table.sign-block,
    table.seal-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0 0 4px;
    }

    table.box td {
        border: 1px solid #333;
        padding: 6px 8px;
        vertical-align: middle;
    }

    table.sheet {
        margin-top: 0;
        margin-bottom: 8px;
    }

    table.sheet th,
    table.sheet td {
        border: 1px solid #333;
        padding: 3px 4px;
        vertical-align: top;
        font-size: 9px;
    }

    table.sheet thead th {
        vertical-align: middle;
    }

    table.sheet thead {
        display: table-header-group;
    }

    table.sheet thead th {
        color: #0074ba;
        font-weight: 700;
        background: #fff;
        text-align: left;
    }

    table.sheet tr,
    table.sheet td,
    table.sheet th {
        page-break-inside: avoid;
        break-inside: avoid;
    }

    table.plain td {
        border: none;
        padding: 2px 4px;
        vertical-align: middle;
    }

    .center { text-align: center; }
    .equip-id { font-weight: 700; font-size: 14px; margin-bottom: 4px; }
    .doc-kicker { font-size: 12px; margin-bottom: 4px; }
    .doc-title { font-size: 16px; font-weight: 700; letter-spacing: 0.3px; }
    .meta-line { margin-bottom: 3px; }
    .proc-label { font-size: 12px; }
    .proc-title {
        text-decoration: underline;
        font-weight: 700;
        font-size: 13px;
        margin-top: 8px;
    }

    .status-cell {
        text-align: center;
        font-weight: 700;
        font-size: 13px;
        padding: 6px 8px;
    }

    .bg-color-draft { background: #d5cea9; }
    .bg-color-draft,
    .bg-color-draft * { color: #000 !important; }

    .bg-color-writed { background: #0074ba; }
    .bg-color-writed,
    .bg-color-writed * { color: #fff !important; }

    .bg-color-verified { background: #f0ec26; }
    .bg-color-verified,
    .bg-color-verified * { color: #000 !important; }

    .bg-color-in_verification { background: #ff6b6b; }
    .bg-color-in_verification,
    .bg-color-in_verification * { color: #fff !important; }

    .bg-color-approved { background: #23c260; }
    .bg-color-approved,
    .bg-color-approved * { color: #fff !important; }

    .reason-label { margin: 6px 0 2px; }
    .reason-line,
    .write-line {
        border-bottom: 1px solid #000;
        height: 16px;
        margin: 4px 0;
    }

    table.seal-table { margin: 4px 0 8px; }
    table.seal-table td {
        border: none;
        padding: 5px 3px 0;
        vertical-align: bottom;
    }
    .seal-num { width: 22px; font-weight: 700; }
    .seal-tag { width: 18px; white-space: nowrap; }
    .seal-blank { border-bottom: 1px solid #000; width: 34%; height: 14px; }
    .seal-blank.short { width: 20%; }

    table.sign-block { margin: 2px 0 8px; }
    table.sign-block td {
        border: none;
        width: 33.33%;
        text-align: center;
        vertical-align: top;
        padding: 2px 6px 0;
        font-size: 9px;
    }
    .sign-line {
        border-bottom: 1px solid #000;
        margin: 0 8px 4px;
        line-height: 1.3;
        white-space: nowrap;
    }

    .count-box {
        display: inline-block;
        border: 1px solid #000;
        min-width: 22px;
        text-align: center;
        padding: 1px 6px;
        margin-right: 6px;
        font-weight: 700;
    }

    table.consignation-table { table-layout: fixed; }
    table.consignation-table th,
    table.consignation-table td {
        font-size: 7.5px;
        line-height: 1.15;
        padding: 2px 3px;
        word-wrap: break-word;
        overflow-wrap: anywhere;
    }
    table.consignation-table thead th {
        text-align: center;
        color: #0074ba !important;
    }

    table.consignation-table th.nowrap,
    table.consignation-table td.initial {
        white-space: nowrap;
    }

    .padlock-no {
        color: #F55151 !important;
        font-weight: 700;
        font-size: 14px;
        line-height: 1;
    }

    .note-line,
    .note-line * { color: #000 !important; }
    .note-line p { display: inline; margin: 0; }
    .note-image { margin-top: 4px; }

    .checkbox {
        display: inline-block;
        width: 10px;
        height: 10px;
        border: 1px solid #000;
        margin-right: 5px;
        vertical-align: -1px;
    }

    .deficiency-item { margin: 0 0 8px; }
    .danger,
    .danger * { color: #F55151 !important; }

    .major-warning {
        font-weight: 700;
        text-transform: uppercase;
        margin: 12px 0;
        page-break-inside: avoid;
        break-inside: avoid;
    }

    .linked-title {
        text-align: center;
        font-size: 14px;
        font-weight: 700;
        margin: 0 0 8px;
        page-break-after: avoid;
        break-after: avoid;
    }
</style>
