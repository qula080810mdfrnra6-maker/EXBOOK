<?php
session_start();
require_once 'conexion.php';

// Verificar que el usuario haya iniciado sesión
if (!isset($_SESSION['usuario_id'])) {
    echo "<script>
            alert('Debes iniciar sesión para apartar un libro.');
            window.location.href = 'login.html';
          </script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = $_SESSION['usuario_id'];
    $libro_id   = intval($_POST['libro_id'] ?? 0);

    if ($libro_id <= 0) {
        echo "<script>
                alert('Libro no válido.');
                window.history.back();
              </script>";
        exit;
    }

    // Insertar la reserva/apartado en la base de datos
    $sql = "INSERT INTO apartados (usuario_id, libro_id) VALUES (?, ?)";
    $stmt = $conexion->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ii", $usuario_id, $libro_id);

        if ($stmt->execute()) {
            echo "<script>
                    alert('¡Libro apartado con éxito!');
                    window.location.href = 'apartados.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Error al apartar el libro.');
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