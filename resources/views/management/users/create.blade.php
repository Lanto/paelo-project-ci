@extends('layouts.app-bo')
@section('title', __('users.create_users'))

@section('styles')
<style>
    .readonly {
        background-color: #e9ecef;
    }

    /* Added styles */
    .card {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        border-radius: 8px;
    }

    .card-body {
        padding: 2rem;
    }

    .page-title h3 {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 2rem;
    }

    .form-control {
        border-radius: 4px;
        border: 1px solid #dce4ec;
    }

    .form-control:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 0.2rem rgba(52,152,219,0.25);
    }

    .btn {
        border-radius: 4px;
        padding: 8px 16px;
        font-weight: 500;
    }

    .btn-success {
        background-color: #2ecc71;
        border-color: #27ae60;
    }

    .btn-success:hover {
        background-color: #27ae60;
        border-color: #219a52;
    }

    .btn-info {
        background-color: #3498db;
        border-color: #2980b9;
    }

    .btn-info:hover {
        background-color: #2980b9;
        border-color: #2472a4;
    }

    .control-label {
        font-weight: 500;
        color: #34495e;
    }

    .checkbox-label {
        font-weight: normal;
    }

    hr {
        border-top: 1px solid #eee;
        margin: 2rem 0;
    }

    .alert-danger {
        border-radius: 4px;
    }

    .help-block-error {
        color: #e74c3c;
        font-size: 0.875rem;
        margin-top: 5px;
    }
</style>
@endsection

@section('scripts')
<script>
    // Valeur par défaut du matricule en mode automatique (vide à la création :
    // il est généré via le bouton "Générer ..." / la fonction generate()).
    var companyInitial = "";

    // Active/désactive le champ matricule selon l'état de la case.
    // (Appelée par l'attribut onchange="matriculeExists(this)" du HTML de _form.blade.php.)
    function matriculeExists(checkbox) {
        var idField = document.getElementById('id_field');
        if (!idField) return;
        if (checkbox.checked) {
            idField.readOnly = false;
            idField.classList.remove('readonly');
            // Ne vider le champ que s'il contient encore la valeur auto, pour ne
            // pas effacer une saisie conservée par old() après une erreur serveur.
            if (idField.value === companyInitial) {
                idField.value = '';
            }
            idField.focus();
        } else {
            idField.readOnly = true;
            idField.classList.add('readonly');
            idField.value = companyInitial;
        }
    }

    // Synchronise l'état du champ avec l'état RÉEL de la case au chargement.
    function syncMatriculeField() {
        var checkbox = document.getElementById('already-has-matricule');
        var idField = document.getElementById('id_field');
        if (!checkbox || !idField) return;
        if (checkbox.checked) {
            idField.readOnly = false;
            idField.classList.remove('readonly');
        } else {
            idField.readOnly = true;
            idField.classList.add('readonly');
        }
    }

    function generate() {    
        if($('#lname_field').val() === "" || $('#fname_field').val() === ""){
            alert("{{ __('Please fill both first and last name.') }}");
            return;
        }

        var login = $('#lname_field').val() + '.' + $('#fname_field').val();
        login = login.replace(" ", "_");

        // Get matricule ID via AJAX
        var xmlHttp = new XMLHttpRequest();
        xmlHttp.open("GET", "{{ route('users.generate-matricule-id', ['locale' => $locale, 'company_id' => $company->id]) }}", false); // false for synchronous request
        xmlHttp.send(null);
        //parse response
        let response = JSON.parse(xmlHttp.responseText);
        let id = response.matricule;
        
        //set value
        $('#username_field').val(login.toLowerCase());
        $('#id_field').val(id);
        
        random();
    }

    function random() {
        const length = 10;
        const uppercaseChars = 'ABCDEFGHJKLMNPQRSTUVWXYZ'; // Excluding 'O'
        const lowercaseChars = 'abcdefghijkmnpqrstuvwxyz'; // Excluding 'o'
        const numbers = '123456789'; // Excluding '0'

        // Ensure we have at least one of each required character type
        let password = '';
        password += uppercaseChars[Math.floor(Math.random() * uppercaseChars.length)];
        password += lowercaseChars[Math.floor(Math.random() * lowercaseChars.length)];
        password += numbers[Math.floor(Math.random() * numbers.length)];

        // Create the remaining part of the password
        const allChars = uppercaseChars + lowercaseChars + numbers;
        for (let i = 3; i < length; i++) {
            password += allChars[Math.floor(Math.random() * allChars.length)];
        }

        // Shuffle the password to avoid predictable patterns
        password = password.split('').sort(() => 0.5 - Math.random()).join('');

        $('#users-password').val(password);
    }

    $(document).ready(function() {
        $('#reveal-password').change(function() {
            if ($(this).is(':checked')) {
                $('#users-password').attr('type', 'text');
            } else {
                $('#users-password').attr('type', 'password'); 
            }
        });

        // Applique l'état correct du champ matricule dès le chargement
        // (utile après une erreur serveur : la page revient avec la case cochée
        // et l'ancienne valeur ; le champ doit rester éditable sans avoir à
        // décocher/recocher la case "Saisir manuellement").
        syncMatriculeField();

        $("[id^=txtPhoneNo]").keydown(function(e) {
            if (e.key === "Backspace" || e.key === "Delete") return;
            if ($(this).val().length == 3) {
                $(this).val($(this).val() + "-");
            } else if ($(this).val().length == 7) {
                $(this).val($(this).val() + "-");
            }

            const keyCode = event.keyCode;
            const excludedKeys = [8, 37, 39, 46];

            if (!((keyCode >= 48 && keyCode <= 57) ||
            (keyCode >= 96 && keyCode <= 105) ||
            (excludedKeys.includes(keyCode)))) {
                event.preventDefault();
            }
        });

        $("[id^=txtPhoneNoEmer]").keydown(function(e) {
            if (e.key === "Backspace" || e.key === "Delete") return;
            if ($(this).val().length == 3) {
                $(this).val($(this).val() + "-");
            } else if ($(this).val().length == 7) {
                $(this).val($(this).val() + "-");
            }

            const keyCode = event.keyCode;
            const excludedKeys = [8, 37, 39, 46];

            if (!((keyCode >= 48 && keyCode <= 57) ||
            (keyCode >= 96 && keyCode <= 105) ||
            (excludedKeys.includes(keyCode)))) {
                event.preventDefault();
            }
        });
    });
</script>
@endsection

@section('content')
<div class="main-content container-fluid">
    <div class="page-title text-center">
        <h3>{{ __('users.create_users') }}</h3>
    </div>
    
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    @php
        $isEdit = false;
    @endphp
    @include('management.users._form', ['isEdit' => $isEdit])
</div>
@endsection
