<?php
function echapper($valeur){ return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8'); }
function classeInvalide($erreurs, $champ){ return ($erreurs[$champ] ?? '') !== '' ? 'is-invalid' : ''; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header text-center"><h4>Inscription utilisateur</h4></div>
        <div class="card-body">

          <?php if (!empty($success)): ?>
            <div class="alert alert-success">Inscription réussie</div>
          <?php endif; ?>

          <?php if (!empty($globalError)): ?>
            <div class="alert alert-danger"><?= echapper($globalError) ?></div>
          <?php endif; ?>

          <form id="registerForm" method="post" action="/inscription" novalidate>
            <div id="formStatus" class="alert d-none"></div>

            <div class="mb-3">
              <label for="nom" class="form-label">Nom</label>
              <input id="nom" name="nom" class="form-control <?= classeInvalide($errors,'nom') ?>" value="<?= echapper($values['nom'] ?? '') ?>">
              <div class="invalid-feedback" id="nomError"><?= echapper($errors['nom'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="prenom" class="form-label">Prénom</label>
              <input id="prenom" name="prenom" class="form-control <?= classeInvalide($errors,'prenom') ?>" value="<?= echapper($values['prenom'] ?? '') ?>">
              <div class="invalid-feedback" id="prenomError"><?= echapper($errors['prenom'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input id="email" name="email" class="form-control <?= classeInvalide($errors,'email') ?>" value="<?= echapper($values['email'] ?? '') ?>">
              <div class="invalid-feedback" id="emailError"><?= echapper($errors['email'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Mot de passe</label>
              <input id="password" name="password" type="password" class="form-control <?= classeInvalide($errors,'password') ?>">
              <div class="invalid-feedback" id="passwordError"><?= echapper($errors['password'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="confirm_password" class="form-label">Confirmation</label>
              <input id="confirm_password" name="confirm_password" type="password" class="form-control <?= classeInvalide($errors,'confirm_password') ?>">
              <div class="invalid-feedback" id="confirmPasswordError"><?= echapper($errors['confirm_password'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="telephone" class="form-label">Téléphone</label>
              <input id="telephone" name="telephone" class="form-control <?= classeInvalide($errors,'telephone') ?>" value="<?= echapper($values['telephone'] ?? '') ?>">
              <div class="invalid-feedback" id="telephoneError"><?= echapper($errors['telephone'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="adresse" class="form-label">Adresse</label>
              <input id="adresse" name="adresse" class="form-control <?= classeInvalide($errors,'adresse') ?>" value="<?= echapper($values['adresse'] ?? '') ?>">
              <div class="invalid-feedback" id="adresseError"><?= echapper($errors['adresse'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="id_role" class="form-label">Rôle</label>
              <select id="id_role" name="id_role" class="form-select <?= classeInvalide($errors,'id_role') ?>">
                <option value="1" <?= (($values['id_role'] ?? '1') == '1') ? 'selected' : '' ?>>Utilisateur</option>
                <option value="2" <?= (($values['id_role'] ?? '1') == '2') ? 'selected' : '' ?>>Gestionnaire</option>
              </select>
              <div class="invalid-feedback" id="roleError"><?= echapper($errors['id_role'] ?? '') ?></div>
            </div>

            <button id="submitBtn" class="btn btn-primary w-100" type="submit">S'inscrire</button>
          </form>

          <p class="text-center mt-3 mb-0">
            <a href="/connexion">Déjà un compte ? Se connecter</a>
          </p>

          <script src="/js/validation-ajax.js" defer></script>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
