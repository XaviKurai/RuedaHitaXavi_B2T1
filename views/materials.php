<?php
// El filtre type és opcional: sense ell mostrem tots els materials.
require '_header.php';
$tipus = $_GET['type'] ?? '';
$materials = $tipus ? $biblioteca->llistarPerTipus($tipus) : $biblioteca->getMaterials();
?>
<h1>Materials</h1><p><a href="index.php?page=materials">Tots</a> | <a href="?page=materials&type=llibre">Llibres</a> | <a href="?page=materials&type=revista">Revistes</a> | <a href="?page=materials&type=dvd">DVDs</a></p><table><tr><th>ID</th><th>Tipus</th><th>Títol</th><th>Estat</th><th>Acció</th></tr><?php foreach ($materials as $m): ?><tr><td><?= $m->getId() ?></td><td><?= $m->getTipus() ?></td><td><?= htmlspecialchars($m->getTitol()) ?></td><td><?= $m->isDisponible() ? 'Disponible' : 'Prestat' ?></td><td><a href="?page=material&id=<?= $m->getId() ?>">Detall</a></td></tr><?php endforeach; ?></table><?php require '_footer.php'; ?>
