<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserSetting;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use ZipArchive;

use function PHPUnit\Framework\isNull;

abstract class Controller
{
    protected $setting;
    protected $locale;
    protected $user_setting;
    protected $company;
    protected $user;

    protected $path_documents;
    protected $path_images;
    protected $path_videos;
    protected $path_directories;
    protected $path_scorms;
    protected $path_avatars;

    protected $request_data;

    /**
     * contruct
     */
    public function __construct(Request $request)
    {
        // locale
        $locale = $request->segment(1);
        if (in_array($locale, config('languages'))) 
        {
            App::setLocale($locale);
        } 
        else 
        {
            $locale = env('APP_LOCALE', 'en');
            App::setLocale($locale);
        }
        View::share('locale', $locale);
        $this->locale = $locale;

        // setting
        $setting = Setting::where('status', '=', 1)->first();
        $this->setting = $setting;
        View::share('setting', $setting);

        // user_setting
        $user_id = 0;
        if (Auth::check()) 
        {
            $user = Auth::user();
            $this->user = $user;
            $user_id = $user->id;
            View::share('user', $user);
            $company = Company::where('id', '=', $user->company_id)->first();
            $this->company = $company;
            View::share('company', $company);
        }
        
        $user_setting = UserSetting::where('user_id', $user_id)->first();

        if (!$user_setting && Auth::check()) 
        {
            $user_id = Auth::user()->id;
            $user_setting_strainer1 = UserSetting::select('users_settings.*')
                                ->leftJoin('users', 'users.id', '=', 'users_settings.user_id')
                                ->where('users.company_id', $this->company->id)
                                ->where('users.username', 'strainer1')
                                ->whereNotNull('users_settings.id')
                                ->first();
            if ($user_setting_strainer1)
            {
                $user_setting = $user_setting_strainer1->replicate();
                $user_setting->user_id = $user_id;
                $user_setting->save();
            }
            else 
            {
                $user_setting = new UserSetting([
                    'user_id' => $user_id,
                    'layout' => 'vertical',
                    'sidebar_type' => 'full',
                    'boxed_layout' => 'false',
                    'direction' => 'ltr',
                    'theme' => 'light',
                    'color_theme' => 'Blue_Theme',
                    'card_border' => 'false',
                ]);
                $user_setting->save();
            }
        }

        // ✅ Toujours une instance, même si vide
        if (!$user_setting) 
        {
            $user_setting = new UserSetting([
                'layout' => 'vertical',
                'sidebar_type' => 'full',
                'boxed_layout' => 'false',
                'direction' => 'ltr',
                'theme' => 'light',
                'color_theme' => 'Blue_Theme',
                'card_border' => 'false',
            ]);
        }
        View::share('user_setting', $user_setting);
        $this->set_path();
    }

    /**
     * sec_to_time
     */
    public function sec_to_time($seconds)
    {
        return gmdate("H:i", $seconds);
    }

    /**
     * sec_to_time_full
     */
    public function sec_to_time_full($seconds)
    {
        $seconds = max(0, (int) $seconds);
        $h = floor($seconds / 3600);
        $m = floor(($seconds % 3600) / 60);
        $s = $seconds % 60;
        return sprintf('%02d:%02d:%02d', $h, $m, $s);
    }

    /**
     * second_to_time
     */
    public function second_to_time($seconds)
    {
        $minute = floor($seconds / 60);
        return $this->minute_to_time($minute);
    }

    /**
     * time_to_second
     */
    public function time_to_second($time)
    {
        $list_time = explode(':', $time, 3);
        if (count($list_time) == 1) {
            $list_time[] = 0;
            $list_time[] = 0;
        } else if (count($list_time) == 2) {
            $list_time[] = 0;
        }
        list($hours, $minutes, $seconds) = $list_time;
        return ($hours * 3600) + ($minutes * 60) + $seconds;
    }

    /**
     * minute_to_time
     */
    public function minute_to_time($minutes)
    {
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        $formattedTime = sprintf("%02d:%02d:00", $hours, $remainingMinutes);
        return $formattedTime;
    }

