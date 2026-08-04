<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;

class CompetencyUser extends Model
{
    use HasFactory;

    protected $table = 'user_competencies';
    protected $fillable = [
        'id',
        'user_id',
        'competency_id',
        'service_id',
        'date',
        'certification',
        'company_id',
        'validity',
         
        
        

    ];

    /* @return user Object
    */
   public function user()
   {
        return $this->belongsTo(User::class);
   }

   /* @return Company Object
   */
  public function company(): HasOne
  {
      return $this->hasOne(Company::class, 'id', 'company_id')->withDefault();
  }
   /* @return Company Object
   */
  public function competency()
    {
        return $this->belongsTo(Competency::class);
    }

    public function service()
    {
        return $this->belongsTo(TrainingService::class);
    }

    /**
     * Get the is_valid attribute.
     * validity 0 or null = valid for life; otherwise valid until date + validity years.
     */
    public function getIsValidAttribute()
    {
        $years = $this->validity;

        // 0 or null => valid for life
        if ($years === null || $years === '' || (int) $years === 0) {
            return true;
        }

        if (!$this->date) {
            return false;
        }

        $expiryDate = \Carbon\Carbon::parse($this->date)->addYears((int) $years);
        return $expiryDate->isFuture() || $expiryDate->isToday();
    }

    /**
     * Get the has_certificate attribute
     * Check if certification file exists and is present on the server
     */
    public function getHasCertificateAttribute()
    {
        if (empty($this->certification)) {
            return false;
        }

        // Vérifier si le fichier existe réellement sur le serveur
        $filePath = storage_path('app/public/' . $this->certification);
        return file_exists($filePath);
    }
}
