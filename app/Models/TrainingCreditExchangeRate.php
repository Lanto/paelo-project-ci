<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingCreditExchangeRate extends Model
{
    use HasFactory;

    protected $table = 'training_credit_exchange_rate';

    protected $fillable = [
        'credit',
        'dollar',
        'email',
        'active'
    ];
}
