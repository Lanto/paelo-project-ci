<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Form extends Model
{
    use HasFactory;

    protected $table = 'forms';

    protected $fillable = [
        'name',
        'category_id',
        'image',
        'company_id',
        'presentiel',
        'training_id',
        'is_archived',
        'contractor_assign',
        'is_supervisor',
        'is_meeting'
    ];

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
     * Get the category
     * 
     * @return Category Object
     */
    public function category(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'category_id')->withDefault();
    }

    /**
     * Get the training
     * 
     * @return Training Object
     */
    public function training(): HasOne
    {
        return $this->hasOne(Training::class, 'id', 'training_id')->withDefault();
    }

    /**
     * Get the form_fields
     * 
     * @return FormField Object
     */
    public function form_fields()
    {
        return $this->hasMany(FormField::class, 'form_id', 'id')->orderBy('order');
    }

    /**
     * Get the assigned_to_user
     * 
     * @return FormField Object
     */
    public function assigned_to_user()
    {
        return $this->hasMany(FormField::class, 'form_id', 'id')->where('type', 19);
    }

    /**
     * Get the images linked to the form
     *
     * @return HasMany
     */
    public function images(): HasMany
    {
        return $this->hasMany(FormImage::class)->orderBy('order');
    }
}
