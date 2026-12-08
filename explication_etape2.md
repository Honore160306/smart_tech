# Explication simple — Étape 2 : Commandes et lignes de commande

Ce fichier explique **étape par étape**, avec des mots simples, tout ce que l'on ajoute pour gérer les commandes (`orders`) et leurs lignes (`order_line`).

---

## Plan de l'étape 2
- **2.1 — Base de données** : ajouter `total` dans `orders` et `unit_price` dans `order_line` ✅
- **2.2 — Lecture** : lister les commandes et voir le détail d'une commande (client + lignes) ✅
- **2.3 — Création** : créer une commande avec plusieurs lignes et calculer le total ✅
- **2.4 — Modification & droits** : modifier les lignes seulement si on est propriétaire (ou gestionnaire) ✅
- **2.5 — Statuts** : valider, livrer et annuler une commande (annulation réservée au gestionnaire) ✅

---

## Sous-étape 2.1 — Mise à jour de la base de données (`unit_price` et `total`)

### Ce qu'on a modifié
1. **`sql/schema.sql`** :
   - Ajout de la colonne `total NUMERIC NOT NULL DEFAULT 0 CHECK (total >= 0)` dans la table `orders`.
   - Ajout de la colonne `unit_price NUMERIC NOT NULL DEFAULT 0 CHECK (unit_price >= 0)` dans la table `order_line`.
2. **`sql/seed.sql` et `sql/smart_tech.db`** :
   - Remplissage de `unit_price` sur les 10 lignes existantes avec le prix du produit correspondant.
   - Remplissage de `total` sur les 5 commandes existantes (`SOMME(quantite * unit_price)`).

### Pourquoi c'est important (à retenir pour l'oral)
- **Pourquoi copier le prix du produit dans `order_line.unit_price` ?**  
  Si le prix d'un produit augmente ou baisse demain dans la table `product`, les anciennes factures/commandes ne doivent **jamais** changer de montant. Copier le prix au moment de la commande fige l'historique réel de la vente.
- **Pourquoi enregistrer `total` dans `orders` ?**  
  Le serveur calcule `SUM(quantite * unit_price)` à chaque ajout, modification ou suppression de ligne et enregistre le résultat dans `orders.total`. On ne fait jamais confiance à un total envoyé par le formulaire HTML.
- **À quoi sert `CHECK (total >= 0)` et `CHECK (unit_price >= 0)` ?**  
  C'est une sécurité directement dans SQLite qui empêche d'enregistrer un prix ou un total négatif.

---

## Sous-étape 2.2 — Liste et détail d'une commande

### Ce qu'on a créé et modifié
1. **`app/repositories/OrderRepository.php`** (3 fonctions courtes) :
   - `lister($idUser = null)` : lit les commandes avec le nom du client (`JOIN customer`) et de l'employé (`JOIN user`). Si `$idUser` est fourni, filtre avec `WHERE o.id_user = ?`.
   - `trouverParId($id)` : lit une commande précise avec le téléphone du client et le nom de l'employé.
   - `listerLignes($idOrder)` : lit les lignes (`order_line`) avec le nom du produit (`JOIN product`).
2. **`app/controllers/OrderController.php`** :
   - `lister()` : vérifie la connexion (`AuthService::exigerConnexion()`). Un `UTILISATEUR` ne voit que ses commandes ; un `GESTIONNAIRE` ou `ADMINISTRATEUR` les voit toutes.
   - `afficherDetail($id)` : renvoie `404` si la commande n'existe pas, et **`403 Accès refusé`** si un `UTILISATEUR` essaie d'ouvrir la commande d'un autre (`(int)$commande['id_user'] !== (int)$u['id']`).
3. **Vues `app/views/orders/index.php` et `app/views/orders/show.php`** :
   - Tableau des commandes (client, employé, statut, total, bouton « Détail »).
   - Page détail affichant le client, le statut, chaque ligne (`nom`, `unit_price`, `quantite`, `quantite * unit_price`) et le `total`.
4. **Navigation et routes** :
   - Routes `GET /commandes` et `GET /commandes/@id` ajoutées dans `app/routes.php`.
   - Lien « Commandes » ajouté dans `app/views/partials/header.php` et `app/views/home/index.php`.

---

## Sous-étape 2.3 — Création d'une commande avec plusieurs lignes

### Ce qu'on a créé et modifié
1. **`app/repositories/OrderRepository.php`** :
   - `listerClients()` et `listerProduits()` pour remplir les listes déroulantes du formulaire.
   - `recalculerTotal($idOrder)` : recalcule `orders.total = SUM(quantite * unit_price)` directement en SQL.
   - `creerAvecLignes($idCustomer, $idUser, array $lignes)` :
     - Ouvre une **transaction SQL** (`beginTransaction()` / `commit()` / `rollBack()`).
     - Crée la commande avec `statut = 'EN_ATTENTE'`.
     - Pour chaque produit, lit **le prix réel depuis la table `product`** (`SELECT prix FROM product WHERE id = ?`) et le copie dans `order_line.unit_price`.
     - Appelle `recalculerTotal($idOrder)` avant de valider la transaction.
