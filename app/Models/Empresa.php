<?php

namespace App\Models;

use App\Filters\EmpresaFilter;
use App\Http\Resources\EmpresaResource;
use Database\Factories\EmpresaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

#[Fillable(['plano_id', 'tipo_documento', 'documento', 'nome', 'data_vencimento', 'ativo', 'cep', 'estado', 'cidade', 'bairro', 'rua', 'numero', 'email', 'razao_social'])]
class Empresa extends Model
{
    /** @use HasFactory<EmpresaFactory> */
    use HasFactory;

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function plano()
    {
        return $this->belongsTo(Plano::class);
    }

    public function filter(Request $request)
    {
        $queryFilter = (new EmpresaFilter)->filter($request);

        if (empty($queryFilter)) {
            return EmpresaResource::collection(Empresa::get());
        }

        $data = Empresa::query();

        if (! empty($queryFilter['whereIn'])) {
            foreach ($queryFilter['whereIn'] as $value) {
                $data->whereIn($value[0], $value[1]);
            }
        }

        $resource = $data->where($queryFilter['where'])->get();

        return EmpresaResource::collection($resource);
    }
}
