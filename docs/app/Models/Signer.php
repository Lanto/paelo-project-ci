<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Signer extends Model
{
    use HasFactory;

    protected $table = 'signers';

    protected $fillable = [
        'attestation',
        'certification',
        'company_id'
    ];
}
