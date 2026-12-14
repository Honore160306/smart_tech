<?php
$categoriesAccueil = $categoriesAccueil ?? [];
$trendingProducts = $trendingProducts ?? [];
$utilisateur = $utilisateur ?? null;

$raccourcis = [
  ['titre' => 'PC & Workstations', 'sousTitre' => 'Ordinateurs et portables', 'categorie' => 'Ordinateur', 'image' => 'vivobook.jpg'],
  ['titre' => 'Composants PC', 'sousTitre' => 'Processeurs et mémoire', 'categorie' => 'Processeur', 'image' => 'i5-12400f.jpg'],
  ['titre' => 'Cartes graphiques', 'sousTitre' => 'La puissance graphique', 'categorie' => 'graphique', 'image' => 'rtx4060.jpg'],
  ['titre' => 'Périphériques', 'sousTitre' => 'Claviers et souris', 'categorie' => 'Peripher', 'image' => 'k552.jpg'],
  ['titre' => 'Stockage & Réseau', 'sousTitre' => 'SSD, disques et Wi-Fi', 'categorie' => 'Stockage', 'image' => 'samsung980pro.jpg'],
];
$liensCategories = [];
foreach ($raccourcis as $raccourci) {
  $idCategorie = 0;
  foreach ($categoriesAccueil as $categorie) {
    if (stripos((string)$categorie['nom'], $raccourci['categorie']) !== false) {
      $idCategorie = (int)$categorie['id'];
      break;
    }
  }
  $raccourci['url'] = $idCategorie > 0 ? '/produits?categorie=' . $idCategorie : '/categories';
  $liensCategories[] = $raccourci;
}

$ideesSetup = [
  ['titre' => 'Setup développeur', 'articles' => 5, 'image' => 'vivobook.jpg', 'recherche' => 'ordinateur'],
  ['titre' => 'Station graphique', 'articles' => 4, 'image' => 'rtx4060.jpg', 'recherche' => 'graphique'],
  ['titre' => 'Bureau minimaliste', 'articles' => 4, 'image' => 'samsung980pro.jpg', 'recherche' => 'stockage'],
  ['titre' => 'Espace gaming', 'articles' => 6, 'image' => 'g502.jpg', 'recherche' => 'gaming'],
  ['titre' => 'Serveur & réseau', 'articles' => 5, 'image' => 'archerc6.jpg', 'recherche' => 'Archer'],
];

$fichierImage = static function ($nom) {
  $nom = basename(str_replace('\\', '/', (string)$nom));
  $chemin = dirname(__DIR__, 3) . '/public/assets/images/' . $nom;
  return ($nom !== '' && is_file($chemin)) ? '/assets/images/' . rawurlencode($nom) : '';
};

require __DIR__ . '/../partials/header.php';
?>

<section class="shop-hero" aria-labelledby="shop-hero-title">
  <div class="shop-hero-copy">
    <p class="shop-eyebrow"><span></span> ÉQUIPEZ VOTRE SETUP</p>
    <h1 id="shop-hero-title">Matériel informatique <em>haute performance.</em></h1>
    <p>Les bons composants, les bons conseils et une sélection faite pour vous accompagner plus loin.</p>
    <div class="shop-hero-actions">
      <a class="shop-button shop-button-primary" href="/produits">Explorer le catalogue <span aria-hidden="true">↗</span></a>
      <a class="shop-button shop-button-light" href="#setups">Voir les configurations</a>
    </div>
    <div class="shop-hero-promise">
      <span><b aria-hidden="true">✓</b> Livraison suivie</span>
      <span><b aria-hidden="true">✓</b> Produits sélectionnés</span>
    </div>
  </div>
  <div class="shop-hero-art" aria-label="Sélection de matériel informatique">
    <div class="shop-hero-red"></div>
    <span class="shop-hero-code">SMARTTECH / PERFORMANCE SERIES</span>
    <?php foreach ([
      ['image' => 'vivobook.jpg', 'class' => 'hero-laptop', 'alt' => 'Ordinateur portable ASUS VivoBook'],
      ['image' => 'rtx4060.jpg', 'class' => 'hero-component', 'alt' => 'Carte graphique NVIDIA RTX'],
      ['image' => 'g502.jpg', 'class' => 'hero-peripheral', 'alt' => 'Souris gaming Logitech'],
    ] as $visuel): ?>
      <?php $src = $fichierImage($visuel['image']); ?>
      <?php if ($src !== ''): ?>
        <img class="<?= echapper($visuel['class']) ?>" src="<?= echapper($src) ?>" alt="<?= echapper($visuel['alt']) ?>">
      <?php endif; ?>
    <?php endforeach; ?>
    <div class="shop-arrival-badge"><span>NOUVEAUX</span><strong>Arrivages</strong><b>↗</b></div>
    <div class="shop-hero-sticker">SMART<br>TECH<span>®</span></div>
  </div>
</section>

<section class="shop-categories" aria-label="Catégories rapides">
  <?php foreach ($liensCategories as $categorie): ?>
    <?php $src = $fichierImage($categorie['image']); ?>
    <a class="shop-category-card" href="<?= echapper($categorie['url']) ?>">
      <span class="shop-category-image">
        <?php if ($src !== ''): ?><img src="<?= echapper($src) ?>" alt="" loading="lazy"><?php endif; ?>
      </span>
      <span class="shop-category-copy"><strong><?= echapper($categorie['titre']) ?></strong><small><?= echapper($categorie['sousTitre']) ?></small></span>
      <span class="shop-round-arrow" aria-hidden="true">↗</span>
    </a>
  <?php endforeach; ?>
