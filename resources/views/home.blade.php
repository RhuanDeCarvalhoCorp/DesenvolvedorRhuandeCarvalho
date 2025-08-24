@extends('layouts.app')

@section('title', 'Feed')

@section('content')
    <div class="container mx-auto p-6 max-w-2xl">
        {{-- Formulário de Nova Publicação --}}
        <div class="bg-white p-6 rounded-xl shadow-card mb-8">
            <h2 class="text-2xl font-bold mb-4">Criar Publicação</h2>
            <form action="{{ route('posts.store') }}" method="POST">
                @csrf
                <textarea
                    name="description"
                    rows="4"
                    class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition-colors resize-none"
                    placeholder="O que você está pensando?"
                    required
                ></textarea>
                <div class="flex justify-end mt-4">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-6 rounded-full transition-colors">
                        Publicar
                    </button>
                </div>
            </form>
        </div>

        {{-- Feed de Publicações --}}
        <div id="feed">
            <h2 class="text-2xl font-bold mb-4">Feed</h2>
            
            @if ($posts->isEmpty())
                <p class="text-gray-500 text-center py-8">Nenhuma publicação encontrada. Seja o primeiro a postar!</p>
            @else
                @foreach ($posts as $post)
                    <div class="bg-white p-6 rounded-xl shadow-card mb-4">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <img
                                    src="https://via.placeholder.com/50"
                                    alt="Avatar do usuário"
                                    class="w-10 h-10 rounded-full mr-4 border border-gray-200"
                                >
                                <div>
                                    <p class="font-semibold">{{ $post->user->name }}</p>
                                    <p class="text-gray-500 text-sm">{{ $post->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            </div>
                                <p class="text-gray-800">{{ $post->description }}</p>
                                
                                {{-- Verificação se o usuário logado é o autor da publicação --}}
                                @if (Auth::id() === $post->user_id)
                                <div class="flex items-center gap-2">
                                    {{-- Botão de Editar --}}
                                    <a href="{{ route('posts.edit', $post->id) }}" class="text-sm font-medium text-blue-500 hover:text-blue-700">
                                        Editar
                                    </a>
                                    
                                    {{-- Formulário de Exclusão (precisa de um formulário para o método DELETE) --}}
                                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta publicação?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-700">
                                            Excluir
                                        </button>
                                    </form>
                                </div>
                            </div>
                                @endif
                @endforeach
            @endif
        </div>
    </div>
@endsection