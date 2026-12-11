<?php

namespace App\Http\Controllers;

use App\Http\Resources\EmpresaResource;
use App\Models\Empresa;
use App\Traits\HttpResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class EmpresaController extends Controller
{
    use HttpResponses;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return (new Empresa)->filter($request);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plano_id' => 'required',
            'tipo_documento' => 'required',
            'documento' => 'required',
            'nome' => 'required',
            'data_vencimento' => 'required',
            'cep' => 'required',
            'estado' => 'required',
            'cidade' => 'required',
            'bairro' => 'required',
            'rua' => 'required',
            'numero' => 'required|integer',
            'email' => 'required|email|unique:empresas,email',
            'razao_social' => 'required',
            'ativo' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error('Erro na validação', 422, $validator->errors());
        }

        $data = $validator->validated();

        $criado = Empresa::create($data);

        if ($criado) {
            return $this->response('Empresa criada com sucesso', 200, $criado);
        }

        return $this->error('Erro ao criar empresa', 400);

    }

    /**
     * Display the specified resource.
     */
    public function show(Empresa $empresa)
    {
        return new EmpresaResource($empresa);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Empresa $empresa)
    {
        $validator = Validator::make($request->all(), [
            'plano_id' => 'required',
            'tipo_documento' => 'required',
            'documento' => 'required',
            'nome' => 'required',
            'data_vencimento' => 'required',
            'cep' => 'required',
            'estado' => 'required',
            'cidade' => 'required',
            'bairro' => 'required',
            'rua' => 'required',
            'numero' => 'required|integer',
            'email' => ['required', 'email', Rule::unique('empresas', 'email')->ignore($empresa)],
            'razao_social' => 'required',
            'ativo' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error('Erro na validação', 422, $validator->errors());
        }

        $data = $validator->validate();

        $empresa->update($data);

        return $this->response('Empresa atualizada com sucesso', 200, $empresa);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empresa $empresa)
    {
        $desativa = $empresa->update(['ativo' => false]);

        return $this->response('Empresa desativada com sucesso', 200);
    }
}
