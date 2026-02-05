# Import des Formations Présentielles depuis Excel

Ce script permet d'importer les données des formations présentielles depuis un fichier Excel vers la base de données.

## Format du fichier Excel

Le fichier Excel doit avoir la structure suivante :

- **Première colonne** : Matricules utilisateur (uid) des utilisateurs
- **Colonnes suivantes** : Codes de formation (prefix) comme GEN-002, OPE-004, etc.
- **Cellules** : 
  - Dates au format DD/MM/YYYY pour indiquer la date d'attestation
  - Cellules vides si la formation n'est pas applicable
  - Patterns de lignes (ignorés lors de l'import)

### Exemple de structure :

```
| Matricule | GEN-002 | OPE-004 | GEN-001 | OPE-003 |
|-----------|---------|---------|---------|---------|
| EMP001    | 24/06/2023 |        | 22/05/2023 |        |
| EMP002    |        | 03/12/2016 |        | 21/04/2022 |
| EMP003    | 05/06/2023 | 08/10/2025 |        |        |
```

## Utilisation

### Commande de base

```bash
php artisan training:import-presentiel chemin/vers/fichier.xlsx
```

### Options disponibles

- `--company_id=ID` : Filtrer par ID de société (optionnel)
- `--sheet=0` : Numéro de la feuille à lire (0 pour la première feuille, par défaut)
- `--profile-col=0` : Numéro de colonne contenant les matricules utilisateur (0 pour la première colonne, par défaut)
- `--header-row=0` : Numéro de ligne contenant les en-têtes (0 pour la première ligne, par défaut)

### Exemples

```bash
# Import basique
php artisan training:import-presentiel /chemin/vers/formations.xlsx

# Import avec filtre par société
php artisan training:import-presentiel /chemin/vers/formations.xlsx --company_id=1

# Import depuis la deuxième feuille
php artisan training:import-presentiel /chemin/vers/formations.xlsx --sheet=1

# Import avec colonne de matricule différente (colonne B = index 1)
php artisan training:import-presentiel /chemin/vers/formations.xlsx --profile-col=1

# Import avec en-têtes à la ligne 2 (index 1)
php artisan training:import-presentiel /chemin/vers/formations.xlsx --header-row=1
```

## Fonctionnement

Le script :

1. **Lit le fichier Excel** et identifie les colonnes de formation
2. **Pour chaque ligne** :
   - Trouve l'utilisateur par son matricule (uid)
   - Pour chaque formation avec une date :
     - Trouve la formation par son code (prefix)
     - Crée ou met à jour `UserTraining` avec la date d'attestation
     - Crée ou met à jour `AssignedTraining` avec le statut "Completed"
     - Marque la formation comme complétée

## Formats de date acceptés

Le script accepte plusieurs formats de date :
- DD/MM/YYYY (ex: 24/06/2023)
- YYYY-MM-DD (ex: 2023-06-24)
- DD-MM-YYYY (ex: 24-06-2023)
- MM/DD/YYYY (ex: 06/24/2023)
- Timestamps Excel (convertis automatiquement)

## Statistiques

Après l'import, le script affiche :
- Nombre de lignes traitées
- Nombre de formations créées
- Nombre de formations mises à jour
- Nombre de lignes ignorées (utilisateurs non trouvés, formations non trouvées, etc.)
- Nombre d'erreurs

## Notes importantes

1. **Utilisateurs** : Les utilisateurs doivent exister dans la base de données avec l'ID correspondant au numéro de profil dans l'Excel
2. **Formations** : Les formations doivent exister avec le code (prefix) correspondant aux en-têtes de colonnes
3. **Dates** : Seules les cellules contenant des dates valides seront traitées
4. **Doublons** : Si une formation existe déjà pour un utilisateur, elle sera mise à jour avec la nouvelle date si elle est plus récente
5. **Transactions** : Chaque ligne est traitée dans une transaction, donc en cas d'erreur, les modifications de cette ligne sont annulées

## Logs

Les erreurs sont enregistrées dans les logs Laravel (`storage/logs/laravel.log`) avec les détails suivants :
- ID du profil utilisateur
- Code de la formation
- Message d'erreur
- Stack trace

## Dépannage

### Erreur "Utilisateur non trouvé"
- Vérifiez que le matricule (uid) dans l'Excel correspond exactement au matricule d'un utilisateur existant dans la base de données
- Vérifiez que la colonne de matricule est correcte avec `--profile-col`
- Le matricule est sensible à la casse et aux espaces, assurez-vous qu'il correspond exactement

### Erreur "Formation non trouvée"
- Vérifiez que le code de formation (prefix) dans l'Excel correspond exactement au prefix dans la base de données
- Vérifiez que la formation est active (`active = 1`)
- Vérifiez que la formation appartient à la bonne société

### Dates non reconnues
- Vérifiez le format de date dans l'Excel
- Le script accepte plusieurs formats, mais si le problème persiste, vérifiez que la cellule contient bien une date et non du texte

