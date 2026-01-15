<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Libros Más Leídos - BIBLIOTECA 80</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="scanlines"></div>
<div class="container">
    <div class="header-border">
        <div class="header">
            ╔══════════════════════════════════════════════════════════════╗
            ║          ◆ LIBROS MÁS LEÍDOS - TOP 10 - BIBLIOTECA ◆       ║
            ║                   ESTADÍSTICAS DE LECTURA                    ║
            ╚══════════════════════════════════════════════════════════════╝
        </div>
    </div>

    <div class="content">
        <h2>► CLASIFICACIÓN DE LIBROS POR POPULARIDAD</h2>
        <table>
            <thead>
                <tr>
                    <th>POSICIÓN</th>
                    <th>TÍTULO</th>
                    <th>VECES LEÍDO</th>
                    <th>POPULARIDAD</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("
                    SELECT id, titulo, veces_leido FROM libros 
                    ORDER BY veces_leido DESC 
                    LIMIT 10
                ");
                
                if ($result && $result->num_rows > 0) {
                    $posicion = 1;
                    $max_veces = 0;
                    
                    // Obtener el máximo para calcular porcentaje
                    $max_result = $conn->query("SELECT MAX(veces_leido) as max FROM libros");
                    $max_veces = $max_result->fetch_assoc()['max'] ?? 1;
                    
                    $conn->data_seek($result, 0);
                    
                    while ($libro = $result->fetch_assoc()) {
                        $porcentaje = ($max_veces > 0) ? floor(($libro['veces_leido'] / $max_veces) * 100) : 0;
                        $barra = str_repeat("▓", $porcentaje / 5) . str_repeat("░", (100 - $porcentaje) / 5);
                        
                        $medal = '';
                        if ($posicion == 1) $medal = '🥇';
                        elseif ($posicion == 2) $medal = '🥈';
                        elseif ($posicion == 3) $medal = '🥉';
                        
                        echo "<tr>
                            <td>$medal #$posicion</td>
                            <td>{$libro['titulo']}</td>
                            <td>{$libro['veces_leido']}</td>
                            <td>$barra $porcentaje%</td>
                        </tr>";
                        $posicion++;
                    }
                } else {
                    echo "<tr><td colspan='4'>No hay datos de lectura</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="status-bar">
        ┌─────────────────────────────────────────────────────────────────┐
        │ [ESTADÍSTICAS] Total libros: <?php echo $conn->query("SELECT COUNT(*) as cnt FROM libros")->fetch_assoc()['cnt']; ?> │ OK  │
        └─────────────────────────────────────────────────────────────────┘
    </div>

    <footer class="retro-footer">
        <a href="index.php">⏎ VOLVER AL MENÚ PRINCIPAL</a>
    </footer>
</div>
</body>
</html>
