<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

requireLogin();

$page_title = 'Dashboard';
$user = getCurrentUser();

include 'includes/header.php';
?>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-3 col-lg-2 sidebar p-3">
            <h5 class="mb-3">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </h5>
            
            <?php if ($user['tipo'] === 'cliente'): ?>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link active" href="#" onclick="showSection('mis-mascotas')">
                            <i class="fas fa-dog"></i> Mis Mascotas
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="#" onclick="showSection('doctores')">
                            <i class="fas fa-user-md"></i> Doctores
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="#" onclick="showSection('mis-consultas')">
                            <i class="fas fa-calendar-check"></i> Mis Consultas
                        </a>
                    </li>
                </ul>
            <?php else: ?>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link active" href="#" onclick="showSection('lista-espera')">
                            <i class="fas fa-clock"></i> Lista de Espera
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="#" onclick="showSection('consultas-activas')">
                            <i class="fas fa-stethoscope"></i> Consultas Activas
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="#" onclick="showSection('historial')">
                            <i class="fas fa-history"></i> Historial
                        </a>
                    </li>
                </ul>
            <?php endif; ?>
        </div>


        <div class="col-md-9 col-lg-10 p-4">
            <div id="alerts-container"></div>
            
            <?php if ($user['tipo'] === 'cliente'): ?>
                <?php include 'sections/client_sections.php'; ?>
            <?php else: ?>
                <?php include 'sections/doctor_sections.php'; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
let currentSection = '<?php echo $user['tipo'] === 'cliente' ? 'mis-mascotas' : 'lista-espera'; ?>';

function showSection(sectionName) {

    document.querySelectorAll('.content-section').forEach(section => {
        section.style.display = 'none';
    });
    

    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
    });
    

    const section = document.getElementById(sectionName);
    if (section) {
        section.style.display = 'block';
        currentSection = sectionName;
    }
    

    event.target.classList.add('active');
    

    loadSectionData(sectionName);
}

function loadSectionData(sectionName) {
    switch(sectionName) {
        case 'mis-mascotas':
            loadMyPets();
            break;
        case 'doctores':
            loadDoctors();
            break;
        case 'mis-consultas':
            loadMyConsultations();
            break;
        case 'lista-espera':
            loadPendingConsultations();
            break;
        case 'consultas-activas':
            loadActiveConsultations();
            break;
        case 'historial':
            loadConsultationHistory();
            break;
    }
}


document.addEventListener('DOMContentLoaded', function() {
    loadSectionData(currentSection);
});
</script>

<?php include 'includes/footer.php'; ?>