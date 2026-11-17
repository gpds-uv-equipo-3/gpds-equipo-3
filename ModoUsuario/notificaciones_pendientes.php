<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Debes iniciar sesión']);
    exit;
}
require '../config/db.php';
$idUsuario = (int)$_SESSION['user_id'];
$stmt = $conn->prepare('SELECT COUNT(*) AS pendientes FROM NotificacionCorreo WHERE idUsuario = ? AND leido = 0');
$stmt->bind_param('i', $idUsuario);
$stmt->execute();
$fila = $stmt->get_result()->fetch_assoc();
$stmt->close();
echo json_encode(['pendientes' => (int)($fila['pendientes'] ?? 0)]);
