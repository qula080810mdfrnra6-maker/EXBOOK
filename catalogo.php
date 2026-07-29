<?php
// 1. Incluir el archivo de conexión a la base de datos
require_once 'conexion.php';

// 2. Consultar los datos de la tabla 'libros'
$sql = "SELECT id, titulo, autor, precio, imagen, descripcion FROM libros ORDER BY id DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EXBOOK - Catálogo de Libros</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #4a2c11;
            margin-bottom: 30px;
        }

        .catalogo-container {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            justify-content: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .libro-card {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 240px;
            padding: 15px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
        }

        .libro-card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 12px;
        }

        .libro-titulo {
            font-size: 18px;
            font-weight: bold;
            color: #2c1d11;
            margin-bottom: 6px;
        }

        .libro-autor {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }

        .libro-descripcion {
            font-size: 13px;
            color: #777;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .libro-precio {
            font-size: 20px;
            font-weight: bold;
            color: #8c5319;
            margin-bottom: 12px;
        }

        .btn-comprar {
            background-color: #4a2c11;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.2s;
        }

        .btn-comprar:hover {
            background-color: #6a3f18;
        }

        .no-data {
            text-align: center;
            font-size: 18px;
            color: #666;
        }
    </style>
</head>
<body>

    <h1>Catálogo de Libros</h1>

    <div class="catalogo-container">
        <?php
        // 3. Comprobar si hay filas en la consulta
        if ($resultado && $resultado->num_rows > 0) {
            // Recorrer cada registro de la tabla 'libros'
            while ($libro = $resultado->fetch_assoc()) {
                ?>
                <div class="libro-card">
                    <img src="<?php echo htmlspecialchars($libro['imagen']); ?>" alt="<?php echo htmlspecialchars($libro['titulo']); ?>">
                    
                    <div>
                        <div class="libro-titulo"><?php echo htmlspecialchars($libro['titulo']); ?></div>
                        <div class="libro-autor">Por: <?php echo htmlspecialchars($libro['autor']); ?></div>
                        <p class="libro-descripcion"><?php echo htmlspecialchars($libro['descripcion']); ?></p>
                    </div>

                    <div>
                        <div class="libro-precio">$<?php echo number_format($libro['precio'], 2); ?></div>
                        <button class="btn-comprar">Ver detalle</button>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p class='no-data'>No se encontraron libros disponibles en la base de datos.</p>";
        }

        // 4. Cerrar la conexión
        $conexion->close();
        ?>
    </div>

</body>
</html>