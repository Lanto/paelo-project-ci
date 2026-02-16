
sudo nano /etc/docker/daemon.json
    {
        "dns": ["8.8.8.8", "8.8.4.4"]
    }
        
sudo systemctl restart docker

./vendor/bin/sail down

./vendor/bin/sail up -d

./vendor/bin/sail composer require vinkla/hashids


Ouvir le model, par exemple User
Ajouter dans "use" "HasHashidRouteKey" 
    class User extends Authenticatable
    {
        use HasApiTokens, HasFactory, Notifiable, HasHashidRouteKey;

Modifier l'URL dans route de {id} par {user}

Modifer dans controller les fonctions, par exemple view(Request $request, $locale, $id) en view(String $locale, User $user)
