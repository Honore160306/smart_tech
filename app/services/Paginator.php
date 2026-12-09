<?php
class Paginator {

  public static function lirePage($valeur, $defaut = 1) {
    if ($valeur === null || !ctype_digit((string)$valeur)) {
      return (int)$defaut;
    }
    $page = (int)$valeur;
    return $page > 0 ? $page : (int)$defaut;
  }

  public static function paginer($total, $pageDemandee = 1, $parPage = 5) {
    $total = max(0, (int)$total);
    $parPage = max(1, (int)$parPage);
    $totalPages = max(1, (int)ceil($total / $parPage));
    $page = max(1, min((int)$pageDemandee, $totalPages));
    $offset = ($page - 1) * $parPage;

    return [
      'total' => $total,
      'page' => $page,
      'parPage' => $parPage,
      'totalPages' => $totalPages,
      'offset' => $offset,
    ];
  }
}
