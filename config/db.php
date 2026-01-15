<?php
/**
 * Archivo de Configuración - Base de Datos
 * 
 * IMPORTANTE: Actualiza estos valores con tus credenciales reales
 */

// Configuración de conexión a MySQL
$servidor = "localhost";          // Host del servidor MySQL
$usuario = "root";                // Usuario de MySQL
$password = "";                   // Contraseña de MySQL (vacío por defecto en XAMPP)
$baseDatos = "db_restaurant";     // Nombre de la base de datos

// Intentar establecer conexión
$conexion = mysqli_connect($servidor, $usuario, $password, $baseDatos);

// Verificar si la conexión fue exitosa
if (!$conexion) {
    // Error de conexión
    die("❌ Error de conexión a la base de datos: " . mysqli_connect_error());
}

// Establecer juego de caracteres UTF-8
mysqli_set_charset($conexion, "utf8mb4");

// Si llegas aquí, la conexión fue exitosa
// echo "✓ Conectado a la base de datos exitosamente";

?>