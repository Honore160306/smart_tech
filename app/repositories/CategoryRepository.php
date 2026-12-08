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
      LEFT JOIN product p ON p.id_category = c.id
      GROUP BY c.id, c.nom
      ORDER BY c.nom ASC
    ");
    return $st->fetchAll();
  }

  public function trouverParId($id) {
    $st = $this->pdo->prepare("
      SELECT id, nom
      FROM category
      WHERE id = ?
      LIMIT 1
    ");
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

  public function creer($nom) {
    $st = $this->pdo->prepare("INSERT INTO category (nom) VALUES (?)");
    $st->execute([trim((string)$nom)]);
    return (int)$this->pdo->lastInsertId();
  }

  public function modifier($id, $nom) {
    $st = $this->pdo->prepare("UPDATE category SET nom = ? WHERE id = ?");
    return $st->execute([trim((string)$nom), (int)$id]);
  }
}
