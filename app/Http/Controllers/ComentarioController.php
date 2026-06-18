<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comentario;

class ComentarioController extends Controller
{
    // Valida os dados recebidos, cria um novo comentário conectado à postagem pelo id recebido na rota, e volta para a home
    public function store(Request $request, $id)
    {
        $request->validate([
            'texto' => 'required',
        ]);

        try {
            $comentario = new Comentario();
            $comentario->postagem_id = $id;
            $comentario->autor = $request->input('autor');
            $comentario->texto = $request->input('texto');
            $comentario->save();

            session()->flash('msg', 'Comentário adicionado com sucesso!');
            return redirect()->route('index');
            } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao comentar: ' . $e->getMessage());
            return redirect()->route('index');
        }
    }
}