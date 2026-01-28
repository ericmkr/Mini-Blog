{{-- Utiliser le layout principal --}}
@extends('layouts.app')

{{-- Section contenu pour le formulaire d'édition --}}
@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    {{-- Lien pour retourner --}}
    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 transition-colors mb-8">
        <span>←</span> Retour
    </a>

    {{-- Glass container pour le formulaire --}}
    <div class="glass card-hover rounded-3xl p-8 md:p-12">
        {{-- Titre de la page --}}
        <h1 class="text-4xl font-bold text-gray-800 mb-8">
            ✏️ Modifier
        </h1>

        {{-- Afficher les erreurs de validation --}}
        @if ($errors->any())
            <div class="glass-light border-l-4 border-red-400 bg-red-50/80 backdrop-blur-md px-6 py-4 rounded-lg mb-8">
                <h3 class="text-red-800 font-bold mb-3">Erreurs</h3>
                <ul class="space-y-2">
                    @foreach ($errors->all() as $error)
                        <li class="text-red-700 text-sm">• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulaire de modification --}}
        <form action="{{ route('posts.update', $post) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Champ du titre --}}
            <div>
                <label for="title" class="block text-gray-700 font-bold mb-3">Titre</label>
                <input 
                    type="text" 
                    name="title" 
                    id="title" 
                    value="{{ old('title', $post->title) }}"
                    class="input-glass w-full px-4 py-3 text-gray-800 @error('title') border-red-400 @enderror"
                    placeholder="Entrez le titre..."
                    required
                >
                @error('title')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Champ du contenu --}}
            <div>
                <label for="content" class="block text-gray-700 font-bold mb-3">Contenu</label>
                <textarea 
                    name="content" 
                    id="content"
                    rows="12"
                    class="input-glass w-full px-4 py-3 text-gray-800 resize-none @error('content') border-red-400 @enderror"
                    placeholder="Modifiez votre article..."
                    required
                >{{ old('content', $post->content) }}</textarea>
                @error('content')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
                <p class="text-gray-500 text-xs mt-2">💡 Conseil: Vos modifications seront sauvegardées</p>
            </div>

            {{-- Informations sur l'article --}}
            <div class="glass-light rounded-lg p-4">
                <p class="text-gray-600 text-sm">
                    <span class="font-semibold">Créé:</span> {{ $post->created_at->format('d/m/Y H:i') }}
                </p>
                @if ($post->updated_at != $post->created_at)
                    <p class="text-gray-600 text-sm">
                        <span class="font-semibold">Modifié:</span> {{ $post->updated_at->format('d/m/Y H:i') }}
                    </p>
                @endif
            </div>

            {{-- Boutons d'action --}}
            <div class="flex flex-wrap gap-4 pt-6 border-t border-gray-200">
                <button 
                    type="submit"
                    class="btn-glass flex items-center gap-2"
                >
                    ✅ Mettre à jour
                </button>
                <a href="{{ route('posts.show', $post) }}" class="btn-glass-secondary flex items-center gap-2">
                    ✕ Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
