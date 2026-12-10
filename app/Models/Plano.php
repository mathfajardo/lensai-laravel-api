<?php

namespace App\Models;

use App\Filters\PlanoFilter;
use App\Http\Resources\PlanoResource;
use Database\Factories\PlanoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

#[Fillable(['nome', 'valor', 'limite_usuarios', 'ativo'])]
class Plano extends Model
{
    /** @use HasFactory<PlanoFactory> */
    use HasFactory;

    public function empresas()
    {
        return $this->hasMany(Empresa::class);
    }

    public function filter(Request $request)
    {
        $queryFilter = (new PlanoFilter)->filter($request);

        if (empty($queryFilter)) {
            return PlanoResource::collection(Plano::get());
        }

        $data = Plano::query();

        if (! empty($queryFilter['whereIn'])) {
            foreach ($queryFilter['whereIn'] as $value) {
                $data->whereIn($value[0], $value[1]);
            }
        }

        $resource = $data->where($queryFilter['where'])->get();

        return PlanoResource::collection($resource);
    }
}