    /**
     * time_to_minute
     */
    public function time_to_minute($time)
    {
        $list_time = explode(':', $time, 3);
        if (count($list_time) == 1) {
            $list_time[] = 0;
            $list_time[] = 0;
        } else if (count($list_time) == 2) {
            $list_time[] = 0;
        }
        list($hours, $minutes, $seconds) = $list_time;
        return ($hours * 60) + $minutes;
    }

    /**
     * get_not_null
     */
    public function get_not_null($data = array())
    {
        $new_data = array();
        foreach ($data as $key => $val) {
            if ($val != null) {
                $new_data[$key] = $val;
            }
        }
        return $new_data;
    }

    /**
     * check_company
     */
    protected function check_company($object)
    {
        if (isset($object->company_id) && isset($this->company)) {
            if ($object->company_id != $this->company->id) {
                $table = $object->getTable();
                if ($table == 'training' && $object->paid) {
                    return $object;
                } else {
                    abort(403, __("message.unauthorized_access"));
                }
            }
        }
    }

    /**
     * not found
     */
    protected function not_found()
    {
        abort(404, __("message.not_found"));
    }

    /**
     * create directory for company
     */
    public function set_path()
    {
        $path_public = "public";
        $path_company = $this->get_path_company();
        $path_documents = "$path_public/documents/$path_company/";
        $path_images = "$path_public/images/$path_company/";
        $path_videos = "$path_public/videos/$path_company/";
        $path_directories = "$path_public/directories/$path_company/";
        $path_scorms = "$path_public/scorms/$path_company/";
        $path_avatars = "$path_public/avatars/$path_company/";
        if (!Storage::directoryExists($path_documents)) Storage::makeDirectory($path_documents);
        if (!Storage::directoryExists($path_images)) Storage::makeDirectory($path_images);
        if (!Storage::directoryExists($path_videos)) Storage::makeDirectory($path_videos);
        if (!Storage::directoryExists($path_directories)) Storage::makeDirectory($path_directories);
        if (!Storage::directoryExists($path_scorms)) Storage::makeDirectory($path_scorms);
        if (!Storage::directoryExists($path_avatars)) Storage::makeDirectory($path_avatars);
        $this->path_documents = $path_documents;
        $this->path_images = $path_images;
        $this->path_videos = $path_videos;
        $this->path_directories = $path_directories;
        $this->path_scorms = $path_scorms;
        $this->path_avatars = $path_avatars;
        return [
            "documents" => $path_documents,
            "images" => $path_images,
            "videos" => $path_videos,
            "directories" => $path_directories,
            "scorms" => $path_scorms,
            "avatars" => $path_avatars,
        ];
    }

    /**
     * get directory for company
     */
    public function get_path($path)
    {
        $full_path = $this->path_documents;
        eval('$full_path = $this->path_' . $path . ';');
        return $full_path;
    }

    /**
     * store files
     */
    public function store_files($files, $path)
    {
        switch ($path) {
            case 'images':
                $path = $this->path_images;
                break;
            case 'videos':
                $path = $this->path_videos;
                break;
            case 'documents':
                $path = $this->path_documents;
                break;
            case 'directories':
                $path = $this->path_directories;
                break;
            case 'scorms':
                $path = $this->path_scorms;
                break;
            case 'avatars':
                $path = $this->path_avatars;
                break;
            default:
                $path = $this->path_documents;
                break;
        }
        if (!is_array($files)) {
            $files = [$files];
        }
        $file_paths = [];
        foreach ($files as $file) {
            $file_name = $file->getClientOriginalName();
            // $extension = $file->getClientOriginalExtension();
            $store_name = $file_name/* . '.' . $extension*/;
            $file_path = $file->store($path);
            if ($file_path === false || $file_path === '' || $file_path === null)
            {
                $dest_dir = Storage::path($path);
                \Log::error('[STORE-DBG] store() a échoué', [
                    'name' => $file_name, 'dest' => $path, 'dest_abs' => $dest_dir,
                    'dest_is_dir' => is_dir($dest_dir), 'dest_writable' => is_writable($dest_dir),
                    'php_user' => function_exists('posix_geteuid') ? (posix_getpwuid(posix_geteuid())['name'] ?? posix_geteuid()) : get_current_user(),
                    'valid' => $file->isValid(), 'upload_error' => $file->getError(), 'size' => $file->getSize(),
                    'tmp' => $file->getPathname(), 'tmp_readable' => is_readable($file->getPathname()),
                    'free_dest' => @disk_free_space($dest_dir), 'open_basedir' => ini_get('open_basedir'),
                    'last_error' => error_get_last(),
                ]);
            }
            $file_path = str_replace("//", "/", (string) $file_path);
            $file_paths[$store_name] = $file_path;
        }
        return $file_paths;
    }

