<?php
// El paràmetre action canvia entre el resum dels préstecs actius i l'historial.
require '_header.php';
$u = $biblioteca->cercarUsuari((int)($_GET['id'] ?? 0));
?>
<h1>Perfil d'usuari</h1><?php if ($u): ?><p><?= htmlspecialchars((string)$u) ?></p><h2><?= ($_GET['action'] ?? '') === 'prestecs' ? 'Historial' : 'Préstecs actius' ?></h2><ul><?php foreach ($biblioteca->llistarPrestecsUsuari($u->getId()) as $p): ?><li><?= htmlspecialchars($p->getMaterial()->getTitol()) ?> - <?= $p->estaActiu() ? 'Actiu' : 'Retornat' ?></li><?php endforeach; ?></ul><?php else: ?><p>Usuari no trobat.</p><?php endif; ?><?php require '_footer.php'; ?>
