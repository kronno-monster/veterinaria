<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');

requireLogin();

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $query = "SELECT m.*, 
                     COUNT(r.id) as representantes_count
              FROM mascotas m 
              LEFT JOIN representantes r ON m.id = r.mascota_id 
              WHERE m.propietario_id = ? 
              GROUP BY m.id 
              ORDER BY m.fecha_registro DESC";
    
    $stmt = $db->prepare($query);
    $stmt->execute([$_SESSION['user_id']]);
    $pets = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'pets' => $pets
    ]);

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $especie = $_POST['especie'] ?? '';
    $raza = $_POST['raza'] ?? '';
    $edad = $_POST['edad'] ?? '';
    $peso = $_POST['peso'] ?? '';
    $color = $_POST['color'] ?? '';
    
    $rep_nombres = $_POST['rep_nombre'] ?? [];
    $rep_telefonos = $_POST['rep_telefono'] ?? [];
    $rep_emails = $_POST['rep_email'] ?? [];
    $rep_relaciones = $_POST['rep_relacion'] ?? [];
    
    if (empty($nombre) || empty($especie) || empty($raza) || empty($edad) || empty($peso) || empty($color)) {
        echo json_encode([
            'success' => false,
            'message' => 'Todos los campos de la mascota son obligatorios'
        ]);
        exit;
    }
    
    if (empty($rep_nombres) || empty($rep_telefonos) || empty($rep_relaciones)) {
        echo json_encode([
            'success' => false,
            'message' => 'Debe agregar al menos un representante'
        ]);
        exit;
    }
    
    try {
        $db->beginTransaction();
        

        $query = "INSERT INTO mascotas (nombre, especie, raza, edad, peso, color, propietario_id) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([$nombre, $especie, $raza, $edad, $peso, $color, $_SESSION['user_id']]);
        
        $mascota_id = $db->lastInsertId();
        

        $rep_query = "INSERT INTO representantes (mascota_id, nombre, telefono, email, relacion) VALUES (?, ?, ?, ?, ?)";
        $rep_stmt = $db->prepare($rep_query);
        
        for ($i = 0; $i < count($rep_nombres); $i++) {
            if (!empty($rep_nombres[$i]) && !empty($rep_telefonos[$i]) && !empty($rep_relaciones[$i])) {
                $rep_stmt->execute([
                    $mascota_id,
                    $rep_nombres[$i],
                    $rep_telefonos[$i],
                    $rep_emails[$i] ?? null,
                    $rep_relaciones[$i]
                ]);
            }
        }
        
        $db->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Mascota registrada exitosamente'
        ]);
        
    } catch (Exception $e) {
        $db->rollBack();
        echo json_encode([
            'success' => false,
            'message' => 'Error al registrar mascota: ' . $e->getMessage()
        ]);
    }
}
?>