<?php

namespace App\Providers;

use App\Models\Langs;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Schema;
use App\Exceptions\Handler;
use App\Models\User;
use App\Models\UserTrainingQueue;
use App\Models\UserForm;
use App\Observers\UserObserver;
use Illuminate\Queue\Events\JobQueued;
use Illuminate\Contracts\Debug\ExceptionHandler;
use SocialiteProviders\Manager\SocialiteWasCalled;
use SocialiteProviders\Azure\Provider as AzureProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;



class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(
            ExceptionHandler::class,
            Handler::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
        if (!App::environment('local')) {
            URL::forceScheme('https');
        }
        View::composer('layouts.app-bo', function ($view) 
        {
            $menus_left = array();
            $menus_top = array();
            $menus_icon = array();

            $langs = Langs::all();
            $view->with("langs", $langs);
            
            $uri = $this->app->request->getRequestUri();
            $uris = explode("/", $uri);
            $lang = $uris[1];
            $lang = Langs::where("code", "=", $lang)->first();
            if (!$lang)
            {
                $lang = Lang::locale();
                $new_uri = $uri;
            }
            else
            {
                $lang = $lang->code;
                unset($uris[1]);
                $new_uri = implode("/", $uris);
            }
            App::setlocale($lang);

            $view->with("uri", $new_uri);
            
            if (Auth::check())
            {
                $user_id = Auth::user()->id;

                $menus_by_role = DB::table('menus')
                            ->leftJoin('roles_menus', 'roles_menus.menu_id', 'menus.id')
                            ->leftJoin('users_roles', 'users_roles.role_id', 'roles_menus.role_id')
                            ->where('users_roles.user_id', '=', $user_id)
                            ->where('menus.status', '=', 1)
                            ->select('menus.*');
                $menus_by_training_requests = DB::table('training_demand_levels')
                            ->leftJoin('menus', 'menus.menu_level1', '=', DB::raw("'training_requests'"))
                            ->where('training_demand_levels.user_id', $user_id)
                            ->whereIn('training_demand_levels.level', [1, 2])
                            ->select('menus.*');
                $menus = $menus_by_role
                            ->union($menus_by_training_requests)
                            ->orderBy('position', 'asc')
                            ->orderBy('number', 'asc')
                            ->orderBy('id', 'asc')
                            ->get();

                // Filter out training import menu for non-strainer1 users
                $menus = $menus->filter(function($menu) {
                    if ($menu->menu_level1 === 'training' && $menu->menu_level2 === 'import_from_excel_training') {
                        // Only show this menu to users with username 'strainer1'
                        return Auth::user()->username === 'strainer1';
                    }
                    return true;
                });

                   // Filter out training import menu for non-strainer1 users
                $menus = $menus->filter(function($menu) {
                    if ($menu->menu_level1 === 'management' && $menu->menu_level2 === 'users' && $menu->menu_level3 === 'users_import') {
                        // Only show this menu to users with username 'strainer1'
                        return Auth::user()->username === 'strainer1';
                    }
                    return true;
                });

                $menus = $menus->filter(function($menu) {
                    if ($menu->menu_level1 === 'trainings' && $menu->menu_level2 === 'training_management' && $menu->menu_level3 === 'import_presentiel_trainings') {
                        // Only show this menu to users with username 'strainer1'
                        return Auth::user()->username === 'strainer1';
                    }
                    return true;
                });

                $menus = $menus->filter(function($menu) {
                    if ($menu->menu_level1 === 'trainings' && $menu->menu_level2 === 'training_management' && $menu->menu_level3 === 'import_online_users') {
                        // Only show this menu to users with username 'strainer1'
                        return Auth::user()->username === 'strainer1';
                    }
                    return true;
                });

                $menus = $menus->filter(function($menu) {
                    if ($menu->menu_level1 === 'trainings' && $menu->menu_level2 === 'training_management' && $menu->menu_level3 === 'import_from_excel_training') {
                        // Only show this menu to users with username 'strainer1'
                        return Auth::user()->username === 'strainer1';
                    }
                    return true;
                });


                $menus_active = "";
                foreach($menus as $menu)
                {
                    $menu_level1 = $menu->menu_level1;
                    $menu_level2 = $menu->menu_level2;
                    $menu_level3 = $menu->menu_level3;
                    $position = $menu->position;
                    $icon = $menu->icon;
                    $link = $menu->link;
                    $link = str_replace("{locale}", App::currentLocale(), $link);

                    if ($position == "LEFT" && in_array($menu_level1, array($this->app->request->segment(2), $this->app->request->segment(3))))
                    {
                        $menus_active = $menu_level1;
                    }

                    $menus_icon[$menu_level1] = $icon;
                    $menus_icon[$menu_level1.$menu_level2] = $icon;
                    $menus_icon[$menu_level1.$menu_level3] = $icon;
                    $menus_icon[$menu_level1.$menu_level2.$menu_level3] = $icon;
                    if ($menu_level1 == $menu_level2)
                    {
                        $menus_icon[$menu_level1.$menu_level3] = $icon;
                    }

                    if ($menu_level1 && $menu_level2 && $menu_level3)
                    {
                        if ($position == "LEFT")
                        {
                            $menus_left[$menu_level1][$menu_level2][$menu_level3] = $link;
                        }
                        else if ($position == "TOP")
                        {
                            $menus_top[$menu_level1][$menu_level2][$menu_level3] = $link;
                        }
                    }
                    else if ($menu_level1 && $menu_level2)
                    {
                        if ($position == "LEFT")
                        {
                            $menus_left[$menu_level1][$menu_level2] = $link;
                        }
                        else if ($position == "TOP")
                        {
                            $menus_top[$menu_level1][$menu_level2] = $link;
                        }
                    }
                    else if ($menu_level1)
                    {
                        if ($position == "LEFT")
                        {
                            $menus_left[$menu_level1] = $link;
                        }
                        else if ($position == "TOP")
                        {
                            $menus_top[$menu_level1] = $link;
                        }
                    }
                }
            }
            $new_menus_left = array();
            foreach ($menus_left as $key1 => $val1)
            {
                if (is_string($val1))
                {
                    $new_menus_left[$key1] = $val1;
                }
                else
                {
                    if (count($val1) == 1)
                    {
                        $new_menus_left[$key1] = end($val1);
                    }
                    else
                    {
                        $new_menus_left[$key1] = $val1;
                    }
                }
            }
            $menus_left = $new_menus_left;
            $list = array(
                'menus_left' => $menus_left, 
                'menus_top' => $menus_top, 
                'menus_icon' => $menus_icon, 
                'menus_active' => $menus_active
            );
            $view->with('menus', $list);
        });
       // Enregistrement de l'écouteur pour le fournisseur Microsoft
       // Enregistrement de l'écouteur pour le fournisseur Azure
        Event::listen(SocialiteWasCalled::class, function (SocialiteWasCalled $event) {
            // ✅ Extension pour le driver 'azure'
            $event->extendSocialite('azure', AzureProvider::class); 
        });
        Schema::defaultStringLength(191);

        // Register the User Observer
        User::observe(UserObserver::class);

        $this->registerInactiveTrainingAssignmentNotificationFlash();
    }

    private function registerInactiveTrainingAssignmentNotificationFlash(): void
    {
        // Accumule les profils inactifs ignorés durant la requête pour composer un message précis
        // (utile quand une assignation par lot / présentielle mélange des actifs et des inactifs).
        $skippedUsers = [];

        $markSkipped = function (?int $userId) use (&$skippedUsers): void {
            if (!$userId || !session()->isStarted()) {
                return;
            }

            if (!isset($skippedUsers[$userId])) {
                $user = User::find($userId);

                if (!$user?->isInactive()) {
                    return;
                }

                $skippedUsers[$userId] = trim($user->full_name) !== '' ? trim($user->full_name) : ($user->email ?? ('#' . $userId));
            }

            $names = implode(', ', $skippedUsers);
            $message = count($skippedUsers) > 1
                ? __('app.training_notification_skipped_inactive_users', ['users' => $names])
                : __('app.training_notification_skipped_inactive_user', ['user' => $names]);

            session()->flash('warning_center', e($message));
        };

        // Cas d'envoi immédiat : dès qu'une notification de formation est mise en file pendant
        // la requête (solo LMS, présentiel, groupe, itinéraire, département), on vérifie le
        // destinataire. Fiable quel que soit le flux, même si aucune nouvelle formation n'est créée.
        Event::listen(function (JobQueued $event) use ($markSkipped) {
            $job = $event->job;

            if ($job instanceof \App\Jobs\TrainingEmailJob || $job instanceof \App\Jobs\GroupTrainingEmailJob) {
                $markSkipped(isset($job->user->id) ? (int) $job->user->id : null);
            } elseif ($job instanceof \App\Jobs\TrainingEmailPresentielJob) {
                $markSkipped($job->trainee_id ? (int) $job->trainee_id : null);
            }
        });

        // Cas d'assignation par lot : la notification est envoyée plus tard par le cron, donc on
        // s'appuie sur la mise en file de la formation pendant la requête.
        UserTrainingQueue::created(fn (UserTrainingQueue $queue) => $markSkipped((int) $queue->user_id));

        // Assignation de formulaire : le mail part en synchrone (dispatchSync, pas de JobQueued),
        // on s'appuie donc sur la création du UserForm pendant la requête.
        UserForm::created(fn (UserForm $userForm) => $markSkipped((int) $userForm->user_id));
    }
}
