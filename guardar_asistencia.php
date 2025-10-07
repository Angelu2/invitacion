<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);

    if (!empty($nombre)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO asistentes (nombre) VALUES (:nombre)");
            $stmt->execute(['nombre' => $nombre]);

            // ✅ Redirige a la página de agradecimiento
            header("Location: gracias.html");
            exit;
        } catch (PDOException $e) {
            echo "<script>
                alert('⚠️ Error al guardar: " . $e->getMessage() . "');
                window.history.back();
            </script>";
        }
    } else {
        echo "<script>
            alert('Por favor, ingresa tu nombre antes de confirmar.');
            window.history.back();
        </script>";
    }
}
?>
