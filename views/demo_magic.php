<?php
// La pàgina demostra __toString, els getters de __call i l'accés controlat de __get/__set.
require '_header.php';
$u = $biblioteca->getUsuaris()[0];
?>
<h1>Mètodes màgics</h1><p><?= htmlspecialchars((string)$u) ?></p><p>getLlibres(): <?= count($biblioteca->getLlibres()) ?></p><p>__get nom: <?= htmlspecialchars($u->nom) ?></p><?php try { $u->nom = 'No permès'; } catch (\Exception $e) { echo '<p>__set: ' . htmlspecialchars($e->getMessage()) . '</p>'; } require '_footer.php'; ?>