2. **`app/controllers/OrderController.php`** :
   - `afficherCreation()` : affiche le formulaire avec 2 lignes prêtes à remplir.
   - `traiterCreation()` : valide côté serveur le client et chaque ligne (`id_product` existant, `quantite >= 1`, au moins 1 produit). En cas d'erreur, réaffiche la saisie ; en cas de succès, redirige vers `/commandes/@id`.
3. **Vue `app/views/orders/form.php`** :
   - Formulaire avec client, lignes dynamiques (`+ Ajouter un produit` / `Retirer` en JS court), et bouton désactivé à l'envoi (`onsubmit`) pour éviter les doubles créations.
4. **Routes `GET /commandes/nouvelle` et `POST /commandes/nouvelle`** ajoutées dans `app/routes.php`.

### Pourquoi une transaction SQL ? (À retenir pour l'oral)
Si l'insertion de la 2ᵉ ligne échoue pour une raison quelconque, `rollBack()` annule tout (la commande et la 1ʳᵉ ligne). Ainsi, il n'y a jamais de commande vide ou à moitié enregistrée en base.

---

## Sous-étape 2.4 — Modification des lignes et droits d'accès

### Ce qu'on a ajouté
1. **`app/repositories/OrderRepository.php`** :
   - `ajouterLigne($idOrder, $idProduct, $quantite)` : lit `product.prix`, insère la ligne, puis appelle `recalculerTotal($idOrder)`.
   - `modifierQuantiteLigne($idOrder, $idLigne, $quantite)` : met à jour la quantité **uniquement si `id = ? AND id_order = ?`**, puis recalcule le total.
   - `supprimerLigne($idOrder, $idLigne)` : supprime la ligne **uniquement si `id = ? AND id_order = ?`**, puis recalcule le total.
2. **`app/controllers/OrderController.php`** :
   - `chargerCommandeEditable($id)` : vérifie d'une seule fois :
     1. Utilisateur connecté (`exigerConnexion()`).
     2. Commande existante (sinon `404`).
     3. Propriétaire de la commande (`$commande['id_user'] == $u['id']`) ou `GESTIONNAIRE`/`ADMINISTRATEUR` (sinon **`403 Accès refusé`**).
     4. Statut encore égal à `EN_ATTENTE`.
   - `ajouterLigne($id)`, `modifierLigne($id, $idLigne)`, `supprimerLigne($id, $idLigne)` appellent toutes `chargerCommandeEditable($id)`.
3. **`app/views/orders/show.php`** et **`app/routes.php`** :
   - Si `$peutModifier` est vrai (`EN_ATTENTE` + propriétaire ou gestionnaire), affiche les formulaires pour changer la quantité, retirer une ligne (s'il en reste au moins 2) ou ajouter un produit.

---

## Sous-étape 2.5 — Changements de statut et annulation par le gestionnaire

### Ce qu'on a ajouté
1. **`app/repositories/OrderRepository.php`** :
   - `changerStatut($idOrder, $statut)` : met à jour `orders.statut` via une requête préparée.
2. **`app/controllers/OrderController.php`** :
   - `changerStatut($id)` :
     - Si le statut demandé est `ANNULEE`, appelle `AuthService::exigerRole(['GESTIONNAIRE', 'ADMINISTRATEUR'])` → un simple `UTILISATEUR` reçoit une erreur **`403`**.
     - Pour `VALIDEE` et `LIVREE`, vérifie que l'utilisateur est soit gestionnaire, soit le propriétaire de la commande.
     - Vérifie le tableau `$transitions` pour n'autoriser que les passages logiques :
       - `EN_ATTENTE` → `VALIDEE` ou `ANNULEE`
       - `VALIDEE` → `LIVREE` ou `ANNULEE`
       - `LIVREE` / `ANNULEE` → aucun changement possible.
3. **`app/views/orders/show.php`** et **`app/routes.php`** :
   - Route `POST /commandes/@id/statut`.
   - Boutons conditionnels (`Valider la commande`, `Marquer livrée`, et `Annuler la commande` affiché uniquement pour le gestionnaire/administrateur avec confirmation).

---

## Résumé rapide pour l'oral (3 points clés)
1. **Prix figé (`unit_price`)** : copié depuis `product.prix` côté serveur à l'ajout de la ligne pour protéger l'historique si le catalogue change de prix.
2. **Total fiable (`orders.total`)** : recalculé en SQL (`SUM(quantite * unit_price)`) à chaque création, ajout, modification ou suppression de ligne.
3. **Droits contrôlés côté serveur** : un `UTILISATEUR` ne peut consulter/modifier que ses propres commandes (`id_user`), et seul un `GESTIONNAIRE` (ou `ADMINISTRATEUR`) peut annuler une commande (`403` sinon).
