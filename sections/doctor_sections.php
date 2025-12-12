
<div id="lista-espera" class="content-section">
    <h2><i class="fas fa-clock"></i> Mascotas en Lista de Espera</h2>
    <div id="pending-consultations-container">

    </div>
</div>


<div id="consultas-activas" class="content-section" style="display: none;">
    <h2><i class="fas fa-stethoscope"></i> Consultas en Progreso</h2>
    <div id="active-consultations-container">

    </div>
</div>


<div id="historial" class="content-section" style="display: none;">
    <h2><i class="fas fa-history"></i> Historial de Consultas</h2>
    <div id="consultation-history-container">

    </div>
</div>


<div class="modal fade" id="completeConsultationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Completar Consulta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="completeConsultationForm">
                <div class="modal-body">
                    <input type="hidden" id="consultation_id" name="consultation_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Diagnóstico *</label>
                        <textarea class="form-control" name="diagnostico" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tratamiento *</label>
                        <textarea class="form-control" name="tratamiento" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea class="form-control" name="observaciones" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Costo de la consulta</label>
                        <input type="number" step="0.01" class="form-control" name="costo">
                    </div>
                    
                    <h5>Medicamentos</h5>
                    <div id="medicamentos-container">
                        <div class="medicamento-form border p-3 mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nombre del medicamento</label>
                                        <input type="text" class="form-control" name="med_nombre[]">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Dosis</label>
                                        <input type="text" class="form-control" name="med_dosis[]">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Frecuencia</label>
                                        <input type="text" class="form-control" name="med_frecuencia[]" placeholder="Cada 8 horas">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Duración</label>
                                        <input type="text" class="form-control" name="med_duracion[]" placeholder="7 días">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary" onclick="addMedicamento()">
                        <i class="fas fa-plus"></i> Agregar Medicamento
                    </button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Completar Consulta</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="reportModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reporte Médico</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="report-content">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" onclick="printReport()">
                    <i class="fas fa-print"></i> Imprimir
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function loadPendingConsultations() {
    fetch('api/consultations.php?action=pending')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('pending-consultations-container');
            if (data.success && data.consultations.length > 0) {
                container.innerHTML = data.consultations.map(consultation => `
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-paw"></i> ${consultation.mascota_nombre} 
                                <small class="text-muted">(${consultation.mascota_especie} - ${consultation.mascota_raza})</small>
                            </h6>
                            <span class="badge bg-warning">Pendiente</span>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <p><strong>Cliente:</strong> ${consultation.cliente_nombre}</p>
                                    <p><strong>Teléfono:</strong> ${consultation.cliente_telefono}</p>
                                    <p><strong>Motivo:</strong> ${consultation.motivo}</p>
                                    <p><strong>Síntomas:</strong> ${consultation.descripcion_sintomas}</p>
                                    <p><strong>Fecha solicitud:</strong> ${formatDate(consultation.fecha_solicitud)}</p>
                                    
                                    <h6>Representantes de la mascota:</h6>
                                    <div class="representantes-info">
                                        ${consultation.representantes ? consultation.representantes.split('|').map(rep => {
                                            const [nombre, telefono, email, relacion] = rep.split(',');
                                            return `<small class="d-block"><strong>${nombre}</strong> (${relacion}) - ${telefono} ${email ? '- ' + email : ''}</small>`;
                                        }).join('') : 'No hay representantes registrados'}
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="pet-info bg-light p-3 rounded">
                                        <h6>Datos de la mascota:</h6>
                                        <p><strong>Edad:</strong> ${consultation.mascota_edad} años</p>
                                        <p><strong>Peso:</strong> ${consultation.mascota_peso} kg</p>
                                        <p><strong>Color:</strong> ${consultation.mascota_color}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button class="btn btn-primary btn-sm" onclick="startConsultation(${consultation.id})">
                                <i class="fas fa-play"></i> Iniciar Consulta
                            </button>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="alert alert-info">No hay consultas pendientes.</div>';
            }
        });
}

function loadActiveConsultations() {
    fetch('api/consultations.php?action=active')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('active-consultations-container');
            if (data.success && data.consultations.length > 0) {
                container.innerHTML = data.consultations.map(consultation => `
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-paw"></i> ${consultation.mascota_nombre}
                            </h6>
                            <span class="badge bg-info">En Progreso</span>
                        </div>
                        <div class="card-body">
                            <p><strong>Cliente:</strong> ${consultation.cliente_nombre}</p>
                            <p><strong>Motivo:</strong> ${consultation.motivo}</p>
                            <p><strong>Iniciada:</strong> ${formatDate(consultation.fecha_inicio)}</p>
                            <p><strong>Duración:</strong> ${calculateDuration(consultation.fecha_inicio)}</p>
                        </div>
                        <div class="card-footer">
                            <button class="btn btn-success btn-sm" onclick="completeConsultation(${consultation.id})">
                                <i class="fas fa-check"></i> Completar Consulta
                            </button>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="alert alert-info">No hay consultas en progreso.</div>';
            }
        });
}

