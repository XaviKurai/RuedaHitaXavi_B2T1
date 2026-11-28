<?php
// Aquesta vista executa l'acció demanada pel router i després en mostra el resultat.
$action = $_GET['page'] ?? '';
if ($action === 'prestec') $resultat = $biblioteca->prestarMaterial((int)$_GET['material_id'], (int)$_GET['usuari_id']);
elseif ($action === 'retorn') $resultat = 'Multa: ' . number_format($biblioteca->retornarMaterial((int)$_GET['material_id']), 2) . ' €';
// Les accions restants d'aquest router corresponen a crear una reserva.
else $resultat = $biblioteca->reservarMaterial((int)$_GET['material_id'], (int)$_GET['usuari_id']) ? 'Reserva creada' : 'Reserva no creada';
require '_header.php'; ?><h1>Operació realitzada</h1><p><?= htmlspecialchars((string)$resultat) ?></p><p><a href="index.php">Tornar a l'inici</a></p><?php require '_footer.php'; ?>
