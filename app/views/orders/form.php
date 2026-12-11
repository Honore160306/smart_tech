<?php
$clients = $clients ?? [];
$produits = $produits ?? [];
$idCustomer = $idCustomer ?? '';
$lignesSaisies = $lignesSaisies ?? [['id_product' => '', 'quantite' => 1]];
$erreurs = $erreurs ?? ['id_customer' => '', 'lignes' => ''];
$globalError = $globalError ?? '';
require __DIR__ . '/../partials/header.php';
?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/accueil">Accueil</a></li>
    <li class="breadcrumb-item"><a href="/commandes">Commandes</a></li>
    <li class="breadcrumb-item active" aria-current="page">Nouvelle commande</li>
  </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Nouvelle commande</h1>
  <a href="/commandes" class="btn btn-outline-secondary btn-sm">Retour à la liste</a>
</div>

<?php if ($globalError !== ''): ?>
  <div class="alert alert-danger"><?= echapper($globalError) ?></div>
<?php endif; ?>

<div class="card shadow-sm">
  <div class="card-body">
    <form method="post" action="/commandes/nouvelle" novalidate
          onsubmit="const b=this.querySelector('button[type=submit]'); b.disabled=true; b.textContent='Enregistrement...';">
      <div class="mb-3">
        <label for="id_customer" class="form-label">Client <span class="text-danger">*</span></label>
        <select id="id_customer" name="id_customer"
                class="form-select <?= classeInvalide($erreurs, 'id_customer') ?>" required>
          <option value="">-- Choisir un client --</option>
          <?php foreach ($clients as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= ((string)$idCustomer === (string)$c['id']) ? 'selected' : '' ?>>
              <?= echapper($c['prenom'] . ' ' . $c['nom']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <div class="invalid-feedback"><?= echapper($erreurs['id_customer'] ?? '') ?></div>
      </div>

      <h2 class="h6 mb-2">Produits de la commande <span class="text-danger">*</span></h2>
      <div id="lignes-container">
        <?php foreach ($lignesSaisies as $ligne): ?>
          <div class="row g-2 mb-2 align-items-center ligne-commande">
            <div class="col-md-7">
              <select name="produits[]" class="form-select <?= ($erreurs['lignes'] !== '') ? 'is-invalid' : '' ?>">
                <option value="">-- Choisir un produit --</option>
                <?php foreach ($produits as $p): ?>
                  <option value="<?= (int)$p['id'] ?>" <?= ((string)$ligne['id_product'] === (string)$p['id']) ? 'selected' : '' ?>>
                    <?= echapper($p['nom']) ?> (<?= echapper(formaterPrix($p['prix'])) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <input type="number" name="quantites[]" class="form-control <?= ($erreurs['lignes'] !== '') ? 'is-invalid' : '' ?>" min="1" value="<?= echapper($ligne['quantite']) ?>" placeholder="Quantité">
            </div>
            <div class="col-md-2">
              <button type="button" class="btn btn-outline-danger w-100" onclick="supprimerLigne(this)">Retirer</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <?php if (($erreurs['lignes'] ?? '') !== ''): ?>
        <div class="text-danger small mb-2"><?= echapper($erreurs['lignes']) ?></div>
      <?php endif; ?>

      <div class="mb-3">
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="ajouterLigne()">+ Ajouter un produit</button>
      </div>

      <button type="submit" class="btn btn-primary">Créer la commande</button>
    </form>
  </div>
</div>

<script>
function ajouterLigne() {
  const conteneur = document.getElementById('lignes-container');
  const modele = conteneur.querySelector('.ligne-commande').cloneNode(true);
  modele.querySelector('select').value = '';
  modele.querySelector('input').value = 1;
  conteneur.appendChild(modele);
}
function supprimerLigne(btn) {
  const lignes = document.querySelectorAll('.ligne-commande');
  if (lignes.length > 1) {
    btn.closest('.ligne-commande').remove();
  }
}
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
