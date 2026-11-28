<?php
// Aquesta taula només inclou préstecs actius; els dies negatius indiquen retard.
require '_header.php';
?>
<h1>Préstecs actius</h1><table><tr><th>Material</th><th>Usuari</th><th>Dies</th><th>Accions</th></tr><?php foreach ($biblioteca->llistarPrestecsActius() as $p): ?><tr><td><?= htmlspecialchars($p->getMaterial()->getTitol()) ?></td><td><?= htmlspecialchars($p->getUsuari()->getNom()) ?></td><td><?= $p->getDiesPendents() ?></td><td><a href="?page=retorn&material_id=<?= $p->getMaterial()->getId() ?>">Retornar</a></td></tr><?php endforeach; ?></table><?php require '_footer.php'; ?>
