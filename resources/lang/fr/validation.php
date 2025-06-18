<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'Le champ :attribute doit �tre accept�.',
    'accepted_if' => 'Le champ :attribute doit �tre accept� lorsque :other est :value.',
    'active_url' => 'Le champ :attribute doit �tre une URL valide.',
    'after' => 'Le champ :attribute doit �tre une date post�rieure � :date.',
    'after_or_equal' => 'Le champ :attribute doit �tre une date post�rieure ou �gale � :date.',
    'alpha' => 'Le champ :attribute ne doit contenir que des lettres.',
    'alpha_dash' => 'Le champ :attribute ne doit contenir que des lettres, des chiffres, des tirets et des traits de soulignement.',
    'alpha_num' => 'Le champ :attribute ne doit contenir que des lettres et des chiffres.',
    'array' => 'Le champ :attribute doit �tre un tableau.',
    'ascii' => 'Le champ :attribute ne doit contenir que des caract�res alphanum�riques et des symboles.',
    'before' => 'Le champ :attribute doit �tre une date ant�rieure � :date.',
    'before_or_equal' => 'Le champ :attribute doit �tre une date ant�rieure ou �gale � :date.',
    'between' => [
        'array' => 'Le champ :attribute doit comporter entre :min et :max �l�ments.',
        'file' => 'Le champ :attribute doit avoir entre :min et :max kilo octets.',
        'numeric' => 'Le champ :attribute doit �tre compris entre :min et :max.',
        'string' => 'Le champ :attribute doit comporter entre :min et :max caract�res.',
    ],
    'boolean' => 'Le champ :attribute doit avoir la valeur vrai ou faux.',
    'can' => 'Le champ :attribute contient une valeur non autoris�e.',
    'confirmed' => 'La confirmation du champ :attribute ne correspond pas.',
    'contains' => 'Il manque une valeur obligatoire dans le champ :attribute.',
    'current_password' => 'Le mot de passe actuel est incorrect.',
    'date' => 'Le champ :attribute doit �tre une date valide.',
    'date_equals' => 'Le champ :attribute doit �tre une date �gale � :date.',
    'date_format' => 'Le champ :attribute doit correspondre au format :format.',
    'decimal' => 'Le champ :attribute doit avoir des d�cimales :decimal.',
    'declined' => 'Le champ :attribute doit �tre refus�.',
    'declined_if' => 'Le champ :attribute doit �tre refus� lorsque :other est :value.',
    'different' => 'Le champ :attribute et :other doivent �tre diff�rents.',
    'digits' => 'Le champ :attribute doit �tre :digits chiffres.',
    'digits_between' => 'Le champ :attribut doit comporter entre :min et :max chiffres.',
    'dimensions' => 'Le champ :attribute a des dimensions d\'image non valides.',
    'distinct' => 'Le champ :attribute a une valeur en double.',
    'doesnt_end_with' => 'Le champ :attribute ne doit pas se terminer par l\'un des �l�ments suivants : :values.',
    'doesnt_start_with' => 'Le champ :attribute ne doit pas commencer par l\'un des �l�ments suivants : :values.',
    'email' => 'Le champ :attribute doit �tre une adresse �lectronique valide.',
    'ends_with' => 'Le champ :attribute doit se terminer par l\'un des �l�ments suivants : :values.',
    'enum' => 'L\'attribut :s�lectionn� n\'est pas valide.',
    'exists' => 'L\'attribut :s�lectionn� n\'est pas valide.',
    'extensions' => 'Le champ :attribute doit avoir l\'une des extensions suivantes : :values.',
    'file' => 'Le champ :attribute doit �tre un fichier.',
    'filled' => 'Le champ :attribute doit avoir une valeur.',
    'gt' => [
        'array' => 'Le champ :attribute doit comporter plus de :value �l�ments.',
        'file' => 'Le champ :attribute doit �tre sup�rieur � :value Kilooctets.',
        'numeric' => 'Le champ :attribute doit �tre sup�rieur � :value.',
        'string' => 'Le champ :attribute doit �tre sup�rieur � :value caract�res.',
    ],
    'gte' => [
        'array' => 'Le champ :attribute doit comporter au moins :value �l�ments.',
        'file' => 'Le champ :attribute doit �tre sup�rieur ou �gal � :value Kilooctets.',
        'numeric' => 'Le champ :attribute doit �tre sup�rieur ou �gal � :value.',
        'string' => 'Le champ :attribute doit �tre sup�rieur ou �gal � :value caract�res.',
    ],
    'hex_color' => 'Le champ :attribute doit �tre une couleur hexad�cimale valide.',
    'image' => 'Le champ :attribute doit �tre une image.',
    'in' => 'Le champ :attribute s�lectionn� n\'est pas valide.',
    'in_array' => 'Le champ :attribute doit exister dans :other.',
    'integer' => 'Le champ :attribute doit �tre un nombre entier.',
    'ip' => 'Le champ :attribute doit �tre une adresse IP valide.',
    'ipv4' => 'Le champ :attribute doit �tre une adresse IPv4 valide.',
    'ipv6' => 'Le champ :attribute doit �tre une adresse IPv6 valide.',
    'json' => 'Le champ :attribute doit �tre une cha�ne JSON valide.',
    'list' => 'Le champ :attribute doit �tre une liste.',
    'lowercase' => 'Le champ :attribute doit �tre en minuscules.',
    'lt' => [
        'array' => 'Le champ :attribute doit comporter moins de :value �l�ments.',
        'file' => 'Le champ :attribute doit �tre inf�rieur � :value kilooctets.',
        'numeric' => 'Le champ :attribute doit �tre inf�rieur � :value.',
        'string' => 'Le champ :attribute doit �tre inf�rieur � :value caract�res.',
    ],
    'lte' => [
        'array' => 'Le champ :attribute ne doit pas comporter plus de :value �l�ments.',
        'file' => 'Le champ :attribute doit �tre inf�rieur ou �gal � :value kilooctets.',
        'numeric' => 'Le champ :attribute doit �tre inf�rieur ou �gal � :value.',
        'string' => 'Le champ :attribute doit �tre inf�rieur ou �gal � :value caract�res.',
    ],
    'mac_address' => 'Le champ :attribute doit �tre une adresse MAC valide.',
    'max' => [
        'array' => 'Le champ :attribute ne doit pas comporter plus de :max �l�ments.',
        'file' => 'Le champ :attribute ne doit pas �tre sup�rieur � :max kilooctets.',
        'numeric' => 'Le champ :attribute ne doit pas �tre sup�rieur � :max.',
        'string' => 'Le champ :attribute ne doit pas �tre sup�rieur � :max caract�res.',
    ],
    'max_digits' => 'Le champ :attribute ne doit pas comporter plus de :max chiffres.',
    'mimes' => 'Le champ :attribute doit �tre un fichier de type : :values.',
    'mimetypes' => 'Le champ :attribute doit �tre un fichier de type : :values.',
    'min' => [
        'array' => 'Le champ :attribute doit comporter au moins :min �l�ments.',
        'file' => 'Le champ :attribute doit �tre d\'au moins :min kilooctets.',
        'numeric' => 'Le champ :attribute doit �tre au moins :min.',
        'string' => 'Le champ :attribute doit comporter au moins :min caract�res.',
    ],
    'min_digits' => 'Le champ :attribute doit comporter au moins :min chiffres.',
    'missing' => 'Le champ :attribute doit �tre absent.',
    'missing_if' => 'Le champ :attribute doit �tre omis lorsque :other est :value.',
    'missing_unless' => 'Le champ :attribute doit �tre omis sauf si :other est :value.',
    'missing_with' => 'Le champ :attribute doit �tre omis lorsque :values est pr�sent.',
    'missing_with_all' => 'Le champ :attribute doit �tre omis lorsque :values est pr�sent.',
    'multiple_of' => 'Le champ :attribute doit �tre un multiple de :value.',
    'not_in' => 'Le champ :attribute s�lectionn� n\'est pas valide.',
    'not_regex' => 'Le format du champ :attribute n\'est pas valide.',
    'numeric' => 'Le champ :attribute doit �tre un nombre.',
    'password' => [
        'letters' => 'Le champ :attribute doit contenir au moins une lettre.',
        'mixed' => 'Le champ :attribute doit contenir au moins une lettre majuscule et une lettre minuscule.',
        'numbers' => 'Le champ :attribute doit contenir au moins un chiffre.',
        'symbols' => 'Le champ :attribute doit contenir au moins un symbole.',
        'uncompromised' => 'Le champ :attribute fourni est apparu dans une fuite de donn�es. Veuillez choisir un autre :attribute.',
    ],
    'present' => 'Le champ :attribute doit �tre pr�sent.',
    'present_if' => 'Le champ :attribute doit �tre pr�sent lorsque :other est :value.',
    'present_unless' => 'Le champ :attribute doit �tre pr�sent sauf si :other est :value.',
    'present_with' => 'Le champ :attribute doit �tre pr�sent lorsque :values est pr�sent.',
    'present_with_all' => 'Le champ :attribute doit �tre pr�sent lorsque :values est pr�sent.',
    'prohibited' => 'Le champ :attribute est interdit.',
    'prohibited_if' => 'Le champ :attribute est interdit lorsque :other est :value.',
    'prohibited_unless' => 'Le champ :attribute est interdit � moins que :other ne figure dans :values.',
    'prohibits' => 'Le champ :attribute interdit la pr�sence de :other.',
    'regex' => 'Le format du champ :attribute n\'est pas valide.',
    'required' => 'Le champ :attribute est obligatoire.',
    'required_array_keys' => 'Le champ :attribute doit contenir des entr�es pour : :values.',
    'required_if' => 'Le champ :attribute est obligatoire lorsque :other est :value.',
    'required_if_accepted' => 'Le champ :attribute est obligatoire lorsque :other est accept�.',
    'required_if_declined' => 'Le champ :attribute est obligatoire lorsque :other est refus�.',
    'required_unless' => 'Le champ :attribute est obligatoire sauf si :other figure dans :values.',
    'required_with' => 'Le champ :attribute est obligatoire lorsque :values est pr�sent.',
    'required_with_all' => 'Le champ :attribute est obligatoire lorsque :values est pr�sent.',
    'required_without' => 'Le champ :attribute est obligatoire lorsque :values n\'est pas pr�sent.',
    'required_without_all' => 'Le champ :attribute est obligatoire si aucune des :values n\'est pr�sente.',
    'same' => 'Le champ :attribute doit correspondre � :other.',
    'size' => [
        'array' => 'Le champ :attribute doit contenir :size �l�ments.',
        'file' => 'Le champ :attribute doit �tre :size kilooctets.',
        'numeric' => 'Le champ :attribute doit �tre :size.',
        'string' => 'Le champ :attribute doit �tre compos� de :size caract�res.',
    ],
    'starts_with' => 'Le champ :attribute doit commencer par l\'un des �l�ments suivants : :values.',
    'string' => 'Le champ :attribute doit �tre une cha�ne de caract�res.',
    'timezone' => 'Le champ :attribute doit �tre un fuseau horaire valide.',
    'unique' => 'Le champ :attribute a d�j� �t� pris.',
    'uploaded' => 'Le champ :attribute n\'a pas pu �tre t�l�vers�.',
    'uppercase' => 'Le champ :attribute doit �tre en majuscules.',
    'url' => 'Le champ :attribute doit �tre une URL valide.',
    'ulid' => 'Le champ :attribute doit �tre une ULID valide.',
    'uuid' => 'Le champ :attribute doit �tre une UUID valide.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'Message personnalis�',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
