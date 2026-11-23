<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Matricule;
use App\Models\Company;
use App\Models\Subjob;
use App\Models\JobFamily;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\ValidationException;
use Illuminate\Database\Eloquent\Builder;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    const NOTIFICATION_TYPE = [
        self::FRIENDLY_REMINDER_NOTIFICATION,
    ];

    const FRIENDLY_REMINDER_NOTIFICATION = 'friendly_reminder';

    const JOB_PERMANENT = 1;
    const JOB_PERMANENT_PARTTIME = 2;
    const JOB_FULLTIME = 3;
    const JOB_TEMP_PARTTIME = 4;

    const SECURITY_QUESTIONS = [
        1 => 'born',
        2 => 'name_pet',
        3 => 'name_friends',
    ];

    const STATUS_LOCKED = -10;
    const STATUS_AUTHORIZED = -2;
    const STATUS_TEMPORARY = -1;
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    const STATUS_PASSWORDRESET = 2;
    const STATUS_PASSWORDCHANGE = 3;
    const STATUS_ALL_ACTIVE_SEARCH = 100;

        /** Tous les statuts considérés comme "actif" */
    const STATUSES_ACTIVE = [self::STATUS_ACTIVE, self::STATUS_LOCKED, self::STATUS_PASSWORDRESET, self::STATUS_PASSWORDCHANGE];

    /** Tous les statuts considérés comme "inactif" */
    const STATUSES_INACTIVE = [self::STATUS_AUTHORIZED, self::STATUS_TEMPORARY, self::STATUS_INACTIVE];

    /**
     * Détermine si un statut donné est considéré comme actif.
     */
    public static function isStatusActive(int $status): bool
    {
        return in_array($status, self::STATUSES_ACTIVE, true);
    }

    /**
     * Retourne le libellé "Actif" ou "Inactif" pour un statut donné.
     */
    public static function statusLabel(int $status): string
    {
        return self::isStatusActive($status) ? __('users.active') : __('users.inactive');
    }

    public function isInactive(): bool
    {
        return !in_array((int) $this->status, self::STATUSES_ACTIVE, true);
    }

    /**
     * Affiche le toast "notification non envoyée" pour un profil inactif.
     */
    public function flashInactiveNotificationSkipped(): void
    {
        if (!$this->isInactive() || !session()->isStarted()) {
            return;
        }

        static $skippedUsers = [];
        $userId = (int) $this->id;

        if (!isset($skippedUsers[$userId])) {
            $skippedUsers[$userId] = trim((string) $this->full_name) !== ''
                ? trim($this->full_name)
                : ($this->email ?? ('#' . $userId));
        }

        $names = implode(', ', $skippedUsers);
        $message = count($skippedUsers) > 1
            ? __('app.training_notification_skipped_inactive_users', ['users' => $names])
            : __('app.training_notification_skipped_inactive_user', ['user' => $names]);

        session()->flash('warning_center', e($message));
    }
    
    // Lockout roles
    const LOCKOUT_ROLE_CHECKER = 'checker';
    const LOCKOUT_ROLE_APPROVER = 'approver';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'users';

    protected $fillable = [
        'uid',
        'fname',
        'lname',
        'username',
        'password',
        'password_ref',
        'name',
        'email_verified_at',
        'remember_token',
        'authkey',
        'authkey_expiry',
        'password_reset_token',
        'status',
        'email',
        'email2',
        'ref',
        'lang',
        'company_id',
        'department_id',
        'work_id',
        'sex',
        'datestart',
        'datestop',
        'division',
        'subdepartment_id',
        'employer_id',
        'location_id',
        'section_id',
        'subjob_id',
        'job_family_id',
        'minority',
        'job_status',
        'avatar',
        'dateofbirth',
        'person_id',
        'password_plain',
        'logins',
        'cat1',
        'cat2',
        'cat3',
        'cat4',
        'cat5',
        'cat6',
        'cat7',
        'cat8',
        'cat9',
        'iscontractor',
        'nas',
        'cross_id',
        'use_automatic_matricule',
        'stripe_session_id',
        'stripe_session_users',
        'team_id',
        'is_procedure_resp',
        'is_lockout_resp',
        'lockout_role',
        'access_demande_courriel',
        'access_contact_courriel',
        'access_traininggroup',
        'access_traininggroup_done',
        'access_traininggroup_date',
        'stripe_customer_id',
        'employe_category_id',
        'place_of_birth_id',
        'is_deleted',
        'failed_logins',
        'goal_resp_level',
        'capterra_review',
        'capterra_review_date',
        'security_question_id',
        'security_answer',
        'last_login',
        'is_adminreq',
        'port_attach_id',
        'adress',
        'phone_number',
        'position',
        'emergency_contact',
        'emergency_phone_number',
        'supervisor',
        'last_login_at',
        'last_login_ip',
        'unblock_code',
        'unblock_code_time',
        'temporary_log',
        'creator_id',
        'authorizer',
        'approval_responsible',
        'authorize_date',
        'validator_id',
        'validate_date',
        'first_login',
        'stripe_customer_id',
        'stripe_session_id',
        'stripe_session_users',
        'seniority_date',
        'supervisor'
    ];

    /**
     * Add default order
     */
    protected static function booted(): void
    {
        static::addGlobalScope('default_order', function (Builder $builder) 
        {
            $builder->orderBy('fname', 'asc')->orderBy('lname', 'asc');
        });
    }

    // Allow storing Microsoft SSO fields
    protected $fillable_additions = [
        'microsoft_id',
        'microsoft_token',
        'microsoft_refresh_token',
        'microsoft_token_expires_at',
    ];

    // Merge additions into existing fillable (keeps original ordering)
    public function __construct(array $attributes = [])
    {
        $this->fillable = array_merge($this->fillable, $this->fillable_additions);
        parent::__construct($attributes);
    }

    /**
     * 
     */
    protected $primaryKey = 'id';

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'approval_responsible' => 'array',
        ];
    }

    /**
     * Check if user is a lockout checker
     */
    public function isLockoutChecker(): bool
    {
        return $this->lockout_role === self::LOCKOUT_ROLE_CHECKER;
    }

    /**
     * Check if user is a lockout approver
     */
    public function isLockoutApprover(): bool
    {
        return $this->lockout_role === self::LOCKOUT_ROLE_APPROVER;
    }

    /**
     * Get available lockout roles
     */
    public static function getLockoutRoles(): array
    {
        return [
            self::LOCKOUT_ROLE_CHECKER => 'Checker',
            self::LOCKOUT_ROLE_APPROVER => 'Approver',
        ];
    }

    /**
     * Get the company
     * 
     * @return Company Object
     */
    public function company(): HasOne
    {
        return $this->hasOne(Company::class, 'id', 'company_id')->withDefault();
    }

    /**
     * Get the employer
     * 
     * @return Employer Object
     */
    public function employer(): HasOne
    {
        return $this->hasOne(Employer::class, 'id', 'employer_id')->withDefault();
    }

    /**
     * Get the location
     * 
     * @return Location Object
     */
    public function location(): HasOne
    {
        return $this->hasOne(Location::class, 'id', 'location_id')->withDefault();
    }

    /**
     * Get the work
     * 
     * @return Work Object
     */
    public function work(): HasOne
    {
        return $this->hasOne(Work::class, 'id', 'work_id')->withDefault();
    }

    /**
     * Get the section
     * 
     * @return Section Object
     */
    public function section(): HasOne
    {
        return $this->hasOne(Section::class, 'id', 'section_id')->withDefault();
    }

    /**
     * Get the department
     * 
     * @return Department Object
     */
    public function Department(): HasOne
    {
        return $this->hasOne(Department::class, 'id', 'department_id')->withDefault();
    }

    /**
     * Get the subdepartment
     * 
     * @return Subdepartment Object
     */
    public function subdepartment(): HasOne
    {
        return $this->hasOne(Subdepartment::class, 'id', 'subdepartment_id')->withDefault();
    }

    /**
     * Get the role
     * 
     * @return Role Object
     */
    public function role_user(): HasOne
    {
        return $this->hasOne(UsersRoles::class, 'user_id', 'id')->withDefault();
    }

        /**
     * Get the roles
     * 
     * @return Role Object
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'users_roles', 'user_id', 'role_id');
    }

    /**
     * Get the team
     * 
     * @return Team Object
     */
    public function team(): HasOne
    {
        return $this->hasOne(Team::class, 'id', 'team_id')->withDefault();
    }

    /**
     * Get the subjob
     * 
     * @return Subjob Object
     */
    public function subjob(): HasOne
    {
        return $this->hasOne(Subjob::class, 'id', 'subjob_id')->withDefault();
    }

    /**
     * Get the user groups
     * 
     * @return UserGroup Object
     */
    public function user_groups()
    {
        return $this->hasMany(UserGroup::class, 'user_id', 'id');
    }
    
    /**
     * Get the employee_category
     * 
     * @return EmployeCategory Object
     */
    public function employee_category(): HasOne
    {
        return $this->hasOne(EmployeCategory::class, 'id', 'employe_category_id')->withDefault();
    }

    /**
     * Get the place_of_birth
     * 
     * @return PlaceOfBirth Object
     */
    public function place_of_birth(): HasOne
    {
        return $this->hasOne(PlaceOfBirth::class, 'id', 'place_of_birth_id')->withDefault();
    }

    /**
     * Get the place_of_birth
     * 
     * @return PortOfRegistry Object
     */
    public function portOfRegistry(): HasOne
    {
        return $this->hasOne(PortOfRegistry::class, 'id', 'port_of_registry_id')->withDefault();
    }

    /**
     * Get the assigned_training
     * 
     * @return AssignedTraining Object
     */
    public function assigned_training()
    {
        return $this->hasMany(AssignedTraining::class, 'user_id', 'id')->orderBy('category_id');
    }

    /**
     * Get the user_forms
     * 
     * @return UserForm Object
     */
    public function user_forms()
    {
        return $this->hasMany(UserForm::class, 'user_id', 'id')->orderBy('category_id');
    }

    /**
     * Get the user_reports
     * 
     * @return UserReport Object
     */
    public function user_reports()
    {
        return $this->hasMany(UserReport::class, 'user_id', 'id')->orderBy('id');
    }

    /**
     * Get the user_trainings
     * 
     * @return UserTraining Object
     */
    public function user_trainings()
    {
        return $this->hasMany(UserTraining::class, 'user_id', 'id')->orderBy('category_id');
    }

    /**
     * Get the user_inspections
     * 
     * @return UserInspection Object
     */
    public function user_inspections()
    {
        return $this->hasMany(UserInspection::class, 'user_id', 'id');
    }

    /**
     * Get the inspections assigned to this user
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function inspections()
    {
        return $this->belongsToMany(Inspection::class, 'user_inspections', 'user_id', 'inspection_id')
                    ->withPivot('assigned_date', 'status', 'company_id')
                    ->withTimestamps();
    }

    public function generate_matricule_id($company_id = NULL)
    {
        
        if (!$company_id) {
            $company_id = $this->company_id;
        }
        $prefix = '';
        $company_model = Company::where('id', $company_id)->first();

        if ($company_model->id == -1) {
            $prefix = '';
        } else {
            if ($company_model->name == 'Forage Nordik Drilling') {
                $prefix = "FNK";
            } elseif ($company_model->name == 'Groupe Lebel - Pohénégamook') {
                $prefix = "POH";
            } elseif ($company_model->name == 'Groupe Lebel - Kamouraska') {
                $prefix = "KAM";
            } elseif ($company_model->name == 'Groupe Minier Windfall') {
                $prefix = "GMW";
            } elseif ($company_model->name == 'PH Tech') {
                $prefix = "PHT";
            } elseif ($company_model->name == 'Agnico Eagle | Projet Minier Wasamac') {
                $prefix = "AEW";
            } elseif ($company_model->name == 'Agnico Eagle – Division Construction') {
                $prefix = "AEC";
            } elseif ($company_model->name == 'Mine Westwood IAMGOLD') {
                $prefix = "IAM";
            } elseif ($company_model->name == 'Infasco Nut LP') {
                $prefix = "NUT";
            } else {
                $prefix = mb_substr($company_model->name, 0, 3);
            }
        }

        $matricule = Matricule::where('company_id', $company_id)->first();
        $counter = $matricule->counter;

        while ($d = User::where(['company_id' => $company_id, 'id' => $prefix . str_pad($counter, 5, '0', STR_PAD_LEFT)])->first()) {
            $counter++;
        }
        $matricule->counter = $counter;
        $matricule->save();

        return strtoupper($prefix . str_pad($counter, 5, '0', STR_PAD_LEFT));
    }

    public function userQr($locale, $id)
    {
        $accents = ['À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'Æ', 'Ç', 'È', 'É', 'Ê', 'Ë', 'Ì', 'Í', 'Î', 'Ï', 'Ð', 'Ñ', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ø', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'ß', 'à', 'á', 'â', 'ã', 'ä', 'å', 'æ', 'ç', 'è', 'é', 'ê', 'ë', 'ì', 'í', 'î', 'ï', 'ñ', 'ò', 'ó', 'ô', 'õ', 'ö', 'ø', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ', 'Ā', 'ā', 'Ă', 'ă', 'Ą', 'ą', 'Ć', 'ć', 'Ĉ', 'ĉ', 'Ċ', 'ċ', 'Č', 'č', 'Ď', 'ď', 'Đ', 'đ', 'Ē', 'ē', 'Ĕ', 'ĕ', 'Ė', 'ė', 'Ę', 'ę', 'Ě', 'ě', 'Ĝ', 'ĝ', 'Ğ', 'ğ', 'Ġ', 'ġ', 'Ģ', 'ģ', 'Ĥ', 'ĥ', 'Ħ', 'ħ', 'Ĩ', 'ĩ', 'Ī', 'ī', 'Ĭ', 'ĭ', 'Į', 'į', 'İ', 'ı', 'Ĳ', 'ĳ', 'Ĵ', 'ĵ', 'Ķ', 'ķ', 'Ĺ', 'ĺ', 'Ļ', 'ļ', 'Ľ', 'ľ', 'Ŀ', 'ŀ', 'Ł', 'ł', 'Ń', 'ń', 'Ņ', 'ņ', 'Ň', 'ň', 'ŉ', 'Ō', 'ō', 'Ŏ', 'ŏ', 'Ő', 'ő', 'Œ', 'œ', 'Ŕ', 'ŕ', 'Ŗ', 'ŗ', 'Ř', 'ř', 'Ś', 'ś', 'Ŝ', 'ŝ', 'Ş', 'ş', 'Š', 'š', 'Ţ', 'ţ', 'Ť', 'ť', 'Ŧ', 'ŧ', 'Ũ', 'ũ', 'Ū', 'ū', 'Ŭ', 'ŭ', 'Ů', 'ů', 'Ű', 'ű', 'Ų', 'ų', 'Ŵ', 'ŵ', 'Ŷ', 'ŷ', 'Ÿ', 'Ź', 'ź', 'Ż', 'ż', 'Ž', 'ž', 'ſ', 'ƒ', 'Ơ', 'ơ', 'Ư', 'ư', 'Ǎ', 'ǎ', 'Ǐ', 'ǐ', 'Ǒ', 'ǒ', 'Ǔ', 'ǔ', 'Ǖ', 'ǖ', 'Ǘ', 'ǘ', 'Ǚ', 'ǚ', 'Ǜ', 'ǜ', 'Ǻ', 'ǻ', 'Ǽ', 'ǽ', 'Ǿ', 'ǿ'];
        $nonAccents = ['A', 'A', 'A', 'A', 'A', 'A', 'AE', 'C', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'D', 'N', 'O', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 's', 'a', 'a', 'a', 'a', 'a', 'a', 'ae', 'c', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'n', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'y', 'y', 'A', 'a', 'A', 'a', 'A', 'a', 'C', 'c', 'C', 'c', 'C', 'c', 'C', 'c', 'D', 'd', 'D', 'd', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'G', 'g', 'G', 'g', 'G', 'g', 'G', 'g', 'H', 'h', 'H', 'h', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'IJ', 'ij', 'J', 'j', 'K', 'k', 'L', 'l', 'L', 'l', 'L', 'l', 'L', 'l', 'l', 'l', 'N', 'n', 'N', 'n', 'N', 'n', 'n', 'O', 'o', 'O', 'o', 'O', 'o', 'OE', 'oe', 'R', 'r', 'R', 'r', 'R', 'r', 'S', 's', 'S', 's', 'S', 's', 'S', 's', 'T', 't', 'T', 't', 'T', 't', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'W', 'w', 'Y', 'y', 'Y', 'Z', 'z', 'Z', 'z', 'Z', 'z', 's', 'f', 'O', 'o', 'U', 'u', 'A', 'a', 'I', 'i', 'O', 'o', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'A', 'a', 'AE', 'ae', 'O', 'o'];

        $user = User::findOrFail($id);

        // Utiliser le matricule (uid) au lieu de l'ID utilisateur
        $matricule = $user->uid ? $user->uid : $user->id;

        if ($user->nas && $user->nas != '') {
            $code = $matricule . '_' . str_replace($accents, $nonAccents, $user->lname) . ', ' .
                str_replace($accents, $nonAccents, $user->fname) . ' (' .
                str_pad($user->nas, 3, "0", STR_PAD_LEFT) . ')';
        } else {
            $code = $matricule . '_' . str_replace($accents, $nonAccents, $user->lname) . ', ' .
                str_replace($accents, $nonAccents, $user->fname);
        }

        $qrCode = new QrCode(
            data: $code,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Low,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            foregroundColor: new Color(0, 0, 0),
            backgroundColor: new Color(255, 255, 255)
        );


        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        return $result;
    }

    /**
     * Get the password_plain attribute.
     * This ensures we always get the actual value from the database.
     *
     * @param  string|null  $value
     * @return string|null
     */
    public function getPasswordPlainAttribute($value)
    {
        // Si la valeur est vide, essayer de la récupérer directement de la base de données
        if (empty($value) && $this->id) {
            return \DB::table('users')->where('id', $this->id)->value('password_plain');
        }

        return $value;
    }

    /**
     * Creator via users.userID (read-only: used when creator_id stores a userID hash).
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id', 'userID');
    }

    /**
     * Creator via users.id (read-only: used when creator_id stores a numeric id).
     */
    public function creatorById()
    {
        return $this->belongsTo(User::class, 'creator_id', 'id');
    }

    /**
     * Contracteur responsable: userID hash first, then numeric id.
     * A hash must never be looked up on users.id (MySQL would cast it).
     */
    public function resolvedCreator(): ?self
    {
        if (!$this->creator_id) {
            return null;
        }

        if ($this->relationLoaded('resolved_creator')) {
            return $this->getRelation('resolved_creator');
        }

        $creator = $this->relationLoaded('creator')
            ? $this->creator
            : $this->creator()->first();

        if (!$creator && ctype_digit((string) $this->creator_id)) {
            $creator = $this->relationLoaded('creatorById')
                ? $this->creatorById
                : $this->creatorById()->first();
        }

        $this->setRelation('resolved_creator', $creator);

        return $creator;
    }

    public function authorize_by()
    {
        return $this->belongsTo(User::class, 'authorizer');
    }

    /**
     * Approver via users.userID (read-only: used when validator_id stores a userID hash).
     */
    public function validate_by()
    {
        return $this->belongsTo(User::class, 'validator_id', 'userID');
    }

    /**
     * Approver via users.id (read-only: used when validator_id stores a numeric id).
     */
    public function validate_by_id()
    {
        return $this->belongsTo(User::class, 'validator_id', 'id');
    }

    /**
     * Display name for the approver: try userID first, then id. Never mutates stored data.
     */
    public function getValidatorDisplayNameAttribute(): string
    {
        $approver = $this->relationLoaded('validate_by') ? $this->validate_by : null;
        if (!$approver && $this->relationLoaded('validate_by_id')) {
            $approver = $this->validate_by_id;
        }
        if (!$approver && $this->validator_id) {
            $approver = $this->validate_by()->first() ?: $this->validate_by_id()->first();
        }

        if (!$approver) {
            return '';
        }

        return $approver->username ?: trim(($approver->fname ?? '') . ' ' . ($approver->lname ?? ''));
    }

    /**
     * Display name for the user who authorized this temporary profile.
     * Falls back to creator for legacy temporary profiles that never stored authorizer.
     */
    public function getAuthorizerDisplayNameAttribute(): string
    {
        $authorizer = $this->relationLoaded('authorize_by')
            ? $this->authorize_by
            : ($this->authorizer ? $this->authorize_by()->first() : null);

        if (!$authorizer) {
            $authorizer = $this->resolvedCreator();
        }

        if (!$authorizer) {
            return '';
        }

        return $authorizer->username ?: trim(($authorizer->fname ?? '') . ' ' . ($authorizer->lname ?? ''));
    }

    /**
     * Authorization date for temporary-log display.
     * Falls back to created_at when authorize_date was never stored (legacy / skipped authorize step).
     */
    public function getAuthorizeDateDisplayAttribute(): string
    {
        if (!empty($this->authorize_date)) {
            return (string) $this->authorize_date;
        }

        if ($this->created_at) {
            return $this->created_at->format('Y-m-d');
        }

        return '';
    }


    public function generateUsername($last_name, $first_name)
    {
        $accents = ['À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'Æ', 'Ç', 'È', 'É', 'Ê', 'Ë', 'Ì', 'Í', 'Î', 'Ï', 'Ð', 'Ñ', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ø', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'ß', 'à', 'á', 'â', 'ã', 'ä', 'å', 'æ', 'ç', 'è', 'é', 'ê', 'ë', 'ì', 'í', 'î', 'ï', 'ñ', 'ò', 'ó', 'ô', 'õ', 'ö', 'ø', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ', 'Ā', 'ā', 'Ă', 'ă', 'Ą', 'ą', 'Ć', 'ć', 'Ĉ', 'ĉ', 'Ċ', 'ċ', 'Č', 'č', 'Ď', 'ď', 'Đ', 'đ', 'Ē', 'ē', 'Ĕ', 'ĕ', 'Ė', 'ė', 'Ę', 'ę', 'Ě', 'ě', 'Ĝ', 'ĝ', 'Ğ', 'ğ', 'Ġ', 'ġ', 'Ģ', 'ģ', 'Ĥ', 'ĥ', 'Ħ', 'ħ', 'Ĩ', 'ĩ', 'Ī', 'ī', 'Ĭ', 'ĭ', 'Į', 'į', 'İ', 'ı', 'Ĳ', 'ĳ', 'Ĵ', 'ĵ', 'Ķ', 'ķ', 'Ĺ', 'ĺ', 'Ļ', 'ļ', 'Ľ', 'ľ', 'Ŀ', 'ŀ', 'Ł', 'ł', 'Ń', 'ń', 'Ņ', 'ņ', 'Ň', 'ň', 'ŉ', 'Ō', 'ō', 'Ŏ', 'ŏ', 'Ő', 'ő', 'Œ', 'œ', 'Ŕ', 'ŕ', 'Ŗ', 'ŗ', 'Ř', 'ř', 'Ś', 'ś', 'Ŝ', 'ŝ', 'Ş', 'ş', 'Š', 'š', 'Ţ', 'ţ', 'Ť', 'ť', 'Ŧ', 'ŧ', 'Ũ', 'ũ', 'Ū', 'ū', 'Ŭ', 'ŭ', 'Ů', 'ů', 'Ű', 'ű', 'Ų', 'ų', 'Ŵ', 'ŵ', 'Ŷ', 'ŷ', 'Ÿ', 'Ź', 'ź', 'Ż', 'ż', 'Ž', 'ž', 'ſ', 'ƒ', 'Ơ', 'ơ', 'Ư', 'ư', 'Ǎ', 'ǎ', 'Ǐ', 'ǐ', 'Ǒ', 'ǒ', 'Ǔ', 'ǔ', 'Ǖ', 'ǖ', 'Ǘ', 'ǘ', 'Ǚ', 'ǚ', 'Ǜ', 'ǜ', 'Ǻ', 'ǻ', 'Ǽ', 'ǽ', 'Ǿ', 'ǿ'];
        $nonAccents = ['A', 'A', 'A', 'A', 'A', 'A', 'AE', 'C', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'D', 'N', 'O', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 's', 'a', 'a', 'a', 'a', 'a', 'a', 'ae', 'c', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'n', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'y', 'y', 'A', 'a', 'A', 'a', 'A', 'a', 'C', 'c', 'C', 'c', 'C', 'c', 'C', 'c', 'D', 'd', 'D', 'd', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'G', 'g', 'G', 'g', 'G', 'g', 'G', 'g', 'H', 'h', 'H', 'h', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'IJ', 'ij', 'J', 'j', 'K', 'k', 'L', 'l', 'L', 'l', 'L', 'l', 'L', 'l', 'l', 'l', 'N', 'n', 'N', 'n', 'N', 'n', 'n', 'O', 'o', 'O', 'o', 'O', 'o', 'OE', 'oe', 'R', 'r', 'R', 'r', 'R', 'r', 'S', 's', 'S', 's', 'S', 's', 'S', 's', 'T', 't', 'T', 't', 'T', 't', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'W', 'w', 'Y', 'y', 'Y', 'Z', 'z', 'Z', 'z', 'Z', 'z', 's', 'f', 'O', 'o', 'U', 'u', 'A', 'a', 'I', 'i', 'O', 'o', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'A', 'a', 'AE', 'ae', 'O', 'o'];

        $last_name = str_replace($accents, $nonAccents, $last_name);
        $first_name = str_replace($accents, $nonAccents, $first_name);

        $i = 0;
        $username = strtolower(str_replace(" ", "_", $last_name)) . "." . strtolower(str_replace(" ", "_", $first_name));
        $user_exists = User::where(['company_id' => $this->company_id, 'username' => $username])
            ->where('is_deleted', 0)
            ->first();
        if ($user_exists) {
            while ($user_exists) {
                $i++;
                $user_exists = User::where(['company_id' => $this->company_id, 'username' => $username . $i])
                    ->where('is_deleted', 0)
                    ->first();
            }
        }
        return $i ? $username . $i : $username;
    }


    public function setStatus($status, $old_status = null)
    {
        $value = 0;
        $status = trim($status);
        if (
            strtolower($status) === "yes" ||
            strtolower($status) === "oui" ||
            strtolower($status) === "active" ||
            strtolower($status) === "actif" ||
            intval($status) == 1
        ) {
            if ($old_status === 0 || $old_status === NULL) {
                $value = User::STATUS_PASSWORDCHANGE;
                // random password
            } else {
                $value = User::STATUS_ACTIVE;
            }
        } else {
            $value = User::STATUS_INACTIVE;
        }
        $this->status = $value;
    }


    public function setUsername($last_name, $first_name)
    {
        $this->username = $this->generateUsername($last_name, $first_name);
    }

    public function setUid()
    {
        $this->uid = $this->generate_matricule_id();
    }

    public function setSex($value)
    {
        if ($value === null || trim($value) === "") {
            $this->sex = null;
        } elseif (
            strtolower($value) == "m" ||
            strtolower($value) == "h" ||
            strtolower($value) == "male"  ||
            strtolower($value) == "homme"
        ) {
            $this->sex = 0;
        } elseif (
            strtolower($value) == "f" ||
            strtolower($value) == "female"  ||
            strtolower($value) == "femme"
        ) {
            $this->sex = 1;
        } else {
            $this->sex = null;
        }
    }

    public function setDate($value, $attribute)
    {
        if ($value != "") {
            $value = str_replace("/", "-", $value);
            $date = date_create($value);
            
            // Vérifier que la date a été créée avec succès
            if ($date !== false) {
                $this->{$attribute} = date_format($date, "Y-m-d");
            } else {
                \Log::warning("Impossible de créer une date valide pour $attribute avec la valeur: '$value'");
                $this->{$attribute} = null;
            }
        }
    }

    public function setLanguage($value)
    {
        $lang = strtolower($value);
        if ($lang == "français" || $lang == "french" || $lang == "fr") {
            $this->lang = 3;
        }
        if ($lang == "english" || $lang == "anglais" || $lang == "en") {
            $this->lang = 1;
        }
        if ($lang == "spanish" || $lang == "español" || $lang == "es") {
            $this->lang = 2;
        }
        if ($lang == "portuguese" || $lang == "português" || $lang == "pt") {
            $this->lang = 4;
        }
    }

    public function setMinority($value)
    {
        if ($value === null || $value === "") {
            $this->minority = null;
        }
        if (
            strtolower($value) == "yes" ||
            strtolower(($value) == "oui") ||
            intval($value) == 1
        ) {
            $this->minority = 1;
        } else {
            $this->minority = 0;
        }
    }

    public function setJobStatus($value)
    {
        if (empty($value)) {
            $this->job_status = null;
            return;
        }

        $lowerValue = strtolower(trim($value));

        // Mapping des valeurs prédéfinies vers les IDs standards
        $predefinedStatuses = [
            "permanent" => 1,
            "temps plein" => 1,
            "permanent part-time" => 2,
            "permanent temps partiel" => 2,
            "temps partiel" => 2,
            "temporary full-time" => 3,
            "temporaire temps plein" => 3,
            "temporary part-time" => 4,
            "temporaire temps partiel" => 4,
        ];

        // Vérifier si c'est une valeur prédéfinie
        if (array_key_exists($lowerValue, $predefinedStatuses)) {
            $this->job_status = $predefinedStatuses[$lowerValue];
            \Log::info("Statut de travail prédéfini utilisé: $value → ID " . $this->job_status);
            return;
        }

        // Sinon, chercher ou créer dans WorkStatus
        $workStatus = WorkStatus::where([
            'company_id' => $this->company_id,
            'name' => $value
        ])->first();

        if ($workStatus) {
            $this->job_status = $workStatus->id;
            \Log::info("Statut de travail trouvé: $value → ID " . $this->job_status);
        } else {
            // Créer un nouveau WorkStatus
            $workStatus = WorkStatus::create([
                'name' => $value,
                'company_id' => $this->company_id
            ]);
            $this->job_status = $workStatus->id;
            \Log::info("Nouveau statut de travail créé: $value → ID " . $this->job_status);
        }
    }

    public function setField($class, $field_name, $value, $column_name = 'name')
    {

        if ($value === "" || $value === null) {
            $this->{$field_name} = null;
            \Log::info("setField: $field_name est vide, défini à NULL");
            return;
        }
        
        // Déterminer le nom de colonne à utiliser selon la classe
        $searchColumn = $column_name;
        if ($class === 'App\Models\PortOfRegistry') {
            $searchColumn = 'port_name';
        }
        
        \Log::info("setField: Recherche $field_name avec valeur '$value' dans $class (colonne: $searchColumn)");
        
        $entry = null;
        $entry = $class::where(['company_id' => $this->company_id, $searchColumn => $value])->first();

        if ($entry) {
            $this->{$field_name} = $entry->id;
            \Log::info("setField: $field_name trouvé, ID = " . $entry->id);
        } else {
            $entry = new $class();
            $entry->{$searchColumn} = $value;
            $entry->company_id = $this->company_id;
            $entry->save();
            $this->{$field_name} = $entry->id;
            \Log::info("setField: $field_name créé avec ID = " . $entry->id);
        }
    }

    /**
     * Convertit un ou plusieurs matricules en IDs d'utilisateurs
     * Accepte: "MAT001" ou "MAT001,MAT002,MAT003" ou "MAT001;MAT002"
     * Retourne: "1,2,3" (IDs séparés par des virgules)
     */
    public function setSupervisorFromMatricules($matricules)
    {
        if (empty($matricules)) {
            $this->supervisor = null;
            \Log::info("setSupervisorFromMatricules: Aucun matricule fourni");
            return;
        }

        // Séparer les matricules (supporter virgule, point-virgule, ou espace)
        $matriculesArray = preg_split('/[,;|\s]+/', trim($matricules), -1, PREG_SPLIT_NO_EMPTY);
        
        \Log::info("setSupervisorFromMatricules: Matricules à rechercher: " . json_encode($matriculesArray));
        
        $supervisorIds = [];
        
        foreach ($matriculesArray as $matricule) {
            $matricule = trim($matricule);
            
            // Chercher l'utilisateur par son matricule (uid) dans la même compagnie
            $supervisor = User::where('company_id', $this->company_id)
                              ->where('uid', $matricule)
                              ->first();
            
            if ($supervisor) {
                $supervisorIds[] = $supervisor->id;
                \Log::info("setSupervisorFromMatricules: Matricule '$matricule' trouvé → ID " . $supervisor->id);
            } else {
                \Log::warning("setSupervisorFromMatricules: Matricule '$matricule' non trouvé dans la compagnie");
            }
        }
        
        if (!empty($supervisorIds)) {
            $this->supervisor = implode(',', $supervisorIds);
            \Log::info("setSupervisorFromMatricules: IDs finaux enregistrés: " . $this->supervisor);
        } else {
            $this->supervisor = null;
            \Log::warning("setSupervisorFromMatricules: Aucun superviseur trouvé, champ défini à NULL");
        }
    }

    public function generateRandomPassword()
    {
        $length = 10;
        $uppercaseChars = 'ABCDEFGHJKLMNPQRSTUVWXYZ'; // Excluding 'O'
        $lowercaseChars = 'abcdefghijkmnpqrstuvwxyz'; // Excluding 'o'
        $numbers = '123456789'; // Excluding '0'

        // Ensure we have at least one of each required character type
        $password = '';
        $password .= $uppercaseChars[random_int(0, strlen($uppercaseChars) - 1)];
        $password .= $lowercaseChars[random_int(0, strlen($lowercaseChars) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];

        // Create the remaining part of the password
        $allChars = $uppercaseChars . $lowercaseChars . $numbers;
        for ($i = 3; $i < $length; $i++) {
            $password .= $allChars[random_int(0, strlen($allChars) - 1)];
        }

        // Shuffle the password to avoid predictable patterns
        $password = str_shuffle($password);

        $this->password_plain = $password;
        $this->password = hash('sha256', $password);
    }

    /**
     * Find the user instance for the given credentials.
     * This method is used by Laravel's authentication system.
     *
     * @param string $username
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function findForPassport($username)
    {
        // Cette méthode sera appelée par Laravel, mais nous gérons l'authentification
        // avec company_id dans le LoginRequest, donc nous retournons simplement l'utilisateur
        return $this->where('username', $username)
            ->orWhere('email', $username)
            ->first();
    }

    public function meetingReports(): BelongsToMany
    {
        return $this->belongsToMany(MeetingReport::class)->withTimestamps();
    }

    /**
     * Get the user's full name.
     */
    public function getFullNameAttribute()
    {
        return trim($this->fname . ' ' . $this->lname);
    }

    /**
     * getLangCodeAttribute
     */
    public function getLangCodeAttribute()
    {
        if (is_numeric($this->lang)) {
            return \App\Models\Langs::where('id', $this->lang)->value('code') ?? 'fr';
        }
        return \App\Models\Langs::where('code', $this->lang)->value('code') ?? 'fr';
    }

    /**
     * getLangNameAttribute — Retourne le nom complet de la langue (Français, English, etc.)
     */
    public function getLangNameAttribute()
    {
        if (is_numeric($this->lang)) {
            return \App\Models\Langs::where('id', $this->lang)->value('name') ?? '';
        }
        return \App\Models\Langs::where('code', $this->lang)->value('name') ?? '';
    }

    /**
     * getFullNamesAttribute
     */
    public function getFullNamesAttribute()
    {
        $names = $this->fname;

        if ($names && $this->lname) $names .= ', ' . $this->lname;
        else if ($this->lname) $names .= $this->lname;

        if ($this->uid) $names .= ' [' . $this->uid . ']';
        
        if ($this->nas) $names .= ' - ' . $this->nas;

        return trim($names);
    }

    /**
     * Get the job_family
     *
     * @return JobFamily Object
     */
    public function job_family(): HasOne
    {
        return $this->hasOne(JobFamily::class, 'id', 'job_family_id')->withDefault();
    }

    /**
     * getSupervisorsAttribute
     */
    public function getSupervisorsAttribute()
    {
        $supervisors = [];
        if ($this->supervisor)
        {
            $supervisor_ids = explode(',', $this->supervisor);
            $supervisors = User::whereIn('id', $supervisor_ids)->get();
        }

        if (is_null($supervisors) || is_string($supervisors))
        {
            $supervisors = [];
        }

        return $supervisors;
    }

    /**
     * Get the port_attach
     * 
     * @return PortOfRegistry Object
     */
    public function port_attach(): HasOne
    {
        return $this->hasOne(PortOfRegistry::class, 'id', 'port_attach_id')->withDefault();
    }
}