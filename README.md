# Devel PHP Save

**Module Drupal 8/9/10** — Extension du module [Devel](https://www.drupal.org/project/devel) qui permet de **sauvegarder, recharger et gérer des snippets PHP** directement depuis la page `admin/development/php`.

⚠️ **Attention :** ce module permet l’exécution de code PHP arbitraire.  
Il est **strictement réservé aux environnements de développement** et aux comptes utilisateurs de confiance.

---

## Fonctionnalités

- Ajoute un champ "Nom du snippet" et un bouton **Enregistrer** dans le formulaire Devel/PHP.  
- Ajoute un bouton **Voir les snippets** pour accéder à la liste des snippets sauvegardés.  
- Liste des snippets disponible via `/admin/development/php/snippets` :
  - Bouton **Charger** → pré-remplit le code dans la page Devel/PHP.  
  - Bouton **Supprimer** → supprime définitivement un snippet.  
- Utilise l’API Messenger de Drupal pour afficher les messages de statut et d’erreur.  
- Stockage des snippets en base de données (`devel_php_snippets`).

---

## Installation

1. Copier le répertoire `devel_php_save` dans `modules/custom/`.  
2. Activer le module via l’UI ou Drush :

   ```bash
   drush en devel_php_save -y
