<?php
// L'ID ve de la URL; si no existeix, acabem la vista després de mostrar el missatge.
require '_header.php';
$m = $biblioteca->cercarPerId((int)($_GET['id'] ?? 0));
if (!$m) { echo '<h1>Material no trobat</h1>'; require '_footer.php'; return; }
?>
<?php $historial = $m->obtenirHistorial(); ?>
<h1>Detall</h1>
<p><?= htmlspecialchars((string)$m) ?></p>
<ul>
    <li>Autor: <?= htmlspecialchars($m->getAutor()) ?></li>
    <li>Tipus: <?= htmlspecialchars($m->getTipus()) ?></li>
    <?php if ($m instanceof \App\Models\DVD): ?>
        <li>Duració: <?= htmlspecialchars($m->getDuracioFormatada()) ?></li>
    <?php endif; ?>
</ul>
<?php if ($m->isDisponible()): ?>
    <h2>Prestar aquest material</h2>
    <form action="index.php" method="get">
        <input type="hidden" name="page" value="prestec">
        <input type="hidden" name="material_id" value="<?= $m->getId() ?>">
        <label for="usuari_id">Usuari:</label>
        <select id="usuari_id" name="usuari_id" required>
            <?php foreach ($biblioteca->getUsuaris() as $usuari): ?>
                <option value="<?= $usuari->getId() ?>"><?= htmlspecialchars($usuari->getNom()) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Prestar</button>
    </form>
<?php else: ?>
    <p>Aquest material ja està prestat.</p>
<?php endif; ?>
<h2><?= $m instanceof \App\Interfaces\Reservable ? 'Reservar aquest material' : 'Comprovar si es pot reservar' ?></h2>
<?php if (!$m instanceof \App\Interfaces\Reservable): ?>
    <p>Aquest material no admet reserves. Pots provar l'operació per veure l'excepció corresponent.</p>
<?php endif; ?>
<form action="index.php" method="get">
    <input type="hidden" name="page" value="reserva">
    <input type="hidden" name="material_id" value="<?= $m->getId() ?>">
    <label for="usuari_reserva_id">Usuari:</label>
    <select id="usuari_reserva_id" name="usuari_id" required>
        <?php foreach ($biblioteca->getUsuaris() as $usuari): ?>
            <option value="<?= $usuari->getId() ?>"><?= htmlspecialchars($usuari->getNom()) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit"><?= $m instanceof \App\Interfaces\Reservable ? 'Reservar' : 'Provar reserva' ?></button>
</form>
<h2>Historial</h2>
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
<?php require '_footer.php'; ?>
