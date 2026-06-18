<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Postagem;
use App\Models\Categoria;

class PostagemController extends Controller
{
    // Busca todas as postagens e categorias filtrando pelo termo de busca
    public function index(Request $request)
    {
        $busca = trim((string) $request->input('busca', ''));

        $postagens = Postagem::where('titulo', 'like', "%{$busca}%")
                    ->orWhere('texto', 'like', "%{$busca}%")
                    ->orderBy('created_at', 'desc')
                    ->get();

        $categorias = Categoria::all();

        return view('home.index', compact('postagens', 'categorias'));
    }

    // Busca todas as categorias e retorna a view com o formulário de nova postagem
    public function create()
    {
        $categorias = Categoria::all();
        return view('postagem.cria_postagem', compact('categorias'));
    }

    // Valida os dados recebidos, cria uma nova postagem e salva no banco, caso dê erro volta ao formulário com mensagem de erro
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:60',
            'categoria_id' => 'required|exists:categoria,id',
            'texto' => 'required',
        ]);

        try {
            $postagem = new Postagem();
            $postagem->titulo = $request->input('titulo');
            $postagem->autor = $request->input('autor');
            $postagem->categoria_id = $request->input('categoria_id');
            $postagem->texto = $request->input('texto');
            $postagem->save();

            session()->flash('msg', 'Postagem criada com sucesso!');
            return redirect()->route('index');

        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao criar: ' . $e->getMessage());
            return redirect()->route('postagem.create');
        }
    }
}