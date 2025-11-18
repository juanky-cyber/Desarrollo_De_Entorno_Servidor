<?php
session_start();

$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
}
session_destroy();

require __DIR__ . "/includes/header.php";
?>
<main>
    <h1>Hasta pronto 👋</h1>
    <p>Tu sesión ha sido cerrada y el carrito vaciado.</p>
    <p><a href="index.php">Volver al inicio</a></p>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>

