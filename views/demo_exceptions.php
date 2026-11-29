<?php
// Provem errors de material inexistent, usuari inexistent i material no disponible.
require '_header.php';
?>
<h1>Excepcions</h1><?php foreach ([[999, 1], [1, 999], [5, 1]] as $d): try { $biblioteca->prestarMaterial($d[0], $d[1]); echo '<p>Cap error</p>'; } catch (\Exception $e) { echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>'; } endforeach; ?><?php require '_footer.php'; ?>
