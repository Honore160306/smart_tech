<?php
$email = $email ?? '';
$erreur = $erreur ?? '';
$erreurs = $erreurs ?? ['email' => '', 'password' => ''];
if (!function_exists('echapper')) {
  function echapper($valeur){ return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('classeInvalide')) {
  function classeInvalide($erreurs, $champ){ return (($erreurs[$champ] ?? '') !== '') ? 'is-invalid' : ''; }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card">
        <div class="card-header text-center"><h4>Connexion</h4></div>
        <div class="card-body">

          <?php if ($erreur !== ''): ?>
            <div class="alert alert-danger"><?= echapper($erreur) ?></div>
          <?php endif; ?>

          <form method="post" action="/connexion" novalidate
                onsubmit="const b=this.querySelector('button[type=submit]'); b.disabled=true; b.textContent='Connexion...';">
            <div class="mb-3">
              <label for="email" class="form-label">E-mail</label>
              <input id="email" name="email" type="email"
                     class="form-control <?= classeInvalide($erreurs, 'email') ?>"
                     value="<?= echapper($email) ?>" required>
              <div class="invalid-feedback"><?= echapper($erreurs['email'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Mot de passe</label>
              <input id="password" name="password" type="password"
                     class="form-control <?= classeInvalide($erreurs, 'password') ?>" required>
              <div class="invalid-feedback"><?= echapper($erreurs['password'] ?? '') ?></div>
            </div>

            <button class="btn btn-primary w-100" type="submit">Se connecter</button>
          </form>

          <p class="text-center mt-3 mb-0">
            <a href="/inscription">Pas encore de compte ? S'inscrire</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
