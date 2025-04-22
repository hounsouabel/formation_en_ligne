<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Categories extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nom',
        'slug',
        'user_id',
    ];

    /**
     * Relation avec l'utilisateur qui a créé la catégorie.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relation avec les cours associés à cette catégorie.
     */
    public function cours()
    {
        return $this->hasMany(Cour::class, 'categories_id');
    }
}