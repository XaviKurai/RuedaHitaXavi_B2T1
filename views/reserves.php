<?php
// El llistat només retorna materials que implementen Reservable i tenen reserva activa.
require '_header.php';
?>
<h1>Reserves</h1><ul><?php foreach ($biblioteca->llistarReserves() as $m): ?><li>#<?= $m->getId() ?> <?= htmlspecialchars($m->getTitol()) ?> - <?= htmlspecialchars($m->getUsuariReserva() ?? '') ?></li><?php endforeach; ?></ul><?php require '_footer.php'; ?>
