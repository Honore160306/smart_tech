<?php require __DIR__ . '/../partials/header.php'; ?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/accueil">Accueil</a></li>
    <li class="breadcrumb-item active" aria-current="page">Profil</li>
  </ol>
</nav>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <h1 class="h3 mb-4">Profil et paramètres</h1>

    <section class="card shadow-sm mb-4">
      <div class="card-header bg-white"><h2 class="h5 mb-0">Informations personnelles</h2></div>
      <div class="card-body">
        <form method="post" action="/profil">
          <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input id="nom" name="nom" class="form-control" value="<?= echapper($utilisateur['nom']) ?>" required>
          </div>
          <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input id="prenom" name="prenom" class="form-control" value="<?= echapper($utilisateur['prenom']) ?>" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input id="email" name="email" type="email" class="form-control" value="<?= echapper($utilisateur['email']) ?>" required>
          </div>
          <button class="btn btn-primary" type="submit">Enregistrer le profil</button>
        </form>
      </div>
    </section>

    <section class="card shadow-sm">
      <div class="card-header bg-white"><h2 class="h5 mb-0">Changer le mot de passe</h2></div>
      <div class="card-body">
        <form method="post" action="/profil/mot-de-passe">
          <div class="mb-3">
            <label for="ancien_mot_de_passe" class="form-label">Mot de passe actuel</label>
            <input id="ancien_mot_de_passe" name="ancien_mot_de_passe" type="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="nouveau_mot_de_passe" class="form-label">Nouveau mot de passe</label>
            <input id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" type="password" class="form-control" minlength="8" required>
          </div>
          <div class="mb-3">
            <label for="confirmation_mot_de_passe" class="form-label">Confirmer le nouveau mot de passe</label>
            <input id="confirmation_mot_de_passe" name="confirmation_mot_de_passe" type="password" class="form-control" minlength="8" required>
          </div>
          <button class="btn btn-primary" type="submit">Changer le mot de passe</button>
        </form>
      </div>
    </section>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
