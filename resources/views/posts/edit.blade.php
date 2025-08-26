@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 max-w-2xl">
    <div class="bg-white p-6 rounded-xl shadow-card mb-8">
        <h2 class="text-2xl font-bold mb-4">Editar Publicação</h2>
        <form action="{{ route('posts.update', $post) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label for="title" class="block text-gray-700 font-semibold mb-2">Título</label>
                <input
                    type="text"
                    name="title"
                    id="title"
                    class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition-colors"
                    value="{{ $post->title }}"
                    required
                />
            </div>
            <div class="mb-4">
                <label for="content" class="block text-gray-700 font-semibold mb-2">Conteúdo</label>
                <textarea
                    name="content"
                    id="content"
                    rows="4"
                    class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition-colors resize-none"
                    required
                >{{ $post->content }}</textarea>
            </div>
            
            <div class="flex justify-end mt-4">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-6 rounded-full transition-colors">
                    Atualizar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
