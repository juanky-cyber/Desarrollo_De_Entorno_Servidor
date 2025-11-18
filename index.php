<?php
session_start();

if (isset($_SESSION["usuario"]) && $_SESSION["usuario"] !== "") {
    header("Location: catalogo.php");
    exit();
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    if ($nombre === "") {
        $error = "Por favor, introduce tu nombre de entrenador Pokémon.";
    } else {
        $_SESSION["usuario"] = $nombre;
        header("Location: catalogo.php");
        exit();
    }
}

require __DIR__ . "/includes/header.php";
?>
<main>
    <h1>Inicio de sesión</h1>
    <p>Introduce tu nombre de entrenador Pokémon para acceder al catálogo.</p>

    <form method="POST" action="index.php" novalidate>
        <label>Nombre:
            <input type="text" name="nombre" required>
        </label>
        <button type="submit">Entrar</button>
    </form>

    <?php if ($error !== ""): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
