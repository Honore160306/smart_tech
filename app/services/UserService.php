<?php
class UserService {
  private $repo;
  public function __construct(UserRepository $repo) { $this->repo = $repo; }

  public function inscrire(array $donnees, $motDePasse) {
    // Hache le mot de passe avant l'enregistrement en base
    $hash = password_hash((string)$motDePasse, PASSWORD_DEFAULT);
    return $this->repo->creerUtilisateur(
      $donnees['nom'],
      $donnees['prenom'],
      $donnees['email'],
      $hash,
      $donnees['telephone'],
      $donnees['adresse'],
      (int)$donnees['id_role']
    );
  }
}
