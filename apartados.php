<?php
session_start();
require_once 'conexion.php';

// 1. Verificar inicio de sesión
if (!isset($_SESSION['usuario_id'])) {
    echo "<script>
            alert('Debes iniciar sesión para ver tus apartados.');
            window.location.href = 'login.html';
          </script>";
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// 2. Procesar cancelación de apartado si se presiona el botón
if (isset($_POST['cancelar_id'])) {
    $cancelar_id = intval($_POST['cancelar_id']);
    $stmt_del = $conexion->prepare("DELETE FROM apartados WHERE id = ? AND usuario_id = ?");
    $stmt_del->bind_param("ii", $cancelar_id, $usuario_id);
    $stmt_del->execute();
    $stmt_del->close();
    header("Location: apartados.php");
    exit;
}

// 3. Consulta relacionando las tablas apartados y libros
$sql = "SELECT a.id AS apartado_id, a.fecha_apartado, a.estado, l.titulo, l.autor, l.precio, l.imagen 
        FROM apartados a
        INNER JOIN libros l ON a.libro_id = l.id
        WHERE a.usuario_id = ?
        ORDER BY a.fecha_apartado DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();

$total_pagar = 0;
$total_items = $resultado->num_rows;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EXBOOK - Mis Apartados</title>
    <link rel="icon" type="image/jpeg" href="img/logoo.jpeg">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f8f6f0;
            color: #2b2b2b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a { text-decoration: none; color: inherit; }

        header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2dad0;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo-img { height: 55px; width: auto; object-fit: contain; }

        nav ul { display: flex; list-style: none; gap: 24px; }
        nav a { font-weight: 500; font-size: 15px; color: #555; transition: color 0.2s; }
        nav a:hover, nav a.active { color: #4a2c11; font-weight: 600; }

        main {
            flex: 1;
            padding: 40px 20px;
            max-width: 1000px;
            margin: 0 auto;
            width: 100%;
        }

        .page-title { font-size: 24px; color: #2b2b2b; margin-bottom: 20px; }

        .card {
            background-color: #ffffff;
            border-radius: 8px;
            border: 1px solid #e2dad0;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            margin-bottom: 25px;
        }

        .table-responsive { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }

        th {
            border-bottom: 2px solid #f0e6df;
            padding: 12px;
            font-size: 14px;
            color: #666;
            font-weight: 600;
        }

        td { padding: 16px 12px; border-bottom: 1px solid #f0e6df; vertical-align: middle; }

        .book-info { display: flex; align-items: center; gap: 15px; }
        .book-info img {
            width: 45px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            background-color: #eee;
        }

        .book-title { font-weight: 600; font-size: 15px; color: #2b2b2b; display: block; }
        .book-author { font-size: 13px; color: #666; }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-pending { background-color: #fff3cd; color: #856404; }

        .price-col { font-weight: 600; color: #4a2c11; }

        .btn-cancel {
            background-color: transparent;
            border: 1px solid #d32f2f;
            color: #d32f2f;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-cancel:hover { background-color: #d32f2f; color: #ffffff; }

        .summary-section {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #f0e6df;
        }

        .summary-row { display: flex; gap: 20px; font-size: 15px; color: #555; }
        .summary-row.total-row { font-size: 18px; font-weight: 700; color: #4a2c11; }

        .checkout-section {
            display: flex;
            flex-direction: column;
            gap: 15px;
            background-color: #faf7f2;
            padding: 20px;
            border-radius: 6px;
            border: 1px dashed #d8c2b0;
        }
        .checkout-section h3 { font-size: 16px; color: #4a2c11; }

        .input-group { display: flex; gap: 10px; }
        .input-group input {
            flex: 1;
            padding: 10px 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
        }

        .btn-confirm {
            background-color: #4a2c11;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-confirm:hover { background-color: #36200c; }

        .empty-state { text-align: center; padding: 40px 20px; color: #666; }

        footer {
            background-color: #ffffff;
            border-top: 1px solid #e2dad0;
            text-align: center;
            padding: 20px;
            font-size: 14px;
            color: #777;
            margin-top: auto;
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <a href="index.html">
                <img src="img/logoo.jpeg" alt="EXBOOK Logo" class="logo-img">
            </a>
        </div>
        <nav>
            <ul>
                <li><a href="index.html">Inicio</a></li>
                <li><a href="catalogo.html">Catálogo</a></li>
                <li><a href="apartados.php" class="active">Mis Apartados (<span><?php echo $total_items; ?></span>)</a></li>
                <li><a href="login.html">Iniciar Sesión</a></li>
                <li><a href="registro.html">Registrarse</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2 class="page-title">Mis Libros Apartados</h2>

        <?php if ($total_items > 0): ?>
            <div class="card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Libro</th>
                                <th>Estado</th>
                                <th>Precio</th>
                                <th style="text-align: right;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            while ($row = $resultado->fetch_assoc()): 
                                $total_pagar += $row['precio'];
                            ?>
                                <tr>
                                    <td>
                                        <div class="book-info">
                                            <img src="<?php echo htmlspecialchars($row['imagen']); ?>" alt="Portada">
                                            <div>
                                                <span class="book-title"><?php echo htmlspecialchars($row['titulo']); ?></span>
                                                <span class="book-author"><?php echo htmlspecialchars($row['autor']); ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-pending"><?php echo htmlspecialchars($row['estado']); ?></span></td>
                                    <td class="price-col">$<?php echo number_format($row['precio'], 2); ?></td>
                                    <td style="text-align: right;">
                                        <form method="POST" action="apartados.php" onsubmit="return confirm('¿Seguro que deseas cancelar este apartado?');">
                                            <input type="hidden" name="cancelar_id" value="<?php echo $row['apartado_id']; ?>">
                                            <button type="submit" class="btn-cancel">Cancelar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="summary-section">
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>$<?php echo number_format($total_pagar, 2); ?></span>
                    </div>
                    <div class="summary-row total-row">
                        <span>Total a pagar en tienda:</span>
                        <span>$<?php echo number_format($total_pagar, 2); ?></span>
                    </div>
                </div>
            </div>

            <div class="card checkout-section">
                <h3>Finalizar Apartado</h3>
                <p style="font-size: 14px; color: #666;">Ingresa tu número de transferencia o ticket para validar tu pedido:</p>
                <div class="input-group">
                    <input type="text" placeholder="Ej. TXN-123456" required>
                    <button class="btn-confirm" onclick="alert('Apartado verificado con éxito.');">Confirmar Apartado</button>
                </div>
            </div>
        <?php else: ?>
            <div class="card empty-state">
                <h3>No tienes libros apartados</h3>
                <p style="margin-top: 8px;">Explora nuestro catálogo para añadir tus lecturas favoritas.</p>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2026 EXBOOK.</p>
    </footer>

</body>
</html>
<?php
$stmt->close();
$conexion->close();
?>