function loadConsultationHistory() {
    fetch('api/consultations.php?action=history')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('consultation-history-container');
            if (data.success && data.consultations.length > 0) {
                container.innerHTML = data.consultations.map(consultation => `
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-paw"></i> ${consultation.mascota_nombre}
                            </h6>
                            <span class="badge bg-${getStatusColor(consultation.estado)}">${consultation.estado}</span>
                        </div>
                        <div class="card-body">
                            <p><strong>Cliente:</strong> ${consultation.cliente_nombre}</p>
                            <p><strong>Fecha:</strong> ${formatDate(consultation.fecha_solicitud)}</p>
                            <p><strong>Diagnóstico:</strong> ${consultation.diagnostico || 'N/A'}</p>
                        </div>
                        <div class="card-footer">
                            <button class="btn btn-info btn-sm" onclick="viewReport(${consultation.id})">
                                <i class="fas fa-file-medical"></i> Ver Reporte Completo
                            </button>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<div class="alert alert-info">No hay historial de consultas.</div>';
            }
        });
}

function startConsultation(consultationId) {
    if (confirm('¿Está seguro de que desea iniciar esta consulta?')) {
        fetch('api/consultations.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'start',
                consultation_id: consultationId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Consulta iniciada exitosamente');
                loadPendingConsultations();
                loadActiveConsultations();
            } else {
                showAlert(data.message, 'danger');
            }
        });
    }
}

function completeConsultation(consultationId) {
    document.getElementById('consultation_id').value = consultationId;
    new bootstrap.Modal(document.getElementById('completeConsultationModal')).show();
}

function addMedicamento() {
    const container = document.getElementById('medicamentos-container');
    const newForm = document.createElement('div');
    newForm.className = 'medicamento-form border p-3 mb-3';
    newForm.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Nombre del medicamento</label>
                    <input type="text" class="form-control" name="med_nombre[]">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Dosis</label>
                    <input type="text" class="form-control" name="med_dosis[]">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Frecuencia</label>
                    <input type="text" class="form-control" name="med_frecuencia[]" placeholder="Cada 8 horas">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Duración</label>
                    <input type="text" class="form-control" name="med_duracion[]" placeholder="7 días">
                </div>
            </div>
        </div>
        <button type="button" class="btn btn-danger btn-sm" onclick="removeMedicamento(this)">
            <i class="fas fa-trash"></i> Eliminar
        </button>
    `;
    container.appendChild(newForm);
}

function removeMedicamento(button) {
    button.closest('.medicamento-form').remove();
}

function calculateDuration(startDate) {
    const start = new Date(startDate);
    const now = new Date();
    const diff = now - start;
    
    const hours = Math.floor(diff / (1000 * 60 * 60));
    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
    
    if (hours > 0) {
        return `${hours}h ${minutes}m`;
    } else {
        return `${minutes}m`;
    }
}

function viewReport(consultationId) {
    fetch(`api/consultations.php?action=report&id=${consultationId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const consultation = data.consultation;
                document.getElementById('report-content').innerHTML = `
                    <div class="report-header text-center mb-4">
                        <h4>Reporte Médico Veterinario</h4>
                        <hr>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Información del Paciente</h6>
                            <p><strong>Nombre:</strong> ${consultation.mascota_nombre}</p>
                            <p><strong>Especie:</strong> ${consultation.mascota_especie}</p>
                            <p><strong>Raza:</strong> ${consultation.mascota_raza}</p>
                            <p><strong>Edad:</strong> ${consultation.mascota_edad} años</p>
                            <p><strong>Peso:</strong> ${consultation.mascota_peso} kg</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Información del Propietario</h6>
                            <p><strong>Nombre:</strong> ${consultation.cliente_nombre}</p>
                            <p><strong>Email:</strong> ${consultation.cliente_email}</p>
                            <p><strong>Teléfono:</strong> ${consultation.cliente_telefono}</p>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h6>Información de la Consulta</h6>
                        <p><strong>Doctor:</strong> Dr. ${consultation.doctor_nombre}</p>
                        <p><strong>Especialidad:</strong> ${consultation.doctor_especialidad}</p>
                        <p><strong>Fecha de inicio:</strong> ${formatDate(consultation.fecha_inicio)}</p>
                        <p><strong>Fecha de finalización:</strong> ${formatDate(consultation.fecha_fin)}</p>
                        <p><strong>Motivo:</strong> ${consultation.motivo}</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6>Diagnóstico</h6>
                        <p>${consultation.diagnostico}</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6>Tratamiento</h6>
                        <p>${consultation.tratamiento}</p>
                    </div>
                    
                    ${consultation.medicamentos && consultation.medicamentos.length > 0 ? `
                        <div class="mb-4">
                            <h6>Medicamentos Recetados</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Medicamento</th>
                                            <th>Dosis</th>
                                            <th>Frecuencia</th>
                                            <th>Duración</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${consultation.medicamentos.map(med => `
                                            <tr>
                                                <td>${med.nombre}</td>
                                                <td>${med.dosis}</td>
                                                <td>${med.frecuencia}</td>
                                                <td>${med.duracion}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    ` : ''}
                    
                    ${consultation.observaciones ? `
                        <div class="mb-4">
                            <h6>Observaciones</h6>
                            <p>${consultation.observaciones}</p>
                        </div>
                    ` : ''}
                    
                    ${consultation.costo ? `
                        <div class="mb-4">
                            <h6>Costo de la Consulta</h6>
                            <p><strong>$${consultation.costo}</strong></p>
                        </div>
                    ` : ''}
                `;
                
                new bootstrap.Modal(document.getElementById('reportModal')).show();
            } else {
                showAlert(data.message, 'danger');
            }
        });
}

function printReport() {
    const content = document.getElementById('report-content').innerHTML;
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>Reporte Médico</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
                <style>
                    @media print {
                        .btn { display: none; }
                    }
                </style>
            </head>
            <body class="container mt-4">
                ${content}
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}


document.getElementById('completeConsultationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('api/consultations.php', {
        method: 'PUT',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Consulta completada exitosamente');
            bootstrap.Modal.getInstance(document.getElementById('completeConsultationModal')).hide();
            this.reset();
            loadActiveConsultations();
            loadConsultationHistory();
        } else {
            showAlert(data.message, 'danger');
        }
    });
});
</script>