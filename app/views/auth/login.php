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
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;600;700&family=Space+Mono:wght@400;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/dashboard.css">
  <link rel="stylesheet" href="/css/style.css">
  <link rel="stylesheet" href="/css/pages/auth.css">
</head>
<body class="smart-auth-page">
<main class="container smart-auth-shell">
  <a class="smart-auth-brand" href="/" aria-label="SmartTech">
    <span class="smart-auth-brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" focusable="false"><path d="M16 2 29 9.5v13L16 30 3 22.5v-13L16 2Z" /><path d="m10 11 6-3.5 6 3.5v10l-6 3.5-6-3.5V11Z" /><path d="M13 16h6M16 13v6" /></svg></span>
    <span>Smart<span>Tech</span><small>Configure. Équipe. Performe.</small></span>
  </a>
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
      <div class="card smart-auth-card">
        <div class="card-header text-center"><h1>Connexion</h1></div>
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
          <form method="post" action="/visiteur" class="mt-3">
            <button type="submit" class="btn btn-outline-secondary w-100">Continuer en tant que visiteur</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
</body>
</html>
