<?php
class CategoryRepository {
  private $pdo;

  public function __construct(PDO $pdo) {
    $this->pdo = $pdo;
  }

  public function listerToutes() {
    $st = $this->pdo->query("
      SELECT c.id, c.nom, COUNT(p.id) AS nb_produits
      FROM category c
      LEFT JOIN product p ON p.id_category = c.id AND p.deleted_at IS NULL
      WHERE c.deleted_at IS NULL
      GROUP BY c.id, c.nom
      ORDER BY c.nom ASC
    ");
    return $st->fetchAll();
  }

  public function listerPagine($page = 1, $parPage = 5) {
    $total = (int)$this->pdo->query("SELECT COUNT(*) FROM category WHERE deleted_at IS NULL")->fetchColumn();
    $meta = Paginator::paginer($total, $page, $parPage);

    $st = $this->pdo->prepare("
      SELECT c.id, c.nom, COUNT(p.id) AS nb_produits
      FROM category c
      LEFT JOIN product p ON p.id_category = c.id AND p.deleted_at IS NULL
      WHERE c.deleted_at IS NULL
      GROUP BY c.id, c.nom
      ORDER BY c.nom ASC
      LIMIT ? OFFSET ?
    ");
    $st->bindValue(1, (int)$meta['parPage'], PDO::PARAM_INT);
    $st->bindValue(2, (int)$meta['offset'], PDO::PARAM_INT);
    $st->execute();

    return [
      'items' => $st->fetchAll(),
      'total' => $meta['total'],
      'page' => $meta['page'],
      'parPage' => $meta['parPage'],
      'totalPages' => $meta['totalPages'],
    ];
  }

  public function listerSupprimes() {
    return $this->pdo->query("
      SELECT c.id, c.nom, c.deleted_at,
             (SELECT COUNT(*) FROM product p WHERE p.id_category = c.id) AS nb_produits
      FROM category c
      WHERE c.deleted_at IS NOT NULL
      ORDER BY c.deleted_at DESC, c.id DESC
    ")->fetchAll();
  }

  public function trouverParId($id, $inclureSupprimes = false) {
    $sql = "
      SELECT id, nom, deleted_at
      FROM category
      WHERE id = ?
    ";
    if (!$inclureSupprimes) {
      $sql .= " AND deleted_at IS NULL ";
    }
    $sql .= " LIMIT 1";
    $st = $this->pdo->prepare($sql);
    $st->execute([(int)$id]);
    return $st->fetch() ?: null;
  }

  public function nomExiste($nom, $excludeId = null) {
    if ($excludeId !== null) {
      $st = $this->pdo->prepare("
        SELECT 1
        FROM category
        WHERE LOWER(nom) = LOWER(?) AND id != ?
        LIMIT 1
      ");
      $st->execute([trim((string)$nom), (int)$excludeId]);
    } else {
      $st = $this->pdo->prepare("
        SELECT 1
        FROM category
        WHERE LOWER(nom) = LOWER(?)
        LIMIT 1
      ");
      $st->execute([trim((string)$nom)]);
    }
    return (bool)$st->fetchColumn();
  }

  public function compterProduitsActifs($id) {
    $st = $this->pdo->prepare("SELECT COUNT(*) FROM product WHERE id_category = ? AND deleted_at IS NULL");
    $st->execute([(int)$id]);
    return (int)$st->fetchColumn();
  }

  public function compterTousProduits($id) {
    $st = $this->pdo->prepare("SELECT COUNT(*) FROM product WHERE id_category = ?");
    $st->execute([(int)$id]);
    return (int)$st->fetchColumn();
  }

  public function creer($nom) {
    $st = $this->pdo->prepare("INSERT INTO category (nom) VALUES (?)");
    $st->execute([trim((string)$nom)]);
    return (int)$this->pdo->lastInsertId();
  }

  public function modifier($id, $nom) {
    $st = $this->pdo->prepare("UPDATE category SET nom = ? WHERE id = ? AND deleted_at IS NULL");
    return $st->execute([trim((string)$nom), (int)$id]);
  }

  public function supprimer($id) {
    $st = $this->pdo->prepare("UPDATE category SET deleted_at = CURRENT_TIMESTAMP WHERE id = ? AND deleted_at IS NULL");
    return $st->execute([(int)$id]);
  }

  public function restaurer($id) {
    $st = $this->pdo->prepare("UPDATE category SET deleted_at = NULL WHERE id = ? AND deleted_at IS NOT NULL");
    return $st->execute([(int)$id]);
  }

  public function supprimerDefinitivement($id) {
    $st = $this->pdo->prepare("DELETE FROM category WHERE id = ?");
    return $st->execute([(int)$id]);
  }
}
