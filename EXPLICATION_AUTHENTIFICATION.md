# Guide complet du code d'authentification — SMART Tech

Ce document explique **chaque fichier, chaque fonction et chaque règle de sécurité** mis en place pour l'authentification (connexion, inscription, déconnexion), afin de pouvoir l'expliquer facilement à l'oral.

---

## 1. Vue d'ensemble : le chemin d'une requête

Quand un utilisateur ouvre une page dans son navigateur, la requête traverse toujours les fichiers dans cet ordre :

```text
Navigateur
   │
   ▼
public/index.php          ──► Démarre la session PHP + lance FlightPHP
   │
   ▼
app/bootstrap.php         ──► Configure PDO (SQLite) + dossier des vues
   │
   ▼
app/routes.php            ──► Associe l'URL (GET/POST) à une méthode de AuthController
   │
   ▼
app/controllers/AuthController.php
   ├──► app/services/Validator.php        (vérifie les champs du formulaire)
   ├──► app/services/UserService.php      (hache le mot de passe)
   └──► app/repositories/UserRepository.php (exécute les requêtes SQL préparées)
   │
   ▼
app/views/auth/*.php      ──► Affiche le HTML final (avec échappement XSS)
```

---

## 2. Démarrage de l'application et base de données

### `public/index.php`
- **`if (session_status() === PHP_SESSION_NONE) { session_start(); }`** : démarre la session PHP une seule fois tout au début, avant tout affichage HTML. Cela crée un identifiant de session unique envoyé au navigateur dans le cookie `PHPSESSID`.
- **`require_once __DIR__ . '/../vendor/autoload.php';`** : charge automatiquement la bibliothèque FlightPHP installée via Composer.
- **`require_once __DIR__ . '/../app/bootstrap.php';`** : charge la configuration de la base et les routes.
- **`Flight::start();`** : démarre le routeur FlightPHP.

### `app/config.php` et `app/bootstrap.php`
- **`define('DB_PATH', __DIR__ . '/../sql/smart_tech.db');`** : définit le chemin vers la base SQLite.
- **`Flight::register('db', 'PDO', ...)`** : enregistre la connexion PDO accessible partout via `Flight::db()`.
  - `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` : déclenche une exception PHP propre en cas d'erreur SQL (que l'on peut attraper avec `try/catch`).
  - `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` : retourne les résultats SQL sous forme de tableaux associatifs (`$user['email']`).
  - `PRAGMA foreign_keys = ON;` : force SQLite à vérifier les clés étrangères (ex. `user.id_role` doit exister dans `role.id`).

---

## 3. Les routes (`app/routes.php`)

| Méthode + URL | Rôle | Action exécutée |
|---|---|---|
| `GET /` | Page d'entrée | Redirige vers `/connexion` |
| `GET /connexion` | Affiche le formulaire de connexion | `AuthController::afficherConnexion()` |
| `POST /connexion` | Traite la connexion | `AuthController::traiterConnexion()` |
| `POST /deconnexion` | Déconnecte l'utilisateur | `AuthController::deconnecter()` |
| `GET /inscription` | Affiche le formulaire d'inscription | `AuthController::afficherInscription()` |
| `POST /inscription` | Traite l'inscription | `AuthController::traiterInscription()` |
| `POST /api/valider/inscription` | Validation AJAX temps réel (JSON) | `AuthController::validerInscriptionAjax()` |
| `GET /accueil` | Page après connexion | Vérifie `$_SESSION['utilisateur']`, sinon redirige vers `/connexion` |

---

## 4. La connexion (`login.php`, `AuthController.php`, `UserRepository.php`)

### Étape par étape dans `AuthController::traiterConnexion()`
1. **Récupération des données** : on lit `$email` (nettoyé avec `trim`) et `$motDePasse` depuis `Flight::request()->data`.
2. **Protection contre le brute-force (5 échecs max)** :
   - On lit `$_SESSION['login_bloque_jusqua']`.
   - Si `time() < $bloqueJusqua`, la requête est immédiatement refusée avec le temps restant en secondes, **sans même interroger la base de données**.
3. **Recherche en base (`UserRepository::trouverParEmail($email)`)** :
   - Requête SQL préparée (`prepare` + `execute`) avec jointure `JOIN role r ON r.id = u.id_role` pour récupérer à la fois l'utilisateur, son mot de passe haché et le nom de son rôle (`UTILISATEUR`, `GESTIONNAIRE`, `ADMINISTRATEUR`).
4. **Vérification du mot de passe + message neutre** :
   - `if (!$utilisateur || !password_verify($motDePasse, $utilisateur['mot_de_passe']))`
   - `password_verify()` compare le mot de passe saisi avec l'empreinte bcrypt stockée en base.
   - Si l'e-mail n'existe pas **ou** si le mot de passe est faux, on incrémente `$_SESSION['login_echecs']` (à 5 échecs, on bloque 60 secondes) et on renvoie **exactement le même message neutre** : `E-mail ou mot de passe incorrect`.
   - L'e-mail saisi reste affiché dans le champ (`'email' => $email`), mais **jamais** le mot de passe.
