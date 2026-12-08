<?php
class UserRepository {
  private $pdo;
  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  public function emailExists($email) {
    // Vérifie si l'e-mail existe déjà dans la table user
    $st = $this->pdo->prepare("SELECT 1 FROM user WHERE email=? LIMIT 1");
    $st->execute([(string)$email]);
    return (bool)$st->fetchColumn();
  }

  public function create($nom, $prenom, $email, $hash, $telephone) {
    // Insère l'utilisateur avec le rôle UTILISATEUR (fixé côté serveur)
    $st = $this->pdo->prepare("
      INSERT INTO user(nom, prenom, email, mot_de_passe, telephone, id_role)
      VALUES(?,?,?,?,?,(SELECT id FROM role WHERE nom = 'UTILISATEUR' LIMIT 1))
    ");
    $st->execute([(string)$nom, (string)$prenom, (string)$email, (string)$hash, (string)$telephone]);
    return $this->pdo->lastInsertId();
  }
}
