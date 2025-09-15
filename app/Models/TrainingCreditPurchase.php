<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TrainingCreditPurchase extends Model
{
    use HasFactory;
    
    protected $table = 'training_credit_purchase';

    protected $fillable = [
        'company_id',
        'user_id',
        'credit',
        'amount',
        'date',
        'invoice_id',
        'paid',
        'invoice_url',
        'payment_url'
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
     * Get the user
     * 
     * @return User Object
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id')->withDefault();
    }
}
