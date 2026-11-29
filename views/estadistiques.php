<?php
// Obtenim el resum una sola vegada i el reutilitzem a les targetes i la taula.
require '_header.php';
$estadistiques = $biblioteca->obtenirEstadistiques();
?>
<h1>Estadístiques</h1>
<div class="stats-grid">
    <div class="stat-card"><h3>Total materials</h3><span class="number"><?= $estadistiques['total'] ?></span></div>
    <div class="stat-card"><h3>Disponibles</h3><span class="number"><?= $estadistiques['disponibles'] ?></span></div>
    <div class="stat-card"><h3>Prestats</h3><span class="number"><?= $estadistiques['prestats'] ?></span></div>
    <div class="stat-card"><h3>Reservats</h3><span class="number"><?= $estadistiques['reservats'] ?></span></div>
    <div class="stat-card"><h3>Multes pendents</h3><span class="number"><?= number_format($estadistiques['multesPendents'], 2, ',', '.') ?> €</span></div>
</div>
<h2>Materials per tipus</h2>
<table>
    <tr><th>Tipus</th><th>Quantitat</th></tr>
    <?php foreach ($estadistiques['perTipus'] as $tipus => $quantitat): ?>
        <tr><td><?= htmlspecialchars($tipus) ?></td><td><?= $quantitat ?></td></tr>
    <?php endforeach; ?>
</table>
<?php require '_footer.php'; ?>
