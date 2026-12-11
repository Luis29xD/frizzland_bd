<?php
/* ============================================================
   INCLUDES/FUNCIONES.PHP — LO QUE COMPARTEN VARIAS PÁGINAS
   ============================================================
   Aquí guardamos las reglas de la paletería y la validación de un
   pedido. La necesitan guardar.php y editar.php; en lugar de copiar
   el código dos veces, lo escribimos aquí y lo pedimos con require.
   ============================================================ */

const PRECIO_PALETA = 18;
const SABORES  = ["Fresa", "Mango con chile", "Limón", "Coco", "Chocolate"];
const ENTREGAS = ["Mostrador", "Domicilio"];


function calcularTotal($cantidad) {
    return $cantidad * PRECIO_PALETA;
}


function validarPedido($nombre, $correo, $sabor, $cantidad, $entrega) {
    $errores = [];

    if (mb_strlen($nombre) < 3) {
        $errores[] = "El nombre debe tener al menos 3 letras.";
    }
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Escribe un correo válido, por ejemplo ana@correo.com.";
    }
    if (!in_array($sabor, SABORES)) {
        $errores[] = "Elige un sabor de la lista.";
    }
    if (!ctype_digit($cantidad) || $cantidad < 1 || $cantidad > 24) {
        $errores[] = "La cantidad debe ser un número entero entre 1 y 24.";
    }
    if (!in_array($entrega, ENTREGAS)) {
        $errores[] = "Elige cómo quieres recibir tu pedido.";
    }

    return $errores;
}
