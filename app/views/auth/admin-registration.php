<?php
if (!function_exists('echapper')) {
  function echapper($valeur) { return htmlspecialchars((string)($valeur ?? ''), ENT_QUOTES, 'UTF-8'); }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Accès administrateur</title>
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
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
      <div class="card smart-auth-card">
        <div class="card-header text-center"><h1>Accès administrateur requis</h1></div>
        <div class="card-body">
          <p>Un administrateur doit confirmer son identité avant l’ouverture des inscriptions.</p>
          <?php if ($erreur !== ''): ?>
            <div class="alert alert-danger"><?= echapper($erreur) ?></div>
          <?php endif; ?>
          <form method="post" action="/inscription/acces">
            <div class="mb-3">
              <label for="email" class="form-label">E-mail administrateur</label>
              <input id="email" name="email" type="email" class="form-control" value="<?= echapper($email) ?>" required>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Mot de passe</label>
              <input id="password" name="password" type="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Continuer vers l’inscription</button>
          </form>
          <form method="post" action="/visiteur" class="mt-3">
            <button type="submit" class="btn btn-outline-secondary w-100">Continuer en tant que visiteur</button>
          </form>
          <p class="text-center mt-3 mb-0"><a href="/connexion">Retour à la connexion</a></p>
        </div>
      </div>
    </div>
  </div>
</main>
</body>
</html>
