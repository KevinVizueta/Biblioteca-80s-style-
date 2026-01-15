<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Préstamos Vencidos - BIBLIOTECA 80</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="scanlines"></div>
<div class="container">
    <div class="header-border">
        <div class="header">
            ╔══════════════════════════════════════════════════════════════╗
            ║        ◆ PRÉSTAMOS VENCIDOS (MAYOR A 14 DÍAS) - ALERTA ◆    ║
            ║                   ⚠ LIBROS NO DEVUELTOS ⚠                   ║
            ╚══════════════════════════════════════════════════════════════╝
        </div>
    </div>

    <div class="content">
        <h2>► LISTA DE PRÉSTAMOS VENCIDOS</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ESTUDIANTE</th>
                    <th>LIBRO</th>
                    <th>DÍAS VENCIDOS</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "
                    SELECT p.id, e.nombre as estudiante, l.titulo as libro, p.dias
                    FROM prestamos p
                    JOIN estudiantes e ON p.estudiante_id = e.id
                    JOIN libros l ON p.libro_id = l.id
                    WHERE p.dias > 14
                    ORDER BY p.dias DESC
                ";
                $result = $conn->query($query);
                if ($result && $result->num_rows > 0) {
                    while ($v = $result->fetch_assoc()) {
                        $exceso = $v['dias'] - 14;
                        echo "<tr>
                            <td>{$v['id']}</td>
                            <td>{$v['estudiante']}</td>
                            <td>{$v['libro']}</td>
                            <td><strong style='color: #ff6666;'>{$exceso} DÍAS ⚠</strong></td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align: center; color: #00ff00;'>✓ NO HAY PRÉSTAMOS VENCIDOS</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="status-bar">
        ┌─────────────────────────────────────────────────────────────────┐
        │ [ALERTAS] Vencidos: <?php $cnt = $conn->query("SELECT COUNT(*) as cnt FROM prestamos WHERE dias > 14")->fetch_assoc()['cnt']; echo $cnt; ?> │ OK  │
        └─────────────────────────────────────────────────────────────────┘
    </div>

    <footer class="retro-footer">
        <a href="index.php">⏎ VOLVER AL MENÚ PRINCIPAL</a>
    </footer>
</div>
</body>
</html>
