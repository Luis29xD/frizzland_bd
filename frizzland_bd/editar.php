<?php

require "includes/conexion.php";
require "includes/funciones.php";


$id = (int) ($_GET["id"] ?? 0);


$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = :id");
$stmt->execute([":id" => $id]);
$pedido = $stmt->fetch();

$errores = [];

if ($pedido !== false) {

    // Valores iniciales del formulario: los que ya tiene el pedido en la base
    $nombre   = $pedido["nombre"];
    $correo   = $pedido["correo"];
    $sabor    = $pedido["sabor"];
    $cantidad = (string) $pedido["cantidad"];
    $entrega  = $pedido["entrega"];


    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // Lo que escribió el usuario reemplaza los valores iniciales
        $nombre   = trim($_POST["nombre"]   ?? "");
        $correo   = trim($_POST["correo"]   ?? "");
        $sabor    = trim($_POST["sabor"]    ?? "");
        $cantidad = trim($_POST["cantidad"] ?? "");
        $entrega  = trim($_POST["entrega"]  ?? "");

        $errores = validarPedido($nombre, $correo, $sabor, $cantidad, $entrega);

        if (count($errores) === 0) {

            $total = calcularTotal((int) $cantidad);

           
            $sql = "UPDATE pedidos
                    SET nombre = :nombre, correo = :correo, sabor = :sabor,
                        cantidad = :cantidad, entrega = :entrega, total = :total
                    WHERE id = :id";

            $pdo->prepare($sql)->execute([
                ":nombre"   => $nombre,
                ":correo"   => $correo,
                ":sabor"    => $sabor,
                ":cantidad" => (int) $cantidad,
                ":entrega"  => $entrega,
                ":total"    => $total,
                ":id"       => $id,
            ]);

            header("Location: lista.php?editado=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Frizzland - Editar pedido</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

  <div class="tarjeta">
    <h1>🍦 Frizzland</h1>

<?php if ($pedido === false): ?>

    <!-- fetch() devolvió false: ese id no existe -->
    <h2>Ese pedido no existe</h2>
    <p class="subtitulo">Puede que ya lo hayan eliminado.</p>
    <a class="boton" href="lista.php">Volver a la lista</a>

<?php else: ?>

    <p class="subtitulo">Editar pedido #<?= $id ?></p>

    <?php if (count($errores) > 0): ?>
      <ul class="caja-errores">
        <?php foreach ($errores as $error): ?>
          <li><?= $error ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post">

      <label for="nombre">Tu nombre</label>
      <!-- value="..." rellena el campo. htmlspecialchars también es necesario aquí dentro -->
      <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre) ?>" required>

      <label for="correo">Correo electrónico</label>
      <input type="email" id="correo" name="correo" value="<?= htmlspecialchars($correo) ?>" required>

      <label for="sabor">Sabor</label>
      <select id="sabor" name="sabor">
        <?php foreach (SABORES as $s): ?>
          <!-- selected deja marcado el sabor actual -->
          <option value="<?= $s ?>" <?= ($s === $sabor) ? "selected" : "" ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>

      <label for="cantidad">¿Cuántas paletas? (1 a 24)</label>
      <input type="number" id="cantidad" name="cantidad" min="1" max="24"
             value="<?= htmlspecialchars($cantidad) ?>" required>

      <p class="titulo-grupo">¿Cómo lo quieres recibir?</p>
      <?php foreach (ENTREGAS as $e): ?>
        <!-- checked deja marcado el radio actual -->
        <label class="opcion">
          <input type="radio" name="entrega" value="<?= $e ?>" <?= ($e === $entrega) ? "checked" : "" ?>>
          <?= $e === "Mostrador" ? "Lo recojo en el mostrador" : "A domicilio" ?>
        </label>
      <?php endforeach; ?>

      <button type="submit">Guardar cambios</button>
    </form>

    <a class="boton secundario" href="lista.php">Cancelar</a>

<?php endif; ?>

  </div>

</body>
</html>
