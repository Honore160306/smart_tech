<?php
class UserRepository {
  private $pdo;
  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  public function emailExiste($email) {
    // Vérifie si l'e-mail existe déjà dans la table user
    $st = $this->pdo->prepare("SELECT 1 FROM user WHERE email=? LIMIT 1");
    $st->execute([(string)$email]);
    return (bool)$st->fetchColumn();
  }

  public function emailUtiliseParAutre($email, $id) {
    $st = $this->pdo->prepare("SELECT 1 FROM user WHERE email = ? AND id != ? LIMIT 1");
    $st->execute([(string)$email, (int)$id]);
    return (bool)$st->fetchColumn();
  }

  public function modifierProfil($id, $nom, $prenom, $email) {
    $st = $this->pdo->prepare("UPDATE user SET nom = ?, prenom = ?, email = ? WHERE id = ?");
    $st->execute([(string)$nom, (string)$prenom, (string)$email, (int)$id]);
  }

  public function motDePasse($id) {
    $st = $this->pdo->prepare("SELECT mot_de_passe FROM user WHERE id = ?");
    $st->execute([(int)$id]);
    return $st->fetchColumn();
  }

  public function modifierMotDePasse($id, $hash) {
    $st = $this->pdo->prepare("UPDATE user SET mot_de_passe = ? WHERE id = ?");
    $st->execute([(string)$hash, (int)$id]);
  }

  public function trouverParEmail($email) {
    // Récupère l'utilisateur et le nom de son rôle via une requête préparée
    $st = $this->pdo->prepare("
      SELECT u.id, u.nom, u.prenom, u.email, u.mot_de_passe, u.id_role, r.nom AS role_nom
      FROM user u
      JOIN role r ON r.id = u.id_role
      WHERE u.email = ?
      LIMIT 1
    ");
    $st->execute([(string)$email]);
    return $st->fetch() ?: null;
  }

  public function creerUtilisateur($nom, $prenom, $email, $hash, $telephone, $adresse, $idRole) {
    // Sécurité : n'autorise que les rôles 1 (UTILISATEUR) ou 2 (GESTIONNAIRE)
    $roleAutorise = in_array((int)$idRole, [1, 2], true) ? (int)$idRole : 1;
    $st = $this->pdo->prepare("
      INSERT INTO user(nom, prenom, email, mot_de_passe, telephone, adresse, id_role)
      VALUES(?,?,?,?,?,?,?)
    ");
    $st->execute([(string)$nom, (string)$prenom, (string)$email, (string)$hash, (string)$telephone, (string)$adresse, $roleAutorise]);
    return $this->pdo->lastInsertId();
  }
}