</section>

<section class="shop-section" id="produits" aria-labelledby="trending-title">
  <div class="shop-section-heading">
    <div><p class="shop-eyebrow">CHOISIS POUR VOUS</p><h2 id="trending-title">Produits tendances</h2></div>
    <a class="shop-text-link" href="/produits">Tout voir <span aria-hidden="true">↗</span></a>
  </div>
  <?php if (!empty($trendingProducts)): ?>
    <div class="shop-product-grid">
      <?php foreach ($trendingProducts as $index => $product): ?>
        <?php $src = $fichierImage($product['image'] ?? ''); ?>
        <article class="shop-product-card">
          <div class="shop-product-image">
            <span class="shop-product-number">ST-<?= str_pad((string)(int)$product['id'], 4, '0', STR_PAD_LEFT) ?></span>
            <a href="/produits/<?= (int)$product['id'] ?>" aria-label="Voir <?= echapper($product['nom']) ?>">
              <?php if ($src !== ''): ?>
                <img src="<?= echapper($src) ?>" alt="<?= echapper($product['nom']) ?>" loading="lazy">
              <?php else: ?>
                <span class="shop-product-placeholder">ST</span>
              <?php endif; ?>
            </a>
            <?php if ($index === 0): ?><span class="shop-product-tag">Sélection</span><?php endif; ?>
          </div>
          <div class="shop-product-details">
            <span class="shop-product-brand"><?= echapper($product['marque'] ?: 'SmartTech') ?></span>
            <a class="shop-product-name" href="/produits/<?= (int)$product['id'] ?>"><?= echapper($product['nom']) ?></a>
            <p><?= echapper(trim((string)($product['description'] ?? '')) ?: 'Composant sélectionné par SmartTech.') ?></p>
            <div class="shop-product-bottom">
              <strong><?= echapper(formaterPrix($product['prix'])) ?></strong>
              <span class="shop-stock"><?= (int)$product['stock'] > 0 ? 'En stock' : 'Sur commande' ?></span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="shop-empty-state">
      <h3>Le catalogue se prépare.</h3>
      <p>Les nouveaux produits apparaîtront ici.</p>
      <a class="shop-button shop-button-primary" href="/produits">Voir le catalogue</a>
    </div>
  <?php endif; ?>
</section>

<section class="shop-trust" aria-label="Nos engagements">
  <article><span class="shop-trust-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 7h11v11H3zM14 11h4l3 3v4h-7z" /><circle cx="7.5" cy="19" r="1.5" /><circle cx="18" cy="19" r="1.5" /></svg></span><span><strong>Livraison rapide</strong><small>Suivie jusqu'à chez vous</small></span></article>
  <article><span class="shop-trust-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2" /><path d="M3 10h18m-14 5h4" /></svg></span><span><strong>Paiement sécurisé</strong><small>Un paiement en toute confiance</small></span></article>
  <article><span class="shop-trust-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 7v5h-5M4 17v-5h5" /><path d="M5.5 9a7 7 0 0 1 11.6-2L20 12M4 12l2.9 5a7 7 0 0 0 11.6-2" /></svg></span><span><strong>Garantie &amp; retour</strong><small>30 jours pour changer d'avis</small></span></article>
  <article><span class="shop-trust-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 13v-2a8 8 0 0 1 16 0v2" /><path d="M4 13h3v6H5a2 2 0 0 1-2-2v-2a2 2 0 0 1 1-2Zm16 0h-3v6h2a2 2 0 0 0 2-2v-2a2 2 0 0 0-1-2Zm-4 7a4 4 0 0 1-4 2h-1" /></svg></span><span><strong>Support technique</strong><small>On vous aide à choisir</small></span></article>
</section>

<section class="shop-section shop-setups" id="setups" aria-labelledby="setups-title">
  <div class="shop-section-heading">
    <div><p class="shop-eyebrow">INSPIRATION SMARTTECH</p><h2 id="setups-title">Idées pour votre setup</h2></div>
    <a class="shop-text-link" href="/produits">Voir les idées <span aria-hidden="true">↗</span></a>
  </div>
  <div class="shop-setup-grid">
    <?php foreach ($ideesSetup as $idee): ?>
      <?php $src = $fichierImage($idee['image']); ?>
      <a class="shop-setup-card" href="/produits?q=<?= rawurlencode($idee['recherche']) ?>">
        <?php if ($src !== ''): ?><img src="<?= echapper($src) ?>" alt="" loading="lazy"><?php endif; ?>
        <span class="shop-setup-overlay"></span>
        <span class="shop-setup-meta"><strong><?= echapper($idee['titre']) ?></strong><small><?= (int)$idee['articles'] ?> idées produits</small></span>
        <span class="shop-setup-arrow" aria-hidden="true">↗</span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section class="shop-deal-banner" aria-label="Promotions SmartTech">
  <div class="shop-deal-card">
    <div class="shop-deal-copy">
      <p class="shop-eyebrow">AVANTAGES SMARTTECH</p>
      <h2>Offres exclusives SmartTech</h2>
      <p>Des bons plans sur le matériel qui fait la différence.</p>
      <a href="/produits?tri=prix&amp;ordre=asc" class="shop-button shop-button-white">Voir les promos <span aria-hidden="true">↗</span></a>
    </div>
    <span class="shop-gift-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 10h18v11H3zM2 6h20v4H2zM12 6v15M12 6H8.5a2.5 2.5 0 1 1 2.3-3.5L12 6Zm0 0h3.5a2.5 2.5 0 1 0-2.3-3.5L12 6Z" /></svg></span>
  </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>
