<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$tema = isset($_COOKIE['tema']) && in_array($_COOKIE['tema'], ['claro','oscuro'], true)
    ? $_COOKIE['tema']
    : 'claro';


$totalCarrito = 0;
if (isset($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $cant = isset($item['cantidad']) && is_numeric($item['cantidad']) ? (int)$item['cantidad'] : 0;
        $totalCarrito += $cant;
    }
}


$verSessionId = false; 

?>
<!DOCTYPE html>
<html lang="es" data-tema="<?= htmlspecialchars($tema) ?>">
<head>
    <meta charset="UTF-8">
    <title>PokeStore</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <nav>
        <a href="index.php">Inicio</a> |
        <a href="catalogo.php">Catálogo</a> |
        <a href="carrito.php">Carrito (<?= (int)$totalCarrito ?>)</a> |
        <a href="preferencias.php">Preferencias</a> |
        <a href="cerrar_sesion.php">Cerrar sesión</a>
    </nav>
    <p>
        <?php if (isset($_SESSION['usuario']) && $_SESSION['usuario'] !== ''): ?>
            Conectado como <strong><?= htmlspecialchars($_SESSION['usuario']) ?></strong>
        <?php else: ?>
            No has iniciado sesión
        <?php endif; ?>
        <?php if ($verSessionId): ?>
            — Sesión: <code><?= htmlspecialchars(session_id()) ?></code>
        <?php endif; ?>
    </p>
    <hr>
</header>
