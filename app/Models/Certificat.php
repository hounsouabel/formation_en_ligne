<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificat extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_emission',
        'titre',
        'contenu',
        'download_url',
        'user_id',
        'cour_id',
    ];

    /**
     * Relation avec l'apprenant (utilisateur).
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    /**
     * Relation avec le cours associé.
     */
    public function cour()
    {
        return $this->belongsTo('App\Models\Cour');
    }
}