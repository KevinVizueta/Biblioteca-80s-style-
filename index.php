<?php error_reporting(E_ALL); ini_set('display_errors', 1); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIBLIOTECA 80</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="scanlines"></div>
<div class="container">
    <div class="header-border">
        <div class="header">
            ╔══════════════════════════════════════════════════════════════╗
            ║                  ◆ SISTEMA DE BIBLIOTECA ◆                  ║
            ║                      ESCOLAR EDITION                         ║
            ║                                                              ║
            ║                    ▼ CONEXIÓN ACTIVA ▼                      ║
            ╚══════════════════════════════════════════════════════════════╝
        </div>
    </div>

    <nav class="menu">
        <div class="menu-item"><a href="libros.php">► GESTIÓN LIBROS</a></div>
        <div class="menu-item"><a href="estudiante.php">► ESTUDIANTES</a></div>
        <div class="menu-item"><a href="prestamos.php">► PRÉSTAMOS</a></div>
        <div class="menu-item"><a href="vencidos.php">► VENCIDOS</a></div>
        <div class="menu-item"><a href="leidos.php">► TOP LEÍDOS</a></div>
    </nav>

    <div class="status-bar">
        ┌─────────────────────────────────────────────────────────────────┐
        │ [SIST] READY │ [██████████████████████████████████░░] 100% │ OK  │
        └─────────────────────────────────────────────────────────────────┘
    </div>

    <footer class="retro-footer">
        ╔════════════════════════════════════════════════════════════════╗
        ║  C64 BASIC v2.0 © 1987 BIBLIOTECA EDITION │ 64K RAM │ 1.023MHz ║
        ╚════════════════════════════════════════════════════════════════╝
    </footer>
</div>
</body>
</html>
