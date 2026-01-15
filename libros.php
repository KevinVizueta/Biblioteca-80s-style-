<?php
include "db.php";

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar'])) {
    $titulo = trim($_POST['titulo'] ?? '');
    $copias = (int)($_POST['copias'] ?? 0);
    
    if ($titulo && $copias > 0) {
        $stmt = $conn->prepare("INSERT INTO libros (titulo, copias) VALUES (?, ?)");
        $stmt->bind_param("si", $titulo, $copias);
        if ($stmt->execute()) {
            $mensaje = '<div class="alert alert-success">✓ Libro registrado correctamente</div>';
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
    <title>Gestión de Libros - BIBLIOTECA 80</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="scanlines"></div>
<div class="container">
    <div class="header-border">
        <div class="header">
            ╔══════════════════════════════════════════════════════════════╗
            ║              ◆ GESTIÓN DE LIBROS - BIBLIOTECA ◆             ║
            ║                    CATALOGO COMPLETO                         ║
            ╚══════════════════════════════════════════════════════════════╝
        </div>
    </div>

    <div class="content">
        <?php echo $mensaje; ?>

        <h2>► REGISTRAR NUEVO LIBRO</h2>
        <form method="POST" style="margin-bottom: 30px;">
            <div class="form-group">
                <label>TÍTULO DEL LIBRO:</label>
                <input type="text" name="titulo" placeholder="Ej: Don Quijote" required>
            </div>
            <div class="form-group">
                <label>NÚMERO DE COPIAS:</label>
                <input type="number" name="copias" placeholder="0" min="1" required>
            </div>
            <button type="submit" name="guardar">✓ GUARDAR LIBRO</button>
        </form>

        <h2>► LIBROS REGISTRADOS</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>TÍTULO</th>
                    <th>COPIAS</th>
                    <th>VECES LEÍDO</th>
                    <th>ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM libros ORDER BY id DESC");
                if ($result && $result->num_rows > 0) {
                    while ($libro = $result->fetch_assoc()) {
                        $veces = $libro['veces_leido'] ?? 0;
                        echo "<tr>
                            <td>{$libro['id']}</td>
                            <td>{$libro['titulo']}</td>
                            <td>{$libro['copias']}</td>
                            <td>$veces</td>
                            <td>
                                <a href='editar_libro.php?id={$libro['id']}'>[EDIT]</a>
                                <a href='eliminar.php?tipo=libro&id={$libro['id']}'>[DEL]</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No hay libros registrados</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="status-bar">
        ┌─────────────────────────────────────────────────────────────────┐
        │ [LIBROS] Total: <?php echo $conn->query("SELECT COUNT(*) as cnt FROM libros")->fetch_assoc()['cnt']; ?> │ OK  │
        └─────────────────────────────────────────────────────────────────┘
    </div>

    <footer class="retro-footer">
        <a href="index.php">⏎ VOLVER AL MENÚ PRINCIPAL</a>
    </footer>
</div>
</body>
</html>
