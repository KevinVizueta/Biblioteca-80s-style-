<?php
include "db.php";

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar'])) {
    $nombre = trim($_POST['nombre'] ?? '');
    
    if ($nombre) {
        $stmt = $conn->prepare("INSERT INTO estudiantes (nombre) VALUES (?)");
        $stmt->bind_param("s", $nombre);
        if ($stmt->execute()) {
            $mensaje = '<div class="alert alert-success">✓ Estudiante registrado</div>';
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
    <title>Estudiantes - BIBLIOTECA 80</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="scanlines"></div>
<div class="container">
    <div class="header-border">
        <div class="header">
            ╔══════════════════════════════════════════════════════════════╗
            ║           ◆ GESTIÓN DE ESTUDIANTES - BIBLIOTECA ◆           ║
            ║                   BASE DE USUARIOS                           ║
            ╚══════════════════════════════════════════════════════════════╝
        </div>
    </div>

    <div class="content">
        <?php echo $mensaje; ?>

        <h2>► REGISTRAR NUEVO ESTUDIANTE</h2>
        <form method="POST" style="margin-bottom: 30px;">
            <div class="form-group">
                <label>NOMBRE DEL ESTUDIANTE:</label>
                <input type="text" name="nombre" placeholder="Ej: Juan Pérez" required>
            </div>
            <button type="submit" name="guardar">✓ GUARDAR ESTUDIANTE</button>
        </form>

        <h2>► ESTUDIANTES ACTIVOS</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NOMBRE</th>
                    <th>ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM estudiantes ORDER BY nombre ASC");
                if ($result && $result->num_rows > 0) {
                    while ($est = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$est['id']}</td>
                            <td>{$est['nombre']}</td>
                            <td>
                                <a href='editar_estudiantes.php?id={$est['id']}'>[EDIT]</a>
                                <a href='eliminar.php?tipo=estudiante&id={$est['id']}'>[DEL]</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No hay estudiantes registrados</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="status-bar">
        ┌─────────────────────────────────────────────────────────────────┐
        │ [ESTUDIANTES] Total: <?php echo $conn->query("SELECT COUNT(*) as cnt FROM estudiantes")->fetch_assoc()['cnt']; ?> │ OK  │
        └─────────────────────────────────────────────────────────────────┘
    </div>

    <footer class="retro-footer">
        <a href="index.php">⏎ VOLVER AL MENÚ PRINCIPAL</a>
    </footer>
</div>
</body>
</html>