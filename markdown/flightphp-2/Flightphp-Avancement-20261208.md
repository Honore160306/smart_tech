# Suivi d'avancement du binôme : niveau 2

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme


| Champ                                       | Valeur                                                                           |
| --------------------------------------------- | ---------------------------------------------------------------------------------- |
| Membre 1 (user git)                         | Hernandez-JR                                                                     |
| ETU 1 (numéro étudiant du membre 1)       | 4027                                                                             |
| Membre 2 (user git)                         | Honore160306                                                                     |
| ETU 2 (numéro étudiant du membre 2)       | 4090                                                                             |
| Contexte choisi (gargote, papeterie, autre) | Vente de Materiel informatique                                                   |
| Nom du projet                               | SmartTech                                                                        |
| Adresse du dépôt Git                      | [github.com/Honore160306/smart_tech](https://github.com/Honore160306/smart_tech) |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [X]  Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [X]  Les rôles et la protection des routes fonctionnent
- [X]  Les clients : liste, détail, création, modification et suppression avec confirmation
- [X]  La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [X]  Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble


| #  | Étape                                         | Statut   | Date de fin |
| ---- | ------------------------------------------------ | ---------- | ------------- |
| 1  | Produits et catégories                        | Terminé | 08/12/2026  |
| 2  | Commandes et lignes de commande                | Terminé | 08/12/2026  |
| 3  | Tri, recherche et filtres                      | Terminé | 09/12/2026  |
| 4  | Formulaires complets                           | Terminé | 09/12/2026  |
| 5  | Suppression logique et suppression définitive | Terminé | 09/12/2026  |
| 6  | Tableau de bord                                | Terminé | 09/12/2026  |
| 7  | Profil et paramètres                          | Terminé | 09/12/2026  |
| 8  | Navigation et retours à l'utilisateur         | Terminé | 10/12/2026  |
| 9  | Design finalisé                               | Terminé | 11/12/2026  |
| 10 | Jalon final et démonstration                  | Terminé | 11/12/2026  |

---

## Étape 1 : Produits et catégories


| Fonction                                                            | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------------------------- | ------ | ------------ | ------------------------------------------ |
| Tables `Category` et `Product` ajoutées au schéma                 | [x]  | 08/12/2026 | 4090                                     |
| Liste des produits avec leur catégorie                             | [x]  | 08/12/2026 | 4090                                     |
| Détail d'un produit                                                | [x]  | 08/12/2026 | 4090                                     |
| Création et modification d'un produit (prix, stock, catégorie)    | [x]  | 08/12/2026 | 4090                                     |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x]  | 08/12/2026 | 4090                                     |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

Chaque produit appartient à une catégorie grâce à une clé étrangère. Le prix doit être supérieur à 0 et le stock ne peut pas être négatif. Ces règles sont aussi vérifiées dans la base de données.

---

## Étape 2 : Commandes et lignes de commande


| Fonction                                                                  | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------------------------------- | ------ | ------------ | ------------------------------------------ |
| Tables `Order` et `OrderLine` ajoutées au schéma                        | [x]  | 08/12/2026 | 4027                                     |
| Création d'une commande avec plusieurs lignes                            | [x]  | 08/12/2026 | 4027                                     |
| Prix unitaire copié dans la ligne (`unit_price`)                         | [x]  | 08/12/2026 | 4027                                     |
| Total de la commande recalculé à chaque modification des lignes         | [x]  | 08/12/2026 | 4027                                     |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [x]  | 08/12/2026 | 4027                                     |
| Liste et détail d'une commande avec le client et les lignes              | [x]  | 08/12/2026 | 4027                                     |
| Un utilisateur ne modifie que ses propres commandes                       | [x]  | 08/12/2026 | 4027                                     |
| Annulation d'une commande par le gestionnaire                             | [x]  | 08/12/2026 | 4027                                     |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Le total est la somme des quantités multipliees par les prix des lignes, il est recalculé quand une ligne est ajoutée, modifiée ou supprimée. Le prix est copié dans la ligne pour garder le prix de vente, même si le prix du produit change ensuite

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

---

## Étape 3 : Tri, recherche et filtres


| Fonction                                                                | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------------- | ------ | ------------ | ------------------------------------------ |
| Tri par colonne sur l'ensemble des données (côté serveur)            | [x]  | 09/12/2026 | 4090                                     |
| Recherche textuelle avec délai de déclenchement                       | [x]  | 09/12/2026 | 4090                                     |
| Filtres (statut, date, catégorie)                                      | [x]  | 09/12/2026 | 4090                                     |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x]  | 09/12/2026 | 4090                                     |
| Message clair quand aucun résultat ne correspond                       | [x]  | 09/12/2026 | 4090                                     |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

