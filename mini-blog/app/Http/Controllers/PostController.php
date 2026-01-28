<?php

namespace App\Http\Controllers;

// Importer le modèle Post pour accéder à la base de données
use App\Models\Post;
// Importer la classe Request pour traiter les données du formulaire
use Illuminate\Http\Request;

/**
 * PostController - Contrôleur principal du blog
 * Gère toutes les opérations CRUD (Create, Read, Update, Delete) pour les articles
 */
class PostController extends Controller
{
    /**
     * index() - Affiche la liste de tous les articles
     * Récupère les articles triés par date décroissante (plus récents en premier)
     */
    public function index()
    {
        // Récupérer tous les articles, triés par date de création (latest) en ordre décroissant
        $posts = Post::latest()->get();
        // Retourner la vue index avec les articles
        return view('posts.index', compact('posts'));
    }

    /**
     * create() - Affiche le formulaire de création d'un nouvel article
     */
    public function create()
    {
        // Retourner la vue du formulaire de création
        return view('posts.create');
    }

    /**
     * store() - Enregistre un nouvel article dans la base de données
     * Reçoit les données du formulaire via la requête HTTP POST
     */
    public function store(Request $request)
    {
        // Valider les données du formulaire
        $validated = $request->validate([
            'title' => 'required|string|max:255',           // Titre obligatoire, max 255 caractères
            'content' => 'required|string',                 // Contenu obligatoire
        ]);

        // Créer automatiquement l'extrait (excerpt) à partir des 150 premiers caractères du contenu
        $validated['excerpt'] = substr($validated['content'], 0, 150) . '...';

        // Créer et enregistrer l'article dans la base de données
        Post::create($validated);

        // Rediriger vers la page d'accueil avec un message de succès
        return redirect()->route('posts.index')->with('success', 'Article créé avec succès!');
    }

    /**
     * show() - Affiche le contenu complet d'un article
     * Reçoit automatiquement l'article via le model binding de Laravel
     */
    public function show(Post $post)
    {
        // Retourner la vue pour afficher l'article complet
        return view('posts.show', compact('post'));
    }

    /**
     * edit() - Affiche le formulaire d'édition d'un article existant
     */
    public function edit(Post $post)
    {
        // Retourner la vue d'édition avec les données actuelles de l'article
        return view('posts.edit', compact('post'));
    }

    /**
     * update() - Met à jour un article existant dans la base de données
     * Reçoit les données modifiées via la requête HTTP PUT
     */
    public function update(Request $request, Post $post)
    {
        // Valider les données du formulaire
        $validated = $request->validate([
            'title' => 'required|string|max:255',           // Titre obligatoire
            'content' => 'required|string',                 // Contenu obligatoire
        ]);

        // Mettre à jour l'extrait avec le nouveau contenu
        $validated['excerpt'] = substr($validated['content'], 0, 150) . '...';

        // Enregistrer les modifications dans la base de données
        $post->update($validated);

        // Rediriger vers l'article modifié avec un message de succès
        return redirect()->route('posts.show', $post)->with('success', 'Article mis à jour!');
    }

    /**
     * destroy() - Supprime un article de la base de données
     */
    public function destroy(Post $post)
    {
        // Supprimer l'article
        $post->delete();
        // Rediriger vers la liste des articles avec un message de succès
        return redirect()->route('posts.index')->with('success', 'Article supprimé!');
    }
}


