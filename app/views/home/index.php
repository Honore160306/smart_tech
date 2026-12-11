<?php require __DIR__ . '/../partials/header.php'; ?>

<?php
$produitsAccueil = $produitsAccueil ?? [];
$categoriesAccueil = $categoriesAccueil ?? [];
$produitVedette = $produitsAccueil[0] ?? null;
$imageVedette = '';
if ($produitVedette) {
  $imageCandidate = basename(str_replace('\\', '/', (string)($produitVedette['image'] ?? '')));
  $imageCandidatePath = dirname(__DIR__, 3) . '/public/assets/images/' . $imageCandidate;
  if ($imageCandidate !== '' && is_file($imageCandidatePath)) {
    $imageVedette = '/assets/images/' . rawurlencode($imageCandidate);
  }
}
?>

<section class="store-hero" aria-labelledby="welcome-title">
  <div class="store-hero-copy">
    <p class="eyebrow">ESPACE SMARTTECH <span class="eyebrow-dot"></span> <?= echapper(strtolower($utilisateur['role'] ?? 'utilisateur')) ?></p>
    <h1 id="welcome-title">Bonjour, <?= echapper($utilisateur['prenom'] ?? 'bienvenue') ?>.<br><span>Votre activité, en un coup d'oeil.</span></h1>
    <p class="store-hero-description">
      <?php if (!empty($peutEditer)): ?>
        Gérez votre catalogue, suivez les commandes et gardez vos stocks sous contrôle.
      <?php else: ?>
        Retrouvez le catalogue et suivez simplement vos commandes.
      <?php endif; ?>
    </p>
    <div class="store-hero-actions">
      <a class="btn btn-primary" href="/produits">Explorer le catalogue <span aria-hidden="true">&rarr;</span></a>
      <?php if (!empty($peutCreerCommande)): ?>
        <a class="btn btn-outline-primary" href="/commandes/nouvelle">Nouvelle commande</a>
      <?php endif; ?>
    </div>
    <div class="store-hero-assurance" aria-label="Informations de compte">
      <span><i class="assurance-check" aria-hidden="true">✓</i> Catalogue à jour</span>
      <span><i class="assurance-check" aria-hidden="true">✓</i> Accès <?= !empty($peutEditer) ? 'gestionnaire' : 'lecture' ?></span>
    </div>
  </div>
  <div class="store-hero-art" aria-hidden="true">
    <div class="hero-art-orbit"></div>
    <span class="hero-art-caption">SÉLECTION SMARTTECH</span>
    <?php if ($produitVedette && $imageVedette !== ''): ?>
      <img src="<?= echapper($imageVedette) ?>" alt="">
      <div class="hero-product-label">
        <span><?= echapper($produitVedette['category_nom']) ?></span>
        <strong><?= echapper($produitVedette['nom']) ?></strong>
        <b><?= echapper(formaterPrix($produitVedette['prix'])) ?></b>
      </div>
    <?php else: ?>
      <div class="hero-art-empty"><span aria-hidden="true">ST</span></div>
    <?php endif; ?>
  </div>
</section>

<section class="trust-strip" aria-label="Services SmartTech">
  <div><span class="trust-icon" aria-hidden="true">↗</span><span><strong>Suivi des commandes</strong><small>Une vue claire de l'activité</small></span></div>
  <div><span class="trust-icon" aria-hidden="true">◇</span><span><strong>Catalogue organisé</strong><small>Produits et catégories réunis</small></span></div>
  <div><span class="trust-icon" aria-hidden="true">✓</span><span><strong>Stocks maîtrisés</strong><small>Consultez les disponibilités</small></span></div>
</section>

<section class="home-section category-section" aria-labelledby="categories-title">
  <div class="section-heading">
    <div><p class="eyebrow">PARCOURIR</p><h2 id="categories-title">Vos catégories</h2></div>
    <a class="section-link" href="/categories">Toutes les catégories <span aria-hidden="true">&rarr;</span></a>
  </div>
  <?php if (!empty($categoriesAccueil)): ?>
    <div class="category-rail">
      <?php foreach ($categoriesAccueil as $index => $cat): ?>
        <a class="category-tile category-tone-<?= $index % 5 ?>" href="/produits?categorie=<?= (int)$cat['id'] ?>">
          <span class="category-symbol" aria-hidden="true"><?= echapper(strtoupper(substr((string)$cat['nom'], 0, 1))) ?></span>
          <strong><?= echapper($cat['nom']) ?></strong>
          <small><?= (int)$cat['nb_produits'] ?> produit<?= (int)$cat['nb_produits'] === 1 ? '' : 's' ?></small>
        </a>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="empty-inline">Aucune catégorie n'est encore disponible.</p>
  <?php endif; ?>
</section>