Le filtre est envoyé dans l'adresse de la page par exemple `?statut=EN_ATTENTE` et le contrôleur vérifie sa valeur et l'envoie au dépôt. Le dépôt prépare la requête SQL avec des parametres

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :**

## Étape 4 : Formulaires complets

- [X]  Message d'erreur affiché près du champ concerné
- [X]  Saisie conservée après une erreur
- [X]  Protection contre le double envoi (bouton désactivé ou jeton)
- [X]  Validation côté serveur au moins aussi stricte que côté client
- [X]  Règles de validation de chaque formulaire listées dans le tableau ci-dessous


| Formulaire   | Règles de validation                                                                                                                        | Message d'erreur affiché                                                             |
| -------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------- |
| Inscription  | Nom et prénom d'au moins 2 caracteres, e-mail valide, mot de passe de 8 caractères minimum et confirmation identique                       | Une erreur est affichée pres du champ à corriger                                    |
| Connexion    | Adresse e-mail et mot de passe                                                                                                               | Un message indique que les identifiants sont incorrects                               |
| Client       | Nom, prenom, e-mail, téléphone et adresse sont obligatoires et l'e-mail doit être valide et le téléphone doit contenir 8 à 15 chiffres | Le champ incorrect indique la regle à respecter                                      |
| Produit      | Nom de 2 à 150 caractères, prix supérieur à 0, stock entier positif ou nul et catégorie existante.                                      | Le champ incorrect indique la règle à respecter.                                    |
| Catégorie   | Nom obligatoire de 2 à 100 caractères et unique.                                                                                           | Le nom est demandé ou un message indique qu'il existe déjà                         |
| Commande     | Client valide, au moins un produit valide et quantité d'au moins 1                                                                          | Un message s'affiche pour le client ou les lignes incorrectes                         |
| Profil       | Nom et prénom de 2 à 100 caractères, e-mail valide et non utilisé par un autre compte.                                                   | Un message demande des informations valides ou indique que l'e-mail est deja utilise |
| Mot de passe | Ancien mot de passe correct, nouveau mot de passe de 8 caractères minimum et confirmation                                                   | Un message indique ce qui doit être corrigé                                         |

---

## Étape 5 : Suppression logique et suppression définitive

- [X]  Champ `deleted_at` présent sur les entités concernées
- [X]  La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [X]  Les listes et les recherches ignorent les lignes supprimées
- [X]  Suppression définitive réservée à l'administrateur
- [X]  Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

La suppression normale garde les données dans la corbeille pour préserver l'historique. La suppression définitive d'un client ou d'un produit est bloquée s'il est lié à des commandes. Une catégorie ne peut pas être supprimée définitivement si des produits y sont liés. Une commande supprimée définitivement entraîne aussi la suppression de ses lignes.

---

## Étape 6 : Tableau de bord


| Fonction                                     | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ---------------------------------------------- | ------ | ------------ | ------------------------------------------ |
| Commandes du jour                            | [x]  | 09/12/2026 | 4027                                     |
| Chiffre d'affaires                           | [x]  | 09/12/2026 | 4027                                     |
| Commandes en attente                         | [x]  | 09/12/2026 | 4027                                     |
| Choix de la période                         | [x]  | 09/12/2026 | 4027                                     |
| Graphique d'évolution adapté à la donnée | [x]  | 09/12/2026 | 4027                                     |
| Totaux identiques à ceux des listes         | [x]  | 09/12/2026 | 4027                                     |

**Type de graphique choisi et justification :**

