<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration - Créer la table 'posts' pour les articles du blog
 * Une migration est un fichier qui définit la structure de la base de données
 */
return new class extends Migration
{
    /**
     * up() - Exécute la migration (crée la table)
     * Cette méthode est appelée par la commande 'php artisan migrate'
     */
    public function up(): void
    {
        // Créer la table 'posts'
        Schema::create('posts', function (Blueprint $table) {
            // Colonne ID (clé primaire auto-incrémentée)
            $table->id();
            
            // Colonne 'title' - Texte court (jusqu'à 255 caractères) pour le titre de l'article
            $table->string('title');
            
            // Colonne 'content' - Texte long pour le contenu complet de l'article
            $table->text('content');
            
            // Colonne 'excerpt' - Texte optionnel (nullable) pour l'aperçu de l'article
            $table->text('excerpt')->nullable();
            
            // Colonnes 'created_at' et 'updated_at' - Ajoutées automatiquement
            // created_at : date/heure de création de l'article
            // updated_at : date/heure de la dernière modification
            $table->timestamps();
        });
    }

    /**
     * down() - Annule la migration (supprime la table)
     * Cette méthode est appelée par la commande 'php artisan migrate:rollback'
     */
    public function down(): void
    {
        // Supprimer la table 'posts' si elle existe
        Schema::dropIfExists('posts');
    }
};
