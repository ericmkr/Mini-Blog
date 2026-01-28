{{-- Utiliser le layout principal --}}
@extends('layouts.app')

{{-- Section contenu pour afficher un article complet --}}
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    {{-- Lien de navigation pour retourner --}}
    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-800 transition-colors mb-8">
        <span>←</span> Retour
    </a>

    {{-- Article principal avec glassmorphism --}}
    <article class="glass card-hover rounded-3xl p-8 md:p-12">
        {{-- Badge de catégorie --}}
        <div class="mb-6">
            <span class="inline-block px-4 py-2 text-sm font-semibold text-gray-600 bg-gray-100 rounded-full">
                📝 Article
            </span>
        </div>
        
        {{-- Titre de l'article --}}
        <h1 class="text-5xl md:text-6xl font-bold text-gray-800 mb-6 leading-tight">
            {{ $post->title }}
        </h1>
        
        {{-- Section des dates --}}
        <div class="flex flex-wrap gap-6 mb-8 pb-8 border-b border-gray-200">
            <div class="flex items-center gap-2 text-gray-600">
                <span>📅</span>
                <span class="text-sm">
                    {{ $post->created_at->format('d M Y') }} à {{ $post->created_at->format('H:i') }}
                </span>
            </div>
            {{-- Afficher la date de modification si l'article a été modifié --}}
            @if ($post->updated_at != $post->created_at)
                <div class="flex items-center gap-2 text-gray-600">
                    <span>✏️</span>
                    <span class="text-sm">
                        Modifié le {{ $post->updated_at->format('d M Y') }}
                    </span>
                </div>
            @endif
        </div>

        {{-- Contenu complet de l'article --}}
        <div class="prose prose-lg max-w-none mb-12 text-gray-700 leading-relaxed">
            {!! nl2br(e($post->content)) !!}
        </div>

        {{-- Boutons d'actions --}}
        <div class="flex flex-wrap gap-4 pt-8 border-t border-gray-200">
            {{-- Lien pour modifier l'article --}}
            <a href="{{ route('posts.edit', $post) }}" class="btn-glass flex items-center gap-2">
                ✏️ Modifier
            </a>
            {{-- Formulaire pour supprimer l'article --}}
            <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-glass-secondary flex items-center gap-2">
                    🗑️ Supprimer
                </button>
            </form>
        </div>
    </article>
    
    {{-- Section retour --}}
    <div class="mt-16 text-center">
        <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 btn-glass">
            ← Retour aux articles
        </a>
    </div>
</div>
@endsection
