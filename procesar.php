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
    $errores[] = "El nombre debe tener al menos 3 caracteres";
}

// Email
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "Correo inválido";
}

// Edad
if (!filter_var($edad, FILTER_VALIDATE_INT) || $edad < 1 || $edad > 120) {
    $errores[] = "Edad inválida";
}

// Contraseña
if (strlen($password) < 6) {
    $errores[] = "La contraseña debe tener mínimo 6 caracteres";
}

/* =====================
   MOSTRAR ERRORES
===================== */
if (!empty($errores)) {
    echo "<h3>Errores encontrados:</h3><ul>";
    foreach ($errores as $e) {
        echo "<li>" . htmlspecialchars($e) . "</li>";
    }
    echo "</ul>";
    exit;
}

/* =====================
   ENCRIPTAR CONTRASEÑA
===================== */
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

/* =====================
   INSERT SEGURO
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

    echo "<h2>Usuario registrado correctamente 🔥</h2>";

} catch (PDOException $e) {

    if ($e->getCode() == 23000) {
        echo "Ese correo ya está registrado ❌";
    } else {
        echo "Error al guardar";
        error_log($e->getMessage());
    }
}
?>