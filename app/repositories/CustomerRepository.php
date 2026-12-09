<?php
class CustomerRepository {
  private $pdo;

  public function __construct(PDO $pdo) {
    $this->pdo = $pdo;
  }

  public function listerPagine(array $criteres = [], $page = 1, $parPage = 5) {
    $conditions = ['c.deleted_at IS NULL'];
    $params = [];

    $recherche = trim((string)($criteres['q'] ?? ''));
    if ($recherche !== '') {
      $echappeLike = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower($recherche, 'UTF-8'));
      $motif = '%' . $echappeLike . '%';
      $conditions[] = "(
        CAST(c.id AS TEXT) LIKE ? ESCAPE '\\'
        OR LOWER(c.nom || ' ' || COALESCE(c.prenom, '')) LIKE ? ESCAPE '\\'
        OR LOWER(COALESCE(c.prenom, '') || ' ' || c.nom) LIKE ? ESCAPE '\\'
        OR LOWER(COALESCE(c.email, '')) LIKE ? ESCAPE '\\'
        OR LOWER(COALESCE(c.telephone, '')) LIKE ? ESCAPE '\\'
        OR LOWER(COALESCE(c.adresse, '')) LIKE ? ESCAPE '\\'
      )";
      for ($i = 0; $i < 6; $i++) {
        $params[] = $motif;
      }
    }

    $whereSql = ' WHERE ' . implode(' AND ', $conditions);

    $stCount = $this->pdo->prepare("SELECT COUNT(*) FROM customer c" . $whereSql);
    $stCount->execute($params);
    $total = (int)$stCount->fetchColumn();

    $meta = Paginator::paginer($total, $page, $parPage);

    $colonnesTri = [
      'id' => 'c.id',
      'nom' => "LOWER(c.nom || ' ' || COALESCE(c.prenom, ''))",
      'email' => "LOWER(COALESCE(c.email, ''))",
      'telephone' => "LOWER(COALESCE(c.telephone, ''))",
      'date' => 'c.date_creation',
    ];
    $tri = (string)($criteres['tri'] ?? 'id');
    $colonneSql = $colonnesTri[$tri] ?? $colonnesTri['id'];
    $ordre = (strtolower((string)($criteres['ordre'] ?? 'desc')) === 'asc') ? 'ASC' : 'DESC';

    $sql = "
      SELECT
        c.id,
        c.nom,
        c.prenom,
        c.email,
        c.telephone,
        c.adresse,
        c.date_creation,
        (SELECT COUNT(*) FROM orders o WHERE o.id_customer = c.id AND o.deleted_at IS NULL) AS nb_commandes
      FROM customer c
      {$whereSql}
      ORDER BY {$colonneSql} {$ordre}, c.id DESC
      LIMIT ? OFFSET ?
    ";

    $st = $this->pdo->prepare($sql);
    $idx = 1;
    foreach ($params as $p) {
      $st->bindValue($idx++, $p, PDO::PARAM_STR);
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

  public function listerSupprimes() {
    return $this->pdo->query("
      SELECT
        c.id,
        c.nom,
        c.prenom,
        c.email,
        c.telephone,
        c.deleted_at,
        (SELECT COUNT(*) FROM orders o WHERE o.id_customer = c.id) AS nb_commandes
      FROM customer c
      WHERE c.deleted_at IS NOT NULL
      ORDER BY c.deleted_at DESC, c.id DESC
    ")->fetchAll();
  }

  public function trouverParId($id, $inclureSupprimes = false) {
    $sql = "
      SELECT
        c.id,
        c.nom,
        c.prenom,
        c.email,
        c.telephone,
        c.adresse,
        c.date_creation,
        c.deleted_at,
        (SELECT COUNT(*) FROM orders o WHERE o.id_customer = c.id AND o.deleted_at IS NULL) AS nb_commandes
      FROM customer c
      WHERE c.id = ?
    ";
    if (!$inclureSupprimes) {
      $sql .= " AND c.deleted_at IS NULL ";
    }
    $sql .= " LIMIT 1";
    $st = $this->pdo->prepare($sql);
    $st->execute([(int)$id]);
    return $st->fetch() ?: null;
  }

  public function compterCommandes($id) {
    $st = $this->pdo->prepare("SELECT COUNT(*) FROM orders WHERE id_customer = ?");
    $st->execute([(int)$id]);
    return (int)$st->fetchColumn();
  }

  public function creer(array $donnees) {
    $st = $this->pdo->prepare("
      INSERT INTO customer (nom, prenom, email, telephone, adresse)
      VALUES (?, ?, ?, ?, ?)
    ");
    $st->execute([
      (string)$donnees['nom'],
      $donnees['prenom'] !== '' ? (string)$donnees['prenom'] : null,
      $donnees['email'] !== '' ? (string)$donnees['email'] : null,
      $donnees['telephone'] !== '' ? (string)$donnees['telephone'] : null,
      $donnees['adresse'] !== '' ? (string)$donnees['adresse'] : null,
    ]);
    return (int)$this->pdo->lastInsertId();
  }

  public function modifier($id, array $donnees) {
    $st = $this->pdo->prepare("
      UPDATE customer
      SET nom = ?,
          prenom = ?,
          email = ?,
          telephone = ?,
          adresse = ?
      WHERE id = ? AND deleted_at IS NULL
    ");
    return $st->execute([
      (string)$donnees['nom'],
      $donnees['prenom'] !== '' ? (string)$donnees['prenom'] : null,
      $donnees['email'] !== '' ? (string)$donnees['email'] : null,
      $donnees['telephone'] !== '' ? (string)$donnees['telephone'] : null,
      $donnees['adresse'] !== '' ? (string)$donnees['adresse'] : null,
      (int)$id,
    ]);
  }

  public function supprimer($id) {
    $st = $this->pdo->prepare("UPDATE customer SET deleted_at = CURRENT_TIMESTAMP WHERE id = ? AND deleted_at IS NULL");
    return $st->execute([(int)$id]);
  }

  public function restaurer($id) {
    $st = $this->pdo->prepare("UPDATE customer SET deleted_at = NULL WHERE id = ? AND deleted_at IS NOT NULL");
    return $st->execute([(int)$id]);
  }

  public function supprimerDefinitivement($id) {
    $st = $this->pdo->prepare("DELETE FROM customer WHERE id = ?");
    return $st->execute([(int)$id]);
  }
}
