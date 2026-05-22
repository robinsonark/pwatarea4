<?php
session_start();

if (isset($_SESSION['rol'])) {
    header("Location: index.php");
    exit();
}

require 'conexion.php';
$error = "";

// Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password']; 

    $sql = "SELECT id, username, password, rol FROM usuarios WHERE username = '$username'";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        $db_password = $usuario['password'];

        if (password_verify($password, $db_password) || $password === $db_password) {
            
            if ($password === $db_password) {
                $nuevo_hash = password_hash($password, PASSWORD_BCRYPT);
                $conn->query("UPDATE usuarios SET password = '$nuevo_hash' WHERE id = " . $usuario['id']);
            }
            
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['username'] = $usuario['username'];
            $_SESSION['rol'] = $usuario['rol'];
            
            header("Location: index.php");
            exit();
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Gestor de Tareas Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
        }
        .login-wrapper {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 380px;
            text-align: center;
        }
        .brand-logo {
            background: #3498db;
            color: white;
            width: 60px;
            height: 60px;
            line-height: 60px;
            border-radius: 50%;
            font-size: 24px;
            font-weight: bold;
            margin: 0 auto 20px;
            box-shadow: 0 4px 10px rgba(52, 152, 219, 0.3);
        }
        h2 { color: #2c3e50; margin-bottom: 8px; font-weight: 600; font-size: 1.5em; }
        p.subtitle { color: #7f8c8d; font-size: 0.9em; margin-bottom: 25px; }
        
        .input-group { margin-bottom: 15px; text-align: left; }
        .input-group label { display: block; color: #555; font-size: 0.85em; margin-bottom: 5px; font-weight: 500; }
        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 1em;
            transition: all 0.3s;
            background-color: #fafafa;
        }
        .input-group input:focus {
            border-color: #3498db;
            background-color: #fff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(52,152,219,0.1);
        }
        
        button {
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1em;
            margin-top: 10px;
            transition: background 0.3s, transform 0.1s;
        }
        button:hover { background: #2980b9; }
        button:active { transform: scale(0.98); }
        
        .error { 
            background: #fee2e2; 
            color: #b91c1c; 
            padding: 10px; 
            border-radius: 6px; 
            font-size: 0.85em; 
            margin-bottom: 15px; 
            border-left: 4px solid #ef4444;
        }
        
        .test-credentials {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px dashed #eee;
            font-size: 0.8em;
            color: #95a5a6;
        }
        .test-credentials strong { color: #7f8c8d; }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="brand-logo">✓</div>
    <h2>Bienvenido</h2>
    <p class="subtitle">Ingresa a tu cuenta para continuar</p>
    
    <?php if (!empty($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="input-group">
            <label for="username">Usuario</label>
            <input type="text" id="username" name="username" placeholder="Ej. jefe" required autocomplete="off">
        </div>
        <div class="input-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit">Iniciar Sesión</button>
    </form>
    
    <div class="test-credentials">
        Credenciales de acceso:<br>
        Admin: <strong>rbonilla_admin</strong> / <strong>Admin2026*</strong><br>
        Empleado: <strong>soporte_web</strong> / <strong>Soporte2026*</strong>
    </div>
</div>

</body>
</html>