<?php
class ProductRepository {
  private $pdo;

  public function __construct(PDO $pdo) {
    $this->pdo = $pdo;
  }

  public function listerTous(array $criteres = []) {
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

    $conditions = [];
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
      $params[] = $motif;
      $params[] = $motif;
      $params[] = $motif;
      $params[] = $motif;
    }

    if (!empty($conditions)) {
      $sql .= " WHERE " . implode(' AND ', $conditions);
    }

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

    $sql .= " ORDER BY {$colonneSql} {$ordre}, p.id DESC";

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
