<?php
// El dashboard resumeix els valors simples de les estadístiques generals.
require '_header.php';
$s = $biblioteca->obtenirEstadistiques();
?>
<h1>Biblioteca Digital</h1><p>Sistema de gestió de materials, usuaris i préstecs.</p><?php foreach ($s as $k => $v): if (is_scalar($v)): ?><div class="card"><b><?= htmlspecialchars((string)$k) ?></b><br><?= htmlspecialchars((string)$v) ?></div><?php endif; endforeach; ?><?php require '_footer.php'; ?>
