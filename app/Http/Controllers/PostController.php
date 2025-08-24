<?php
namespace App\Http\Controllers;

use App\Models\Post; // Importe o modelo Post
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->latest()->get(); // Carrega as publicações com o nome do usuário
        return view('home', compact('posts')); // Passa a coleção de posts para a view
    }

    public function store(Request $request)
    {
        // Valida os dados da requisição
        $request->validate([
            'description' => 'required|string|max:255',
        ]);

        // Cria a nova publicação no banco de dados
        Post::create([
            'user_id' => auth()->id(), // Pega o ID do usuário logado
            'description' => $request->description,
        ]);

        return redirect()->route('home')->with('success', 'Publicação criada com sucesso!');
    }

    // NOVO MÉTODO: Exibe o formulário de edição
    public function edit(Post $post)
    {
        // Garante que apenas o autor pode editar
        $this->authorize('update', $post);

        return view('posts.edit', compact('post'));
    }

    // NOVO MÉTODO: Atualiza a publicação
    public function update(Request $request, Post $post)
    {
        // Garante que apenas o autor pode atualizar
        $this->authorize('update', $post);

        $request->validate([
            'description' => 'required|string|max:255',
        ]);

        $post->update([
            'description' => $request->description,
        ]);

        return redirect()->route('home')->with('success', 'Publicação atualizada com sucesso!');
    }

    // NOVO MÉTODO: Exclui a publicação
    public function destroy(Post $post)
    {
        // Garante que apenas o autor pode excluir
        $this->authorize('delete', $post);

        $post->delete();

        return redirect()->route('home')->with('success', 'Publicação excluída com sucesso!');
    }
}