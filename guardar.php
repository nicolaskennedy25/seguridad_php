<?php
require "conexion.php";

/* =====================
   FUNCION LIMPIAR
===================== */
function limpiar($dato) {
    return htmlspecialchars(strip_tags(trim($dato)));
}

/* =====================
   RECIBIR DATOS
===================== */
$nombre   = limpiar($_POST['nombre'] ?? '');
$email    = limpiar($_POST['email'] ?? '');
$edad     = limpiar($_POST['edad'] ?? '');
$password = $_POST['password'] ?? '';

$errores = [];

/* =====================
   VALIDACIONES
===================== */

// Nombre
if (empty($nombre) || strlen($nombre) < 3) {
    $errores[] = "Nombre inválido";
}

// Email
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "Email inválido";
}

// Edad
if (!filter_var($edad, FILTER_VALIDATE_INT) || $edad < 1 || $edad > 120) {
    $errores[] = "Edad inválida";
}

// Password
if (strlen($password) < 6) {
    $errores[] = "Contraseña muy corta";
}

/* =====================
   MOSTRAR ERRORES
===================== */
if (!empty($errores)) {
    echo "<h3>Errores:</h3><ul>";
    foreach ($errores as $e) {
        echo "<li>" . htmlspecialchars($e) . "</li>";
    }
    echo "</ul>";
    exit;
}

/* =====================
   ENCRIPTAR PASSWORD
===================== */
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

/* =====================
   INSERT SEGURO (PDO)
===================== */
try {

    $sql = "INSERT INTO usuarios (nombre, email, edad, password)
            VALUES (:nombre, :email, :edad, :password)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nombre'   => $nombre,
        ':email'    => $email,
        ':edad'     => $edad,
        ':password' => $passwordHash
    ]);

    echo "<h2>Registro exitoso ✅</h2>";

} catch (PDOException $e) {

    // Error de duplicado (email)
    if ($e->getCode() == 23000) {
        echo "El correo ya existe ❌";
    } else {
        echo "Error al guardar 😢";
        error_log($e->getMessage());
    }
}