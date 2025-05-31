<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Groups extends Model
{
    use HasFactory;

    protected $table = 'groups';

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'company_id',
        'status',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec la table companies
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Relation avec la table users (membres du groupe)
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_groups', 'group_id', 'user_id')
            ->withTimestamps();
    }

    /**
     * Relation avec la table lockouts
     */
    public function lockouts()
    {
        return $this->hasMany(Lockout::class);
    }
}
