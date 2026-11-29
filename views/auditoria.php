<?php
// Recorrem els materials per consultar el seu historial d'accions individual.
require '_header.php';
?>
<h1>Auditoria</h1>
<?php foreach ($biblioteca->getMaterials() as $m): $historial = $m->obtenirHistorial(); ?>
    <h3><?= htmlspecialchars($m->getTitol()) ?></h3>
    <?php if ($historial): ?>
        <table>
            <tr><th>Data</th><th>Acció</th><th>Detalls</th></tr>
            <?php foreach ($historial as $accio): ?>
                <tr>
                    <td><?= htmlspecialchars($accio['data']) ?></td>
                    <td><?= htmlspecialchars($accio['accio']) ?></td>
                    <td><?= htmlspecialchars($accio['detalls']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Encara no hi ha accions registrades.</p>
    <?php endif; ?>
<?php endforeach; ?>
<?php require '_footer.php'; ?>
