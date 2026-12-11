<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Traits\HttpResponses;
use Illuminate\Http\Request;

class DashboardAdminController extends Controller
{
    use HttpResponses;

    public function totalClientes()
    {
        $total = Empresa::where('ativo', true)->count();

        return $this->response('Query realizada com sucesso', 200, ['total' => $total]);
    }
}
