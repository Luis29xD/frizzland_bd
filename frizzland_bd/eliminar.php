<?php

require "includes/conexion.php";

// El id puede venir en la dirección (GET) o en el formulario (POST)
$id = (int) ($_POST["id"] ?? $_GET["id"] ?? 0);

// Buscamos el pedido 
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = :id");
$stmt->execute([":id" => $id]);
$pedido = $stmt->fetch();

if ($pedido !== false && $_SERVER["REQUEST_METHOD"] === "POST") {

    
    $stmt = $pdo->prepare("DELETE FROM pedidos WHERE id = :id");
    $stmt->execute([":id" => $id]);

    header("Location: lista.php?eliminado=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Frizzland - Eliminar pedido</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

  <div class="tarjeta">
    <h1>🍦 Frizzland</h1>

<?php if ($pedido === false): ?>

    <h2>Ese pedido no existe</h2>
    <p class="subtitulo">Puede que ya lo hayan eliminado.</p>
    <a class="boton" href="lista.php">Volver a la lista</a>

<?php else: ?>

    <h2 class="titulo-error">¿Eliminar este pedido?</h2>
    <p class="subtitulo">Esta acción no se puede deshacer.</p>

    <div class="fila"><span>Pedido</span><span>#<?= (int) $pedido["id"] ?></span></div>
    <div class="fila"><span>Cliente</span><span><?= htmlspecialchars($pedido["nombre"]) ?></span></div>
    <div class="fila"><span>Sabor</span><span><?= htmlspecialchars($pedido["sabor"]) ?></span></div>
    <div class="fila"><span>Cantidad</span><span><?= (int) $pedido["cantidad"] ?> paletas</span></div>
    <div class="fila total"><span>Total</span><span>$<?= number_format($pedido["total"], 2) ?></span></div>

    <!-- El id viaja escondido en el formulario -->
    <form method="post">
      <input type="hidden" name="id" value="<?= (int) $pedido["id"] ?>">
      <button type="submit" class="peligro">Sí, eliminar</button>
    </form>

    <a class="boton secundario" href="lista.php">No, volver a la lista</a>

<?php endif; ?>

  </div>

</body>
</html>
