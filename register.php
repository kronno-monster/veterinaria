<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$page_title = 'Registro';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $tipo = $_POST['tipo'] ?? 'cliente';
    $especialidad = $_POST['especialidad'] ?? null;
    $licencia = $_POST['licencia'] ?? null;
    
    if (!empty($nombre) && !empty($email) && !empty($password) && !empty($telefono)) {
        $database = new Database();
        $db = $database->getConnection();
        

        $checkQuery = "SELECT id FROM usuarios WHERE email = ?";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->execute([$email]);
        
        if ($checkStmt->fetch()) {
            $error = 'El email ya está registrado';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $query = "INSERT INTO usuarios (nombre, email, password, telefono, tipo, especialidad, licencia) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([$nombre, $email, $hashedPassword, $telefono, $tipo, $especialidad, $licencia])) {
                $success = 'Usuario registrado exitosamente. Puedes iniciar sesión ahora.';
            } else {
                $error = 'Error al registrar usuario';
            }
        }
    } else {
        $error = 'Por favor complete todos los campos obligatorios';
    }
}

include 'includes/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header text-center">
                    <h4><i class="fas fa-user-plus"></i> Registro de Usuario</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" id="registerForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre Completo *</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label">Contraseña *</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telefono" class="form-label">Teléfono *</label>
                                    <input type="tel" class="form-control" id="telefono" name="telefono" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tipo" class="form-label">Tipo de Usuario *</label>
                            <select class="form-select" id="tipo" name="tipo" onchange="toggleDoctorFields()">
                                <option value="cliente">Cliente</option>
                                <option value="doctor">Doctor</option>
                            </select>
                        </div>
                        
                        <div id="doctorFields" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="especialidad" class="form-label">Especialidad</label>
                                        <input type="text" class="form-control" id="especialidad" name="especialidad">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="licencia" class="form-label">Número de Licencia</label>
                                        <input type="text" class="form-control" id="licencia" name="licencia">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Registrarse</button>
                    </form>
                    
                    <hr>
                    <div class="text-center">
                        <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleDoctorFields() {
    const tipo = document.getElementById('tipo').value;
    const doctorFields = document.getElementById('doctorFields');
    
    if (tipo === 'doctor') {
        doctorFields.style.display = 'block';
        document.getElementById('especialidad').required = true;
        document.getElementById('licencia').required = true;
    } else {
        doctorFields.style.display = 'none';
        document.getElementById('especialidad').required = false;
        document.getElementById('licencia').required = false;
    }
}
</script>

<?php include 'includes/footer.php'; ?>