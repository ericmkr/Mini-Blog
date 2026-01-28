# 📝 Mini Blog Laravel

Un mini projet développé avec **Laravel** permettant de gérer un blog simple.  
Ce projet a pour objectif de démontrer la compréhension des bases du framework Laravel à travers un CRUD léger et fonctionnel.

---

## 🎯 Objectif du projet

Mettre en place une application web simple permettant de :

- afficher une liste d’articles
- consulter le détail d’un article
- créer un nouvel article
- supprimer un article

Ce projet met l’accent sur la **structure MVC**, l’utilisation d’**Eloquent ORM**, des **routes**, des **contrôleurs** et des **vues Blade**.

---

## ⚙️ Technologies utilisées

- PHP 8+
- Laravel 10+
- Blade (templating)
- Eloquent ORM
- MySQL / SQLite
- HTML / CSS (basique)

---

## 🧱 Fonctionnalités

### 📄 Page d’accueil
- Affichage de tous les articles
- Chaque article affiche :
  - le titre
  - un extrait du contenu
- Possibilité de supprimer un article

### 🔍 Voir un article
- Affichage du contenu complet de l’article sélectionné

### ➕ Ajouter un article
- Formulaire de création avec :
  - titre
  - contenu
- Validation des champs obligatoires

### 🗑 Supprimer un article
- Suppression directe depuis la liste des articles

---

## 📁 Structure du projet

app/
└── Models/Post.php
└── Http/Controllers/PostController.php

resources/
└── views/posts/
├── index.blade.php
├── show.blade.php
├── edit.blade.php
└── create.blade.php

routes/
└── web.php

---

## 🚀 Installation & Lancement

1. Cloner le projet
```bash
git clone https://github.com/ericmkr/Mini-Blog.git
cd mini-blog
```

# Installer les dépendances

```
bash
composer install
```

# Configurer l’environnement

```
bash
cp .env.example .env
php artisan key:generate
```

# Configurer la base de données dans le fichier .env

Lancer les migrations

```
bash
php artisan migrate
```

Démarrer le serveur

```
bash
php artisan serve
```

## 📌 Pistes d’amélioration
- Pagination des articles

- Édition des articles

- Authentification utilisateur

- Layout global avec Blade

- API REST

- Interface frontend moderne (Vue / React)

- Tests automatisés

## 👨‍💻 Auteur
Victor Eric Moukouri
Développeur web – Laravel | UX/UI | Vision produit

📜 Licence
Projet pédagogique – libre d’utilisation à des fins d’apprentissage.
