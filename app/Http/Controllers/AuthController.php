<?php

namespace App\Http\Controllers;

use App\Traits\HttpResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use HttpResponses;

    public function login(Request $request)
    {
        if (Auth::attempt([...$request->only('email', 'password'), 'ativo' => true])) {
            return $this->response('Autorizado', 200, [
                'token' => $request->user()->createToken('user', [$request->user()->admin ? 'admin' : 'user'])->plainTextToken,
                'admin' => (bool) $request->user()->admin,
                'nome' => $request->user()->nome,
            ]);
        }

        return $this->response('Não autorizado', 403);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->response('Token removido', 200);
    }

    public function verifica_token(Request $request)
    {
        return $this->response('Token valido', 200);
    }
}