    /**
     * delete paths
     */
        public function delete_paths($paths)
        {
            $results = [];
        
            // S'assurer que $paths est bien un tableau
            if (!is_array($paths)) {
                $paths = [$paths];
            }
        
            // Filtrer : garder uniquement les chaînes non vides
            $paths = array_filter($paths, function ($path) {
                return is_string($path) && $path !== '';
            });
        
            foreach ($paths as $path) {
                $result = "not_found";
        
                if (Storage::exists($path)) {
                    if (Storage::fileExists($path)) {
                        $result = Storage::delete($path);
                    } elseif (Storage::directoryExists($path)) {
                        $result = Storage::deleteDirectory($path);
                    }
                }
        
                $results[$path] = $result;
            }
        
            return $results;
        }

    /**
     * File Download
     *
    public function download($locale, $filename, $id=false)
    {
        if ($id)
        {
            $downloads = Session::get('downloads' . $id, []);
        }
        else 
        {
            $downloads = Session::get('downloads', []);
        }
        if (array_key_exists($filename, $downloads)) {
            $filepath = $downloads[$filename];
            if (Storage::exists($filepath)) {
                return Storage::download($filepath, $filename);
            }
        }
        abort(404, __('message.file_not_found'));
    }

*/
    public function download($locale, $filename, $id = false)
    {
        $downloads = Session::get('downloads', []);
        $filepath = $downloads[$filename] ?? '';
        
        $foundDisk = null; // Pour savoir sur quel disque on a trouvé le fichier

        // 1. Si un chemin est déjà en session, on vérifie sur quel disque il est valide
        if (!empty(trim($filepath))) {
            if (Storage::exists($filepath)) {
                $foundDisk = 'default';
            } elseif (Storage::disk('public')->exists($filepath)) {
                $foundDisk = 'public';
            } else {
                // Le chemin en session est corrompu/invalide, on remet à zéro
                $filepath = '';
            }
        }

        // 2. Si toujours pas trouvé, on lance la recherche globale
        if (empty($foundDisk)) {
            \Log::info('Chemin vide ou invalide. Lancement de la recherche globale pour : ' . $filename);
            
            // --- ESSAI A : Méthode standard (pour les autres compagnies) ---
            $possibleDirectories = ['formations', 'documents', ''];
            foreach ($possibleDirectories as $dir) {
                $testPath = $dir === '' ? $filename : $dir . '/' . $filename;
                if (Storage::exists($testPath)) {
                    $filepath = $testPath;
                    $foundDisk = 'default';
                    break;
                }
            }

            // --- ESSAI B : Méthode Storyline (Spécifique à la company 24) ---
            // On cherche UNIQUEMENT dans le dossier "directories" pour que ce soit rapide
            if (!$foundDisk) {
                $publicFiles = Storage::disk('public')->allFiles('directories'); 
                
                foreach ($publicFiles as $file) {
                    // On compare juste le nom du fichier à la fin du chemin
                    if (basename($file) === $filename) {
                        $filepath = $file;
                        $foundDisk = 'public';
                        \Log::info('Fichier Storyline retrouvé dans le disque public : ' . $filepath);
                        break;
                    }
                }
            }
            
            // On sauvegarde le bon chemin en session pour les prochains clics (très rapide ensuite)
            if ($foundDisk && !empty($filepath)) {
                $downloads[$filename] = $filepath;
                Session::put('downloads', $downloads);
            }
        }

        // 3. Téléchargement final avec le bon disque
        if ($foundDisk === 'default' && Storage::exists($filepath)) {
            return Storage::download($filepath, $filename);
        } 
        elseif ($foundDisk === 'public' && Storage::disk('public')->exists($filepath)) {
            return Storage::disk('public')->download($filepath, $filename);
        }

        // 4. Si vraiment introuvable nulle part
        abort(404, __('message.file_not_found'));
    }
    /**
     * unserialize
     */
    public function unserialize($string)
    {
        try {
            $array = @unserialize($string);
        } catch (\Exception $e) {
            $array = [];
        }

        if ($array == false) {
            $array = [];
        }

        if (is_string($array)) {
            $array = $this->unserialize($array);
        }
        return $array;
    }

