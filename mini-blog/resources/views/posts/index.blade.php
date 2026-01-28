{{-- Utiliser le layout 'app' pour tous les éléments communs (header, footer, etc.) --}}
@extends('layouts.app')

{{-- Injecter le contenu dans la section 'content' du layout --}}
@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    {{-- En-tête avec titre et bouton "Ajouter un article" --}}
    <div class="flex justify-between items-center mb-12">
        <div>
            <h1 class="text-5xl font-bold text-gray-800 mb-2">Articles</h1>
            <p class="text-gray-500">Explorez nos articles récents</p>
        </div>
        {{-- Lien vers le formulaire de création d'article --}}
        <a href="{{ route('posts.create') }}" class="btn-glass flex items-center gap-2">
            ➕ Ajouter
        </a>
    </div>

    {{-- Afficher le message de succès s'il existe --}}
    @if (session('success'))
        <div class="glass border-l-4 border-green-400 bg-green-50/80 backdrop-blur-md px-6 py-4 rounded-lg mb-8">
            <p class="text-green-800 font-medium">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Vérifier s'il y a des articles --}}
    @if ($posts->isEmpty())
        {{-- Message si aucun article n'existe --}}
        <div class="glass text-center py-20 rounded-2xl">
            <p class="text-gray-500 text-lg mb-6">Aucun article pour le moment</p>
            <a href="{{ route('posts.create') }}" class="btn-glass">Créer le premier</a>
        </div>
    @else
        {{-- Afficher les articles en grille --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- Boucle sur chaque article --}}
            @foreach ($posts as $post)
                {{-- Carte article avec effet glassmorphism --}}
                <div class="glass card-hover rounded-2xl overflow-hidden group">
                    <div class="p-6 h-full flex flex-col">
                        {{-- Badge de catégorie --}}
                        <div class="mb-4">
                            <span class="inline-block px-3 py-1 text-xs font-semibold text-gray-600 bg-gray-100 rounded-full">
                                📝 Article
                            </span>
                        </div>
                        
                        {{-- Titre de l'article --}}
                        <h2 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2 group-hover:text-gray-900 transition-colors">
                            {{ $post->title }}
                        </h2>
                        
                        {{-- Extrait du contenu --}}
                        <p class="text-gray-600 text-sm mb-4 flex-grow line-clamp-3">
                            {{ $post->excerpt }}
                        </p>
                        
                        {{-- Date de création formatée --}}
                        <div class="text-xs text-gray-500 mb-6 flex items-center gap-2">
                            <span>📅</span>
                            {{ $post->created_at->format('d/m/Y') }}
                        </div>
                        
                        {{-- Boutons d'actions --}}
                        <div class="flex gap-2 mt-auto">
                            {{-- Bouton pour voir l'article complet --}}
                            <a href="{{ route('posts.show', $post) }}" class="flex-1 btn-glass text-center py-2 text-sm">
                                Voir
                            </a>
                            {{-- Lien pour modifier l'article --}}
                            <a href="{{ route('posts.edit', $post) }}" class="btn-glass-secondary py-2 px-3 text-sm">
                                ✏️
                            </a>
                            {{-- Formulaire pour supprimer l'article --}}
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr?');">
                            {{-- Token CSRF pour la sécurité --}}
                                @csrf
                                {{-- Spécifier la méthode HTTP DELETE --}}
                                @method('DELETE')
                                {{-- <button type="submit" class="btn-glass-secondary py-2 px-3 text-sm"> --}}
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
