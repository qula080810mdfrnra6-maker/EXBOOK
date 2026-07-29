<?php
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre   = trim($_POST['nombre'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validar campos vacíos
    if (empty($nombre) || empty($email) || empty($password)) {
        echo "<script>
                alert('Por favor completa todos los campos.');
                window.history.back();
              </script>";
        exit;
    }

    // Validar formato de correo
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>
                alert('Por favor ingresa un correo electrónico válido.');
                window.history.back();
              </script>";
        exit;
    }

    // Encriptación de contraseña
    $password_hashed = password_hash($password, PASSWORD_BCRYPT);

    // Consulta preparada
    $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)";
    $stmt = $conexion->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sss", $nombre, $email, $password_hashed);

        if ($stmt->execute()) {
            echo "<script>
                    alert('¡Cuenta creada con éxito!');
                    window.location.href = 'login.html';
                  </script>";
        } else {
            if ($conexion->errno === 1062) {
                echo "<script>
                        alert('El correo electrónico ya está registrado.');
                        window.history.back();
                      </script>";
            } else {
                echo "Error al registrar: " . $stmt->error;
            }
        }
        $stmt->close();
    } else {
        echo "Error en la consulta: " . $conexion->error;
    }
}

$conexion->close();
?>