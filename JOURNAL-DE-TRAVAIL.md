# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe |19 |
| Date du TD |15 Decembre 2026 15:10 |
| Dépôt Git (URL) | https://github.com/gakemisa/E-commerce.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | 15 decembre 2026 16:32 |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://192.168.20.5/ETU004670/ecommerce-20261215 |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 |GARIELLE | Sam | ETU004670 | keirasam18@gmail.com | gakemisa|
| 2 |RAKOTONIRINA |Valisoa | ETU004739 | valisoa756@gmail.com | Valisoa49 |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | Sam | Valisoa | Fait | b55229e |
| 1 | Table `categorie`, menu issu de la base | Valisoa| Sam| Fait| |
| 2 | Table `produit`, liste des produits d'une catégorie | | | | |
| 3 | Fiche produit | | | | |
| 4 | Backoffice : ajout et liste | | | | |
| 5 | Backoffice : modification | | | | |
| 6 | Backoffice : suppression, photos multiples | | | | |
| 7 | CRUD catégorie, validations | | | | |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
|15/12/2026 | 14:50 | 15:01 | GARIELLE Sam | 0| Installation de flight et des dossiers, fichiers | Creation de tous les dossiers | edfa0d7 | OK |
| 15/12/2026 | 15:10 | GARIELLE Sam |0 | Séparer header, footer et contenu | ajout de contenu dans header.php, footer.php | app/views/partials/header.php  | 9b6239c | partiel|
|15/12/2026 | 15:30| 16:00| RAKOTONIRINA Valisoa| 1| Creation de la base de donnee| /app/model/categorie.php| d1c87bf| Ok|
| 15/12/2026 | 16:10 | 16:57| GARIELLE Sam | 0 | Chemin | /app/nodels/PageModel |  | partiel |
| | | | | | | | | |
| | | | | | | | | |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :16:25
- **Auteur :** GARIELLE Sam
- **Outil et modèle :** Claude Haiku moyen
- **Étape concernée :** 2-3-Separer header
- **Objectif visé :** Comprendre la syntaxe pour le layout

**Prompt envoyé :**

```text
Pourquoi render recoit 3 arguments au lieu de 2 normalement
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Au lieu de passer directement a la page apres le render, le rendu html est stockee dans une variable qui est le troisieme argument et pourra etre utiliser si on a un layout pour assembler une page

**Utilisation de la réponse :** `utilisée telle quelle` 

- **Modifications faites par l'étudiant et raison :** Pas de modification mais application 
- **Vérification :** comment la réponse a été testée (exécution, test dans le navigateur, lecture du code)
- **Fichier(s) et commit concernés :** 
- **Explication personnelle :** La fonction page permet d'afficher correctement le menu total et on peut modifier le header et le footer en un seul fichier pour changer tous les autres utilisant le meme template

### Prompt n° 2

- **Date et heure :**
- **Auteur :**
- **Outil et modèle :**
- **Étape concernée :**
- **Objectif visé :**

**Prompt envoyé :**

```text
```

**Réponse de l'IA (résumé) :**

> ...

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :**
- **Vérification :**
- **Fichier(s) et commit concernés :**
- **Explication personnelle :**

*(ajouter autant de blocs que nécessaire)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | GARIELLE Sam| 0 | telle quelle |d1c87bf|
| 2 | | | | |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| 15 Decembre 2026 17:23| RAKOTONIRINA Valisoa | 1 | erreur 500 et ne peut pas parvenir vers layout.php | Inconnu | Inconnu | IA n'a pas pu resoudre aussi |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
|Garielle Sam | 8| 40| 0|
|Rakotonirina Valisoa | 4| 60| 1|

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | le chemin /assets/ a ete remplace puisque tout fichier utiliser dans la page visible ,interface se place dans public| Parce que avant la racine du projet etait alignee a asset et maintenant ce n'est plus le cas |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? |  | |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | partiel| fonction page() |
| 1 | partiel| |
| 2 | non| |
| 3 | non| |
| 4 | non| |
| 5 | non| |
| 6 | non| |
| 7 | non| |
---


## 8. Liste de contrôle avant rendu

- [x] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [x] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [x] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [x] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [x] Chaque prompt IA figure dans la section 4, avec son auteur
- [x] Les lignes d'exemple ont été supprimées

