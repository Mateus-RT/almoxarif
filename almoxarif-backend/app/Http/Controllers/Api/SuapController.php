<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SuapController extends Controller
{
    private $suapUrl = 'https://suap.ifmt.edu.br/api/v2';

    /* Intermedia o Login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Adicionado asForm() e withoutVerifying()
        $response = Http::withoutVerifying()
            ->asForm()
            ->post("{$this->suapUrl}/autenticacao/token/", [
                'username' => $request->username,
                'password' => $request->password,
            ]);

        // Expõe o erro real do SUAP para facilitar o debug
        if ($response->failed()) {
            return response()->json([
                'error' => 'Falha na comunicação com o SUAP',
                'status_suap' => $response->status(),
                'url_tentada' => "{$this->suapUrl}/jwt/get_token/",
                'resposta_suap' => $response->body() // Captura o texto bruto se não for JSON
            ], $response->status());
        }

        return response()->json($response->json());
    }

    // Intermedia a busca de dados do usuário
    public function me(Request $request)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['error' => 'Token não fornecido'], 401);
        }

        $response = Http::withToken($token)->get("{$this->suapUrl}/minhas-informacoes/meus-dados/");

        if ($response->failed()) {
            return response()->json(['error' => 'Falha ao obter dados do SUAP'], $response->status());
        }

        return response()->json($response->json());
    } */

    public function login(Request $request)
    {
        // Simula verificação. Aceita qualquer matrícula não vazia.
        if (empty($request->username) || empty($request->password)) {
            return response()->json(['error' => 'Credenciais inválidas'], 401);
        }

        // Retorna um token falso
        return response()->json([
            'access' => 'mock_token_temporario_123456789'
        ]);
    }

    public function me(Request $request)
    {
        $token = $request->bearerToken();

        if ($token !== 'mock_token_temporario_123456789') {
            return response()->json(['error' => 'Token inválido'], 401);
        }

        // Retorna a estrutura exata que o SUAP devolveria
        return response()->json([
            'matricula' => '1441353',
            'nome_usual' => 'Mateus Thomaz',
            'tipo_vinculo' => 'Servidor Permanente',
            'cpf' => '056.600.421-63',
            'data_nascimento' => '2004-11-21',
            'email' => 'rasia.thomaz@ifmt.edu.br',
            'url_foto_75x100' => '',
            'campus' => 'PDL',
            'setor_suap' => 'STI-PDL'
        ]);
    }
}
