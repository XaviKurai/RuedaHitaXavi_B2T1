<?php
// Aquesta vista executa l'acció demanada pel router i després en mostra el resultat.
$action = $_GET['page'] ?? '';
$resultat = '';
$perfilUsuariId = null;

if ($action === 'prestec') {
    $prestec = $biblioteca->prestarMaterial(
        (int)($_GET['material_id'] ?? 0),
        (int)($_GET['usuari_id'] ?? 0)
    );
    $resultat = 'Préstec realitzat: ' . $prestec->getMaterial()->getTitol()
        . ' prestat a ' . $prestec->getUsuari()->getNom() . '.';
    $perfilUsuariId = $prestec->getUsuari()->getId();
} elseif ($action === 'retorn') {
    $multa = $biblioteca->retornarMaterial((int)($_GET['material_id'] ?? 0));
    $resultat = 'Material retornat. Multa: ' . number_format($multa, 2) . ' €';
} else {
    // Les altres accions d'aquest router corresponen a crear una reserva.
    $creada = $biblioteca->reservarMaterial(
        (int)($_GET['material_id'] ?? 0),
        (int)($_GET['usuari_id'] ?? 0)
    );
    $resultat = $creada ? 'Reserva creada.' : 'Reserva no creada.';
}
require '_header.php';
?>
<h1>Operació realitzada</h1>
<p><?= htmlspecialchars($resultat) ?></p>
<?php if ($perfilUsuariId !== null): ?>
    <p><a href="index.php?page=usuari&id=<?= $perfilUsuariId ?>">Veure el perfil de l'usuari i els seus préstecs</a></p>
<?php endif; ?>
<p><a href="index.php?page=materials">Tornar als materials</a></p>
<?php require '_footer.php'; ?>
