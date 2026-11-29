<?php
// En serialitzar l'usuari, __sleep exclou les notificacions temporals.
require '_header.php';
$u = $biblioteca->getUsuaris()[0];
$u->afegirNotificacio('Missatge temporal');
$serialitzat = serialize($u);
$recuperat = unserialize($serialitzat);
?>
<h1>Serialització</h1><pre><?= htmlspecialchars($serialitzat) ?></pre><p>Notificacions després de wakeup: <?= count($recuperat->obtenirNotificacions()) ?></p><?php require '_footer.php'; ?>
