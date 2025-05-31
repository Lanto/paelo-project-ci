<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupsCompany extends Model
{
    use HasFactory;

    // Ajoutez cette ligne si la table n'est pas `companies`
     protected $table = 'group_company';

    protected $fillable = [
        'id',
        'name'
    ];
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
