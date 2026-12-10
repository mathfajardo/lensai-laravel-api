<?php

namespace App\Models;

use Database\Factories\PlanoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nome', 'valor', 'limite_usuarios', 'ativo'])]
class Plano extends Model
{
    /** @use HasFactory<PlanoFactory> */
    use HasFactory;

    public function empresas()
    {
        return $this->hasMany(Empresa::class);
    }
}
