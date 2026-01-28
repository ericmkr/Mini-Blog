<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder - Remplit la base de données avec des données de démonstration
 * Les seeders sont utilisés pour remplir la BD avec des données initiales
 * Utile pour le développement et les tests
 */
class DatabaseSeeder extends Seeder
{
    /**
     * run() - Exécute le seed (remplissement) de la base de données
     * Appelée par la commande 'php artisan db:seed' ou 'php artisan migrate:fresh --seed'
     */
    public function run(): void
    {
        // Créer un utilisateur de test
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Créer des articles de démonstration pour tester le blog
        
        /**
         * Article 1 - Bienvenue
         */
        Post::create([
            'title' => 'Bienvenue sur notre Mini Blog',
            'content' => 'Ceci est le premier article de démonstration pour notre mini blog Laravel. Vous pouvez créer, lire, modifier et supprimer des articles en utilisant cette application. Le contenu peut être aussi long que vous le souhaitez et supporte le formatage texte simple.',
            'excerpt' => 'Ceci est le premier article de démonstration pour notre mini blog Laravel. Vous pouvez créer, lire, modifier et supprimer...',
        ]);

        /**
         * Article 2 - Comment utiliser le blog
         */
        Post::create([
            'title' => 'Comment utiliser le blog',
            'content' => 'Pour créer un nouvel article, cliquez sur le bouton "Ajouter un article" sur la page d\'accueil. Remplissez le titre et le contenu, puis cliquez sur "Publier l\'article". Vous pouvez ensuite modifier ou supprimer vos articles en visitant la page de l\'article. Les articles apparaissent en ordre chronologique inverse, avec les plus récents en premier.',
            'excerpt' => 'Pour créer un nouvel article, cliquez sur le bouton "Ajouter un article" sur la page d\'accueil. Remplissez le titre et le...',
        ]);

        /**
         * Article 3 - Fonctionnalités du blog
         */
        Post::create([
            'title' => 'Fonctionnalités du blog',
            'content' => 'Notre mini blog offre les fonctionnalités suivantes:\n\n1. Affichage d\'une liste d\'articles avec titre et extrait\n2. Voir le contenu complet d\'un article en cliquant dessus\n3. Ajouter un nouvel article via un formulaire simple\n4. Modifier les articles existants\n5. Supprimer les articles\n\nTous les articles sont automatiquement horodatés avec la date et l\'heure de création et de modification.',
            'excerpt' => 'Notre mini blog offre les fonctionnalités suivantes: - Affichage d\'une liste d\'articles avec titre et extrait - Voir le con...',
        ]);
    }
}
