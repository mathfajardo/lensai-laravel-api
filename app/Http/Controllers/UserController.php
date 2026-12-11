<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\HttpResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    use HttpResponses;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return (new User)->filter($request);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'empresa_id' => 'nullable',
            'nome' => 'required',
            'email' => 'required',
            'password' => 'required',
            'admin' => 'required',
            'ativo' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error('Erro na validação', 422, $validator->errors());
        }

        $data = $validator->validated();

        $criado = User::create($data);

        if ($criado) {
            return $this->response('Usuário criado com sucesso', 200, $criado);
        }

        return $this->error('Erro ao criar usuário', 400);

    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return new UserResource($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'empresa_id' => 'nullable',
            'nome' => 'required',
            'email' => 'required',
            'password' => 'sometimes|required',
            'admin' => 'required',
            'ativo' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error('Erro na validação', 422, $validator->errors());
        }

        $data = $validator->validated();

        $user->update($data);

        return $this->response('Usuário atualizado com sucesso', 200, $user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $desativa = $user->update(['ativo' => false]);

        return $this->response('Usuário desativado com sucesso', 200);
    }
}
