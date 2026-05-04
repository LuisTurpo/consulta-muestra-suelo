<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INIA - Laboratorio de Suelos</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
            transform: translateY(0);
            transition: transform 0.3s ease;
        }

        .container:hover {
            transform: translateY(-5px);
        }

        .header {
            background: linear-gradient(135deg, #2d5016 0%, #4a7c24 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }

        .header i {
            font-size: 60px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .content {
            padding: 40px;
        }

        .search-box {
            margin-bottom: 30px;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 18px;
        }

        input[type="text"] {
            width: 100%;
            padding: 15px 15px 15px 45px;
            font-size: 16px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #4a7c24;
            box-shadow: 0 0 0 3px rgba(74,124,36,0.1);
        }

        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #2d5016 0%, #4a7c24 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(74,124,36,0.4);
        }

        button:active {
            transform: translateY(0);
        }

        .info-text {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 13px;
        }

        .info-text i {
            margin-right: 5px;
        }

        @media (max-width: 768px) {
            .content {
                padding: 30px;
            }
            
            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <i class="fas fa-leaf"></i>
            <h1>Laboratorio de Suelos</h1>
            <p>Instituto Nacional de Innovación Agraria</p>
        </div>
        <div class="content">
            <div class="search-box">
                <form action="buscar.php" method="GET" id="searchForm">
                    <div class="input-group">
                        <i class="fas fa-search"></i>
                        <input type="text" name="codigo" id="codigo" 
                               placeholder="Ingrese código de muestra" required>
                    </div>
                    <button type="submit">
                        <i class="fas fa-flask"></i> Consultar Muestra
                    </button>
                </form>
            </div>
            <div class="info-text">
                <i class="fas fa-info-circle"></i> 
                Ingrese el código único de su muestra de suelo
            </div>
        </div>
    </div>

    <script>
        // Animación de entrada
        document.querySelector('.container').style.opacity = '0';
        document.querySelector('.container').style.transform = 'translateY(30px)';
        
        setTimeout(() => {
            document.querySelector('.container').style.transition = 'all 0.5s ease';
            document.querySelector('.container').style.opacity = '1';
            document.querySelector('.container').style.transform = 'translateY(0)';
        }, 100);
    </script>
</body>
</html>