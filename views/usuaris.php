<?php
// Mostrem les dades públiques de cada usuari i enllacem al seu perfil.
require '_header.php';
?>
<h1>Usuaris</h1><table><tr><th>ID</th><th>Nom</th><th>Email</th><th>Préstecs</th></tr><?php foreach ($biblioteca->getUsuaris() as $u): ?><tr><td><?= $u->getId() ?></td><td><a href="?page=usuari&id=<?= $u->getId() ?>"><?= htmlspecialchars($u->getNom()) ?></a></td><td><?= htmlspecialchars($u->getEmail()) ?></td><td><?= $u->getNumeroMaterialsPrestats() ?></td></tr><?php endforeach; ?></table><?php require '_footer.php'; ?>
