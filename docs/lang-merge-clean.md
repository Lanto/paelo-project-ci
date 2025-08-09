## Guide d'utilisation — Commande Artisan `lang:merge-clean`

### Description
Cette commande fusionne/nettoie les fichiers de traductions entre locales. Deux usages principaux:
- **Vers FR (par défaut)**: complète `fr` à partir de `en`, `es`, `pt` en gardant la priorité aux valeurs FR existantes.
- **Vers EN/ES/PT (`--fill-others`)**: complète `en`, `es`, `pt` à partir de `fr`, en gardant les valeurs déjà présentes dans chaque locale.

Fichiers de sortie écrits au format tableau court `[]` sans altérer le contenu des chaînes, avec sauvegarde automatique du fichier destination s'il existe.

Emplacement de la commande: `app/Console/Commands/LangMergeClean.php`

### Signature
```bash
php artisan lang:merge-clean {file|all} [--fill-others]
```

### Options
- `file` (obligatoire): nom de fichier à traiter (ex: `app.php`), ou `all` pour traiter tous les fichiers trouvés sous `resources/lang/{fr,en,es,pt}`.
- `--fill-others`: au lieu d'écrire dans `fr`, complète `en`, `es` et `pt` à partir de `fr`.

### Comportement
- Lecture des fichiers: `resources/lang/{fr,en,es,pt}/{file}` (les fichiers manquants sont traités comme vides `[]`).
- **Fusion récursive**: les clés manquantes sont ajoutées selon la priorité:
  - Mode par défaut: priorité `fr` > `en` > `es` > `pt` (écrit dans `fr`).
  - `--fill-others`: priorité locale cible > `fr` (écrit dans `en`, `es`, `pt`).
- **Tri des clés** pour un résultat stable (clés triées récursivement).
- **Sauvegarde**: si le fichier destination existe, un backup est créé: `*.bak.Ymd_His`.
- **Création automatique** des répertoires/fichiers manquants côté destination.
- **Export propre**: format `[]` et respect des chaînes (aucune substitution de parenthèses).

### Exemples
- Traiter un seul fichier (fusion vers FR):
```bash
php artisan lang:merge-clean app.php
```

- Traiter tous les fichiers (fusion vers FR):
```bash
php artisan lang:merge-clean all
```

- Compléter EN/ES/PT à partir de FR pour un seul fichier:
```bash
php artisan lang:merge-clean app.php --fill-others
```

- Compléter EN/ES/PT à partir de FR pour tous les fichiers:
```bash
php artisan lang:merge-clean all --fill-others
```

### Bonnes pratiques
- Exécuter un commit Git avant la commande pour faciliter tout retour arrière.
- Vérifier les sauvegardes `*.bak.Ymd_His` en cas de besoin de restauration.

### Restauration rapide depuis une sauvegarde
Remplacer simplement le fichier généré par la sauvegarde correspondante. Exemple:
```bash
# Linux/macOS
cp resources/lang/fr/app.php.bak_YYYYMMDD_HHMMSS resources/lang/fr/app.php

# Windows PowerShell
Copy-Item resources/lang/fr/app.php.bak_YYYYMMDD_HHMMSS resources/lang/fr/app.php -Force
```

### Remarques
- Les fichiers doivent retourner un tableau PHP (`return [...]` ou `return array(...)`). Les fichiers invalides/vides sont traités comme `[]`.
- Compatible Windows PowerShell: exécuter directement la commande (éviter `&&` et les pipes comme `| cat`).


