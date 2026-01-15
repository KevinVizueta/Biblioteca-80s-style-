<?php
include "db.php";

$tipo = $_GET['tipo'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    if ($tipo === 'libro') {
        $stmt = $conn->prepare("DELETE FROM libros WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    } elseif ($tipo === 'estudiante') {
        $stmt = $conn->prepare("DELETE FROM estudiantes WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    } elseif ($tipo === 'prestamo') {
        $stmt = $conn->prepare("DELETE FROM prestamos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: index.php");
exit();
?>
