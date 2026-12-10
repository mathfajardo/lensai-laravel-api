<?php

namespace App\Filters;

class EmpresaFilter extends Filter
{
    protected array $allowedOperatorsFields = [
        'id' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'plano_id' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'tipo_documento' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'documento' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'nome' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'data_vencimento' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'ativo' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'created_at' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'updated_at' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
    ];
}
