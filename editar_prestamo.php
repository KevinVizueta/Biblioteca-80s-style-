<?php
include "db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: prestamos.php");
    exit();
}

$result = $conn->query("
    SELECT p.*, e.nombre as estudiante, l.titulo as libro
    FROM prestamos p
    JOIN estudiantes e ON p.estudiante_id = e.id
    JOIN libros l ON p.libro_id = l.id
    WHERE p.id = $id
");
$prestamo = $result ? $result->fetch_assoc() : null;

if (!$prestamo) {
    header("Location: prestamos.php");
    exit();
}

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar'])) {
    $dias = (int)($_POST['dias'] ?? 0);
    
    if ($dias > 0) {
        $stmt = $conn->prepare("UPDATE prestamos SET dias = ? WHERE id = ?");
        $stmt->bind_param("ii", $dias, $id);
        if ($stmt->execute()) {
            header("Location: prestamos.php");
            exit();
        }
        $stmt->close();
    } else {
        $mensaje = '<div class="alert alert-error">✗ El número de días es inválido</div>';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Préstamo - BIBLIOTECA 80</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="scanlines"></div>
<div class="container">
    <div class="header-border">
        <div class="header">
            ╔══════════════════════════════════════════════════════════════╗
            ║            ◆ EDITAR PRÉSTAMO - BIBLIOTECA 80 ◆             ║
            ║                 MODIFICAR INFORMACIÓN                        ║
            ╚══════════════════════════════════════════════════════════════╝
        </div>
    </div>

    <div class="content">
        <?php echo $mensaje; ?>

        <h2>► DATOS DEL PRÉSTAMO ID <?php echo $id; ?></h2>
        
        <div style="margin-bottom: 20px; padding: 10px; border: 1px solid #00ff00;">
            <p><strong>ESTUDIANTE:</strong> <?php echo htmlspecialchars($prestamo['estudiante']); ?></p>
            <p><strong>LIBRO:</strong> <?php echo htmlspecialchars($prestamo['libro']); ?></p>
        </div>

        <form method="POST">
            <div class="form-group">
                <label>DÍAS DE PRÉSTAMO:</label>
                <input type="number" name="dias" value="<?php echo $prestamo['dias']; ?>" min="1" max="30" required>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" name="actualizar">✓ GUARDAR CAMBIOS</button>
                <a href="prestamos.php"><button type="button">✗ CANCELAR</button></a>
            </div>
        </form>
    </div>

    <div class="status-bar">
        ┌─────────────────────────────────────────────────────────────────┐
        │ [EDITAR] Préstamo ID: <?php echo $id; ?> │ READY │ OK  │
        └─────────────────────────────────────────────────────────────────┘
    </div>

    <footer class="retro-footer">
        <a href="prestamos.php">⏎ VOLVER A PRÉSTAMOS</a>
    </footer>
</div>
</body>
</html>
