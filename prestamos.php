<?php
include "db.php";

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['prestar'])) {
    $estudiante = (int)($_POST['estudiante'] ?? 0);
    $libro = (int)($_POST['libro'] ?? 0);
    $dias = (int)($_POST['dias'] ?? 0);
    
    if ($estudiante > 0 && $libro > 0 && $dias > 0) {
        $stmt = $conn->prepare("INSERT INTO prestamos (estudiante_id, libro_id, dias) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $estudiante, $libro, $dias);
        if ($stmt->execute()) {
            $conn->query("UPDATE libros SET veces_leido = veces_leido + 1 WHERE id = $libro");
            $mensaje = '<div class="alert alert-success">✓ Préstamo registrado correctamente</div>';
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
    <title>Préstamos - BIBLIOTECA 80</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="scanlines"></div>
<div class="container">
    <div class="header-border">
        <div class="header">
            ╔══════════════════════════════════════════════════════════════╗
            ║            ◆ GESTIÓN DE PRÉSTAMOS - BIBLIOTECA ◆            ║
            ║                   REGISTRO DE TRANSACCIONES                  ║
            ╚══════════════════════════════════════════════════════════════╝
        </div>
    </div>

    <div class="content">
        <?php echo $mensaje; ?>

        <h2>► REGISTRAR NUEVO PRÉSTAMO</h2>
        <form method="POST" style="margin-bottom: 30px;">
            <div class="form-group">
                <label>SELECCIONAR ESTUDIANTE:</label>
                <select name="estudiante" required>
                    <option value="">-- Seleccionar estudiante --</option>
                    <?php
                    $est = $conn->query("SELECT id, nombre FROM estudiantes ORDER BY nombre");
                    if ($est) {
                        while ($e = $est->fetch_assoc()) {
                            echo "<option value='{$e['id']}'>{$e['nombre']}</option>";
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>SELECCIONAR LIBRO:</label>
                <select name="libro" required>
                    <option value="">-- Seleccionar libro --</option>
                    <?php
                    $libros = $conn->query("SELECT id, titulo, copias FROM libros ORDER BY titulo");
                    if ($libros) {
                        while ($l = $libros->fetch_assoc()) {
                            echo "<option value='{$l['id']}'>{$l['titulo']} ({$l['copias']} copias)</option>";
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>DÍAS DE PRÉSTAMO:</label>
                <input type="number" name="dias" placeholder="14" min="1" max="30" required>
            </div>

            <button type="submit" name="prestar">✓ REGISTRAR PRÉSTAMO</button>
        </form>

        <h2>► PRÉSTAMOS ACTIVOS</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ESTUDIANTE</th>
                    <th>LIBRO</th>
                    <th>DÍAS</th>
                    <th>ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "
                    SELECT p.id, e.nombre as estudiante, l.titulo as libro, p.dias
                    FROM prestamos p
                    JOIN estudiantes e ON p.estudiante_id = e.id
                    JOIN libros l ON p.libro_id = l.id
                    ORDER BY p.id DESC
                ";
                $result = $conn->query($query);
                if ($result && $result->num_rows > 0) {
                    while ($p = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$p['id']}</td>
                            <td>{$p['estudiante']}</td>
                            <td>{$p['libro']}</td>
                            <td>{$p['dias']}</td>
                            <td>
                                <a href='editar_prestamo.php?id={$p['id']}'>[EDIT]</a>
                                <a href='eliminar.php?tipo=prestamo&id={$p['id']}'>[DEL]</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No hay préstamos registrados</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="status-bar">
        ┌─────────────────────────────────────────────────────────────────┐
        │ [PRESTAMOS] Total: <?php echo $conn->query("SELECT COUNT(*) as cnt FROM prestamos")->fetch_assoc()['cnt']; ?> │ OK  │
        └─────────────────────────────────────────────────────────────────┘
    </div>

    <footer class="retro-footer">
        <a href="index.php">⏎ VOLVER AL MENÚ PRINCIPAL</a>
    </footer>
</div>
</body>
</html>