    /**
     * unserialize_static
     */
    public static function unserialize_static($string)
    {
        try 
        {
            $array = @unserialize($string);
        } catch (\Exception $e) 
        {
            $array = [];
        }

        if ($array == false) 
        {
            $array = [];
        }

        if (is_string($array)) 
        {
            $array = Controller::unserialize_static($array);
        }
        return $array;
    }

    /**
     * set_qb
     */
    protected function set_qb($key, $column, $operator, &$query_builder)
    {
        if ($operator == 'like') {
            $value = $this->request_data[$key] ?? false;
            $query_builder = $value ? $query_builder->where($column, $operator, "%$value%") : $query_builder;
        } else if ($operator == '=') {
            $value = $this->request_data[$key] ?? false;
            $query_builder = $value != "" ? $query_builder->where($column, $operator, $value) : $query_builder;
        } else if ($operator == 'between') {
            $start = $this->request_data[$key]['start'] ?? false;
            $end = $this->request_data[$key]['end'] ?? false;
            if (in_array($key, ['completion_date'])) {
                if ($start && $end) {
                    $query_builder = $query_builder->where(function ($query) use ($start, $end) {
                        $query->whereBetween('assigned_training.cert_date', [$start, $end])
                            ->orwhereBetween('assigned_training.attest_date', [$start, $end]);
                    });
                } else if ($start) {
                    $query_builder = $query_builder->where(function ($query) use ($start, $end) {
                        $query->whereBetween('assigned_training.cert_date', '>=', $start)
                            ->orwhereBetween('assigned_training.attest_date', '>=', $start);
                    });
                } else if ($end) {
                    $query_builder = $query_builder->where(function ($query) use ($start, $end) {
                        $query->whereBetween('assigned_training.cert_date', '<=', $end)
                            ->orwhereBetween('assigned_training.attest_date', '<=', $end);
                    });
                }
            } else {
                if ($start && $end) {
                    $query_builder = $query_builder->whereBetween($column, [$start, $end]);
                } else if ($start) {
                    $query_builder = $query_builder->where($column, '>=', $start);
                } else if ($end) {
                    $query_builder = $query_builder->where($column, '<=', $end);
                }
            }
        }

        return $query_builder;
    }

    /**
     * set_request_data
     */
    protected function set_request_data($request_data)
    {
        foreach ($request_data as $key => $val)
        {
            if (!$val)
            {
                if ($val !== "0")
                {
                    unset($request_data[$key]);
                }
            }
            else if (strpos($key, '_date') !== false || strpos($key, 'date_') !== false)
            {
                $format = "d/m/Y";
                list($date_start, $date_end) = explode(' - ', $val, 2);
                $date_start = DateTime::createFromFormat($format, $date_start);
                $date_start = $date_start->format('Y-m-d');
                $date_end = DateTime::createFromFormat($format, $date_end);
                $date_end = $date_end->format('Y-m-d');
                $request_data[$key] = ['start' => $date_start, 'end' => $date_end];
            }
        }

        $this->request_data = $request_data;
        Session::put('request_data_csv', $request_data);

        return $request_data;
    }

    /**
     * get_path_company
     */
    public function get_path_company()
    {
        $path_company = md5("PAELO*" . "0" . "-Company/2024");
        if (isset($this->company) && $this->company->id) {
            $path_company = md5("PAELO*" . $this->company->id . "-Company/2024");
        }
        return $path_company;
    }

