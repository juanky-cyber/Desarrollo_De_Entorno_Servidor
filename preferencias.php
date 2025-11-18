<?php
session_start();

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tema = $_POST["tema"] ?? "";
    if (in_array($tema, ["claro", "oscuro"], true)) {
        // 7 días
        setcookie("tema", $tema, [
            "expires" => time() + (7 * 24 * 60 * 60),
            "path" => "/",
            "secure" => false,  
            "httponly" => false,
            "samesite" => "Lax"
        ]);
        $msg = "Preferencia de tema guardada: $tema.";
        header("Location: preferencias.php");
        exit();
    } else {
        $msg = "Valor de tema inválido.";
    }
}

$temaActual = isset($_COOKIE["tema"]) ? $_COOKIE["tema"] : "claro";

require __DIR__ . "/includes/header.php";
?>
<main>
    <h1>Preferencias de usuario</h1>

    <?php if ($msg !== ""): ?>
        <p><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>

    <form method="POST" action="preferencias.php">
        <fieldset>
            <legend>Elige tu tema</legend>
            <label>
                <input type="radio" name="tema" value="claro" <?= $temaActual === "claro" ? "checked" : "" ?>>
                Claro
            </label>
            <label>
                <input type="radio" name="tema" value="oscuro" <?= $temaActual === "oscuro" ? "checked" : "" ?>>
                Oscuro
            </label>
        </fieldset>
        <button type="submit">Guardar</button>
    </form>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
