<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Post - Modèle pour les articles du blog
 * Ce modèle représente un article dans la base de données
 */
class Post extends Model
{
    /**
     * $fillable - Les colonnes qui peuvent être remplies en masse
     * Cela signifie que seuls ces champs peuvent être créés ou modifiés en masse via create() ou update()
     * Pour des raisons de sécurité, on ne peut pas modifier d'autres champs directement
     */
    protected $fillable = ['title', 'content', 'excerpt'];
    
    // Eloquent ajoute automatiquement les timestamps (created_at, updated_at)
}

