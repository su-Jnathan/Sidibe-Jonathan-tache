# Sidibe-Jonathan-tache

Outil de suivi de tâches utilisable dans un navigateur.

## Description du projet

page develloper seul travallant sur toutes les branches 

Fonctionnalités :

- le bouton Ajouter ajoute la tâche saisie (un champ vide est ignoré) ;
- un clic sur une tâche la barre (et un second clic la remet) ;
- le compteur indique le nombre de tâches restantes.

Fichiers (à la racine du dépôt) :

- index.html : structure de la page ;
- style.css : mise en forme ;
- script.js : comportement (ajout, barrage, compteur).

Utilisation : ouvrir index.html dans un navigateur.

## Tests

Le script tests/verifier.php vérifie la présence des fichiers, du bouton Ajouter et de la fonction ajouterTache :

```
php tests/verifier.php
```

## Intégration continue

Le workflow .github/workflows/ci.yml lance à chaque push et pull request la vérification de syntaxe PHP puis le script de test.

## Docker

L'image se base sur nginx:alpine et sert les trois fichiers du site. Pour la construire et la lancer avec Docker Compose :

```
docker compose up -d --build
```

Le site est ensuite accessible sur http://localhost:8080. Pour l'arrêter :

```
docker compose down
```

## Répartition de l'équipe

| Rôle | Branche | Fichier | Nom et prénoms | Identifiant GitHub |
|------|---------|---------|----------------|--------------------|
| M1 · HTML | feature-html | index.html | Sidibe Jonathan | su-Jnathan |
| M2 · CSS | feature-css | style.css | Sidibe Jonathan | su-Jnathan |
| M3 · JavaScript | feature-js |script.js | Sidibe Jonathan | su-Jnathan |
| M4 · Intégration | feature-readme| README.md | Sidibe Jonathan | su-Jnathan |
