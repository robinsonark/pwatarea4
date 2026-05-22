<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portafolio Web - Tarea 4</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: #f0f2f5; 
            color: #333; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        .header { text-align: center; margin-bottom: 50px; }
        .header h1 { color: #2c3e50; font-size: 2.5em; font-weight: 700; margin-bottom: 10px; letter-spacing: -0.5px; }
        .header p { color: #7f8c8d; font-size: 1.1em; }

        .grid-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            width: 100%;
            max-width: 900px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-decoration: none;
            color: inherit;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            border-top: 4px solid #bdc3c7; /* Color por defecto */
        }

        /* Destacar el Ejercicio 1 que ya está listo */
        .card.active { border-top-color: #3498db; }
        .card.active:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(52, 152, 219, 0.15);
        }

        .card.disabled { opacity: 0.7; cursor: default; }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .ejercicio-num { font-size: 0.8em; font-weight: 700; color: #95a5a6; text-transform: uppercase; letter-spacing: 1px; }
        .status-badge { 
            font-size: 0.75em; 
            padding: 4px 8px; 
            border-radius: 20px; 
            font-weight: 600; 
        }
        .status-ready { background: #e1f5fe; color: #0288d1; }
        .status-pending { background: #f1f2f6; color: #7f8c8d; }

        .card h3 { font-size: 1.2em; color: #2c3e50; margin-bottom: 8px; }
        .card p { font-size: 0.9em; color: #7f8c8d; line-height: 1.4; flex-grow: 1; }
        
        .author-footer {
            margin-top: 60px;
            font-size: 0.9em;
            color: #95a5a6;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Sistemas Web Avanzados</h1>
        <p>Portafolio de Desarrollo - Tarea 4</p>
    </div>

    <div class="grid-menu">
        
        <a href="ejercicio01/login.php" class="card active">
            <div class="card-header">
                <span class="ejercicio-num">Módulo 01</span>
                <span class="status-badge status-ready">Completado</span>
            </div>
            <h3>Gestor de Tareas Pro</h3>
            <p>Sistema CRUD interactivo con roles de usuario, control de sesiones en PHP y alertas asíncronas.</p>
        </a>

        <a href="ejercicio02/index.php" class="card disabled">
            <div class="card-header">
                <span class="ejercicio-num">Módulo 02</span>
                <span class="status-badge status-pending">Próximamente</span>
            </div>
            <h3>Ejercicio 2</h3>
            <p>Estructura preparada. Contenido pendiente de asignación.</p>
        </a>

        <a href="ejercicio03/index.php" class="card disabled">
            <div class="card-header">
                <span class="ejercicio-num">Módulo 03</span>
                <span class="status-badge status-pending">Próximamente</span>
            </div>
            <h3>Ejercicio 3</h3>
            <p>Estructura preparada. Contenido pendiente de asignación.</p>
        </a>

        <a href="ejercicio04/index.php" class="card disabled">
            <div class="card-header">
                <span class="ejercicio-num">Módulo 04</span>
                <span class="status-badge status-pending">Próximamente</span>
            </div>
            <h3>Ejercicio 4</h3>
            <p>Estructura preparada. Contenido pendiente de asignación.</p>
        </a>

        <a href="ejercicio05/index.php" class="card disabled">
            <div class="card-header">
                <span class="ejercicio-num">Módulo 05</span>
                <span class="status-badge status-pending">Próximamente</span>
            </div>
            <h3>Ejercicio 5</h3>
            <p>Estructura preparada. Contenido pendiente de asignación.</p>
        </a>

    </div>

    <div class="author-footer">
        Desarrollado por Robinson Bonilla
    </div>

</body>
</html>