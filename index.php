<?php
// Carreguem Composer abans de la sessió perquè pugui reconstruir objectes serialitzats.
require_once __DIR__ . '/vendor/autoload.php';
use App\Data\DataGenerator;
use App\Exceptions\MaterialNoDisponibleException;
session_start();
// La pàgina reset elimina les dades guardades i redirigeix a una sessió nova.
if (($_GET['page'] ?? '') === 'reset') { session_destroy(); header('Location: index.php'); exit; }
// La biblioteca es genera només la primera vegada i després es recupera de la sessió.
if (!isset($_SESSION['biblioteca'])) $_SESSION['biblioteca'] = DataGenerator::crear();
$biblioteca = $_SESSION['biblioteca'];
$page = $_GET['page'] ?? 'inici';
try {
    // El router central envia cada valor de page a la vista corresponent.
    $vista = match ($page) {
        'inici' => 'inici.php', 'materials' => 'materials.php', 'material' => 'material.php',
        'usuaris' => 'usuaris.php', 'usuari' => 'usuari.php', 'prestec', 'retorn', 'reserva' => 'accio.php',
        'prestecs' => 'prestecs.php', 'reserves' => 'reserves.php', 'estadistiques' => 'estadistiques.php',
        'auditoria' => 'auditoria.php', 'demo_magic' => 'demo_magic.php', 'demo_serialization' => 'demo_serialization.php',
        'demo_exceptions' => 'demo_exceptions.php', 'demo_autoload' => 'demo_autoload.php',
        default => '404.php'
    };
    require __DIR__ . '/views/' . $vista;
    $_SESSION['biblioteca'] = $biblioteca;
// Les excepcions conegudes es mostren com a missatges i no com errors fatals.
} catch (MaterialNoDisponibleException $e) { $error = (string)$e; require __DIR__ . '/views/error.php';
} catch (\Exception $e) { $error = $e->getMessage(); require __DIR__ . '/views/error.php'; }