Un graphique en barres montre le chiffre d'affaires par jour qui permet de comparer rapidement les journees

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT
  COUNT(*) AS nb_commandes,
  SUM(CASE WHEN date(date_commande) = ? THEN 1 ELSE 0 END) AS nb_jour,
  SUM(CASE WHEN statut = 'EN_ATTENTE' THEN 1 ELSE 0 END) AS nb_attente,
  SUM(CASE WHEN statut <> 'ANNULEE' THEN total ELSE 0 END) AS chiffre_affaires
FROM orders
WHERE deleted_at IS NULL
  AND date(date_commande) >= ?
  AND date(date_commande) < ?;
```

La période et l'utilisateur connecté sont ajoutés comme filtres selon le choix de l'utilisateur.

---

## Étape 7 : Profil et paramètres

- [X]  Modification du nom et de l'e-mail
- [X]  Changement de mot de passe avec saisie de l'ancien
- [X]  Aucun champ « rôle » accepté dans une requête de profil
- [X]  Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** Le test automatique envoie aussi un rôle dans la requête du profil. Le nom et l'e-mail sont modifiés, mais le rôle reste inchangé. Le test affiche `OK`

---

## Étape 8 : Navigation et retours à l'utilisateur

- [X]  Fil d'Ariane sur les écrans de détail et de formulaire
- [X]  Retour arrière et rafraîchissement sans perte de contexte
- [X]  Message de succès et d'erreur après chaque action
- [X]  Indicateur de chargement ou retour visuel après une action
- [X]  État « liste vide » avec consigne
- [X]  Aucune trace technique affichée à l'utilisateur
- [X]  Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :**

Les listes et les détails des commandes, les formulaires client et produit, le profil et le tableau de bord gardent leur contexte

---

## Étape 9 : Design finalisé

- [X]  Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [X]  Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [X]  Contraste du texte vérifié avec un outil (valeur mesurée : 7,2:1 pour le vert `#12643d` sur blanc)
- [X]  Affichage correct sur téléphone
- [ ]  Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

---

## Étape 10 : Jalon final et démonstration

- [X]  Dépôt Git propre, avec un historique de commits lisible
- [X]  `README` à jour (installation, lancement, comptes de démonstration)
- [X]  `schema.sql` et `seed.sql` à jour
- [ ]  Maquettes et charte ajoutées au dépôt
- [X]  Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

Nous avons suivi le parcours de démonstration ci-dessous et les actions ont fonctionné et les totaux du tableau de bord correspondent aux commandes

- [X]  S'inscrire, puis se connecter
- [X]  Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [X]  Créer une commande de deux lignes pour ce client
- [X]  Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [X]  Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [X]  Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [X]  Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [X]  Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit :** https://github.com/Honore160306/smart_tech/commit/52927d3560de83625cf29dcd301f8447c4b500be

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).


| Étape | Outil utilisé  | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
| -------- | ----------------- | --------------------------- | -------------------------- | --------------------------------------- |
| …     | ChatGpt, Claude | …                        | …                       | …                                    |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.


| Date             | Durée | Réalisé  | Reste à faire | Blocages |
| ------------------ | -------- | ------------ | ---------------- | ---------- |
| <br />08/12/2026 | 3 j    | 11/12/2026 | …             | …       |

---

## Répartition globale du travail


| Membre           | Principales contributions                    |
| ------------------ | ---------------------------------------------- |
| Membre 1 (ETU 1) | Etape 1, Etape 3, Etape 5, Etape 8, Etape 10 |
| Membre 2 (ETU 2) | Etape 2, Etape 4, Etape 6, Etape 7, Etape 9  |

---

## Bilan du binôme

**Points réussis :** Nous avons terminé les principales fonctionnalités du niveau 2 : gestion des produits, catégories, commandes, lignes de commande, filtres, formulaires, corbeille, tableau de bord, profil et droits d'accès.

**Difficultés principales du projet :** La gestion des données liées a été difficile, notamment entre clients, produits, commandes et lignes de commande.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Nous avons appris à définir des routes FlightPHP qui reçoivent des données par l'adresse ou par les formulaires, puis à les valider avant leur utilisation.

**Points à reprendre avec l'enseignant :** Nous souhaitons revoir les bonnes pratiques pour organiser les contrôleurs, dépôts et validations, sécuriser davantage les droits d'accès et éviter les erreurs liées aux données supprimées ou partagées.
