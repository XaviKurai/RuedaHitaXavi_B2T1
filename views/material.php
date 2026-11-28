<?php
// L'ID ve de la URL; si no existeix, acabem la vista després de mostrar el missatge.
require '_header.php';
$m = $biblioteca->cercarPerId((int)($_GET['id'] ?? 0));
if (!$m) { echo '<h1>Material no trobat</h1>'; require '_footer.php'; return; }
?>
<h1>Detall</h1><p><?= htmlspecialchars((string)$m) ?></p><ul><li>Autor: <?= htmlspecialchars($m->getAutor()) ?></li><li>Tipus: <?= $m->getTipus() ?></li><?php if ($m instanceof \App\Models\DVD): ?><li>Duració: <?= $m->getDuracioFormatada() ?></li><?php endif; ?></ul><h2>Historial</h2><pre><?= htmlspecialchars(print_r($m->obtenirHistorial(), true)) ?></pre><?php require '_footer.php'; ?>
