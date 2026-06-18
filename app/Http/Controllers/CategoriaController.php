<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Models\Categoria;
 
class CategoriaController extends Controller
{
    // Busca todas as categorias no banco e envia para a view de listagem
    public function index()
    {
        $categorias = Categoria::all();
        return view('categoria.index', ['categorias' => $categorias, 'filtro' => '']);
    }
 
    // Retorna a view com o formulário de criação de categoria
    public function create()
    {
        return view('categoria.cria_categoria');
    }
 
    // Valida os dados recebidos do formulário, cria uma nova categoria e salva no banco,caso dê erro redireciona de volta ao formulário com mensagem de erro
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:30',
        ]);
 
        try {
            $categoria = new Categoria();
            $categoria->nome = $request->input('nome');
            $categoria->save();
 
            session()->flash('msg', 'Categoria criada com sucesso!');
            return redirect()->route('categoria.index');
 
        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao criar: ' . $e->getMessage());
            return redirect()->route('categoria.create');
        }
    }
 
    // Busca a categoria pelo id e retorna a view com o formulário de edição preenchido
    public function edit($id)
    {
        try {
            $categoria = Categoria::find($id);
            return view('categoria.edita_categoria', ['categoria' => $categoria]);
 
        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao carregar: ' . $e->getMessage());
            return redirect()->route('categoria.index');
        }
    }
 
    // Valida os dados recebidos, busca a categoria pelo id e atualiza o nome no banco, caso dê erro redireciona de volta ao formulário de edição com mensagem de erro
    public function update(Request $request, $id)
    {
        $request->validate([
            'nome' => 'required|max:30',
        ]);
 
        try {
            $categoria = Categoria::find($id);
            $categoria->nome = $request->input('nome');
            $categoria->save();
 
            session()->flash('msg', 'Categoria atualizada com sucesso!');
            return redirect()->route('categoria.index');
 
        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao atualizar: ' . $e->getMessage());
            return redirect()->route('categoria.edita_categoria', ['id' => $id]);
        }
    }
 
    // Busca a categoria pelo id e realiza a deleção no banco,caso dê erro redireciona para a listagem com mensagem de erro
    public function destroy($id)
    {
        try {
            $categoria = Categoria::find($id);
            $categoria->delete();
 
            session()->flash('msg', 'Categoria excluída com sucesso!');
            return redirect()->route('categoria.index');
 
        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao excluir: ' . $e->getMessage());
            return redirect()->route('categoria.index');
        }
    }
 
    // Recebe o termo de busca, filtra as categorias pelo nome e retorna a view de listagem com os resultados encontrados
    public function search(Request $request)
    {
        $filtro = trim((string) $request->input('filtro', ''));
 
        $categorias = Categoria::where('nome', 'like', "%{$filtro}%")
                       ->orderBy('id')
                       ->get();
 
        return view('categoria.index', ['categorias' => $categorias, 'filtro' => $filtro]);
    }
}
 