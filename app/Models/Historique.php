<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_cours_finalise',
        'action',
        'detail',
        'cour_id',
        'user_id',
    ];

    /**
     * Relation avec le cours associé.
     */
    public function cour()
    {
        return $this->belongsTo('App\Models\Cour');
    }

    /**
     * Relation avec l'apprenant (utilisateur).
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }
}