# 📋 Ma progression

**Statut : en cours**
<!-- Quand les 5 étapes sont validées, remplacez la ligne ci-dessus par : **Statut : parcours terminé le JJ/MM/AAAA** -->

Cochez chaque case (remplacez `[ ]` par `[x]`) et faites un commit à chaque étape validée : votre enseignant suit votre avancement grâce à ce fichier.

---

## Étape 1 · Comprendre le nouveau paradigme (≈ 1 h 30)

- [x] Regarder la vidéo « Partie 1 – Qu'est-ce qu'un agent IA ? » ([@DevOpsIA](https://www.youtube.com/@DevOpsIA))
- [x] Parcourir les diapositives 1 à 7 en lisant les notes de l'enseignant
- [x] Lire les parties 1 à 3 du cours écrit
- [x] Faire le quiz 1 : 4/5
- [x] Classer les 24 cartes : [exercices/01-tri-cartes.md](exercices/01-tri-cartes.md), puis comparer au corrigé
- [x] Écrire dans le carnet (en bas de ce fichier) : 3 phrases à retenir et 1 question


## Étape 2 · Connaître les agents experts (≈ 1 h 30)

- [x] Regarder la vidéo « Partie 2 – Les sept agents experts »
- [x] Parcourir les diapositives 8 à 18 (une maquette d'interface par étape)
- [x] Remplir 2 fiches [exercices/02-fiche-agent.md](exercices/02-fiche-agent.md), dont le relecteur sécurité
- [x] Comparer mes fiches au corrigé et corriger
- [x] Faire le quiz 2 : 5/5


## Étape 3 · Choisir et paramétrer (≈ 2 h)

- [X] Regarder la vidéo « Partie 3 – Choisir et paramétrer ses agents »
- [X] Ouvrir mon dépôt dans Codespaces
- [X] Compléter [AGENTS.md](AGENTS.md) pour BiblioTech (pile, commandes, règles)
- [X] Écrire `.github/agents/relecteur-securite.agent.md` et `.github/agents/testeur.agent.md`
- [X] Vérifier mes fichiers avec [exercices/03-liste-bon-agent.md](exercices/03-liste-bon-agent.md), puis les comparer au corrigé
- [X] Faire le quiz 3 : 5/5


## Étape 4 · Projet : une fonctionnalité, deux agents, une décision (≈ 3 h)

Énoncé complet : [exercices/04-projet-enonce.md](exercices/04-projet-enonce.md)

- [X] Ma fonctionnalité : Export CSV du catalogue : Télécharger la liste des livres (titre, auteur, année, catégorie, disponibilité) au format CSV
- [X] Jalon A — Préparer : copier `exercices/modele-tests.yml` dans `.github/workflows/tests.yml`, vérifier qu'il est vert, protéger la branche `main`
- [X] Jalon B — Rédiger l'issue (modèle « Tâche pour agent ») et la vérifier avec [exercices/05-liste-bonne-issue.md](exercices/05-liste-bonne-issue.md)
- [X] Jalon C — Écrire moi-même un test d'acceptation qui échoue
- [ ] Jalon D — Déléguer la même tâche à deux agents ou deux modèles
- [ ] Jalon E — Relire les deux PR avec [exercices/06-grille-revue-pr.md](exercices/06-grille-revue-pr.md), recadrer au moins une fois
- [ ] Jalon F — Fusionner une PR, fermer l'autre en justifiant mon choix par écrit
- [ ] Jalon G — Ajouter 2 règles apprises dans AGENTS.md


## Étape 5 · Bilan (≈ 45 min)

- [ ] Faire le quiz final : [lien du quiz final]
- [ ] Expliquer 10 lignes tirées au hasard dans le code fusionné : [exercices/08-explication.md](exercices/08-explication.md)
- [ ] Remplir la grille [exercices/07-grille-auto-evaluation.md](exercices/07-grille-auto-evaluation.md) avec une preuve par ligne
- [ ] Écrire dans le carnet ce que je changerai dans ma façon de coder
- [ ] Optionnel : ouvrir une issue « Demande de retour » pour avoir l'avis de mon enseignant

---

## 📓 Mon carnet

#### Session 01 : Étape 1 · Comprendre le nouveau paradigme (≈ 1 h 30) 
Date : *18/11/2026*   
A retenir :   
- Les six étapes pour changer de façon de travailler : **le paradigme, le nouveau cycle, les agents experts, choisir et paramétrer, le nouveau rôle, mise en pratique .**
- Le dépôt est le poste de travail.
- Anatomie d'un agent expert.
- L'importance des issue sans ambiguïté.
- Dissocier les taches pour l'agent.
- Les taches sont automatisé via **GitHub actions (CI)**.
- L'**agent code**, écrit le code brut sans (Claude...).
- Orchestre, drige ou valide c'est le rôle de l'**humain**.

#### Session 02 : 
Date : *18/11/2026*   
A retenir :
- Les sept agents experts avec les **agents, étapes, il fait, il ne fait pas, outils, modèles**.