<section class="home-section product-section" aria-labelledby="products-title">
  <div class="section-heading">
    <div><p class="eyebrow">À DÉCOUVRIR</p><h2 id="products-title">Dans le catalogue</h2></div>
    <a class="section-link" href="/produits">Voir tous les produits <span aria-hidden="true">&rarr;</span></a>
  </div>
  <?php if (!empty($produitsAccueil)): ?>
    <div class="product-grid">
      <?php foreach ($produitsAccueil as $p): ?>
        <?php
          $image = basename(str_replace('\\', '/', (string)($p['image'] ?? '')));
          $imagePath = dirname(__DIR__, 3) . '/public/assets/images/' . $image;
          $imageUrl = ($image !== '' && is_file($imagePath)) ? '/assets/images/' . rawurlencode($image) : '';
          $stock = (int)$p['stock'];
        ?>
        <article class="product-card">
          <a class="product-image" href="/produits/<?= (int)$p['id'] ?>" aria-label="Voir <?= echapper($p['nom']) ?>">
            <?php if ($imageUrl !== ''): ?><img src="<?= echapper($imageUrl) ?>" alt="<?= echapper($p['nom']) ?>" loading="lazy">
            <?php else: ?><span class="product-image-placeholder" aria-hidden="true">ST</span><?php endif; ?>
          </a>
          <div class="product-card-body">
            <span class="product-category"><?= echapper($p['category_nom']) ?></span>
            <a class="product-name" href="/produits/<?= (int)$p['id'] ?>"><?= echapper($p['nom']) ?></a>
            <p class="product-description"><?= echapper(trim((string)($p['description'] ?? '')) ?: 'Description non renseignée.') ?></p>
            <div class="product-card-meta">
              <strong><?= echapper(formaterPrix($p['prix'])) ?></strong>
              <span class="stock-indicator <?= $stock > 0 ? 'is-available' : 'is-empty' ?>"><?= $stock > 0 ? 'En stock' : 'Indisponible' ?></span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-catalogue">
      <h3>Le catalogue est prêt à démarrer</h3>
      <p>Les produits ajoutés apparaîtront ici.</p>
      <?php if (!empty($peutEditer)): ?><a class="btn btn-primary" href="/produits/nouveau">Ajouter un produit</a><?php endif; ?>
    </div>
  <?php endif; ?>
</section>

<section class="home-section dashboard-section" aria-labelledby="activity-title">
  <div class="section-heading dashboard-heading">
    <div><p class="eyebrow">VUE D'ENSEMBLE</p><h2 id="activity-title">Activité commerciale</h2></div>
    <form method="get" action="/accueil" class="period-select">
      <label class="visually-hidden" for="periode-dashboard">Période</label>
      <select id="periode-dashboard" name="periode" class="form-select" onchange="this.form.submit()">
        <option value="jour" <?= $periode === 'jour' ? 'selected' : '' ?>>Aujourd'hui</option>
        <option value="7j" <?= $periode === '7j' ? 'selected' : '' ?>>7 derniers jours</option>
        <option value="mois" <?= $periode === 'mois' ? 'selected' : '' ?>>Ce mois</option>
      </select>
    </form>
  </div>
  <div class="metric-grid">
    <article class="metric-item"><span class="metric-kicker">COMMANDES DU JOUR</span><strong><?= (int)($stats['nb_jour'] ?? 0) ?></strong><span class="metric-note">Commandes enregistrées aujourd'hui</span></article>
    <article class="metric-item"><span class="metric-kicker">CHIFFRE D'AFFAIRES</span><strong><?= echapper(formaterPrix($stats['chiffre_affaires'] ?? 0)) ?></strong><span class="metric-note">Sur la période sélectionnée</span></article>
    <article class="metric-item"><span class="metric-kicker">EN ATTENTE</span><strong><?= (int)($stats['nb_attente'] ?? 0) ?></strong><span class="metric-note">Commandes à traiter</span></article>
  </div>
  <div class="chart-panel">
    <h3>Évolution du chiffre d'affaires</h3>
    <?php
      $maximum = 0;
      foreach ($evolution as $ligne) {
        $maximum = max($maximum, (float)$ligne['ca']);
      }
    ?>
    <div class="dashboard-chart">
      <?php foreach ($evolution as $ligne): ?>
        <?php $pourcentage = $maximum ? ((float)$ligne['ca'] / $maximum * 100) : 0; ?>
        <?php $largeur = ((float)$ligne['ca'] > 0) ? (int)$pourcentage : 2; ?>
        <div class="dashboard-chart-row">
          <div class="dashboard-chart-date"><?= echapper($ligne['jour']) ?></div>
          <div class="dashboard-chart-bar"><div class="dashboard-chart-value" style="width: <?= $largeur ?>%" title="<?= echapper(formaterPrix($ligne['ca'])) ?>"></div></div>
          <span class="dashboard-chart-total"><?= echapper(formaterPrix($ligne['ca'])) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="home-section quick-links-section" aria-labelledby="shortcuts-title">
  <div class="section-heading"><div><p class="eyebrow">ACCÈS RAPIDE</p><h2 id="shortcuts-title">Gérer SmartTech</h2></div></div>
  <div class="quick-links">
    <?php if (!empty($peutGererClients)): ?><a href="/clients"><span>Clients</span><b aria-hidden="true">&rarr;</b></a><?php endif; ?>
    <a href="/produits"><span>Catalogue des produits</span><b aria-hidden="true">&rarr;</b></a>
    <a href="/categories"><span>Catégories</span><b aria-hidden="true">&rarr;</b></a>
    <a href="/commandes"><span>Commandes</span><b aria-hidden="true">&rarr;</b></a>
  </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>
