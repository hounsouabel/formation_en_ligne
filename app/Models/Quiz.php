<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'options',
        'correct_answers',
        'lecon_id',
    ];

    /**
     * Relation avec la leçon associée.
     */
    public function lecon()
    {
        return $this->belongsTo('App\Models\Leçon');
    }
}