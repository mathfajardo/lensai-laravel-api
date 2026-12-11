<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmpresaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'plano_id' => $this->plano_id,
            'tipo_documento' => $this->tipo_documento,
            'documento' => $this->documento,
            'nome' => $this->nome,
            'data_vencimento' => $this->data_vencimento,
            'ativo' => $this->ativo,
            'cep' => $this->cep,
            'estado' => $this->estado,
            'cidade' => $this->cidade,
            'bairro' => $this->bairro,
            'rua' => $this->rua,
            'numero' => $this->numero,
            'email' => $this->email,
            'razao_social' => $this->razao_social,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
