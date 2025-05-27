<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Matricule;
use App\Models\Company;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\ValidationException;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    const NOTIFICATION_TYPE = [
        self::FRIENDLY_REMINDER_NOTIFICATION,
    ];

    const FRIENDLY_REMINDER_NOTIFICATION = 'friendly_reminder';

    const JOB_PERMANENT = 1;
    const JOB_PERMANENT_PARTTIME = 2;
    const JOB_FULLTIME = 3;
    const JOB_TEMP_PARTTIME = 4;

    const SECURITY_QUESTIONS = [
        1 => 'In what city were you born?',
        2 => 'What was the name of your first pet?',
        3 => 'What is the first name fo your best friend?',
    ];

    const STATUS_LOCKED = -10;
    const STATUS_AUTHORIZED = -2;
    const STATUS_TEMPORARY = -1;
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    const STATUS_PASSWORDRESET = 2;
    const STATUS_PASSWORDCHANGE = 3;
    const STATUS_ALL_ACTIVE_SEARCH = 100; 

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'users';
    
    protected $fillable = [
        'uid', 'fname', 'lname', 'username', 'password', 'password_ref', 'name', 'email_verified_at',
        'remember_token', 'authkey', 'authkey_expiry', 'password_reset_token', 'status', 'email', 'email2',
        'ref', 'lang', 'company_id', 'department_id', 'work_id', 'sex', 'datestart', 'datestop', 'division',
        'subdepartment_id', 'employer_id', 'location_id', 'section_id', 'minority', 'job_status', 'avatar',
        'dateofbirth', 'person_id', 'password_plain', 'logins', 'cat1', 'cat2', 'cat3', 'cat4', 'cat5',
        'cat6', 'cat7', 'cat8', 'cat9', 'iscontractor', 'nas', 'cross_id', 'use_automatic_matricule',
        'stripe_session_id', 'stripe_session_users', 'team_id', 'is_procedure_resp', 'is_lockout_resp',
        'access_demande_courriel', 'access_contact_courriel', 'access_traininggroup',
        'access_traininggroup_done', 'access_traininggroup_date', 'stripe_customer_id',
        'employe_category_id', 'place_of_birth_id', 'is_deleted', 'failed_logins', 'goal_resp_level',
        'capterra_review', 'capterra_review_date', 'security_question_id', 'security_answer',
        'last_login', 'is_adminreq', 'port_attach_id', 'adress', 'phone_number', 'position',
        'emergency_contact', 'emergency_phone_number', 'supervisor', 'last_login_at', 'last_login_ip',
        'unblock_code', 'unblock_code_time', 'temporary_log', 'creator_id', 'authorizer', 'authorize_date', 'validator_id', 'validate_date'
    ];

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
     * Get the team
     * 
     * @return Team Object
     */
    public function team(): HasOne
    {
        return $this->hasOne(Team::class, 'id', 'team_id')->withDefault();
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

    public function generate_matricule_id($company_id = NULL){
        if(!$company_id){
            $company_id = $this->company_id;
        } 
        $prefix = '';
        $company_model = Company::where('id', $company_id)->first();

        if($company_model->id == -1){
            $prefix = '';
        } else {
            if($company_model->companyName == 'Forage Nordik Drilling'){
                $prefix = "FNK";
            } 
            elseif($company_model->companyName == 'Groupe Lebel - Pohénégamook'){
                $prefix = "POH";
            } 
            elseif($company_model->companyName == 'Groupe Lebel - Kamouraska'){
                $prefix = "KAM";
            } 
            elseif($company_model->companyName == 'Groupe Minier Windfall'){
                $prefix = "GMW";
            } 
            elseif($company_model->companyName == 'PH Tech'){
                $prefix = "PHT";
            } 
            else {
                $prefix = mb_substr($company_model->name, 0, 3);
            }
        }

        $matricule = Matricule::where('company_id', $company_id)->first();
        $counter = $matricule->counter;

        while($d = User::where(['company_id' => $company_id, 'id' => $prefix . str_pad($counter, 5, '0', STR_PAD_LEFT)])->first()){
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

        if ($user->nas && $user->nas != '') {
            $code = $user->id . '_' . str_replace($accents, $nonAccents, $user->lname) . ', ' . 
                   str_replace($accents, $nonAccents, $user->fname) . ' (' . 
                   str_pad($user->nas, 3, "0", STR_PAD_LEFT) . ')';
        } else {
            $code = $user->id . '_' . str_replace($accents, $nonAccents, $user->lname) . ', ' . 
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
     * Get the creator of the user
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function authorize_by()
    {
        return $this->belongsTo(User::class, 'authorizer');
    }

    public function validate_by()
    {
        return $this->belongsTo(User::class, 'validator_id');
    }
    
    
    
    

}
