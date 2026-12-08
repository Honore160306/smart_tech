<?php
class ProductRepository {
  private $pdo;

  public function __construct(PDO $pdo) {
    $this->pdo = $pdo;
  }

  public function listerTous($idCategory = null) {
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
    ";

    $params = [];
    if ($idCategory !== null && (int)$idCategory > 0) {
      $sql .= " WHERE p.id_category = ? ";
      $params[] = (int)$idCategory;
    }

    $sql .= " ORDER BY p.id DESC";

    $st = $this->pdo->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
  }

  public function trouverParId($id) {
    $st = $this->pdo->prepare("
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
      WHERE p.id = ?
      LIMIT 1
    ");
    $st->execute([(int)$id]);
    return $st->fetch() ?: null;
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
      WHERE id = ?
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
}
