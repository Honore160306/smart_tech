<?php
function echapper($valeur){ return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8'); }
function classeInvalide($erreurs, $champ){ return ($erreurs[$champ] ?? '') !== '' ? 'is-invalid' : ''; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inscription</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;600;700&family=Space+Mono:wght@400;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/dashboard.css">
  <link rel="stylesheet" href="/css/style.css">
  <link rel="stylesheet" href="/css/pages/auth.css">
</head>
<body class="smart-auth-page">
<main class="container smart-auth-shell smart-auth-register">
  <a class="smart-auth-brand" href="/" aria-label="SmartTech">
    <span class="smart-auth-brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" focusable="false"><path d="M16 2 29 9.5v13L16 30 3 22.5v-13L16 2Z" /><path d="m10 11 6-3.5 6 3.5v10l-6 3.5-6-3.5V11Z" /><path d="M13 16h6M16 13v6" /></svg></span>
    <span>Smart<span>Tech</span><small>Configure. Équipe. Performe.</small></span>
  </a>
  <div class="row justify-content-center">
    <div class="col-12">
      <div class="card smart-auth-card">
        <div class="card-header text-center"><h1>Inscription utilisateur</h1></div>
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
</main>
</body>
</html>
