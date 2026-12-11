<?php

namespace App\Filters;

class UserFilter extends Filter
{
    protected array $allowedOperatorsFields = [
        'id' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'empresa_id' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'nome' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'email' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'admin' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'ativo' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'created_at' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
        'updated_at' => ['gt', 'gte', 'lt', 'lte', 'eq', 'ne'],
    ];
}
