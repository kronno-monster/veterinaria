<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');

requireLogin();

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $query = "SELECT id, nombre, especialidad, licencia, fecha_registro 
              FROM usuarios 
              WHERE tipo = 'doctor' 
              ORDER BY nombre";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'doctors' => $doctors
    ]);
}
?>