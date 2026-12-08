<?php
class OrderRepository {
  private $pdo;

  public function __construct(PDO $pdo) {
    $this->pdo = $pdo;
  }

  public function lister($idUser = null) {
    $sql = "
      SELECT o.id, o.date_commande, o.statut, o.total, o.id_user,
             c.nom AS client_nom, c.prenom AS client_prenom,
             u.nom AS user_nom, u.prenom AS user_prenom
      FROM orders o
      JOIN customer c ON c.id = o.id_customer
      JOIN user u ON u.id = o.id_user
    ";
    $params = [];
    if ($idUser !== null) {
      $sql .= " WHERE o.id_user = ? ";
      $params[] = (int)$idUser;
    }
    $sql .= " ORDER BY o.id DESC";

    $st = $this->pdo->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
  }

  public function trouverParId($id) {
    $st = $this->pdo->prepare("
      SELECT o.*,
             c.nom AS client_nom, c.prenom AS client_prenom,
             c.email AS client_email, c.telephone AS client_tel,
             u.nom AS user_nom, u.prenom AS user_prenom
      FROM orders o
      JOIN customer c ON c.id = o.id_customer
      JOIN user u ON u.id = o.id_user
      WHERE o.id = ?
      LIMIT 1
    ");
    $st->execute([(int)$id]);
    return $st->fetch() ?: null;
  }

  public function listerLignes($idOrder) {
    $st = $this->pdo->prepare("
      SELECT ol.id, ol.quantite, ol.unit_price, ol.id_product,
             p.nom AS produit_nom
      FROM order_line ol
      JOIN product p ON p.id = ol.id_product
      WHERE ol.id_order = ?
      ORDER BY ol.id ASC
    ");
    $st->execute([(int)$idOrder]);
    return $st->fetchAll();
  }

  public function listerClients() {
    return $this->pdo->query("SELECT id, nom, prenom FROM customer ORDER BY nom, prenom")->fetchAll();
  }

  public function listerProduits() {
    return $this->pdo->query("SELECT id, nom, prix, stock FROM product ORDER BY nom")->fetchAll();
  }

  public function recalculerTotal($idOrder) {
    $st = $this->pdo->prepare("
      UPDATE orders
      SET total = COALESCE((SELECT SUM(quantite * unit_price) FROM order_line WHERE id_order = ?), 0)
      WHERE id = ?
    ");
    $st->execute([(int)$idOrder, (int)$idOrder]);
  }

  public function creerAvecLignes($idCustomer, $idUser, array $lignes) {
    $this->pdo->beginTransaction();
    try {
      $st = $this->pdo->prepare("
        INSERT INTO orders (statut, total, id_customer, id_user)
        VALUES ('EN_ATTENTE', 0, ?, ?)
      ");
      $st->execute([(int)$idCustomer, (int)$idUser]);
      $idOrder = (int)$this->pdo->lastInsertId();

      $stPrix = $this->pdo->prepare("SELECT prix FROM product WHERE id = ? LIMIT 1");
      $stLigne = $this->pdo->prepare("
        INSERT INTO order_line (quantite, unit_price, id_order, id_product)
        VALUES (?, ?, ?, ?)
      ");

      foreach ($lignes as $l) {
        $stPrix->execute([(int)$l['id_product']]);
        $prix = $stPrix->fetchColumn();
        if ($prix === false) {
          throw new RuntimeException('Produit introuvable.');
        }
        $stLigne->execute([(int)$l['quantite'], (float)$prix, $idOrder, (int)$l['id_product']]);
      }

      $this->recalculerTotal($idOrder);
      $this->pdo->commit();
      return $idOrder;
    } catch (Throwable $e) {
      if ($this->pdo->inTransaction()) {
        $this->pdo->rollBack();
      }
      throw $e;
    }
  }

  // Ajoute une ligne en copiant le prix actuel du produit, puis recalcule le total
  public function ajouterLigne($idOrder, $idProduct, $quantite) {
    $stPrix = $this->pdo->prepare("SELECT prix FROM product WHERE id = ? LIMIT 1");
    $stPrix->execute([(int)$idProduct]);
    $prix = $stPrix->fetchColumn();
    if ($prix === false) {
      return false;
    }

    $st = $this->pdo->prepare("
      INSERT INTO order_line (quantite, unit_price, id_order, id_product)
      VALUES (?, ?, ?, ?)
    ");
    $st->execute([(int)$quantite, (float)$prix, (int)$idOrder, (int)$idProduct]);
    $this->recalculerTotal($idOrder);
    return true;
  }

  // Modifie la quantité d'une ligne de cette commande, puis recalcule le total
  public function modifierQuantiteLigne($idOrder, $idLigne, $quantite) {
    $st = $this->pdo->prepare("UPDATE order_line SET quantite = ? WHERE id = ? AND id_order = ?");
    $st->execute([(int)$quantite, (int)$idLigne, (int)$idOrder]);
    $this->recalculerTotal($idOrder);
  }

  // Supprime une ligne de cette commande, puis recalcule le total
  public function supprimerLigne($idOrder, $idLigne) {
    $st = $this->pdo->prepare("DELETE FROM order_line WHERE id = ? AND id_order = ?");
    $st->execute([(int)$idLigne, (int)$idOrder]);
    $this->recalculerTotal($idOrder);
  }
}
