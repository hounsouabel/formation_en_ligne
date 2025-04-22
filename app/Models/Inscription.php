<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_status',
        'date_inscription',
        'date_completion',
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