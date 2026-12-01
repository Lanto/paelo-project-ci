@extends('layouts.app-bo')
@section('title', $form->name)
@section('content')
@php use Illuminate\Support\Facades\Storage; @endphp


<style>
    /* Variables CSS */
    :root {
        --primary-color: #5d87ff;
        --primary-hover: #4c6ef5;
        --text-primary: #2c3e50;
        --text-secondary: #5a6a85;
        --border-color: #e3e8ef;
        --border-hover: #b8c5d6;
        --bg-card: #ffffff;
        --bg-hover: #fafbfe;
        --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.02);
        --shadow-md: 0 4px 12px rgba(93, 135, 255, 0.08);
        --shadow-lg: 0 8px 20px rgba(0, 0, 0, 0.15);
        --radius-sm: 8px;
        --radius-md: 10px;
        --radius-lg: 12px;
        --radius-xl: 16px;
    }

    .form-table-style {
        border-collapse: collapse;
        width: 100%;
    }

    /* Scrollbar personnalisée */
    .niobec-form-content::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    .niobec-form-content::-webkit-scrollbar-track {
        background: #f1f3f5;
        border-radius: 10px;
    }

    .niobec-form-content::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    .niobec-form-content::-webkit-scrollbar-thumb:hover {
        background: #5d87ff;
    }

    /* Layout horizontal moderne avec cartes */
    .form-section-cell-horizontal {
        display: flex;
        align-items: center;
        padding: 20px 24px;
        margin-bottom: 16px;
        background: linear-gradient(135deg, #ffffff 0%, #fafbfe 100%);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    .form-section-cell-horizontal:hover {
        background: linear-gradient(135deg, #fafbfe 0%, #f5f8fc 100%);
        border-color: #5d87ff;
        box-shadow: 0 4px 12px rgba(93, 135, 255, 0.08);
        transform: translateY(-1px);
    }

    .form-field-label-horizontal {
        flex: 0 0 32%;
        max-width: 32%;
        padding-right: 28px;
        font-weight: 600;
        color: #2c3e50;
        font-size: 14.5px;
        line-height: 1.6;
        display: flex;
        align-items: center;
    }

    .form-field-input-container {
        flex: 1;
        min-width: 0;
    }

    /* Ancien layout vertical (pour backward compatibility) */
    .form-section-cell {
        padding: 20px 24px;
        margin-bottom: 16px;
        background: linear-gradient(135deg, #ffffff 0%, #fafbfe 100%);
        /* border: 1px solid #e8ecf1; */
        border-radius: 12px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    .form-section-cell:hover {
        background: linear-gradient(135deg, #fafbfe 0%, #f5f8fc 100%);
        border-color: #5d87ff;
        box-shadow: 0 4px 12px rgba(93, 135, 255, 0.08);
        transform: translateY(-1px);
    }

    .form-field-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 14px;
        text-align: left;
        font-size: 14.5px;
        padding: 0;
        background: transparent;
        border: none;
    }

    .form-field-input {
        width: 100%;
        padding: 13px 18px;
        border: 2px solid #191a1b;
        border-radius: 10px;
        font-size: 14.5px;
        background-color: #ffffff;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        color: #2c3e50;
        font-weight: 400;
        line-height: 1.5;
    }

    .form-field-input:hover {
        border-color: #b8c5d6;
        background-color: #fafbfe;
    }

    .form-field-input:focus {
        border-color: #5d87ff;
        box-shadow: 0 0 0 5px rgba(93, 135, 255, 0.1);
        outline: none;
        background-color: #ffffff;
        transform: scale(1.005);
    }

    .form-field-input:disabled {
        background-color: #f5f7fa;
        color: #95a5ba;
        cursor: not-allowed;
        border-color: #e9ecef;
    }

    .form-textarea {
        width: 100%;
        min-height: 120px;
        padding: 13px 18px;
        border: 2px solid #191a1b;
        border-radius: 10px;
        text-align: left;
        font-size: 14.5px;
        background-color: #ffffff;
        resize: vertical;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        color: #2c3e50;
        font-weight: 400;
        line-height: 1.6;
    }

    .form-textarea:hover {
        border-color: #b8c5d6;
        background-color: #fafbfe;
    }

    .form-textarea:focus {
        border-color: #5d87ff;
        box-shadow: 0 0 0 5px rgba(93, 135, 255, 0.1);
        outline: none;
        background-color: #ffffff;
    }

    .form-select-style {
        width: 100%;
        padding: 13px 18px;
        border: 2px solid #191a1b;
        border-radius: 10px;
        font-size: 14.5px;
        background-color: #ffffff;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        color: #2c3e50;
        font-weight: 400;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 14 14'%3E%3Cpath fill='%235d87ff' d='M7 10L2 5h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 45px;
    }

    .form-select-style:hover {
        border-color: #b8c5d6;
        background-color: #fafbfe;
    }

    .form-select-style:focus {
        border-color: #5d87ff;
        box-shadow: 0 0 0 5px rgba(93, 135, 255, 0.1);
        outline: none;
        background-color: #ffffff;
    }

    .form-select-style:disabled {
        background-color: #f5f7fa;
        color: #95a5ba;
        cursor: not-allowed;
        border-color: #e9ecef;
    }

    /* Cases à cocher du formulaire : coche verte (uniquement sur cette page) */
    .niobec-form-content .form-check-input {
        width: 22px;
        height: 22px;
        min-width: 22px;
        min-height: 22px;
        cursor: pointer;
        border: 2px solid #cbd5e1;
        border: 2px solid #191a1b;
        background-color: #fff;
        border-radius: 6px;
        appearance: none;
        -webkit-appearance: none;
        transition: all 0.2s ease;
        flex-shrink: 0;
        margin: 0;
        vertical-align: middle;
    }
    .niobec-form-content .form-check-input:hover {
        border-color: #22c55e;
        background-color: #f0fdf4;
    }
    .niobec-form-content .form-check-input:checked {
        background-color: #22c55e;
        border-color: #22c55e;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'%3E%3C/polyline%3E%3C/svg%3E");
        background-size: 14px 14px;
        background-position: center;
        background-repeat: no-repeat;
        box-shadow: 0 2px 6px rgba(34, 197, 94, 0.35);
    }
    .niobec-form-content .form-check-input:focus {
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.25);
        border-color: #22c55e;
        outline: none;
    }
    .niobec-form-content .form-check-input:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        background-color: #f1f5f9;
    }
    /* En mode lecture, case cochée = garder le vert et la coche visibles */
    .niobec-form-content .form-check-input:disabled:checked {
        opacity: 1;
        background-color: #22c55e;
        border-color: #22c55e;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'%3E%3C/polyline%3E%3C/svg%3E");
        background-size: 14px 14px;
        background-position: center;
        background-repeat: no-repeat;
    }
    .niobec-form-content .form-check {
        padding-left: 0;
        display: flex;
        align-items: center;
        min-height: 22px;
    }

    .section-title {
        font-weight: 700;
        font-size: 20px;
        color: #1a2332;
        text-align: left;
        padding: 18px 28px;
        margin: 32px 0 24px 0;
        background: linear-gradient(135deg, #5d87ff 0%, #4c6ef5 100%);
        color: #ffffff;
        border-radius: 12px;
        text-transform: none;
        letter-spacing: 0.3px;
        position: relative;
        box-shadow: 0 4px 16px rgba(93, 135, 255, 0.15);
        border: none;
    }

    .section-title:before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: rgba(255, 255, 255, 0.4);
        border-radius: 12px 0 0 12px;
    }

    .images-column {
        background: linear-gradient(180deg, #f8fafd 0%, #f0f4f9 100%);
        border-right: 1px solid #e3e8ef;
        padding: 24px;
    }

    .form-column {
        background-color: #ffffff;
        padding: 12px;
    }

    .form-image-item {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .form-image-item:hover {
        transform: scale(1.05);
        z-index: 200 !important;
    }

    .form-image-item img {
        border-radius: 16px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* Amélioration du wrapper de formulaire */
    .niobec-form-content {
        padding: 40px;
        background: linear-gradient(135deg, #ffffff 0%, #fafbfe 100%);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        border: 1px solid #f0f3f7;
    }

    .form-section-wrapper {
        margin-bottom: 0;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .form-section-cell-horizontal {
            flex-direction: column;
            align-items: flex-start;
            padding: 18px 20px;
        }

        .form-field-label-horizontal {
            flex: 1 1 100%;
            max-width: 100%;
            padding-right: 0;
            padding-bottom: 14px;
            font-size: 14px;
        }

        .form-field-input-container {
            width: 100%;
        }

        .niobec-form-content {
            padding: 24px 20px;
        }

        .section-title {
            font-size: 18px;
            padding: 16px 20px;
            margin: 24px 0 20px 0;
        }

        .btn-lg {
            width: 100%;
            margin: 8px 0 !important;
        }
    }

    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }

    /* Selection color */
    ::selection {
        background-color: rgba(93, 135, 255, 0.2);
        color: #1a2332;
    }

    /* Placeholder styling */
    .form-field-input::placeholder,
    .form-textarea::placeholder,
    .form-select-style::placeholder {
        color: #95a5ba;
        opacity: 0.7;
        font-style: italic;
    }

    /* Focus visible pour accessibilité */
    *:focus-visible {
        outline: 2px solid #5d87ff;
        outline-offset: 2px;
    }

    /* Animation de chargement */
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-section-cell-horizontal,
    .form-section-cell {
        animation: slideInUp 0.4s ease-out backwards;
    }

    .form-section-cell-horizontal:nth-child(1) { animation-delay: 0.05s; }
    .form-section-cell-horizontal:nth-child(2) { animation-delay: 0.1s; }
    .form-section-cell-horizontal:nth-child(3) { animation-delay: 0.15s; }
    .form-section-cell-horizontal:nth-child(4) { animation-delay: 0.2s; }
    .form-section-cell-horizontal:nth-child(5) { animation-delay: 0.25s; }

    /* Amélioration des badges */
    .badge {
        font-weight: 500;
        letter-spacing: 0.3px;
        padding: 16px 24px !important;
        border-radius: 10px !important;
        font-size: 14.5px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }

    /* Style pour les champs requis */
    .form-field-label-horizontal .text-danger,
    .form-field-label .text-danger {
        margin-left: 6px;
        font-size: 16px;
        font-weight: bold;
        color: #e74c3c;
    }

    /* Amélioration du card body */
    .card-body.p-0 {
        overflow: hidden;
        background: linear-gradient(135deg, #fafbfe 0%, #f5f8fc 100%);
    }

    .card {
        border-radius: 16px;
        border: 1px solid #e8ecf1;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .card-header {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafd 100%);
        border-bottom: 2px solid #e8ecf1;
        padding: 24px 32px;
    }

    .card-title {
        font-size: 22px;
        font-weight: 700;
        color: #1a2332;
        margin: 0;
    }

    /* Boutons actions */
    .form-actions {
        margin-top: 40px;
        padding-top: 32px;
        border-top: 2px solid #e8ecf1;
        background: linear-gradient(180deg, transparent 0%, rgba(255, 255, 255, 0.5) 100%);
        border-radius: 0 0 16px 16px;
    }

    .btn-lg {
        padding: 14px 32px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-lg:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15) !important;
    }

    .btn-success {
        background: linear-gradient(135deg, #13deb9 0%, #06b99a 100%);
        border: none;
    }

    .btn-outline-primary {
        border: 2px solid #5d87ff;
        color: #5d87ff;
        background: transparent;
    }

    .btn-outline-primary:hover {
        background: #5d87ff;
        color: #ffffff;
        border-color: #5d87ff;
    }
        padding: 10px;
        min-height: 800px;
        border-right: 2px solid #dee2e6;
    }

    .form-column {
        padding: 20px;
        background-color: #fff;
    }

    .form-section-wrapper {
        margin-bottom: 20px;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        overflow: hidden;
    }

    .form-actions {
        margin-top: 30px;
        padding: 20px;
        border-top: 2px solid #dee2e6;
        background-color: #f8f9fa;
    }

    .submit-confirm-modal .modal-content {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
    }

    .submit-confirm-modal .modal-header,
    .submit-confirm-modal .modal-footer {
        padding: 22px 28px;
    }

    .submit-confirm-modal .modal-body {
        padding: 24px 28px;
    }

    .submit-confirm-modal .modal-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #eef2ff;
    }

    .submit-confirm-modal .selected-user-box,
    .submit-confirm-modal .trainee-access-warning {
        padding: 16px;
        border-radius: 8px;
        background: #f5f7fb;
    }

    .submit-confirm-modal .trainee-access-warning {
        border-left: 4px solid #5d87ff;
        background: #f0f3fb;
    }

    .submit-confirm-modal .trainee-access-confirmation {
        padding: 16px;
        border-left: 4px solid #13b8a6;
        border-radius: 8px;
        background: #eaf9f6;
    }

    /* Mode sombre : contraste lisible sur le formulaire */
    [data-bs-theme="dark"] .card,
    [data-bs-theme="dark"] .card-header,
    [data-bs-theme="dark"] .card-body.p-0,
    [data-bs-theme="dark"] .form-column,
    [data-bs-theme="dark"] .niobec-form-content,
    [data-bs-theme="dark"] .images-column,
    [data-bs-theme="dark"] .form-actions {
        background: #1e2229 !important;
        background-image: none !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: #e8edf4;
    }

    [data-bs-theme="dark"] .card-header .text-primary,
    [data-bs-theme="dark"] .card-title {
        color: #8babff !important;
    }

    [data-bs-theme="dark"] .form-section-wrapper {
        border-color: rgba(255, 255, 255, 0.12);
        background: transparent;
    }

    [data-bs-theme="dark"] .form-section-cell-horizontal,
    [data-bs-theme="dark"] .form-section-cell {
        background: #262b34 !important;
        background-image: none !important;
        box-shadow: none;
        border-color: rgba(255, 255, 255, 0.08);
    }

    [data-bs-theme="dark"] .form-section-cell-horizontal:hover,
    [data-bs-theme="dark"] .form-section-cell:hover {
        background: #2d3340 !important;
        background-image: none !important;
        border-color: #5d87ff;
    }

    [data-bs-theme="dark"] .form-field-label-horizontal,
    [data-bs-theme="dark"] .form-field-label {
        color: #e8edf4 !important;
    }

    [data-bs-theme="dark"] .form-field-input,
    [data-bs-theme="dark"] .form-textarea,
    [data-bs-theme="dark"] .form-select-style {
        background-color: #151920 !important;
        border-color: rgba(255, 255, 255, 0.18) !important;
        color: #f1f4f9 !important;
    }

    [data-bs-theme="dark"] .form-field-input:hover,
    [data-bs-theme="dark"] .form-textarea:hover,
    [data-bs-theme="dark"] .form-select-style:hover {
        background-color: #1a1f28 !important;
        border-color: rgba(139, 171, 255, 0.45) !important;
    }

    [data-bs-theme="dark"] .form-field-input:focus,
    [data-bs-theme="dark"] .form-textarea:focus,
    [data-bs-theme="dark"] .form-select-style:focus {
        background-color: #151920 !important;
        border-color: #5d87ff !important;
        color: #f1f4f9 !important;
    }

    [data-bs-theme="dark"] .form-field-input:disabled,
    [data-bs-theme="dark"] .form-textarea:disabled,
    [data-bs-theme="dark"] .form-select-style:disabled {
        background-color: #2a303a !important;
        color: #a9b4c4 !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
    }

    [data-bs-theme="dark"] .form-field-input::placeholder,
    [data-bs-theme="dark"] .form-textarea::placeholder {
        color: #8b97a8 !important;
    }

    [data-bs-theme="dark"] .niobec-form-content .badge.bg-light {
        background-color: #2a303a !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
        color: #e8edf4 !important;
    }

    [data-bs-theme="dark"] .niobec-form-content .badge.bg-light .ti,
    [data-bs-theme="dark"] .niobec-form-content .badge.bg-light i {
        color: #a9b4c4 !important;
    }

    [data-bs-theme="dark"] .niobec-form-content .badge.bg-primary-subtle {
        background-color: rgba(93, 135, 255, 0.16) !important;
        border-color: rgba(93, 135, 255, 0.35) !important;
        color: #8babff !important;
    }

    [data-bs-theme="dark"] .niobec-form-content .badge.bg-warning-subtle {
        background-color: rgba(245, 159, 0, 0.16) !important;
        border-color: rgba(245, 159, 0, 0.35) !important;
        color: #ffc56a !important;
    }

    [data-bs-theme="dark"] .niobec-form-content .badge.bg-danger-subtle {
        background-color: rgba(231, 76, 60, 0.16) !important;
        border-color: rgba(231, 76, 60, 0.35) !important;
        color: #ff9b9b !important;
    }

    [data-bs-theme="dark"] .niobec-form-content .form-check-input {
        background-color: #151920;
        border-color: rgba(255, 255, 255, 0.35);
    }

    [data-bs-theme="dark"] .niobec-form-content .form-check-input:hover {
        background-color: rgba(34, 197, 94, 0.12);
    }

    [data-bs-theme="dark"] .niobec-form-content .form-check-input:disabled {
        background-color: #2a303a;
    }

    [data-bs-theme="dark"] .submit-confirm-modal .modal-content {
        background: #1e2229;
        color: #e8edf4;
    }

    [data-bs-theme="dark"] .submit-confirm-modal .modal-header,
    [data-bs-theme="dark"] .submit-confirm-modal .modal-footer {
        border-color: rgba(255, 255, 255, 0.1);
    }

    [data-bs-theme="dark"] .submit-confirm-modal .modal-title,
    [data-bs-theme="dark"] .submit-confirm-modal .fw-bold,
    [data-bs-theme="dark"] .submit-confirm-modal .text-dark {
        color: #f1f4f9 !important;
    }

    [data-bs-theme="dark"] .submit-confirm-modal .text-muted {
        color: #a9b4c4 !important;
    }

    [data-bs-theme="dark"] .submit-confirm-modal .modal-icon {
        background: rgba(93, 135, 255, 0.18);
    }

    [data-bs-theme="dark"] .submit-confirm-modal .selected-user-box,
    [data-bs-theme="dark"] .submit-confirm-modal .trainee-access-warning {
        background: #2a303a;
        color: #e8edf4;
    }

    [data-bs-theme="dark"] .submit-confirm-modal .trainee-access-confirmation {
        background: rgba(19, 184, 166, 0.14);
        color: #e8edf4;
    }

    [data-bs-theme="dark"] .select2-container--default .select2-selection--single {
        background-color: #151920 !important;
        border: 2px solid rgba(255, 255, 255, 0.18) !important;
        color: #f1f4f9 !important;
        min-height: 48px;
    }

    [data-bs-theme="dark"] .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #f1f4f9 !important;
        line-height: 44px;
    }

    [data-bs-theme="dark"] .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #8b97a8 !important;
    }

    [data-bs-theme="dark"] .select2-dropdown {
        background-color: #1e2229;
        border-color: rgba(255, 255, 255, 0.12);
        color: #e8edf4;
    }

    [data-bs-theme="dark"] .select2-container--default .select2-search--dropdown .select2-search__field {
        background-color: #151920;
        border-color: rgba(255, 255, 255, 0.18);
        color: #f1f4f9;
    }

    [data-bs-theme="dark"] .select2-container--default .select2-results__option {
        color: #e8edf4;
    }

    [data-bs-theme="dark"] .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #5d87ff;
        color: #ffffff;
    }

    [data-bs-theme="dark"] .btn-outline-primary {
        color: #8babff;
        border-color: #8babff;
    }

    [data-bs-theme="dark"] .btn-outline-primary:hover {
        background: #5d87ff;
        color: #ffffff;
        border-color: #5d87ff;
    }

</style>

<div class="main-content container-fluid">
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0 text-primary fw-bold">{{ $form->name }}</h4>
                <div class="d-flex gap-2">
            @if ($assigned_training)
            <a href="{{ route('presentiel.view', [$locale, $assigned_training->presentiel_id]) }}" class="btn btn-secondary btn-sm">
                <i class="ti ti-arrow-back-up"></i>
                {{ __("app.back") }}
            </a>
            @elseif (isset($user_form) && $user_form)
                @if (isset($form) && $form->is_supervisor == 1)
                {{-- Pour les formulaires de superviseur, retourner vers le dashboard --}}
                <a href="{{ route('train-user.index', [$locale, $user_form->category_id]) }}" class="btn btn-secondary btn-sm">
                    <i class="ti ti-arrow-back-up"></i>
                    {{ __("app.back") }}
                </a>
                @else
                {{-- Pour les autres formulaires, retourner vers la page d'assignation --}}
                <a href="{{ route('assign-users.view', [$locale, $user_form->user_id]) }}" class="btn btn-secondary btn-sm">
                    <i class="ti ti-arrow-back-up"></i>
                    {{ __("app.back") }}
                </a>
                @endif
            @else
            <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">
                <i class="ti ti-arrow-back-up"></i>
                {{ __("app.back") }}
            </a>
            @endif
            @if ($is_view && isset($user_form) && $user_form->completed)
            <a href="{{ route('user-form.print', [$locale, $user_form->id]) }}" target="_blank" class="btn btn-success btn-sm">
                <i class="ti ti-printer"></i>
                {{ __("app.print") }}
            </a>
            @endif
        </div>
            </div>
            <div class="card-body p-0">

                @php
                    $images_to_show = ($form_images ?? $form->images ?? collect());
                    $images_to_show = collect($images_to_show);
                @endphp

                <div class="row g-0">
                    @if ($images_to_show->count())
                        <div class="col-md-2 images-column">
                            @if ($images_to_show->count())
                                <div class="position-relative form-images-layer" style="min-height: 800px; width: 100%;">
                                    @foreach ($images_to_show as $form_image)
                                    @php
                                        $style_rules = [];
                                        $style_rules[] = 'position:absolute';
                                        $style_rules[] = 'max-width:180px';
                                        $style_rules[] = 'max-height:180px';
                                        $style_rules[] = 'background:#fff';
                                        $style_rules[] = 'padding:4px';
                                        $style_rules[] = 'border-radius:20px';
                                        $style_rules[] = 'box-shadow:0 2px 8px rgba(15,23,42,0.12)';
                                        $style_rules[] = 'margin-top:' . intval($form_image->margin_top ?? 0) . 'px';
                                        $style_rules[] = 'margin-left:' . intval($form_image->margin_left ?? 0) . 'px';
                                        $style_rules[] = 'margin-right:' . intval($form_image->margin_right ?? 0) . 'px';
                                        $style_rules[] = 'margin-bottom:' . intval($form_image->margin_bottom ?? 0) . 'px';
                                    @endphp
                                    <div class="form-image-item" style="{{ implode(';', $style_rules) }}; z-index: {{ 100 + $loop->index }};">
                                        <img src="{{ Storage::url($form_image->image_path) }}" alt="form-image-{{ $form_image->id }}" class="img-fluid" style="max-width: 100%; max-height: 100%;">
                                    </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        @endif
                    <div class="{{ $images_to_show->count() ? 'col-md-10' : 'col-md-12' }} form-column">
                            @if (!$is_view)
                            @php
                            if (isset($fill)) $route = route('user-form.store-fill', $locale);
                            else if (isset($assigned_training) && $assigned_training) $route = route('user-form.store-presentiel', $locale);
                            else $route = route('user-form.store-fill', $locale);
                            @endphp
                            <form id="userFormMain" action="{{ $route }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                @csrf
                                @if (isset($assigned_training))
                                <input type="hidden" name="assigned_training_id" value="{{ $assigned_training->id ?? '' }}" />
                                @endif
                                <input type="hidden" name="user_form_id" value="{{ isset($user_form) ? $user_form->id : '' }}" />
                                @if (isset($fill))
                                <input type="hidden" name="form_id" value="{{ $form->id ?? '' }}" />
                                @endif
                                @if ($assigned_training)
                                <div class="col-md-12">
                                    <div class="form-floating mb-3 select2-auto-height">
                                        <select class="form-select" name="user_id" disabled>
                                            <option value=""></option>
                                            @foreach ($trainees as $trainee)
                                            @php $selected = $assigned_training->user->id == $trainee->id ? 'selected' : ''; @endphp;
                                            <option value="{{ $trainee->id }}" {{ $selected }}>[{{ $trainee->uid }}] {{ $trainee->fname }} {{ $trainee->lname }}</option>
                                            @endforeach
                                        </select>
                                        <label for="trainer_id">{{ __('app.trainee') }}</label>
                                    </div>
                                </div>
                                <hr />
                                @endif

                        <div class="niobec-form-content">
                            @foreach ($form_fields as $i => $form_field)
                            @if (!(isset($user_form) && $user_form && $is_view && $form_field->type == 19))
                            <div class="form-section-wrapper">
                                @include('lib.form-field')
                            </div>
                            @endif
                            @endforeach
                        </div>
                        <div class="form-actions">
                            <div class="text-center py-4">
                                @if (isset($fill) || $form->is_supervisor)
                                <button type="submit" id="btnSaveDraft" formnovalidate class="btn btn-lg btn-outline-primary m-2 px-5 shadow-sm" onclick="if(typeof save_signature === 'function') save_signature(); if(typeof save_signature_i === 'function') save_signature_i(); if(typeof save_signature_s === 'function') save_signature_s();" style="min-width: 220px;">
                                    <i class="ti ti-device-floppy fs-5 me-2"></i>
                                    {{ __('app.save_the_form_as_it_is') }}
                                </button>
                                @if ($form->is_supervisor)
                                <button type="button" class="btn btn-lg btn-success m-2 px-5 shadow" data-bs-toggle="modal" data-bs-target="#submitWithoutTraineeAccessModal" style="min-width: 220px;">
                                    <i class="ti ti-check fs-5 me-2"></i>
                                    {{ __('app.submit_form') }}
                                </button>
                                <button type="button" class="btn btn-lg btn-success m-2 px-5 shadow" data-bs-toggle="modal" data-bs-target="#submitWithTraineeAccessModal" style="min-width: 220px;">
                                    <i class="ti ti-eye fs-5 me-2"></i>
                                    {{ __('app.submit_form_and_allow_trainee_to_view') }}
                                </button>
                                @else
                                <button type="submit" class="btn btn-lg btn-success m-2 px-5 shadow" name="is_submitted" value="1" onclick="if(typeof save_signature === 'function') save_signature(); if(typeof save_signature_i === 'function') save_signature_i(); if(typeof save_signature_s === 'function') save_signature_s();" style="min-width: 220px;">
                                    <i class="ti ti-check fs-5 me-2"></i>
                                    {{ __('app.submit_form') }}
                                </button>
                                @endif
                                @else
                                <button type="submit" class="btn btn-lg btn-primary m-2 px-5 shadow" name="is_submitted" value="1" onclick="if(typeof save_signature === 'function') save_signature(); if(typeof save_signature_i === 'function') save_signature_i(); if(typeof save_signature_s === 'function') save_signature_s();" style="min-width: 220px;">
                                    <i class="ti ti-device-floppy fs-5 me-2"></i>
                                    {{ __('app.save_form') }}
                                </button>
                                @endif
                            </div>
                        </div>
                        </form>
                        @if ($form->is_supervisor)
                        @php
                            $selected_user = $assigned_training
                                ? $assigned_training->user
                                : ($user_form->user ?? null);
                            $selected_user_name = $selected_user
                                ? trim(($selected_user->fname ?? '') . ' ' . ($selected_user->lname ?? ''))
                                : '';
                        @endphp
                        <div class="modal fade submit-confirm-modal" id="submitWithoutTraineeAccessModal" tabindex="-1" aria-labelledby="submitWithoutTraineeAccessModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content shadow-lg">
                                    <div class="modal-header">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="modal-icon">
                                                <i class="ti ti-lock fs-6 text-dark"></i>
                                            </span>
                                            <h4 class="modal-title fw-bold mb-0" id="submitWithoutTraineeAccessModalLabel">
                                                {{ __('app.submit_without_trainee_access_question') }}
                                            </h4>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('app.cancel') }}"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="selected-user-box mb-4">
                                            <div class="text-muted mb-1">{{ __('app.selected_user') }}</div>
                                            <div class="fw-bold text-dark submit-modal-selected-user" data-fallback-name="{{ $selected_user_name }}">
                                                {{ $selected_user_name }}
                                            </div>
                                        </div>
                                        <p class="fs-4 lh-lg mb-4">
                                            {{ __('app.submit_without_trainee_access_description') }}
                                        </p>
                                        <div class="trainee-access-warning">
                                            <div class="fw-bold mb-1">{{ __('app.trainee_cannot_view_form') }}</div>
                                            <div>{{ __('app.form_kept_without_trainee_access') }}</div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                                            {{ __('app.cancel') }}
                                        </button>
                                        <button type="submit" form="userFormMain" name="is_submitted" value="1" class="btn btn-success px-4" data-bs-dismiss="modal" onclick="if(typeof save_signature === 'function') save_signature(); if(typeof save_signature_i === 'function') save_signature_i(); if(typeof save_signature_s === 'function') save_signature_s();">
                                            {{ __('app.confirm_without_trainee_access') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade submit-confirm-modal" id="submitWithTraineeAccessModal" tabindex="-1" aria-labelledby="submitWithTraineeAccessModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content shadow-lg">
                                    <div class="modal-header">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="modal-icon">
                                                <i class="ti ti-eye fs-6 text-dark"></i>
                                            </span>
                                            <h4 class="modal-title fw-bold mb-0" id="submitWithTraineeAccessModalLabel">
                                                {{ __('app.submit_with_trainee_access_question') }}
                                            </h4>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('app.cancel') }}"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="selected-user-box mb-4">
                                            <div class="text-muted mb-1">{{ __('app.selected_user') }}</div>
                                            <div class="fw-bold text-dark submit-modal-selected-user" data-fallback-name="{{ $selected_user_name }}">
                                                {{ $selected_user_name }}
                                            </div>
                                        </div>
                                        <p class="fs-4 lh-lg mb-4">
                                            {{ __('app.submit_with_trainee_access_description') }}
                                        </p>
                                        <div class="trainee-access-confirmation">
                                            <div class="fw-bold mb-1">{{ __('app.trainee_can_view_form') }}</div>
                                            <div>{{ __('app.trainee_can_view_form_description') }}</div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                                            {{ __('app.cancel') }}
                                        </button>
                                        <button type="submit" form="userFormMain" name="allow_trainee_access" value="1" class="btn btn-success px-4" data-bs-dismiss="modal" onclick="if(typeof save_signature === 'function') save_signature(); if(typeof save_signature_i === 'function') save_signature_i(); if(typeof save_signature_s === 'function') save_signature_s();">
                                            {{ __('app.confirm_with_trainee_access') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        <script>
                            // Les champs obligatoires ne sont validés que lors d'une vraie soumission
                            // ("Soumettre le formulaire"). Le bouton "Enregistrer le formulaire tel
                            // qu'elle" enregistre un brouillon sans forcer le remplissage des champs requis.
                            (function() {
                                var form = document.getElementById('userFormMain');
                                if (!form) return;

                                var draftBtn = document.getElementById('btnSaveDraft');
                                var draftClicked = false;

                                if (draftBtn) {
                                    draftBtn.addEventListener('click', function() {
                                        draftClicked = true;
                                    });
                                }

                                // Ce listener est enregistré au chargement de la page, donc AVANT celui
                                // de bootstrap-validation-init.js (attaché sur l'événement "load").
                                // stopImmediatePropagation() empêche alors la validation Bootstrap de
                                // bloquer la soumission d'un brouillon.
                                form.addEventListener('submit', function(e) {
                                    var isDraft = draftClicked || (e.submitter && e.submitter === draftBtn);
                                    if (isDraft) {
                                        e.stopImmediatePropagation();
                                    }
                                    draftClicked = false;
                                }, false);
                            })();

                        </script>
                        @else
                        <div class="niobec-form-content">
                            @foreach ($form_fields as $i => $form_field)
                            @if (!(isset($user_form) && $user_form && $is_view && $form_field->type == 19))
                            <div class="form-section-wrapper">
                                @include('lib.form-field')
                            </div>
                            @endif
                            @endforeach
                        </div>
                        @endif

                        <!-- Définir les fonctions de signature vides si elles n'existent pas -->
                        <script>
                            if (typeof save_signature === 'undefined') {
                                function save_signature() {}
                            }
                            if (typeof save_signature_i === 'undefined') {
                                function save_signature_i() {}
                            }
                            if (typeof save_signature_s === 'undefined') {
                                function save_signature_s() {}
                            }

                            // Initialize Select2 for "Assign to user" fields with search functionality
                            $(document).ready(function() {
                                $('.assign-user-select2').select2({
                                    width: '100%',
                                    placeholder: '{{ __("app.search") }}...',
                                    allowClear: true,
                                    language: {
                                        noResults: function() {
                                            return '{{ __("app.no_results_found") }}';
                                        },
                                        searching: function() {
                                            return '{{ __("app.searching") }}...';
                                        }
                                    }
                                });

                                function updateSubmitModalSelectedUser() {
                                    var selectedUserElements = $('.submit-modal-selected-user');
                                    if (!selectedUserElements.length) return;

                                    var selectedUserSelect = $('.assign-user-select2').filter(function() {
                                        return Boolean($(this).val());
                                    }).first();
                                    var selectedUserName = selectedUserSelect.length
                                        ? selectedUserSelect.find('option:selected').text().trim()
                                        : selectedUserElements.first().data('fallback-name');

                                    selectedUserElements.text(selectedUserName || '—');
                                }

                                $('.assign-user-select2').on('change', updateSubmitModalSelectedUser);
                                $('#submitWithoutTraineeAccessModal, #submitWithTraineeAccessModal').on('show.bs.modal', updateSubmitModalSelectedUser);
                                updateSubmitModalSelectedUser();
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection