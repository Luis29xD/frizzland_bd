<?php

require "includes/funciones.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Frizzland - Nuevo pedido</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

  <div class="tarjeta">
    <h1>🍦 Frizzland</h1>
    <p class="subtitulo">Nuevo pedido</p>

    <form action="guardar.php" method="post">

      <label for="nombre">Tu nombre</label>
      <input type="text" id="nombre" name="nombre" placeholder="Ejemplo:Esme Delgado" required>

      <label for="correo">Correo electrónico</label>
      <input type="email" id="correo" name="correo" placeholder="tucorreo@ejemplo.com" required>

      <label for="sabor">Sabor</label>
      <select id="sabor" name="sabor">
        <?php foreach (SABORES as $s): ?>
          <option value="<?= $s ?>"><?= $s ?></option>
        <?php endforeach; ?>
      </select>

      <label for="cantidad">¿Cuántas paletas? (1 a 24)</label>
      <input type="number" id="cantidad" name="cantidad" min="1" max="24" required>

      <p class="titulo-grupo">¿Cómo lo quieres recibir?</p>
      <label class="opcion"><input type="radio" name="entrega" value="Mostrador"> Lo recojo en el mostrador</label>
      <label class="opcion"><input type="radio" name="entrega" value="Domicilio"> A domicilio</label>

      <button type="submit">Guardar pedido</button>
    </form>

    <a class="boton secundario" href="lista.php">Ver todos los pedidos</a>
  </div>

</body>
</html>
