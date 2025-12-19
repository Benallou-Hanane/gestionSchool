<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prospect extends Model
{
    use HasFactory;

protected $fillable = [
    'demande','nom','prenom','sexe','date_naissance','cin','canal','responsable',
    'info1','info2','note','email','tel','whatsapp','ville','adresse'
];

}