5. **Création de la session utilisateur** :
   - On supprime les compteurs d'échec (`unset($_SESSION['login_echecs'], $_SESSION['login_bloque_jusqua'])`).
   - `session_regenerate_id(true);` génère un nouvel identifiant de session pour empêcher les attaques par **fixation de session**.
   - On stocke dans `$_SESSION['utilisateur']` : `id`, `nom`, `prenom`, `email`, `id_role`, `role`.
   - On redirige vers `/accueil`.
6. **Gestion d'erreur propre (`try/catch`)** :
   - En cas d'erreur technique (ex. base indisponible), on affiche `Une erreur est survenue. Veuillez réessayer.` sans aucune trace technique PHP/SQL.

### Dans la vue `app/views/auth/login.php`
- **`echapper($valeur)`** utilise `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` pour bloquer les failles XSS lorsque l'on réaffiche `$email` ou `$erreur`.
- **`onsubmit="..."`** sur le `<form>` désactive le bouton « Se connecter » dès le clic afin d'éviter un double envoi.

---

## 5. L'inscription (`register.php`, `Validator.php`, `UserService.php`, `UserRepository.php`, `validation-ajax.js`)

### A. Pourquoi deux validations (AJAX + POST classique) ?
- **`public/js/validation-ajax.js`** envoie les champs en arrière-plan vers `POST /api/valider/inscription` pour afficher les erreurs en direct (au `blur` et avant l'envoi) et améliore l'expérience utilisateur.
- Il désactive aussi le bouton `#submitBtn` (`Envoi en cours...`) au moment du clic pour empêcher le double envoi, puis le réactive si la validation échoue.
- **`POST /inscription` (`AuthController::traiterInscription()`)** rappelle **toujours** `Validator::validerInscription()` côté serveur, car un utilisateur peut désactiver JavaScript ou envoyer une requête directement sans passer par le formulaire.

### B. Les règles de validation (`app/services/Validator.php`)
- `nettoyerTelephone()` : supprime les espaces superflus.
- `validerInscription()` vérifie :
  - `nom` et `prenom` : au moins 2 caractères (`mb_strlen`).
  - `email` : obligatoire, format valide (`filter_var(..., FILTER_VALIDATE_EMAIL)`), et **non déjà utilisé** (`$repo->emailExiste()`).
  - `password` : au moins 8 caractères, et identique à `confirm_password`.
  - `telephone` : entre 8 et 15 chiffres uniquement (`preg_match('/^[0-9]+$/', ...)`).
  - `adresse` : au moins 3 caractères.
  - `id_role` : liste blanche stricte (`in_array($valeurs['id_role'], ['1', '2'], true)`). Même si quelqu'un modifie le HTML pour envoyer `3` (`ADMINISTRATEUR`), le serveur le rejette.
- En cas d'erreur, `$res['values']` conserve tous les champs saisis **sauf** les mots de passe.

> **Note importante pour l'oral (Règle 6 du cahier des charges) :** normalement, une page d'inscription publique doit toujours forcer `id_role = 1` (`UTILISATEUR`) côté serveur sans laisser l'utilisateur choisir son rôle dans un menu déroulant. La liste déroulante `Utilisateur / Gestionnaire` a été ajoutée à ta demande (tout en bloquant le rôle `ADMINISTRATEUR`), mais il est important de savoir expliquer cette nuance de sécurité.

### C. Hachage et insertion en base (`UserService.php` & `UserRepository.php`)
- **`UserService::inscrire()`** transforme le mot de passe en empreinte sécurisée avec `password_hash($motDePasse, PASSWORD_DEFAULT)`.
- **`UserRepository::creerUtilisateur()`** exécute un `INSERT INTO user(...) VALUES(?,?,?,?,?,?,?)` avec une **requête préparée** (`prepare` + `execute`), ce qui rend impossible l'injection SQL.
- **`AuthController::traiterInscription()`** entoure l'enregistrement d'un `try/catch` pour afficher un message clair sans trace technique en cas d'erreur serveur.

---

## 6. La déconnexion (`AuthController::deconnecter()`)

La déconnexion passe par une route **`POST /deconnexion`** (déclenchée par un `<form method="post">`), et non `GET`, pour éviter qu'un simple lien ou une balise image ne déconnecte quelqu'un à son insu.

Elle réalise les 3 actions nécessaires pour une déconnexion complète :
1. `$_SESSION = [];` : vide les variables de session en mémoire.
2. `setcookie(session_name(), '', time() - 3600, ...);` : supprime le cookie `PHPSESSID` dans le navigateur.
3. `session_destroy();` : détruit la session côté serveur, puis redirige vers `/connexion`.

---

## 7. Base de données et comptes de démonstration (`sql/schema.sql`, `sql/seed.sql`)

- La table utilisée dans `sql/smart_tech.db` est **`user`** (reliée à **`role`** par `id_role`).
- Les mots de passe sont stockés sous forme de hash bcrypt (`$2y$10$...`), un **hachage à sens unique** : on ne peut jamais retrouver le mot de passe original depuis le hash, seulement vérifier une saisie avec `password_verify()`.

| Rôle | E-mail | Mot de passe (démo) |
|---|---|---|
| `UTILISATEUR` (1) | `employe@gmail.com` | `Employe1234` |
| `GESTIONNAIRE` (2) | `gestionnaire@gmail.com` | `Gestion1234` |
| `ADMINISTRATEUR` (3) | `admin@gmail.com` | `Admin1234` |

---

## 8. Questions fréquentes à l'oral (réponses courtes)

1. **Pourquoi utiliser `password_hash()` au lieu de `md5()` ou `sha256()` ?**  
   Parce que `password_hash()` (bcrypt) intègre automatiquement un **sel (salt) aléatoire** différent à chaque fois et un coût de calcul lent qui protège contre les attaques par dictionnaire et tables arc-en-ciel.
2. **Pourquoi `password_hash()` donne-t-il un texte différent pour le même mot de passe ?**  
   À cause du sel aléatoire inclus dans le hash. `password_verify()` extrait ce sel du hash stocké en base pour refaire le même calcul et comparer.
3. **Pourquoi utiliser `prepare()` + `execute()` au lieu de concaténer les variables dans la requête SQL ?**  
   Les requêtes préparées séparent le code SQL des données utilisateur : SQLite traite toujours les paramètres comme de simples valeurs texte, ce qui bloque les **injections SQL**.
4. **Pourquoi renvoyer `E-mail ou mot de passe incorrect` dans les deux cas ?**  
   Pour éviter l'**énumération de comptes** : un attaquant ne doit pas savoir quelles adresses e-mail sont enregistrées sur le site.
5. **Pourquoi revalider en PHP alors qu'on a déjà une validation JavaScript/AJAX ?**  
   Le navigateur appartient à l'utilisateur : tout contrôle côté client (HTML `required`, JS) peut être contourné avec F12 ou `curl`. Seule la validation côté serveur garantit la sécurité.
6. **À quoi sert `echapper()` (`htmlspecialchars`) dans les vues ?**  
   À transformer les caractères spéciaux (`<`, `>`, `"`, `'`) en entités HTML inoffensives pour empêcher l'exécution de scripts malveillants (**faille XSS**).

---

## 9. Tâches non terminées (pour la suite avec le prochain agent)

> **Contexte technique à garder pour le prochain agent :**  
> Stack : PHP + FlightPHP + SQLite (`sql/smart_tech.db` via `Flight::db()`). Tables réelles dans `sql/schema.sql` : **`user`** et **`role`** (attention : ne pas écrire `utilisateur` en SQL). Tout garder simple, court, sans bibliothèque supplémentaire et avec des noms de fonctions/routes en français.

### 1. Étape 5 — Protection des routes par rôle (`exigerRole()`) — *À faire*
- [ ] Créer une fonction courte `exigerRole(array $rolesAutorises)` (dans un helper ou `AuthController`) qui :
  1. Vérifie si `$_SESSION['utilisateur']` existe ; sinon redirige vers `/connexion`.
  2. Vérifie côté serveur si `$_SESSION['utilisateur']['role']` est dans `$rolesAutorises` ; sinon renvoie un statut HTTP `403` avec un message clair en français (sans trace technique).
- [ ] Protéger au moins une route réservée au `GESTIONNAIRE` (et ensuite les routes sensibles : création/modification de produits, validation/annulation de commandes, administration).

### 2. Étape 6 — Tests de sécurité des droits — *À faire*
- [ ] **Visiteur (non connecté)** qui ouvre la page gestionnaire → redirigé vers `/connexion`.
- [ ] **Utilisateur (`employe@gmail.com`)** qui tape directement l'URL de la page gestionnaire → bloqué côté serveur (`403 Accès refusé`), même si le bouton est caché dans le menu.
- [ ] **Gestionnaire (`gestionnaire@gmail.com`)** qui ouvre la page gestionnaire → accès autorisé (`200 OK`).
- [ ] **Manipulation HTML sur `/inscription`** (`id_role=3`) → refusé côté serveur.

### 3. Nettoyage et conformité avant la soutenance — *À vérifier*
- [ ] **Règle 6 (rôle à l'inscription)** : décider si l'on retire la liste déroulante `id_role` dans `app/views/auth/register.php` pour forcer `id_role = 1` (`UTILISATEUR`) côté serveur à l'inscription publique.
- [ ] **Bug dans `sql/schema.sql` (ligne 67)** : `prix NUMERIC NOT NULL CHECK,` est une syntaxe invalide en SQLite si on recrée la base ; corriger en `prix NUMERIC NOT NULL CHECK (prix >= 0),`.
- [ ] **Mettre à jour `README.md`** : indiquer la commande `php -S localhost:8000 -t public`, la création de `sql/smart_tech.db` depuis `sql/schema.sql` + `sql/seed.sql`, et les routes réelles (`/connexion`, `/inscription`, `/deconnexion`).
- [ ] **Suite du niveau 2 (`markdown/Flightphp-Avancement-20261208.md`)** : brancher l'authentification et `exigerRole()` sur les modules produits, commandes, tableau de bord et profil (sans jamais accepter de champ `role` dans le profil).
