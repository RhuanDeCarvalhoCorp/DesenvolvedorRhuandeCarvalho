<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        
        $posts = Post::with('user')->latest()->get();
        return view('home', compact('posts'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Post::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('home')->with('success', 'Publicação criada com sucesso!');
    }

    public function edit(Post $post)
    {

        $this->authorize('update', $post);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {

        $this->authorize('update', $post);
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);
        return redirect()->route('home')->with('success', 'Publicação atualizada com sucesso!');
    }

    public function destroy(Post $post)
    {

        $this->authorize('delete', $post);
        $post->delete();
        return redirect()->route('home')->with('success', 'Publicação excluída com sucesso!');
    }
}