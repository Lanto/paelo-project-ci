
1/ Créer la société EVOLIA et récupérer son ID

2/ Ouvrir le fichier .env et y ajouter ces configurations : 
    API_EVOLIA_SERVER="https://api.evolia.com"
    API_EVOLIA_USERNAME="xxxxxxxxxxxxxxxxxxxxxxxxxxx"
    API_EVOLIA_PASSWORD="yyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyy"
    API_EVOLIA_COMPANY_ID=10000006
    API_EVOLIA_SEND_MAIL_TO_USER=false

3/ API_EVOLIA_SEND_MAIL_TO_USER est à false dans .env, c'est pour ne pas envoyer le mail à utilisateur pour les tests

4/ Le cron tourne tous les jours à 20h dans app/Console/Kernel.php (app:api-evolia)

5/ Commande pour l'executer manuelement pour les tests : ./vendor/bin/sail php artisan app:api-evolia
    
6/ Dans app/Console/Commands/ApiEvolia.php, à modifier les filtres (actuelement, juste les employés à "true") :
    'includeAdmins' => false,           // if true, administrators will be included in the result.
    'includeSupervisors' => false,      // if true, supervisors will be included in the result.
    'includeManagers' => false,         // if true, managers will be included in the result.
    'includeEmployees' => true,         // if true, employees will be included in the result.
