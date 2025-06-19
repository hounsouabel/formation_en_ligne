<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class Apprenant extends Authenticatable
{
    use HasFactory, HasRoles;
    protected $guard_name = 'web'; // <-- AJOUTE CETTE LIGNE

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'email_verified_at',
        'password',
        'code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}