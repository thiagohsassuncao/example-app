<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome', 'email', 'cargo', 'foto', 'status', 'justificativa_rejeicao', 'data_rejeicao'
    ];
    
}


