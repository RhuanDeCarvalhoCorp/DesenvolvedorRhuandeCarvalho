@extends('layouts.app')

@section('title', 'Editar Publicação')

@section('content')
    <div class="container mx-auto p-6 max-w-2xl">
        <h1 class="text-3xl font-bold mb-6">Editar Publicação</h1>

        <div class="bg-white p-6 rounded-xl shadow-card">
            <form action="{{ route('posts.update', $post->id) }}" method="POST">
                @csrf
                @method('PUT')
                <textarea
                    name="description"
                    rows="4"
                    class="w-full p-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition-colors resize-none"
                    placeholder="O que você está pensando?"
                    required
                >{{ $post->description }}</textarea>
                <div class="flex justify-end mt-4">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded-full transition-colors">
                        Salvar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
