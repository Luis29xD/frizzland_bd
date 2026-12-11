<?php


require "includes/conexion.php";     // nos da la variable $pdo
require "includes/funciones.php";    // nos da validarPedido() y calcularTotal()

$llegoPorPost = ($_SERVER["REQUEST_METHOD"] === "POST");
$errores = [];

if ($llegoPorPost) {

    
    $nombre   = trim($_POST["nombre"]   ?? "");
    $correo   = trim($_POST["correo"]   ?? "");
    $sabor    = trim($_POST["sabor"]    ?? "");
    $cantidad = trim($_POST["cantidad"] ?? "");
    $entrega  = trim($_POST["entrega"]  ?? "");

    
    $errores = validarPedido($nombre, $correo, $sabor, $cantidad, $entrega);

    
    if (count($errores) === 0) {

        
        $cantidad = (int) $cantidad;
        $total    = calcularTotal($cantidad);

          $sql = "INSERT INTO pedidos (nombre, correo, sabor, cantidad, entrega, total)
                VALUES (:nombre, :correo, :sabor, :cantidad, :entrega, :total)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":nombre"   => $nombre,
            ":correo"   => $correo,
            ":sabor"    => $sabor,
            ":cantidad" => $cantidad,
            ":entrega"  => $entrega,
            ":total"    => $total,
        ]);

         header("Location: lista.php?ok=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Frizzland - Guardar pedido</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

  <div class="tarjeta">
    <h1>🍦 Frizzland</h1>

<?php if (!$llegoPorPost): ?>

    <h2>No recibimos ningún pedido</h2>
    <p class="subtitulo">Esta página solo funciona cuando se envía el formulario.</p>
    <a class="boton" href="nuevo.php">Ir al formulario</a>

<?php else: ?>

  
    <h2 class="titulo-error">Revisa tu pedido</h2>
    <p>Encontramos <?= count($errores) ?> problema(s):</p>
    <ul class="caja-errores">
      <?php foreach ($errores as $error): ?>
        <li><?= $error ?></li>
      <?php endforeach; ?>
    </ul>
    <a class="boton" href="nuevo.php">&larr; Volver al formulario</a>

<?php endif; ?>

  </div>

</body>
</html>