    /**
     * duplicate_paths
     */
    protected function duplicate_paths($source, $destination_company_id, $disk = '')
    {
        $path_type = $this->path_type($source, $disk);
        $suffix = 'C' . $destination_company_id;
        
        if ($path_type == 'file')
        {
            $pathinfo = pathinfo($source);
            $basename = $pathinfo['basename'];
            $filename = $pathinfo['filename'] . $suffix;
            $extension = $pathinfo['extension'];
            $target_basename = $filename . ($extension ? '.' . $extension : '');
            $target = str_replace($basename, $target_basename, $source);

            Storage::copy($source, $target);

            return $target;
        }
        else if ($path_type == 'dir')
        {
            $source = rtrim($source, '/');
            $target = $source . $suffix;

            $allFiles = Storage::disk($disk)->allFiles($source);
            $allDirs  = Storage::disk($disk)->allDirectories($source);

            foreach ($allDirs as $dir) 
            {
                $newDir = str_replace($source, $target, $dir);
                Storage::disk($disk)->makeDirectory($newDir);
            }

            foreach ($allFiles as $file)
            {
                $newFile = str_replace($source, $target, $file);
                Storage::disk($disk)->copy($file, $newFile);
            }

            $target = $target . '/';
            
            return $target;
        }
        
        return false;
    }

    /**
     * source
     */
    protected function path_type($path, $disk)
    {
        if (!$path)
        {
            return false;
        }

        $storage = Storage::disk($disk);

        if (!$storage->exists($path)) 
        {
            return false;
        }

        try 
        {
            $storage->size($path);
            return 'file';
        } 
        catch (\Exception $e) 
        {
            return 'dir';
        }
    }

    /**
     * duplicate_path
     */
    protected function get_duplicated_path($path, $destination_company_id)
    {
        $path = $this->unserialize($path);
        $new_path = [];
        foreach ($path as $key => $val)
        {
            $new_val = $this->duplicate_paths($val, $destination_company_id);
            $new_path[$key] = $new_val;
        }
        return serialize($new_path);
    }

    /**
     * Contracteur responsable (rôle 6) sans employeur associé au profil.
     */
    protected function isContractorResponsibleWithoutEmployer(): bool
    {
        if (!Auth::check() || !$this->user->role_user) {
            return false;
        }

        return (int) $this->user->role_user->role_id === Role::CONTRACTOR_RESPONSIBLE_ROLE_ID
            && empty($this->user->employer_id);
    }


    /**
     * Filtre SQL employeur pour le contracteur responsable (évite WHERE employer_id IS NULL).
     */
    protected function scopeContractorEmployer($query, string $column = 'users.employer_id')
    {
        if (!Auth::check() || !$this->user->role_user) {
            return $query;
        }

        if ((int) $this->user->role_user->role_id !== Role::CONTRACTOR_RESPONSIBLE_ROLE_ID) {
            return $query;
        }

        if (!empty($this->user->employer_id)) {
            return $query->where($column, $this->user->employer_id);
        }

        return $query->whereRaw('0 = 1');
    }

    /**
     * Redirige vers le tableau de bord TM avec la popup de profil mal configuré.
     */
    protected function redirectContractorWithoutEmployerToTm(string $locale)
    {
        return redirect()
            ->route('tm-view.index', [$locale])
            ->with('show_profile_misconfiguration_modal', true);
    }

    /**
     * Bloque l'accès et redirige vers le TM si contracteur responsable sans employeur.
     */
    protected function redirectIfContractorWithoutEmployer(?string $locale = null)
    {
        if ($this->isContractorResponsibleWithoutEmployer()) {
            return $this->redirectContractorWithoutEmployerToTm($locale ?? $this->locale);
        }

        return null;
    }

    /**
     * query_exception
     */
    protected static function query_exception($e, $attribute)
    {
        if ($e->errorInfo[1] == 1062) 
        {
            $replace = ['attribute' => $attribute];
            return redirect()->back()->withInput()->with('error_stay', __('validation.exist_unique', $replace));
        }
        
        return redirect()->back()->withInput()->with('error_stay', __('message.error_registered'));
    }
}