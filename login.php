<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$page_title = 'Iniciar Sesión';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (!empty($email) && !empty($password)) {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT id, nombre, email, password, tipo, especialidad FROM usuarios WHERE email = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$email]);
        
        if ($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nombre'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_type'] = $user['tipo'];
                $_SESSION['user_especialidad'] = $user['especialidad'];
                
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Credenciales incorrectas';
            }
        } else {
            $error = 'Usuario no encontrado';
        }
    } else {
        $error = 'Por favor complete todos los campos';
    }
}

include 'includes/header.php';
?>

<div class="container-fluid vh-100">
    <div class="row h-100">
        <div class="col-md-6 d-flex align-items-center justify-content-center bg-primary">
            <div class="text-center text-white">
                <i class="fas fa-paw fa-5x mb-4"></i>
                <h1>Veterinaria Digital</h1>
                <p class="lead">Sistema integral de gestión veterinaria</p>
            </div>
        </div>
        <div class="col-md-6 d-flex align-items-center justify-content-center">
            <div class="card shadow" style="width: 400px;">
                <div class="card-header text-center">
                    <h4><i class="fas fa-sign-in-alt"></i> Iniciar Sesión</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Ingresar</button>
                    </form>
                    
                    <hr>
                    <div class="text-center">
                        <p>¿No tienes cuenta? <a href="register.php">Regístrate aquí</a></p>
                    </div>
                    
                    <div class="mt-4">
                        <h6>Usuarios de prueba:</h6>
                        <small class="text-muted">
                            <strong>Doctores:</strong><br>
                            carlos@veterinaria.com<br>
                            ana@veterinaria.com<br>
                            luis@veterinaria.com<br><br>
                            <strong>Clientes:</strong><br>
                            maria@cliente.com<br>
                            pedro@cliente.com<br><br>
                            <strong>Contraseña:</strong> password123
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>