<?php

// Los 4 datos que necesita PHP para llamar a MySQL:
$host = "localhost";    // dónde vive MySQL (en tu propia computadora)
$bd   = "frizzland";    // el nombre de la base que creamos con frizzland.sql
$user = "root";         // el usuario de MySQL que trae XAMPP
$pass = "";             // XAMPP trae root SIN contraseña (solo sirve para practicar)

try {
    /* DSN (Data Source Name) = una sola línea que describe la conexión:
         mysql: el tipo de base de datos
         host=...;dbname=... dónde está y cuál base usar
         charset=utf8mb4  para que los acentos viajen bien */
    $dsn = "mysql:host=$host;dbname=$bd;charset=utf8mb4";

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

} catch (PDOException $e) {
    
    error_log("Error de conexión: " . $e->getMessage());
    die("No se pudo conectar a la base de datos. Revisa que MySQL esté encendido en XAMPP.");
}
