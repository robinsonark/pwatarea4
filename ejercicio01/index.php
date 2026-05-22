<?php
session_start();

// Validar que el usuario haya iniciado sesión
if (!isset($_SESSION['rol'])) {
    header("Location: login.php");
    exit();
}

require 'conexion.php';
$rol = $_SESSION['rol'];
$username = htmlspecialchars($_SESSION['username']);

// Obtener las tareas
$sql = "SELECT * FROM tareas ORDER BY fecha_creacion DESC";
$resultado = $conn->query($sql);
$hoy = date('Y-m-d'); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestor de Tareas Pro</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="contenedor">
    <header>
        <h2>Panel de Tareas</h2>
        <div class="usuario-info">
            <span>Hola, <strong><?php echo $username; ?></strong> (<?php echo ucfirst($rol); ?>)</span>
            <a href="logout.php" class="btn-salir">Cerrar Sesión</a>
        </div>
    </header>

    <?php if ($rol == 'admin'): ?>
    <div class="agregar-tarea">
        <input type="text" id="nuevaTarea" placeholder="Escribe una nueva tarea...">
        <input type="date" id="fechaLimite" title="Fecha límite de entrega">
        <button onclick="agregarTarea()" class="btn-agregar">Agregar</button>
    </div>
    <?php endif; ?>

    <ul id="listaTareas" class="lista-tareas">
        <?php while($tarea = $resultado->fetch_assoc()): 
            $clase_estado = '';
            if ($tarea['estado'] == 'completada') {
                $clase_estado = 'completada';
            } elseif ($tarea['fecha_limite'] != null && $tarea['fecha_limite'] < $hoy) {
                $clase_estado = 'atrasada';
            }
        ?>
            <li class="<?php echo $clase_estado; ?>" id="tarea-<?php echo $tarea['id']; ?>">
                
                <div class="contenido-tarea">
                    <span class="texto-tarea"><?php echo htmlspecialchars($tarea['descripcion']); ?></span>
                    <?php if ($tarea['fecha_limite'] != null): ?>
                        <span class="fecha-badge">📅 Vence: <?php echo date('d/m/Y', strtotime($tarea['fecha_limite'])); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="acciones">
                    <?php if ($tarea['estado'] == 'pendiente'): ?>
                        <button onclick="marcarCompletada(<?php echo $tarea['id']; ?>)" class="btn-ok">✔</button>
                    <?php endif; ?>

                    <?php if ($rol == 'admin'): ?>
                        <button onclick="eliminarTarea(<?php echo $tarea['id']; ?>)" class="btn-del">🗑️</button>
                    <?php endif; ?>
                </div>

            </li>
        <?php endwhile; ?>
    </ul>
</div>

<script>
// Funciones JavaScript
function agregarTarea() {
    const input = document.getElementById('nuevaTarea');
    const inputFecha = document.getElementById('fechaLimite');
    const descripcion = input.value.trim();
    const fecha = inputFecha.value;

    if (descripcion === "") {
        Swal.fire('Atención', 'Por favor escribe una descripción para la tarea.', 'info');
        return;
    }

    fetch('procesar.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ accion: 'agregar', descripcion: descripcion, fecha_limite: fecha })
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'ok') {
            Swal.fire({ icon: 'success', title: '¡Tarea Agregada!', showConfirmButton: false, timer: 1000 })
            .then(() => location.reload());
        }
    });
}

function marcarCompletada(id) {
    fetch('procesar.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ accion: 'completar', id: id })
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'ok') {
            Swal.fire({ icon: 'success', title: '¡Completada!', showConfirmButton: false, timer: 1000 })
            .then(() => location.reload());
        }
    });
}

function eliminarTarea(id) {
    Swal.fire({
        title: '¿Seguro que deseas eliminarla?',
        text: "No podrás revertir esto.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#95a5a6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('procesar.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ accion: 'eliminar', id: id })
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'ok') {
                    Swal.fire({ icon: 'success', title: '¡Eliminada!', showConfirmButton: false, timer: 1000 })
                    .then(() => location.reload());
                }
            });
        }
    });
}
</script>

</body>
</html>