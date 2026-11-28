<?php
// Escapem el missatge abans de mostrar-lo perquè es tracta de contingut dinàmic.
require '_header.php';
?>
<div class="error"><h1>Operació no disponible</h1><p><?= htmlspecialchars($error) ?></p></div><?php require '_footer.php'; ?>
