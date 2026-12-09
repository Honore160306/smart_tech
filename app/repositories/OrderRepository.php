<?php
class OrderRepository {
  private $pdo;

  public function __construct(PDO $pdo) {
    $this->pdo = $pdo;
  }

  private function construireFiltresSql($idUser, array $criteres) {
    $conditions = ['o.deleted_at IS NULL'];
    $params = [];

    if ($idUser !== null) {
      $conditions[] = "o.id_user = ?";
      $params[] = (int)$idUser;
    }

    $statut = trim((string)($criteres['statut'] ?? ''));
    if ($statut !== '' && in_array($statut, ['EN_ATTENTE', 'VALIDEE', 'LIVREE', 'ANNULEE'], true)) {
      $conditions[] = "o.statut = ?";
      $params[] = $statut;
    }

    $dateDebut = trim((string)($criteres['date_debut'] ?? ''));
    if ($dateDebut !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateDebut)) {
      $conditions[] = "date(o.date_commande) >= ?";
      $params[] = $dateDebut;
    }

    $dateFin = trim((string)($criteres['date_fin'] ?? ''));
    if ($dateFin !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFin)) {
      $conditions[] = "date(o.date_commande) <= ?";
      $params[] = $dateFin;
    }

    $recherche = trim((string)($criteres['q'] ?? ''));
    if ($recherche !== '') {
      $echappeLike = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower($recherche, 'UTF-8'));
      $motif = '%' . $echappeLike . '%';
      $conditions[] = "(
        CAST(o.id AS TEXT) LIKE ? ESCAPE '\\'
        OR LOWER(c.nom || ' ' || COALESCE(c.prenom, '')) LIKE ? ESCAPE '\\'
        OR LOWER(COALESCE(c.prenom, '') || ' ' || c.nom) LIKE ? ESCAPE '\\'
        OR LOWER(u.nom || ' ' || COALESCE(u.prenom, '')) LIKE ? ESCAPE '\\'
        OR LOWER(COALESCE(u.prenom, '') || ' ' || u.nom) LIKE ? ESCAPE '\\'
        OR LOWER(o.statut) LIKE ? ESCAPE '\\'
      )";
      for ($i = 0; $i < 6; $i++) {
        $params[] = $motif;
      }
    }

    $whereSql = " WHERE " . implode(' AND ', $conditions);
    return [$whereSql, $params];
  }

  private function construireOrderBySql(array $criteres) {
    $colonnesTri = [
      'id' => 'o.id',
      'date' => 'o.date_commande',
      'client' => "LOWER(c.nom || ' ' || COALESCE(c.prenom, ''))",
      'employe' => "LOWER(u.nom || ' ' || COALESCE(u.prenom, ''))",
      'statut' => 'o.statut',
      'total' => 'o.total',
    ];
    $tri = (string)($criteres['tri'] ?? 'id');
    $colonneSql = $colonnesTri[$tri] ?? $colonnesTri['id'];
    $ordre = (strtolower((string)($criteres['ordre'] ?? 'desc')) === 'asc') ? 'ASC' : 'DESC';
    return " ORDER BY {$colonneSql} {$ordre}, o.id DESC";
  }

  public function lister($idUser = null, array $criteres = []) {
    [$whereSql, $params] = $this->construireFiltresSql($idUser, $criteres);
    $orderSql = $this->construireOrderBySql($criteres);

    $sql = "
      SELECT o.id, o.date_commande, o.statut, o.total, o.id_user,
             c.nom AS client_nom, c.prenom AS client_prenom,
             u.nom AS user_nom, u.prenom AS user_prenom
      FROM orders o
      JOIN customer c ON c.id = o.id_customer
      JOIN user u ON u.id = o.id_user
      {$whereSql}
      {$orderSql}
    ";

    $st = $this->pdo->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
  }

  public function listerPagine($idUser = null, array $criteres = [], $page = 1, $parPage = 5) {
    [$whereSql, $params] = $this->construireFiltresSql($idUser, $criteres);
    $orderSql = $this->construireOrderBySql($criteres);

    $stCount = $this->pdo->prepare("
      SELECT COUNT(*)
      FROM orders o
      JOIN customer c ON c.id = o.id_customer
      JOIN user u ON u.id = o.id_user
      {$whereSql}
    ");
    $stCount->execute($params);
    $total = (int)$stCount->fetchColumn();

    $meta = Paginator::paginer($total, $page, $parPage);

    $sql = "
      SELECT o.id, o.date_commande, o.statut, o.total, o.id_user,
             c.nom AS client_nom, c.prenom AS client_prenom,
             u.nom AS user_nom, u.prenom AS user_prenom
      FROM orders o
      JOIN customer c ON c.id = o.id_customer
      JOIN user u ON u.id = o.id_user
      {$whereSql}
      {$orderSql}
      LIMIT ? OFFSET ?
    ";

    $st = $this->pdo->prepare($sql);
    $idx = 1;
    foreach ($params as $p) {
      $st->bindValue($idx++, $p);
    }
    $st->bindValue($idx++, (int)$meta['parPage'], PDO::PARAM_INT);
    $st->bindValue($idx++, (int)$meta['offset'], PDO::PARAM_INT);
    $st->execute();

    return [
      'items' => $st->fetchAll(),
      'total' => $meta['total'],
      'page' => $meta['page'],
      'parPage' => $meta['parPage'],
      'totalPages' => $meta['totalPages'],
    ];
  }

  public function tableauDeBord($idUser, $debut, $fin, $aujourdhui) {
    $conditions = ["o.deleted_at IS NULL", "date(o.date_commande) >= ?", "date(o.date_commande) < ?"];
    $params = [$debut, $fin];

    if ($idUser !== null) {
      $conditions[] = "o.id_user = ?";
      $params[] = (int)$idUser;
    }

    $sql = "
      SELECT
        COUNT(*) AS nb_commandes,
        SUM(CASE WHEN date(o.date_commande) = ? THEN 1 ELSE 0 END) AS nb_jour,
        SUM(CASE WHEN o.statut = 'EN_ATTENTE' THEN 1 ELSE 0 END) AS nb_attente,
        SUM(CASE WHEN o.statut <> 'ANNULEE' THEN o.total ELSE 0 END) AS chiffre_affaires
      FROM orders o
      WHERE " . implode(' AND ', $conditions);

    $st = $this->pdo->prepare($sql);
    $st->execute(array_merge([$aujourdhui], $params));
    return $st->fetch();
  }

  public function evolutionTableauDeBord($idUser, $debut, $fin) {
    $conditions = ["o.deleted_at IS NULL", "date(o.date_commande) >= ?", "date(o.date_commande) < ?"];
    $params = [$debut, $fin];

    if ($idUser !== null) {
      $conditions[] = "o.id_user = ?";
      $params[] = (int)$idUser;
    }

    $sql = "
      SELECT date(o.date_commande) AS jour,
             SUM(CASE WHEN o.statut <> 'ANNULEE' THEN o.total ELSE 0 END) AS ca
      FROM orders o
      WHERE " . implode(' AND ', $conditions) . "
      GROUP BY date(o.date_commande)
      ORDER BY jour";

    $st = $this->pdo->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
  }

  public function trouverParId($id, $inclureSupprimes = false) {
    $sql = "
      SELECT o.*,
             c.nom AS client_nom, c.prenom AS client_prenom,
             c.email AS client_email, c.telephone AS client_tel,
             u.nom AS user_nom, u.prenom AS user_prenom
      FROM orders o
      JOIN customer c ON c.id = o.id_customer
      JOIN user u ON u.id = o.id_user
      WHERE o.id = ?
    ";
    if (!$inclureSupprimes) {
      $sql .= " AND o.deleted_at IS NULL ";
    }
    $sql .= " LIMIT 1";
    $st = $this->pdo->prepare($sql);
    $st->execute([(int)$id]);
    return $st->fetch() ?: null;
  }

  public function listerSupprimes() {
    return $this->pdo->query("
      SELECT o.id, o.date_commande, o.statut, o.total, o.deleted_at,
             c.nom AS client_nom, c.prenom AS client_prenom,
             u.nom AS user_nom, u.prenom AS user_prenom,
             (SELECT COUNT(*) FROM order_line ol WHERE ol.id_order = o.id) AS nb_lignes
      FROM orders o
      JOIN customer c ON c.id = o.id_customer
      JOIN user u ON u.id = o.id_user
      WHERE o.deleted_at IS NOT NULL
      ORDER BY o.deleted_at DESC, o.id DESC
    ")->fetchAll();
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
    return $this->pdo->query("SELECT id, nom, prenom FROM customer WHERE deleted_at IS NULL ORDER BY nom, prenom")->fetchAll();
  }

  public function listerProduits() {
    return $this->pdo->query("SELECT id, nom, prix, stock FROM product WHERE deleted_at IS NULL ORDER BY nom")->fetchAll();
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
      $stClient = $this->pdo->prepare("SELECT 1 FROM customer WHERE id = ? AND deleted_at IS NULL LIMIT 1");
      $stClient->execute([(int)$idCustomer]);
      if (!$stClient->fetchColumn()) {
        throw new RuntimeException('Client introuvable ou supprimé.');
      }

      $st = $this->pdo->prepare("
        INSERT INTO orders (statut, total, id_customer, id_user)
        VALUES ('EN_ATTENTE', 0, ?, ?)
      ");
      $st->execute([(int)$idCustomer, (int)$idUser]);
      $idOrder = (int)$this->pdo->lastInsertId();

      $stPrix = $this->pdo->prepare("SELECT prix FROM product WHERE id = ? AND deleted_at IS NULL LIMIT 1");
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

  public function ajouterLigne($idOrder, $idProduct, $quantite) {
    $stPrix = $this->pdo->prepare("SELECT prix FROM product WHERE id = ? AND deleted_at IS NULL LIMIT 1");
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

  public function modifierQuantiteLigne($idOrder, $idLigne, $quantite) {
    $st = $this->pdo->prepare("UPDATE order_line SET quantite = ? WHERE id = ? AND id_order = ?");
    $st->execute([(int)$quantite, (int)$idLigne, (int)$idOrder]);
    $this->recalculerTotal($idOrder);
  }

  public function supprimerLigne($idOrder, $idLigne) {
    $st = $this->pdo->prepare("DELETE FROM order_line WHERE id = ? AND id_order = ?");
    $st->execute([(int)$idLigne, (int)$idOrder]);
    $this->recalculerTotal($idOrder);
  }

  public function changerStatut($idOrder, $statut) {
    $st = $this->pdo->prepare("UPDATE orders SET statut = ? WHERE id = ? AND deleted_at IS NULL");
    $st->execute([(string)$statut, (int)$idOrder]);
  }

  public function supprimer($idOrder) {
    $st = $this->pdo->prepare("UPDATE orders SET deleted_at = CURRENT_TIMESTAMP WHERE id = ? AND deleted_at IS NULL");
    return $st->execute([(int)$idOrder]);
  }

  public function restaurer($idOrder) {
    $st = $this->pdo->prepare("UPDATE orders SET deleted_at = NULL WHERE id = ? AND deleted_at IS NOT NULL");
    return $st->execute([(int)$idOrder]);
  }

  public function supprimerDefinitivement($idOrder) {
    $this->pdo->beginTransaction();
    try {
      $stLignes = $this->pdo->prepare("DELETE FROM order_line WHERE id_order = ?");
      $stLignes->execute([(int)$idOrder]);

      $stOrder = $this->pdo->prepare("DELETE FROM orders WHERE id = ?");
      $stOrder->execute([(int)$idOrder]);

      $this->pdo->commit();
      return true;
    } catch (Throwable $e) {
      if ($this->pdo->inTransaction()) {
        $this->pdo->rollBack();
      }
      throw $e;
    }
  }
}
