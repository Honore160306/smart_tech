<?php
class ProductRepository {
  private $pdo;

  public function __construct(PDO $pdo) {
    $this->pdo = $pdo;
  }

  private function construireFiltresSql(array $criteres) {
    $conditions = ['p.deleted_at IS NULL'];
    $params = [];

    $idCategory = $criteres['categorie'] ?? null;
    if ($idCategory !== null && (int)$idCategory > 0) {
      $conditions[] = "p.id_category = ?";
      $params[] = (int)$idCategory;
    }

    $recherche = trim((string)($criteres['q'] ?? ''));
    if ($recherche !== '') {
      $echappeLike = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower($recherche, 'UTF-8'));
      $motif = '%' . $echappeLike . '%';
      $conditions[] = "(
        LOWER(p.nom) LIKE ? ESCAPE '\\'
        OR LOWER(COALESCE(p.marque, '')) LIKE ? ESCAPE '\\'
        OR LOWER(COALESCE(p.description, '')) LIKE ? ESCAPE '\\'
        OR LOWER(c.nom) LIKE ? ESCAPE '\\'
      )";
      for ($i = 0; $i < 4; $i++) {
        $params[] = $motif;
      }
    }

    $whereSql = " WHERE " . implode(' AND ', $conditions);
    return [$whereSql, $params];
  }

  private function construireOrderBySql(array $criteres) {
    $colonnesTri = [
      'id' => 'p.id',
      'nom' => 'LOWER(p.nom)',
      'marque' => "LOWER(COALESCE(p.marque, ''))",
      'categorie' => 'LOWER(c.nom)',
      'prix' => 'p.prix',
      'stock' => 'p.stock',
    ];
    $tri = (string)($criteres['tri'] ?? 'id');
    $colonneSql = $colonnesTri[$tri] ?? $colonnesTri['id'];
    $ordre = (strtolower((string)($criteres['ordre'] ?? 'desc')) === 'asc') ? 'ASC' : 'DESC';
    return " ORDER BY {$colonneSql} {$ordre}, p.id DESC";
  }

  public function listerTous(array $criteres = []) {
    [$whereSql, $params] = $this->construireFiltresSql($criteres);
    $orderSql = $this->construireOrderBySql($criteres);

    $sql = "
      SELECT
        p.id,
        p.nom,
        p.description,
        p.marque,
        p.prix,
        p.stock,
        p.image,
        p.date_ajout,
        p.id_category,
        c.nom AS category_nom
      FROM product p
      JOIN category c ON c.id = p.id_category
      {$whereSql}
      {$orderSql}
    ";

    $st = $this->pdo->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
  }

  public function listerPagine(array $criteres = [], $page = 1, $parPage = 5) {
    [$whereSql, $params] = $this->construireFiltresSql($criteres);
    $orderSql = $this->construireOrderBySql($criteres);

    $stCount = $this->pdo->prepare("
      SELECT COUNT(*)
      FROM product p
      JOIN category c ON c.id = p.id_category
      {$whereSql}
    ");
    $stCount->execute($params);
    $total = (int)$stCount->fetchColumn();

    $meta = Paginator::paginer($total, $page, $parPage);

    $sql = "
      SELECT
        p.id,
        p.nom,
        p.description,
        p.marque,
        p.prix,
        p.stock,
        p.image,
        p.date_ajout,
        p.id_category,
        c.nom AS category_nom
      FROM product p
      JOIN category c ON c.id = p.id_category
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

  public function trouverParId($id, $inclureSupprimes = false) {
    $sql = "
      SELECT
        p.id,
        p.nom,
        p.description,
        p.marque,
        p.prix,
        p.stock,
        p.image,
        p.date_ajout,
        p.id_category,
        p.deleted_at,
        c.nom AS category_nom,
        (SELECT COUNT(*) FROM order_line ol WHERE ol.id_product = p.id) AS nb_lignes_commande
      FROM product p
      JOIN category c ON c.id = p.id_category
      WHERE p.id = ?
    ";
    if (!$inclureSupprimes) {
      $sql .= " AND p.deleted_at IS NULL ";
    }
    $sql .= " LIMIT 1";

    $st = $this->pdo->prepare($sql);
    $st->execute([(int)$id]);
    return $st->fetch() ?: null;
  }

  public function listerSupprimes() {
    return $this->pdo->query("
      SELECT
        p.id,
        p.nom,
        p.marque,
        p.prix,
        p.stock,
        p.deleted_at,
        c.nom AS category_nom,
        (SELECT COUNT(*) FROM order_line ol WHERE ol.id_product = p.id) AS nb_lignes_commande
      FROM product p
      JOIN category c ON c.id = p.id_category
      WHERE p.deleted_at IS NOT NULL
      ORDER BY p.deleted_at DESC, p.id DESC
    ")->fetchAll();
  }

  public function compterLignesCommande($id) {
    $st = $this->pdo->prepare("SELECT COUNT(*) FROM order_line WHERE id_product = ?");
    $st->execute([(int)$id]);
    return (int)$st->fetchColumn();
  }

  public function creer(array $donnees) {
    $st = $this->pdo->prepare("
      INSERT INTO product (nom, description, marque, prix, stock, image, id_category)
      VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $st->execute([
      (string)$donnees['nom'],
      $donnees['description'] !== '' ? (string)$donnees['description'] : null,
      $donnees['marque'] !== '' ? (string)$donnees['marque'] : null,
      (float)$donnees['prix'],
      (int)$donnees['stock'],
      $donnees['image'] !== '' ? (string)$donnees['image'] : null,
      (int)$donnees['id_category'],
    ]);
    return (int)$this->pdo->lastInsertId();
  }

  public function modifier($id, array $donnees) {
    $st = $this->pdo->prepare("
      UPDATE product
      SET nom = ?,
          description = ?,
          marque = ?,
          prix = ?,
          stock = ?,
          image = ?,
          id_category = ?
      WHERE id = ? AND deleted_at IS NULL
    ");
    return $st->execute([
      (string)$donnees['nom'],
      $donnees['description'] !== '' ? (string)$donnees['description'] : null,
      $donnees['marque'] !== '' ? (string)$donnees['marque'] : null,
      (float)$donnees['prix'],
      (int)$donnees['stock'],
      $donnees['image'] !== '' ? (string)$donnees['image'] : null,
      (int)$donnees['id_category'],
      (int)$id,
    ]);
  }

  public function supprimer($id) {
    $st = $this->pdo->prepare("UPDATE product SET deleted_at = CURRENT_TIMESTAMP WHERE id = ? AND deleted_at IS NULL");
    return $st->execute([(int)$id]);
  }

  public function restaurer($id) {
    $st = $this->pdo->prepare("UPDATE product SET deleted_at = NULL WHERE id = ? AND deleted_at IS NOT NULL");
    return $st->execute([(int)$id]);
  }

  public function supprimerDefinitivement($id) {
    $st = $this->pdo->prepare("DELETE FROM product WHERE id = ?");
    return $st->execute([(int)$id]);
  }
}
