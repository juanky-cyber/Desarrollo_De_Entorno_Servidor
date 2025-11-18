<?php
session_start();
if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"] === "") {
    header("Location: index.php");
    exit();
}

require __DIR__ . "/includes/datos.php";
$cartas = pokestore_catalogo();

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    http_response_code(400);
    echo "Parámetro 'id' inválido.";
    exit();
}
$id = (int) $_GET["id"];
if (!isset($cartas[$id])) {
    http_response_code(404);
    echo "No existe una carta con el id indicado.";
    exit();
}

$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idPost = isset($_POST["id"]) && is_numeric($_POST["id"]) ? (int)$_POST["id"] : null;
    if ($idPost === null || !isset($cartas[$idPost])) {
        $mensaje = "No se pudo añadir al carrito: id inválido.";
    } else {
        if (!isset($_SESSION["carrito"]) || !is_array($_SESSION["carrito"])) {
            $_SESSION["carrito"] = [];
        }
        $encontrada = false;
        foreach ($_SESSION["carrito"] as &$item) {
            if ((int)$item["id"] === $idPost) {
                $item["cantidad"] = (int)($item["cantidad"] ?? 0) + 1;
                $encontrada = true;
                break;
            }
        }
        unset($item);
        if (!$encontrada) {
            $_SESSION["carrito"][] = [
                "id" => $idPost,
                "nombre" => $cartas[$idPost]["nombre"],
                "tipo" => $cartas[$idPost]["tipo"],
                "precio" => $cartas[$idPost]["precio"],
                "descripcion" => $cartas[$idPost]["descripcion"],
                "cantidad" => 1
            ];
        }
        $mensaje = "‘" . htmlspecialchars($cartas[$idPost]["nombre"]) . "’ se añadió al carrito.";
        $id = $idPost;
    }
}

$carta = $cartas[$id];

$src = isset($carta['imagen']) ? (string)$carta['imagen'] : '';
if ($src === '' || !file_exists(__DIR__ . '/' . $src)) {
    $src = 'img/placeholder.png'; 
}

$imgDir  = dirname($src);
$imgFile = basename($src);
$srcUrl  = ($imgDir === '.' ? '' : $imgDir . '/') . rawurlencode($imgFile);

require __DIR__ . "/includes/header.php";
?>
<main>
    <h1>Detalle de Carta</h1>

    <?php if ($mensaje !== ""): ?>
        <p style="color:green;"><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <p style="text-align:center;margin:0 0 12px;">
        <img
            src="<?= htmlspecialchars($srcUrl) ?>"
            alt="Carta de <?= htmlspecialchars($carta['nombre']) ?>"
            loading="lazy" decoding="async"
            style="max-width:320px;width:100%;height:auto;border-radius:10px;">
    </p>

    <h2><?= htmlspecialchars($carta["nombre"]) ?></h2>
    <p><strong>Tipo:</strong> <?= htmlspecialchars($carta["tipo"]) ?></p>
    <p><strong>Precio:</strong> <?= number_format((float)$carta["precio"], 2) ?> €</p>
    <p><strong>Descripción:</strong> <?= htmlspecialchars($carta["descripcion"]) ?></p>

    <form method="POST" action="detalle.php?id=<?= (int)$id ?>">
        <input type="hidden" name="id" value="<?= (int)$id ?>">
        <button type="submit">Añadir al carrito</button>
    </form>

    <p><a href="catalogo.php">⬅ Volver al catálogo</a></p>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
