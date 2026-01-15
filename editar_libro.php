<?php
include "db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: libros.php");
    exit();
}

$result = $conn->query("SELECT * FROM libros WHERE id = $id");
$libro = $result ? $result->fetch_assoc() : null;

if (!$libro) {
    header("Location: libros.php");
    exit();
}

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar'])) {
    $titulo = trim($_POST['titulo'] ?? '');
    $copias = (int)($_POST['copias'] ?? 0);
    
    if ($titulo && $copias > 0) {
        $stmt = $conn->prepare("UPDATE libros SET titulo = ?, copias = ? WHERE id = ?");
        $stmt->bind_param("sii", $titulo, $copias, $id);
        if ($stmt->execute()) {
            header("Location: libros.php");
            exit();
        }
        $stmt->close();
    } else {
        $mensaje = '<div class="alert alert-error">✗ Datos inválidos</div>';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Libro - BIBLIOTECA 80</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="scanlines"></div>
<div class="container">
    <div class="header-border">
        <div class="header">
            ╔══════════════════════════════════════════════════════════════╗
            ║              ◆ EDITAR LIBRO - BIBLIOTECA 80 ◆              ║
            ║                 MODIFICAR INFORMACIÓN                        ║
            ╚══════════════════════════════════════════════════════════════╝
        </div>
    </div>

    <div class="content">
        <?php echo $mensaje; ?>

        <h2>► DATOS DEL LIBRO ID <?php echo $id; ?></h2>
        
        <form method="POST">
            <div class="form-group">
                <label>TÍTULO:</label>
                <input type="text" name="titulo" value="<?php echo htmlspecialchars($libro['titulo']); ?>" required>
            </div>

            <div class="form-group">
                <label>NÚMERO DE COPIAS:</label>
                <input type="number" name="copias" value="<?php echo $libro['copias']; ?>" min="1" required>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" name="actualizar">✓ GUARDAR CAMBIOS</button>
                <a href="libros.php"><button type="button">✗ CANCELAR</button></a>
            </div>
        </form>
    </div>

    <div class="status-bar">
        ┌─────────────────────────────────────────────────────────────────┐
        │ [EDITAR] Libro ID: <?php echo $id; ?> │ READY │ OK  │
        └─────────────────────────────────────────────────────────────────┘
    </div>

    <footer class="retro-footer">
        <a href="libros.php">⏎ VOLVER A LIBROS</a>
    </footer>
</div>
</body>
</html>
