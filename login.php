<?php
session_start();
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validar campos vacíos
    if (empty($email) || empty($password)) {
        echo "<script>
                alert('Por favor completa todos los campos.');
                window.history.back();
              </script>";
        exit;
    }

    // Buscar el usuario por email
    $sql = "SELECT id, nombre, password FROM usuarios WHERE email = ?";
    $stmt = $conexion->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();

            // Verificar la contraseña con el hash guardado
            if (password_verify($password, $usuario['password'])) {
                // Guardar datos en la sesión
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];

                echo "<script>
                        alert('¡Bienvenido/a, " . addslashes($usuario['nombre']) . "!');
                        window.location.href = 'index.html'; // Cambia esto según tu página principal
                      </script>";
            } else {
                echo "<script>
                        alert('Contraseña incorrecta.');
                        window.history.back();
                      </script>";
            }
        } else {
            echo "<script>
                    alert('No existe una cuenta registrada con este correo.');
                    window.history.back();
                  </script>";
        }
        $stmt->close();
    } else {
        echo "Error en la consulta: " . $conexion->error;
    }
}

$conexion->close();
?>