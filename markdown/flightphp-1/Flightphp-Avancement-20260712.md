# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme


| Champ                                       | Valeur                                                                           |
| --------------------------------------------- | ---------------------------------------------------------------------------------- |
| Membre 1 (nom, prénom)                     | Hernandez-JR                                                                     |
| ETU 1 (numéro étudiant du membre 1)       | 4027                                                                             |
| Membre 2 (nom, prénom)                     | Honore160306                                                                     |
| ETU 2 (numéro étudiant du membre 2)       | 4090                                                                             |
| Contexte choisi (gargote, papeterie, autre) | Vente de Materiel informatique                                                   |
| Nom du projet                               | SmartTech                                                                        |
| Adresse du dépôt Git                      | [github.com/Honore160306/smart_tech](https://github.com/Honore160306/smart_tech) |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble


| # | Étape                                                | Statut   | Date de fin |
| --- | ------------------------------------------------------- | ---------- | ------------- |
| 1 | Organisation du binôme                               | Terminé | 07/12/2026  |
| 2 | Environnement installé                               | Terminé | 08/12/2026  |
| 3 | Premier « Hello » avec Flight                       | Terminé | 08/12/2026  |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 09/12/2026  |
| 5 | Modèle de données et base SQLite                    | Terminé | 08/12/2026  |
| 6 | Première entité de bout en bout (clients)           | Terminé | 08/12/2026  |
| 7 | Authentification et rôles                            | Terminé | 09/12/2026  |
| 8 | Maquettes et retours visuels                          | Terminé | 09/12/2026  |
| 9 | Jalon de fin de séance                               | Terminé | 11/12/2026  |

---

## Étape 1 : Organisation du binôme

- [X]  Contexte et nom du projet choisis
- [X]  Dépôt Git partagé créé, les deux membres y ont accès
- [X]  `.gitignore` en place (au minimum `vendor/`)
- [ ]  Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** …

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [X]  PHP installé (version : …)
- [ ]  Composer installé (version : …)
- [X]  Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [X]  Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [X]  FlightPHP installé
- [X]  Une première route répond dans le navigateur
- [X]  Choix de départ : minimal / squelette (barrer la mention inutile)
- [X]  Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

1. Navigateur : L'utilisateur saisit une URL et envoie une requête HTTP au serveur.
2. Route : FlightPHP reçoit la requête et cherche la route correspondante pour exécuter le code associé.
3. Réponse : La route renvoie une réponse (texte ou HTML) que le navigateur affiche à l'utilisateur.

---

## Étape 4 : Cahier des charges et note de recherche

- [X]  Cahier des charges lu par les deux membres
- [X]  Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [X]  Réponses aux pistes de recherche commencées

**Droits par rôle :**


| Action | Visiteur                   | Utilisateur                                                      | Gestionnaire                                | Administrateur                           |
| -------- | ---------------------------- | ------------------------------------------------------------------ | --------------------------------------------- | ------------------------------------------ |
| …     | `personne non connectée.` | `personne connectée, voir les produits et ajouter dans panier.` | `responsable de l'activité et la gestion.` | `responsable des comptes et des droits.` |

**Pistes de recherche traitées :**


| Piste | Réponse en 3 à 5 lignes | Source consultée |
| ------- | --------------------------- | ------------------- |
| …    | …                        | …                |

---

## Étape 5 : Modèle de données et base SQLite

- [X]  Attributs, types, clés et contraintes définis pour chaque entité
- [ ]  Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [X]  Fichier `schema.sql` écrit
- [X]  Fichier `seed.sql` avec des données de démonstration
- [X]  Base SQLite créée à partir des scripts
- [X]  Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

Les clés primaires permettent d'identifier chaque enregistrement. Les clés étrangères assurent les relations entre les tables. Des contraintes comme `<span>NOT NULL</span>`, `<span>UNIQUE</span>` et `<span>CHECK</span>` permettent de garantir la cohérence des données.

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)


| Fonction                                               | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| -------------------------------------------------------- | ------ | ------------ | ------------------------------------------ |
| Liste                                                  | [ x] | 09/12/2026 | 4090                                     |
| Pagination                                             | [x]  | 09/12/2026 | 4090                                     |
| Détail                                                | [x]  | 09/12/2026 | 4090                                     |
| Page 404 pour un identifiant inexistant                | [x]  | 09/12/2026 | 4090                                     |
| Formulaire de création avec validation côté serveur | [x]  | 09/12/2026 | 4090                                     |
| Modification                                           | [x]  | 09/12/2026 | 4090                                     |
| Suppression avec confirmation                          | [x]  | 09/12/2026 | 4090                                     |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

Nous avons utilisé **FlightPHP** pour gérer les routes et organiser les différentes fonctionnalités de l'entité Client. Les requêtes SQL sont exécutées avec **PDO** afin de communiquer avec la base de données SQLite, en utilisant des requêtes préparées pour éviter les injections SQL.

---

## Étape 7 : Authentification et rôles


| Fonction                              | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------- | ------ | ------------ | ------------------------------------------ |
| Inscription                           | [x]  | 08/12/2026 | 4027                                     |
| Connexion avec mot de passe haché    | [x]  | 08/12/2026 | 4027                                     |
| Déconnexion                          | [x]  | 08/12/2026 | 4027                                     |
| Protection des pages selon le rôle   | [x]  | 08/12/2026 | 4027                                     |
| Contrôle des droits sur chaque route | [x]  | 08/12/2026 | 4027                                     |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

L'accès aux pages non autorisées est refusé. Le système vérifie la session de l'utilisateur et son rôle avant d'autoriser l'accès à chaque route. Un utilisateur non autorisé ne peut donc pas accéder aux fonctionnalités réservées aux autres rôles.

---

## Étape 8 : Maquettes et retours visuels

- [ ]  Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [X]  Messages de succès et d'erreur présents
- [ ]  État « liste vide » présent
- [X]  Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [X]  Dépôt Git propre, avec un historique de commits lisible
- [X]  `README` expliquant comment installer et lancer le projet
- [X]  Base SQLite créée par script
- [X]  Liste des clients affichée depuis la base

**Adresse du dernier commit : [github.com/Honore160306/smart_tech](https://github.com/Honore160306/smart_tech)**

---

## Journal de séance

Une ligne par séance de travail.


| Date       | Durée | Réalisé                                                                | Reste à faire | Blocages |
| ------------ | -------- | -------------------------------------------------------------------------- | ---------------- | ---------- |
| 07/12/2026 | 1 j    | Authentification et rôles, Première entité de bout en bout (clients) | …             | …       |

---

## Répartition globale du travail


| Membre   | Principales contributions                   |
| ---------- | --------------------------------------------- |
| Membre 1 | Authentification et rôles                  |
| Membre 2 | Première entité de bout en bout (clients) |

---

## Bilan du binôme

**Points réussis :** Nous avons réussi à installer et configurer l'environnement de développement, à créer la base de données SQLite et à établir une connexion PDO fonctionnelle.

**Difficultés principales du projet :** Les principales difficultés rencontrées concernaient la configuration de l'environnement, la compréhension du fonctionnement de FlightPHP.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Nous avons appris comment une requête HTTP est reçue et traitée par une route FlightPHP. Nous avons compris comment récupérer et valider les données envoyées.

**Points à reprendre avec l'enseignant :** Nous souhaitons approfondir la gestion des rôles et des permissions, les bonnes pratiques de sécurisation des routes, l'organisation du code avec FlightPHP et la conception du modèle de données. Nous souhaitons également obtenir des conseils pour améliorer les maquettes et l'expérience utilisateur.
