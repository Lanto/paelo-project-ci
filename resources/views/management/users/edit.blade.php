@extends('layouts.app-bo')
@section('title', __('users.edit_user'))

@section('content')

<style>
    .readonly {
        background-color: #e9ecef;
    }

    /* Style pour les champs en lecture seule */
    input[readonly] {
        background-color: #f8f9fa;
        color: #6c757d;
        cursor: not-allowed;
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

<script>
    // Variables pour les textes des boutons
    var disableText = "{{ __('users.disable_fields') }}";
    var enableText = "{{ __('users.enable_fields') }}";
    
    // Define the companyInitial variable in the global scope
    var companyInitial = "{{ $user->uid ?? '' }}";
    
    // Define the generate function in the global scope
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
        // $('#id_field').val(companyInitial);
        $('#id_field').val(id);
        
        random();
    }

    // Define the random function in the global scope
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

    // Fonction pour activer/désactiver le mode lecture seule du champ ID
    function matriculeExists(checkbox) {
        var idField = document.getElementById('id_field');
        if (checkbox.checked) {
            idField.removeAttribute('readonly');
        } else {
            idField.setAttribute('readonly', 'readonly');
        }
    }

    // Fonction pour activer/désactiver les champs en lecture seule
    function enableFields() {
        console.log("Here...");
        var btn = document.getElementById("btn-finish");
        var id1 = document.getElementById("username_field");
        var id2 = document.getElementById("fname_field");
        var id3 = document.getElementById("lname_field");
        var id4 = document.getElementById("id_field");
        var id5 = document.getElementById("users-password");
        var id6 = document.getElementById("personID_field");
        
        if (id1.readOnly === true) {
            // Activer les champs
            id1.readOnly = false;
            id2.readOnly = false;
            id3.readOnly = false;
            id4.readOnly = false;
            id5.readOnly = false;
            id6.readOnly = false;
            
            // Retirer la classe readonly
            id1.classList.remove('readonly');
            id2.classList.remove('readonly');
            id3.classList.remove('readonly');
            id4.classList.remove('readonly');
            id5.classList.remove('readonly');
            id6.classList.remove('readonly');
            
            // Changer le texte et la classe du bouton
            btn.innerHTML = disableText;
            btn.classList.remove("btn-danger");
            btn.classList.add("btn-primary");
        } else {
            // Désactiver les champs
            id1.readOnly = true;
            id2.readOnly = true;
            id3.readOnly = true;
            id4.readOnly = true;
            id5.readOnly = true;
            id6.readOnly = true;
            
            // Ajouter la classe readonly
            id1.classList.add('readonly');
            id2.classList.add('readonly');
            id3.classList.add('readonly');
            id4.classList.add('readonly');
            id5.classList.add('readonly');
            id6.classList.add('readonly');
            
            // Changer le texte et la classe du bouton
            btn.innerHTML = enableText;
            btn.classList.remove("btn-primary");
            btn.classList.add("btn-danger");
        }
    }
   
    // Function to toggle password visibility
    $(document).ready(function() {
        // Afficher automatiquement le mot de passe en texte lors du chargement de la page pour l'édition
        $('#users-password').attr('type', 'password');
        $('#reveal-password').prop('checked', false);
        
        // Appliquer la classe readonly aux champs en lecture seule
        $('input[readonly]').addClass('readonly');
        
        $('#reveal-password').change(function() {
            if ($(this).is(':checked')) {
                $('#users-password').attr('type', 'text');
            } else {
                $('#users-password').attr('type', 'password'); 
            }
        });

        $('#id_field').addClass('readonly');
        $('#already-has-matricule').change(function() {
            if ($(this).is(':checked')) {
                $('#id_field').val(''); 
                document.getElementById('id_field').readOnly = false; 
                $('#id_field').removeClass('readonly');
        
            }
            else {
                document.getElementById('id_field').readOnly = true;
                $('#id_field').addClass('readonly');
                $('#id_field').val(companyInitial);
            }
        });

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

<div class="main-content container-fluid">
    <div class="page-title text-center">
        <h3>{{ __('users.edit_user') }}</h3>
    </div>
    @php
        $isEdit = true;
    @endphp
    @include('management.users._form', ['isEdit' => $isEdit])
</div>

</div>

@endsection
