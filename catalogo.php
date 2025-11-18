<?php
session_start();
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"] === "") {
    header("Location: index.php");
    exit();
}

require __DIR__ . "/includes/datos.php";
$cartas = pokestore_catalogo();


if (isset($_GET["id"])) {
    if (!is_numeric($_GET["id"]) || !isset($cartas[(int)$_GET["id"]])) {
        $aviso = "El parámetro 'id' recibido no es válido.";
    }
}

require __DIR__ . "/includes/header.php";
?>
<main>
    <h1>Catálogo de Cartas Pokémon</h1>
    <?php if (!empty($aviso ?? "")): ?>
        <p style="color:orange;"><?= htmlspecialchars($aviso) ?></p>
    <?php endif; ?>

    <ul>
        <?php foreach ($cartas as $id => $carta): ?>
            <li>
                <strong><?= htmlspecialchars($carta["nombre"]) ?></strong>
                (<?= htmlspecialchars($carta["tipo"]) ?>) —
                <?= number_format((float)$carta["precio"], 2) ?> €
                <br>
                <a href="detalle.php?id=<?= (int)$id ?>">Ver detalles</a>
            </li>
            <hr>
        <?php endforeach; ?>
    </ul>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
