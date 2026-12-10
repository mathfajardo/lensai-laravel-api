<?php

namespace App\Filters;

class PlanoFilter extends Filter
{
    protected array $allowedOperatorsFields = [
        'id' => ['eq'],
    ];
}
