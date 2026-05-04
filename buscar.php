<?php
include("conexion.php");

$codigo = $_GET['codigo'];

$sql = "SELECT * FROM muestras_suelo WHERE CODIGO = '$codigo'";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INIA - Resultados de Laboratorio</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Tarjeta principal */
        .card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            margin-bottom: 30px;
        }

        /* Header de la tarjeta */
        .card-header {
            background: linear-gradient(135deg, #2d5016 0%, #4a7c24 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .card-header i {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .card-header h2 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .card-header p {
            font-size: 14px;
            opacity: 0.9;
        }

        /* Cuerpo de la tarjeta */
        .card-body {
            padding: 40px;
        }

        /* Estilo para los resultados */
        .resultado-item {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            border-left: 4px solid #4a7c24;
        }

        .resultado-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            background: white;
        }

        .resultado-icono {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #2d5016 0%, #4a7c24 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
        }

        .resultado-icono i {
            color: white;
            font-size: 24px;
        }

        .resultado-contenido {
            flex: 1;
        }

        .resultado-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #666;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .resultado-valor {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        /* Separador */
        .separador {
            height: 2px;
            background: linear-gradient(90deg, #2d5016, #4a7c24, #2d5016);
            margin: 30px 0;
            border-radius: 2px;
        }

        /* Botón de Excel */
        .btn-excel {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #1e7e34 0%, #28a745 100%);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-excel:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(40,167,69,0.4);
        }

        .btn-excel i {
            font-size: 18px;
        }

        /* Mensaje de error */
        .error-card {
            background: white;
            border-radius: 20px;
            padding: 50px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .error-card i {
            font-size: 80px;
            color: #dc3545;
            margin-bottom: 20px;
        }

        .error-card h3 {
            font-size: 24px;
            color: #333;
            margin-bottom: 15px;
        }

        .error-card p {
            color: #666;
            margin-bottom: 25px;
        }

        .btn-volver {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-volver:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102,126,234,0.4);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .card-body {
                padding: 25px;
            }
            
            .resultado-item {
                padding: 15px;
            }
            
            .resultado-icono {
                width: 40px;
                height: 40px;
                margin-right: 15px;
            }
            
            .resultado-icono i {
                font-size: 18px;
            }
            
            .resultado-valor {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <?php if(mysqli_num_rows($resultado) > 0): 
        $fila = mysqli_fetch_assoc($resultado);
    ?>
        <div class="card">
            <div class="card-header">
                <i class="fas fa-flask"></i>
                <h2>Resultado del Análisis</h2>
                <p>Laboratorio de Suelos - INIA</p>
            </div>
            
            <div class="card-body">
                <!-- Código de muestra -->
                <div class="resultado-item">
                    <div class="resultado-icono">
                        <i class="fas fa-barcode"></i>
                    </div>
                    <div class="resultado-contenido">
                        <div class="resultado-label">Código de Muestra</div>
                        <div class="resultado-valor"><?php echo htmlspecialchars($fila['CODIGO']); ?></div>
                    </div>
                </div>

                <!-- Nombre y Apellidos -->
                <div class="resultado-item">
                    <div class="resultado-icono">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="resultado-contenido">
                        <div class="resultado-label">Nombres y Apellidos</div>
                        <div class="resultado-valor"><?php echo htmlspecialchars($fila['NOMBRES_Y_APELLIDOS']); ?></div>
                    </div>
                </div>

                <!-- DNI -->
                <div class="resultado-item">
                    <div class="resultado-icono">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div class="resultado-contenido">
                        <div class="resultado-label">DNI</div>
                        <div class="resultado-valor"><?php echo htmlspecialchars($fila['DNI']); ?></div>
                    </div>
                </div>

                <!-- Departamento -->
                <div class="resultado-item">
                    <div class="resultado-icono">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="resultado-contenido">
                        <div class="resultado-label">Departamento</div>
                        <div class="resultado-valor"><?php echo htmlspecialchars($fila['DEP']); ?></div>
                    </div>
                </div>

                <!-- Provincia -->
                <div class="resultado-item">
                    <div class="resultado-icono">
                        <i class="fas fa-city"></i>
                    </div>
                    <div class="resultado-contenido">
                        <div class="resultado-label">Provincia</div>
                        <div class="resultado-valor"><?php echo htmlspecialchars($fila['PROV']); ?></div>
                    </div>
                </div>

                <div class="separador"></div>

                <!-- Botón Generar Excel -->
                <div style="text-align: center;">
                    <a href='generar.php?codigo=<?php echo urlencode($codigo); ?>' class="btn-excel">
                        <i class="fas fa-file-excel"></i> Generar Reporte Excel
                    </a>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="error-card">
            <i class="fas fa-search"></i>
            <h3>Muestra no encontrada</h3>
            <p>No se encontraron resultados para el código: <strong><?php echo htmlspecialchars($codigo); ?></strong></p>
            <a href="index.php" class="btn-volver">
                <i class="fas fa-arrow-left"></i> Volver a buscar
            </a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>