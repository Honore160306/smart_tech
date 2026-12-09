<?php
$pg = $pagination ?? null;
$pgBaseUrl = $paginationBaseUrl ?? '/';
$pgParams = $paginationParams ?? [];

if ($pg && ($pg['total'] ?? 0) > 0):
  $pgTotal = (int)$pg['total'];
  $pgPage = (int)$pg['page'];
  $pgParPage = (int)$pg['parPage'];
  $pgTotalPages = (int)$pg['totalPages'];
  $pgDebut = (($pgPage - 1) * $pgParPage) + 1;
  $pgFin = min($pgTotal, $pgPage * $pgParPage);

  $urlPage = function ($p) use ($pgBaseUrl, $pgParams) {
    return construireUrlListe($pgBaseUrl, array_merge($pgParams, ['page' => (int)$p]));
  };
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
  <div class="small text-muted">
    Affichage <?= $pgDebut ?>–<?= $pgFin ?> sur <?= $pgTotal ?> élément(s) (Page <?= $pgPage ?> / <?= $pgTotalPages ?>)
  </div>
  <nav aria-label="Pagination">
    <ul class="pagination pagination-sm mb-0">
      <li class="page-item <?= ($pgPage <= 1) ? 'disabled' : '' ?>">
        <?php if ($pgPage <= 1): ?>
          <span class="page-link">Précédent</span>
        <?php else: ?>
          <a class="page-link" href="<?= echapper($urlPage($pgPage - 1)) ?>">Précédent</a>
        <?php endif; ?>
      </li>

      <?php for ($i = 1; $i <= $pgTotalPages; $i++): ?>
        <?php if ($pgTotalPages <= 7 || $i === 1 || $i === $pgTotalPages || abs($i - $pgPage) <= 1): ?>
          <li class="page-item <?= ($i === $pgPage) ? 'active' : '' ?>">
            <a class="page-link" href="<?= echapper($urlPage($i)) ?>"><?= $i ?></a>
          </li>
        <?php elseif ($i === 2 && $pgPage > 3): ?>
          <li class="page-item disabled"><span class="page-link">…</span></li>
        <?php elseif ($i === $pgTotalPages - 1 && $pgPage < $pgTotalPages - 2): ?>
          <li class="page-item disabled"><span class="page-link">…</span></li>
        <?php endif; ?>
      <?php endfor; ?>

      <li class="page-item <?= ($pgPage >= $pgTotalPages) ? 'disabled' : '' ?>">
        <?php if ($pgPage >= $pgTotalPages): ?>
          <span class="page-link">Suivant</span>
        <?php else: ?>
          <a class="page-link" href="<?= echapper($urlPage($pgPage + 1)) ?>">Suivant</a>
        <?php endif; ?>
      </li>
    </ul>
  </nav>
</div>
<?php endif; ?>
