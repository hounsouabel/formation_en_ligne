<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasRoles;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom', 
        'prenom', 
        'email', 
        'telephone', 
        'email_verified_at', 
        'password', 
        'cv', 
        'domaine_formation', 
        'isActive', 
        'photo', 
        'verification_code', 
        'connexion_code',
        'formateur_status',
        'remember_token', 
        'created_at', 
        'updated_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'verification_code', // Masquer le code de vérification dans les réponses JSON
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Generate a verification code for the user.
     */
    public function generateVerificationCode(): void
    {
        $this->verification_code = rand(100000, 999999); // Génère un code à 6 chiffres
        $this->save();
    }

public function getPhotoUrlAttribute()
{
    return $this->photo
        ? asset('storage/' . $this->photo)
        : asset('images/default-avatar.jpeg');
}
}