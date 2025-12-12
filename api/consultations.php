<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');

requireLogin();

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    
    switch ($action) {
        case 'my_consultations':

            requireClient();
            $query = "SELECT c.*, 
                             m.nombre as mascota_nombre,
                             u.nombre as doctor_nombre
                      FROM consultas c
                      JOIN mascotas m ON c.mascota_id = m.id
                      JOIN usuarios u ON c.doctor_id = u.id
                      WHERE c.cliente_id = ?
                      ORDER BY c.fecha_solicitud DESC";
            
            $stmt = $db->prepare($query);
            $stmt->execute([$_SESSION['user_id']]);
            $consultations = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'consultations' => $consultations
            ]);
            break;
            
        case 'pending':

            requireDoctor();
            $query = "SELECT c.*, 
                             m.nombre as mascota_nombre, m.especie as mascota_especie, 
                             m.raza as mascota_raza, m.edad as mascota_edad, 
                             m.peso as mascota_peso, m.color as mascota_color,
                             u.nombre as cliente_nombre, u.telefono as cliente_telefono,
                             GROUP_CONCAT(CONCAT(r.nombre, ',', r.telefono, ',', IFNULL(r.email, ''), ',', r.relacion) SEPARATOR '|') as representantes
                      FROM consultas c
                      JOIN mascotas m ON c.mascota_id = m.id
                      JOIN usuarios u ON c.cliente_id = u.id
                      LEFT JOIN representantes r ON m.id = r.mascota_id
                      WHERE c.doctor_id = ? AND c.estado = 'pendiente'
                      GROUP BY c.id
                      ORDER BY c.fecha_solicitud ASC";
            
            $stmt = $db->prepare($query);
            $stmt->execute([$_SESSION['user_id']]);
            $consultations = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'consultations' => $consultations
            ]);
            break;
            
        case 'active':

            requireDoctor();
            $query = "SELECT c.*, 
                             m.nombre as mascota_nombre,
                             u.nombre as cliente_nombre
                      FROM consultas c
                      JOIN mascotas m ON c.mascota_id = m.id
                      JOIN usuarios u ON c.cliente_id = u.id
                      WHERE c.doctor_id = ? AND c.estado = 'en_progreso'
                      ORDER BY c.fecha_inicio ASC";
            
            $stmt = $db->prepare($query);
            $stmt->execute([$_SESSION['user_id']]);
            $consultations = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'consultations' => $consultations
            ]);
            break;
            
        case 'history':

            requireDoctor();
            $query = "SELECT c.*, 
                             m.nombre as mascota_nombre,
                             u.nombre as cliente_nombre
                      FROM consultas c
                      JOIN mascotas m ON c.mascota_id = m.id
                      JOIN usuarios u ON c.cliente_id = u.id
                      WHERE c.doctor_id = ? AND c.estado IN ('completada', 'cancelada')
                      ORDER BY c.fecha_solicitud DESC";
            
            $stmt = $db->prepare($query);
            $stmt->execute([$_SESSION['user_id']]);
            $consultations = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'consultations' => $consultations
            ]);
            break;
            
        case 'report':

            $consultation_id = $_GET['id'] ?? '';
            
            if (empty($consultation_id)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'ID de consulta requerido'
                ]);
                exit;
            }
            

            $check_query = "SELECT cliente_id, doctor_id FROM consultas WHERE id = ?";
            $check_stmt = $db->prepare($check_query);
            $check_stmt->execute([$consultation_id]);
            $consultation_check = $check_stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$consultation_check || 
                ($consultation_check['cliente_id'] != $_SESSION['user_id'] && 
                 $consultation_check['doctor_id'] != $_SESSION['user_id'])) {
                echo json_encode([
                    'success' => false,
                    'message' => 'No tiene permisos para ver este reporte'
                ]);
                exit;
            }
            

            $query = "SELECT c.*, 
                             m.nombre as mascota_nombre, m.especie as mascota_especie, 
                             m.raza as mascota_raza, m.edad as mascota_edad, m.peso as mascota_peso,
                             cliente.nombre as cliente_nombre, cliente.email as cliente_email, 
                             cliente.telefono as cliente_telefono,
                             doctor.nombre as doctor_nombre, doctor.especialidad as doctor_especialidad
                      FROM consultas c
                      JOIN mascotas m ON c.mascota_id = m.id
                      JOIN usuarios cliente ON c.cliente_id = cliente.id
                      JOIN usuarios doctor ON c.doctor_id = doctor.id
                      WHERE c.id = ?";
            
            $stmt = $db->prepare($query);
            $stmt->execute([$consultation_id]);
            $consultation = $stmt->fetch(PDO::FETCH_ASSOC);
            

            $med_query = "SELECT * FROM medicamentos WHERE consulta_id = ?";
            $med_stmt = $db->prepare($med_query);
            $med_stmt->execute([$consultation_id]);
            $medicamentos = $med_stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $consultation['medicamentos'] = $medicamentos;
            
            echo json_encode([
                'success' => true,
                'consultation' => $consultation
            ]);
            break;
    }

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    requireClient();
    
    $mascota_id = $_POST['mascota_id'] ?? '';
    $doctor_id = $_POST['doctor_id'] ?? '';
    $motivo = $_POST['motivo'] ?? '';
    $descripcion_sintomas = $_POST['descripcion_sintomas'] ?? '';
    
    if (empty($mascota_id) || empty($doctor_id) || empty($motivo) || empty($descripcion_sintomas)) {
        echo json_encode([
            'success' => false,
            'message' => 'Todos los campos son obligatorios'
        ]);
        exit;
    }
    

    $check_query = "SELECT id FROM mascotas WHERE id = ? AND propietario_id = ?";
    $check_stmt = $db->prepare($check_query);
    $check_stmt->execute([$mascota_id, $_SESSION['user_id']]);
    
    if (!$check_stmt->fetch()) {
        echo json_encode([
            'success' => false,
            'message' => 'La mascota no existe o no le pertenece'
        ]);
        exit;
    }
    
    try {
        $query = "INSERT INTO consultas (mascota_id, doctor_id, cliente_id, motivo, descripcion_sintomas) 
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->execute([$mascota_id, $doctor_id, $_SESSION['user_id'], $motivo, $descripcion_sintomas]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Consulta solicitada exitosamente'
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al solicitar consulta: ' . $e->getMessage()
        ]);
    }

} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    requireDoctor();
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {

        parse_str(file_get_contents("php://input"), $input);
        if (empty($input)) {
            $input = $_POST;
        }
    }
    
    $action = $input['action'] ?? '';
    
    switch ($action) {
        case 'start':

            $consultation_id = $input['consultation_id'] ?? '';
            
            if (empty($consultation_id)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'ID de consulta requerido'
                ]);
                exit;
            }
            
            try {
                $query = "UPDATE consultas 
                          SET estado = 'en_progreso', fecha_inicio = NOW() 
                          WHERE id = ? AND doctor_id = ? AND estado = 'pendiente'";
                $stmt = $db->prepare($query);
                $stmt->execute([$consultation_id, $_SESSION['user_id']]);
                
                if ($stmt->rowCount() > 0) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Consulta iniciada exitosamente'
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'No se pudo iniciar la consulta'
                    ]);
                }
                
            } catch (Exception $e) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Error al iniciar consulta: ' . $e->getMessage()
                ]);
            }
            break;
            
        default:

            $consultation_id = $input['consultation_id'] ?? '';
            $diagnostico = $input['diagnostico'] ?? '';
            $tratamiento = $input['tratamiento'] ?? '';
            $observaciones = $input['observaciones'] ?? '';
            $costo = $input['costo'] ?? null;
            
            $med_nombres = $input['med_nombre'] ?? [];
            $med_dosis = $input['med_dosis'] ?? [];
            $med_frecuencias = $input['med_frecuencia'] ?? [];
            $med_duraciones = $input['med_duracion'] ?? [];
            
            if (empty($consultation_id) || empty($diagnostico) || empty($tratamiento)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Diagnóstico y tratamiento son obligatorios'
                ]);
                exit;
            }
            
            try {
                $db->beginTransaction();
                

                $query = "UPDATE consultas 
                          SET estado = 'completada', fecha_fin = NOW(), 
                              diagnostico = ?, tratamiento = ?, observaciones = ?, costo = ?
                          WHERE id = ? AND doctor_id = ? AND estado = 'en_progreso'";
                $stmt = $db->prepare($query);
                $stmt->execute([$diagnostico, $tratamiento, $observaciones, $costo, $consultation_id, $_SESSION['user_id']]);
                
                if ($stmt->rowCount() === 0) {
                    throw new Exception('No se pudo completar la consulta');
                }
                

                if (!empty($med_nombres)) {
                    $med_query = "INSERT INTO medicamentos (consulta_id, nombre, dosis, frecuencia, duracion) VALUES (?, ?, ?, ?, ?)";
                    $med_stmt = $db->prepare($med_query);
                    
                    for ($i = 0; $i < count($med_nombres); $i++) {
                        if (!empty($med_nombres[$i])) {
                            $med_stmt->execute([
                                $consultation_id,
                                $med_nombres[$i],
                                $med_dosis[$i] ?? '',
                                $med_frecuencias[$i] ?? '',
                                $med_duraciones[$i] ?? ''
                            ]);
                        }
                    }
                }
                
                $db->commit();
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Consulta completada exitosamente'
                ]);
                
            } catch (Exception $e) {
                $db->rollBack();
                echo json_encode([
                    'success' => false,
                    'message' => 'Error al completar consulta: ' . $e->getMessage()
                ]);
            }
            break;
    }
}
?>