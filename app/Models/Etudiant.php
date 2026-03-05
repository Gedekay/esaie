<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    /** @use HasFactory<\Database\Factories\EtudiantFactory> */
    use HasFactory;
    protected $fillable = [
        'nom', 'postnom', 'prenom', 'faculte_id', 'province_id', 'photo_profil'
    ];

    public function faculte()
    {
        return $this->belongsTo(Faculte::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }
}
