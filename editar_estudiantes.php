<?php
include "db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: estudiante.php");
    exit();
}

$result = $conn->query("SELECT * FROM estudiantes WHERE id = $id");
$estudiante = $result ? $result->fetch_assoc() : null;

if (!$estudiante) {
    header("Location: estudiante.php");
    exit();
}

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar'])) {
    $nombre = trim($_POST['nombre'] ?? '');
    
    if ($nombre) {
        $stmt = $conn->prepare("UPDATE estudiantes SET nombre = ? WHERE id = ?");
        $stmt->bind_param("si", $nombre, $id);
        if ($stmt->execute()) {
            header("Location: estudiante.php");
            exit();
        }
        $stmt->close();
    } else {
        $mensaje = '<div class="alert alert-error">✗ El nombre es requerido</div>';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Estudiante - BIBLIOTECA 80</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="scanlines"></div>
<div class="container">
    <div class="header-border">
        <div class="header">
            ╔══════════════════════════════════════════════════════════════╗
            ║           ◆ EDITAR ESTUDIANTE - BIBLIOTECA 80 ◆            ║
            ║                 MODIFICAR INFORMACIÓN                        ║
            ╚══════════════════════════════════════════════════════════════╝
        </div>
    </div>

    <div class="content">
        <?php echo $mensaje; ?>

        <h2>► DATOS DEL ESTUDIANTE ID <?php echo $id; ?></h2>
        
        <form method="POST">
            <div class="form-group">
                <label>NOMBRE COMPLETO:</label>
                <input type="text" name="nombre" value="<?php echo htmlspecialchars($estudiante['nombre']); ?>" required>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" name="actualizar">✓ GUARDAR CAMBIOS</button>
                <a href="estudiante.php"><button type="button">✗ CANCELAR</button></a>
            </div>
        </form>
    </div>

    <div class="status-bar">
        ┌─────────────────────────────────────────────────────────────────┐
        │ [EDITAR] Estudiante ID: <?php echo $id; ?> │ READY │ OK  │
        └─────────────────────────────────────────────────────────────────┘
    </div>

    <footer class="retro-footer">
        <a href="estudiante.php">⏎ VOLVER A ESTUDIANTES</a>
    </footer>
</div>
</body>
</html>
