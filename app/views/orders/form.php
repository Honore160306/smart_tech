<?php require __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Nouvelle commande</h1>
  <a href="/commandes" class="btn btn-outline-secondary btn-sm">Retour à la liste</a>
</div>

<?php if (!empty($erreur)): ?>
  <div class="alert alert-danger"><?= echapper($erreur) ?></div>
<?php endif; ?>

<div class="card shadow-sm">
  <div class="card-body">
    <form method="post" action="/commandes/nouvelle" onsubmit="const b=this.querySelector('button[type=submit]'); b.disabled=true; b.textContent='Enregistrement...';">
      <div class="mb-3">
        <label for="id_customer" class="form-label">Client</label>
        <select id="id_customer" name="id_customer" class="form-select" required>
          <option value="">-- Choisir un client --</option>
          <?php foreach ($clients as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= ((string)$idCustomer === (string)$c['id']) ? 'selected' : '' ?>>
              <?= echapper($c['prenom'] . ' ' . $c['nom']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <h2 class="h6 mb-2">Produits de la commande</h2>
      <div id="lignes-container">
        <?php foreach ($lignesSaisies as $ligne): ?>
          <div class="row g-2 mb-2 align-items-center ligne-commande">
            <div class="col-md-7">
              <select name="produits[]" class="form-select">
                <option value="">-- Choisir un produit --</option>
                <?php foreach ($produits as $p): ?>
                  <option value="<?= (int)$p['id'] ?>" <?= ((string)$ligne['id_product'] === (string)$p['id']) ? 'selected' : '' ?>>
                    <?= echapper($p['nom']) ?> (<?= echapper(formaterPrix($p['prix'])) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <input type="number" name="quantites[]" class="form-control" min="1" value="<?= (int)$ligne['quantite'] ?>" placeholder="Quantité">
            </div>
            <div class="col-md-2">
              <button type="button" class="btn btn-outline-danger w-100" onclick="supprimerLigne(this)">Retirer</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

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
