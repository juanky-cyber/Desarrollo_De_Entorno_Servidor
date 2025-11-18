<?php
session_start();
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"] === "") {
    header("Location: index.php");
    exit();
}


$info = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["vaciar"]) ) {
    $_SESSION["carrito"] = [];
    $info = "Carrito vaciado correctamente.";
}


$total = 0.0;
$carrito = isset($_SESSION["carrito"]) && is_array($_SESSION["carrito"]) ? $_SESSION["carrito"] : [];
foreach ($carrito as $item) {
    $precio = isset($item["precio"]) ? (float)$item["precio"] : 0.0;
    $cant   = isset($item["cantidad"]) ? (int)$item["cantidad"] : 0;
    $total += $precio * $cant;
}

require __DIR__ . "/includes/header.php";
?>
<main>
    <h1>Carrito de la compra</h1>

    <?php if ($info !== ""): ?>
        <p style="color:green;"><?= htmlspecialchars($info) ?></p>
    <?php endif; ?>

    <?php if (empty($carrito)): ?>
        <p>Tu carrito está vacío.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($carrito as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item["nombre"] ?? "") ?></td>
                    <td><?= htmlspecialchars($item["tipo"] ?? "") ?></td>
                    <td><?= number_format((float)($item["precio"] ?? 0), 2) ?> €</td>
                    <td><?= (int)($item["cantidad"] ?? 0) ?></td>
                    <td><?= number_format(((float)($item["precio"] ?? 0) * (int)($item["cantidad"] ?? 0)), 2) ?> €</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <p><strong>Total:</strong> <?= number_format($total, 2) ?> €</p>

        <form method="POST" action="carrito.php">
            <input type="hidden" name="vaciar" value="1">
            <button type="submit">Vaciar carrito</button>
        </form>
    <?php endif; ?>

    <p><a href="catalogo.php">⬅ Seguir comprando</a></p>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
