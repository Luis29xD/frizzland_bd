<?php
require "includes/conexion.php";
require "includes/funciones.php";


$sabor = $_GET["sabor"] ?? "";

if ($sabor !== "" && in_array($sabor, SABORES)) {

    $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE sabor = :sabor ORDER BY id DESC");
    $stmt->execute([":sabor" => $sabor]);
    $pedidos = $stmt->fetchAll();

} else {

    $sabor = "";    // por si escribieron un sabor inventado en la dirección

  
    $pedidos = $pdo->query("SELECT * FROM pedidos ORDER BY id DESC")->fetchAll();
}


$totalVendido = 0;
foreach ($pedidos as $p) {
    $totalVendido = $totalVendido + $p["total"];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Frizzland - Pedidos</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

  <div class="tarjeta ancha">
    <h1>🍦 Frizzland</h1>
    <h2>Pedidos guardados en MySQL</h2>

    <!-- Avisos que dejan las otras páginas con ?ok=1, ?editado=1, ?eliminado=1 -->
    <?php if (isset($_GET["ok"])): ?>
      <p class="aviso-ok">Pedido guardado correctamente.</p>
    <?php elseif (isset($_GET["editado"])): ?>
      <p class="aviso-ok">Pedido actualizado correctamente.</p>
    <?php elseif (isset($_GET["eliminado"])): ?>
      <p class="aviso-ok">Pedido eliminado correctamente.</p>
    <?php endif; ?>

    <!-- Filtro por sabor (GET) -->
    <form method="get" class="filtro">
      <label for="f-sabor">Filtrar por sabor:</label>
      <select id="f-sabor" name="sabor">
        <option value="">Todos</option>
        <?php foreach (SABORES as $s): ?>
          <option value="<?= $s ?>" <?= ($s === $sabor) ? "selected" : "" ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="chico">Filtrar</button>
    </form>

    <?php if (count($pedidos) === 0): ?>

      <p class="subtitulo">No hay pedidos para mostrar.</p>

    <?php else: ?>

      <p class="subtitulo">
        <?= count($pedidos) ?> pedido(s) · Total vendido: $<?= number_format($totalVendido, 2) ?>
      </p>

      <div class="tabla-scroll">
      <table>
        <thead>
          <tr>
            <th>#</th><th>Cliente</th><th>Correo</th><th>Sabor</th>
            <th>Cant.</th><th>Entrega</th><th>Total</th><th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pedidos as $p): ?>
            <tr>
              <td><?= (int) $p["id"] ?></td>
             
              <td><?= htmlspecialchars($p["nombre"]) ?></td>
              <td><?= htmlspecialchars($p["correo"]) ?></td>
              <td><?= htmlspecialchars($p["sabor"]) ?></td>
              <td><?= (int) $p["cantidad"] ?></td>
              <td><?= htmlspecialchars($p["entrega"]) ?></td>
              <td>$<?= number_format($p["total"], 2) ?></td>
              <td class="acciones">
                <!-- El id viaja en la dirección: editar.php?id=3 -->
                <a href="editar.php?id=<?= (int) $p["id"] ?>">Editar</a>
                <a href="eliminar.php?id=<?= (int) $p["id"] ?>" class="rojo">Eliminar</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      </div>

    <?php endif; ?>

    <a class="boton" href="nuevo.php"> Nuevo pedido</a>
  </div>

</body>
</html>
