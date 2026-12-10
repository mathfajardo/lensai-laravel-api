<?php

namespace App\Http\Controllers;

use App\Http\Resources\PlanoResource;
use App\Models\Plano;
use App\Traits\HttpResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PlanoController extends Controller
{
    use HttpResponses;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return (new Plano)->filter($request);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome' => 'required',
            'valor' => 'required',
            'limite_usuarios' => 'required',
            'ativo' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error('Erro na validação', 422, $validator->errors());
        }

        $data = $validator->validated();

        $criado = Plano::create($data);

        if ($criado) {
            return $this->response('Plano criado com sucesso', 200, $criado);
        }

        return $this->error('Erro ao criar plano', 400);

    }

    /**
     * Display the specified resource.
     */
    public function show(Plano $plano)
    {
        return new PlanoResource($plano);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Plano $plano)
    {
        $validator = Validator::make($request->all(), [
            'nome' => 'required',
            'valor' => 'required',
            'limite_usuarios' => 'required',
            'ativo' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error('Erro na validação', 422, $validator->errors());
        }

        $data = $validator->validate();

        $plano->update($data);

        return $this->response('Plano atualizado com sucesso', 200, $plano);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plano $plano)
    {
        $desativa = $plano->update(['ativo' => false]);

        return $this->response('Plano desativado com sucesso', 200);
    }
}
