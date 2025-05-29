# PROCÉDURE DE MISE À JOUR DU SERVEUR

**Note importante**
- Assurez-vous d'avoir les droits d'accès nécessaires avant d'exécuter ces commandes
- Vérifiez que Git, Composer et NPM sont bien installés sur le serveur
- Il est recommandé de `faire une sauvegarde de la base de données` avant toute mise à jour

## 1. Accéder au répertoire du projet
>cd public_html/


## 2. Mettre à jour depuis Git
Verifier si la branch est bien sur main
>git branch

Si la branch n'est pas sur main, la mettre sur main 
>git checkout main

Mettre à jour depuis Git
>git pull


Lorsque demandé :
> - Email : votre.email@domaine.com
> - Mot de passe : github_personal_access_token

## 3. Mettre à jour les dépendances PHP
>composer install --optimize-autoloader --no-interaction --ignore-platform-reqs

## 4. Mettre à jour les dépendances Node.js
>npm install

## 5. Vider le cache de l'application
>php artisan cache:clear

## 6. Lancer les migrations
>php artisan migrate

## 7. Lancer les seeders
>php artisan db:seed --class=CustomClassSeeder

## 8. Permissions sur les fichiers
>chmod -R 755 storage/app/lockouts/

## 9. Lancer les taches arriere plan en local
>php artisan queue:work


