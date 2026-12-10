<?php

namespace App\Filters;

class PlanoFilter extends Filter
{
    protected array $allowedOperatorsFields = [
        'id' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'nome' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'valor' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'limite_usuarios' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'ativo' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'created_at' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'updated_at' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
    ];
}
