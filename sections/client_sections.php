
<div id="mis-mascotas" class="content-section">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-dog"></i> Mis Mascotas</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPetModal">
            <i class="fas fa-plus"></i> Registrar Mascota
        </button>
    </div>
    <div id="pets-container" class="row">

    </div>
</div>


<div id="doctores" class="content-section" style="display: none;">
    <h2><i class="fas fa-user-md"></i> Doctores Disponibles</h2>
    <div id="doctors-container" class="row">

    </div>
</div>


<div id="mis-consultas" class="content-section" style="display: none;">
    <h2><i class="fas fa-calendar-check"></i> Mis Consultas</h2>
    <div id="consultations-container">

    </div>
</div>


<div class="modal fade" id="addPetModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Nueva Mascota</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addPetForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nombre *</label>
                                <input type="text" class="form-control" name="nombre" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Especie *</label>
                                <input type="text" class="form-control" name="especie" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Raza *</label>
                                <input type="text" class="form-control" name="raza" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Edad (años) *</label>
                                <input type="number" class="form-control" name="edad" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Peso (kg) *</label>
                                <input type="number" step="0.1" class="form-control" name="peso" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Color *</label>
                                <input type="text" class="form-control" name="color" required>
                            </div>
                        </div>
                    </div>
                    
                    <h5>Representantes</h5>
                    <div id="representantes-container">
                        <div class="representante-form border p-3 mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nombre *</label>
                                        <input type="text" class="form-control" name="rep_nombre[]" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Teléfono *</label>
                                        <input type="tel" class="form-control" name="rep_telefono[]" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="rep_email[]">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Relación *</label>
                                        <input type="text" class="form-control" name="rep_relacion[]" placeholder="Propietario, Cuidador, etc." required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary" onclick="addRepresentante()">
                        <i class="fas fa-plus"></i> Agregar Otro Representante
                    </button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Registrar Mascota</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="consultationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Solicitar Consulta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="consultationForm">
                <div class="modal-body">
                    <input type="hidden" id="doctor_id" name="doctor_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Mascota *</label>
                        <select class="form-select" name="mascota_id" id="mascota_select" required>
                            <option value="">Seleccionar mascota...</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Motivo de la consulta *</label>
                        <input type="text" class="form-control" name="motivo" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Descripción de síntomas *</label>
                        <textarea class="form-control" name="descripcion_sintomas" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Solicitar Consulta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function loadMyPets() {
    fetch('api/pets.php')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('pets-container');
            if (data.success && data.pets.length > 0) {
                container.innerHTML = data.pets.map(pet => `
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card pet-card h-100">
                            <div class="card-header">
                                <h5 class="mb-0">${pet.nombre}</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Especie:</strong> ${pet.especie}</p>
                                <p><strong>Raza:</strong> ${pet.raza}</p>
                                <p><strong>Edad:</strong> ${pet.edad} años</p>
                                <p><strong>Peso:</strong> ${pet.peso} kg</p>
                                <p><strong>Color:</strong> ${pet.color}</p>
                                <p><strong>Representantes:</strong> ${pet.representantes_count}</p>
                            </div>
                            <div class="card-footer">
                                <button class="btn btn-info btn-sm" onclick="viewPetDetails(${pet.id})">
                                    <i class="fas fa-eye"></i> Ver Detalles
                                </button>
                            </div>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="col-12"><div class="alert alert-info">No tienes mascotas registradas aún.</div></div>';
            }
        });
}

function loadDoctors() {
    fetch('api/doctors.php')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('doctors-container');
            if (data.success && data.doctors.length > 0) {
                container.innerHTML = data.doctors.map(doctor => `
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="mb-0">Dr. ${doctor.nombre}</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Especialidad:</strong> ${doctor.especialidad}</p>
                                <p><strong>Licencia:</strong> ${doctor.licencia}</p>
                            </div>
                            <div class="card-footer">
                                <button class="btn btn-primary btn-sm" onclick="requestConsultation(${doctor.id})">
                                    <i class="fas fa-calendar-plus"></i> Solicitar Consulta
                                </button>
                            </div>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="col-12"><div class="alert alert-info">No hay doctores disponibles.</div></div>';
            }
        });
}

function loadMyConsultations() {
    fetch('api/consultations.php?action=my_consultations')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('consultations-container');
            if (data.success && data.consultations.length > 0) {
                container.innerHTML = data.consultations.map(consultation => `
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between">
                            <h6>Consulta para ${consultation.mascota_nombre}</h6>
                            <span class="badge bg-${getStatusColor(consultation.estado)}">${consultation.estado}</span>
                        </div>
                        <div class="card-body">
                            <p><strong>Doctor:</strong> Dr. ${consultation.doctor_nombre}</p>
                            <p><strong>Motivo:</strong> ${consultation.motivo}</p>
                            <p><strong>Fecha:</strong> ${formatDate(consultation.fecha_solicitud)}</p>
                            ${consultation.estado === 'completada' ? `
                                <button class="btn btn-info btn-sm" onclick="viewReport(${consultation.id})">
                                    <i class="fas fa-file-medical"></i> Ver Reporte
                                </button>
                            ` : ''}
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="alert alert-info">No tienes consultas registradas.</div>';
            }
        });
}

function addRepresentante() {
    const container = document.getElementById('representantes-container');
    const newForm = document.createElement('div');
    newForm.className = 'representante-form border p-3 mb-3';
    newForm.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Nombre *</label>
                    <input type="text" class="form-control" name="rep_nombre[]" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Teléfono *</label>
                    <input type="tel" class="form-control" name="rep_telefono[]" required>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="rep_email[]">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Relación *</label>
                    <input type="text" class="form-control" name="rep_relacion[]" placeholder="Propietario, Cuidador, etc." required>
                </div>
            </div>
        </div>
        <button type="button" class="btn btn-danger btn-sm" onclick="removeRepresentante(this)">
            <i class="fas fa-trash"></i> Eliminar
        </button>
    `;
    container.appendChild(newForm);
}

function removeRepresentante(button) {
    button.closest('.representante-form').remove();
}

function requestConsultation(doctorId) {
    document.getElementById('doctor_id').value = doctorId;
    

    fetch('api/pets.php')
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById('mascota_select');
            select.innerHTML = '<option value="">Seleccionar mascota...</option>';
            
            if (data.success && data.pets.length > 0) {
                data.pets.forEach(pet => {
                    select.innerHTML += `<option value="${pet.id}">${pet.nombre} (${pet.especie})</option>`;
                });
            }
        });
    
    new bootstrap.Modal(document.getElementById('consultationModal')).show();
}

function getStatusColor(status) {
    switch(status) {
        case 'pendiente': return 'warning';
        case 'en_progreso': return 'info';
        case 'completada': return 'success';
        case 'cancelada': return 'danger';
        default: return 'secondary';
    }
}


document.getElementById('addPetForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('api/pets.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Mascota registrada exitosamente');
            bootstrap.Modal.getInstance(document.getElementById('addPetModal')).hide();
            this.reset();
            loadMyPets();
        } else {
            showAlert(data.message, 'danger');
        }
    });
});

document.getElementById('consultationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('api/consultations.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Consulta solicitada exitosamente');
            bootstrap.Modal.getInstance(document.getElementById('consultationModal')).hide();
            this.reset();
        } else {
            showAlert(data.message, 'danger');
        }
    });
});
</script>