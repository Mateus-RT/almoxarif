<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function loginTeste(Request $request) {
        // Simulação de dados vindo de um formulário de teste
        return response()->json([
            'user' => [
                'nome' => $request->nome,
                'matricula' => $request->matricula,
                'setor' => $request->setor,
                'is_admin' => $request->is_admin // true ou false
            ],
            'token' => 'token_de_teste_gerado_localmente'
        ]);
    }
}
