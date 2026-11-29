<?php
// Mostrem només les classes del namespace App per veure què ha carregat Composer.
require '_header.php';
?>
<h1>Classes carregades</h1><pre><?php $classes = array_filter(get_declared_classes(), fn($c) => str_starts_with($c, 'App\\')); echo htmlspecialchars(implode("\n", $classes)); ?></pre><?php require '_footer.php'; ?>
