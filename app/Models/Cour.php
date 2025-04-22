<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'prix',
        'image',
        'is_published',
        'is_free',
        'formateur_id',
        'categories_id',
    ];

    public function categorie()
    {
        return $this->belongsTo('App\Models\Categorie' );
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    public function module()
    {
        return $this->hasMany('App\Models\Module' );
    }

    public function lecon()
    {
        return $this->hasMany('App\Models\Leçon' );
    }
}