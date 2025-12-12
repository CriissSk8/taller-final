document.addEventListener('DOMContentLoaded', function() {
    cargarHabitaciones();
    cargarTemporadas();
    cargarReservas();
    
    document.getElementById('habitacionesTab').addEventListener('click', cargarHabitaciones);
    document.getElementById('temporadasTab').addEventListener('click', cargarTemporadas);
    document.getElementById('reservasTab').addEventListener('click', cargarReservas);
});

function guardarHabitacion(event) {
    event.preventDefault();
    
    const numero = document.getElementById('numHabitacion').value;
    const tipo = document.getElementById('tipoHabitacion').value;
    const capacidad = document.getElementById('capacidadHabitacion').value;
    const precio_base = document.getElementById('precioHabitacion').value;
    const descripcion = document.getElementById('descripcionHabitacion').value;
    
    const formData = new FormData();
    formData.append('numero', numero);
    formData.append('tipo', tipo);
    formData.append('capacidad', capacidad);
    formData.append('precio_base', precio_base);
    formData.append('descripcion', descripcion);
    
    fetch('api_habitaciones.php?action=crear', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Habitación creada exitosamente');
            bootstrap.Modal.getInstance(document.getElementById('modalHabitacion')).hide();
            document.getElementById('formHabitacion').reset();
            cargarHabitaciones();
        } else {
            alert('Error: ' + data.error);
        }
    });
}

function guardarTemporada(event) {
    event.preventDefault();
    
    const nombre = document.getElementById('nombreTemporada').value;
    const fecha_inicio = document.getElementById('fechaInicioTemporada').value;
    const fecha_fin = document.getElementById('fechaFinTemporada').value;
    const multiplicador = document.getElementById('multiplicadorTemporada').value;
    
    const formData = new FormData();
    formData.append('nombre', nombre);
    formData.append('fecha_inicio', fecha_inicio);
    formData.append('fecha_fin', fecha_fin);
    formData.append('multiplicador', multiplicador);
    
    fetch('api_temporadas.php?action=crear', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Temporada creada exitosamente');
            bootstrap.Modal.getInstance(document.getElementById('modalTemporada')).hide();
            document.getElementById('formTemporada').reset();
            cargarTemporadas();
        } else {
            alert('Error: ' + data.error);
        }
    });
}

function cargarHabitaciones() {
    fetch('api_habitaciones.php?action=listar')
        .then(response => response.json())
        .then(data => {
            const lista = document.getElementById('listaHabitaciones');
            lista.innerHTML = '';
            
            if (data.length === 0) {
                lista.innerHTML = '<p class="text-muted">No hay habitaciones registradas</p>';
                return;
            }
            
            data.forEach(hab => {
                const item = document.createElement('div');
                item.className = 'habitacion-item';
                item.innerHTML = `
                    <div class="habitacion-header">
                        <div class="habitacion-numero">Hab. ${hab.numero}</div>
                        <span class="habitacion-tipo">${hab.tipo}</span>
                    </div>
                    <div class="habitacion-info">
                        <div class="habitacion-info-item">
                            <span class="habitacion-info-label">Capacidad:</span>
                            <span>${hab.capacidad} personas</span>
                        </div>
                        <div class="habitacion-info-item">
                            <span class="habitacion-info-label">Precio Base:</span>
                            <span>$${parseFloat(hab.precio_base).toFixed(2)}</span>
                        </div>
                        <div class="habitacion-info-item">
                            <span class="habitacion-info-label">Estado:</span>
                            <span class="badge badge-${hab.estado}">${hab.estado}</span>
                        </div>
                    </div>
                    <p class="habitacion-descripcion">${hab.descripcion}</p>
                    <div class="habitacion-actions">
                        <button class="btn btn-warning" onclick="editarHabitacion(${hab.id}, '${hab.numero}', '${hab.tipo}', ${hab.capacidad}, ${hab.precio_base}, '${hab.descripcion}')">
                            <i class="fas fa-edit"></i> Editar
                        </button>
                        <button class="btn btn-danger" onclick="eliminarHabitacion(${hab.id})">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </div>
                `;
                lista.appendChild(item);
            });
        });
}

function editarHabitacion(id, numero, tipo, capacidad, precio, descripcion) {
    document.getElementById('numHabitacion').value = numero;
    document.getElementById('tipoHab').value = tipo;
    document.getElementById('capacidadHab').value = capacidad;
    document.getElementById('precioHab').value = precio;
    document.getElementById('descripcionHab').value = descripcion;
    
    const modal = new bootstrap.Modal(document.getElementById('modalHabitacion'));
    modal.show();
}

function eliminarHabitacion(id) {
    if (confirm('¿Está seguro de que desea eliminar esta habitación?')) {
        fetch('api_habitaciones.php?action=eliminar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'id=' + id
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Habitación eliminada');
                cargarHabitaciones();
            } else {
                alert('Error: ' + data.error);
            }
        });
    }
}

function cargarTemporadas() {
    fetch('api_temporadas.php?action=listar')
        .then(response => response.json())
        .then(data => {
            const lista = document.getElementById('listaTemporadas');
            lista.innerHTML = '';
            
            if (data.length === 0) {
                lista.innerHTML = '<p class="text-muted">No hay temporadas registradas</p>';
                return;
            }
            
            data.forEach(temp => {
                const item = document.createElement('div');
                item.className = 'temporada-item';
                item.innerHTML = `
                    <div class="temporada-nombre">${temp.nombre}</div>
                    <div class="temporada-fecha">
                        <i class="fas fa-calendar"></i> ${temp.fecha_inicio}
                    </div>
                    <div class="temporada-fecha">
                        <i class="fas fa-calendar"></i> ${temp.fecha_fin}
                    </div>
                    <div class="temporada-multiplicador">${(temp.multiplicador * 100).toFixed(0)}%</div>
                    <button class="btn btn-danger btn-sm" onclick="eliminarTemporada(${temp.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                `;
                lista.appendChild(item);
            });
        });
}

function eliminarTemporada(id) {
    if (confirm('¿Está seguro de que desea eliminar esta temporada?')) {
        fetch('api_temporadas.php?action=eliminar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'id=' + id
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Temporada eliminada');
                cargarTemporadas();
            } else {
                alert('Error: ' + data.error);
            }
        });
    }
}

function cargarReservas() {
    fetch('api_reservas.php?action=listar')
        .then(response => response.json())
        .then(data => {
            const lista = document.getElementById('listaReservasAdmin');
            lista.innerHTML = '';
            
            if (data.length === 0) {
                lista.innerHTML = '<p class="text-muted">No hay reservas</p>';
                return;
            }
            
            data.forEach(res => {
                const item = document.createElement('div');
                item.className = 'reserva-item';
                
                const habitaciones = res.detalles.map(d => `${d.numero} (${d.cantidad_noches} noches)`).join(', ');
                const huespedes = res.huespedes.map(h => h.nombre).join(', ');
                
                item.innerHTML = `
                    <div class="reserva-header">
                        <div class="reserva-id">Reserva #${res.id}</div>
                        <span class="reserva-estado">${res.estado}</span>
                    </div>
                    <div class="reserva-grid">
                        <div class="reserva-field">
                            <span class="reserva-label">Usuario</span>
                            <span class="reserva-value">${res.usuario_nombre}</span>
                            <span class="reserva-label" style="font-size: 0.8rem; margin-top: 4px;">${res.usuario_email}</span>
                        </div>
                        <div class="reserva-field">
                            <span class="reserva-label">Habitaciones</span>
                            <span class="reserva-value">${habitaciones}</span>
                        </div>
                        <div class="reserva-field">
                            <span class="reserva-label">Fechas</span>
                            <span class="reserva-value">${res.fecha_entrada} → ${res.fecha_salida}</span>
                        </div>
                        <div class="reserva-field">
                            <span class="reserva-label">Total</span>
                            <span class="reserva-value">$${parseFloat(res.total).toFixed(2)}</span>
                        </div>
                    </div>
                    <div class="reserva-field">
                        <span class="reserva-label">Huéspedes</span>
                        <span class="reserva-value">${huespedes}</span>
                    </div>
                    ${res.notas ? `<div class="reserva-field" style="margin-top: 12px;"><span class="reserva-label">Notas</span><span class="reserva-value">${res.notas}</span></div>` : ''}
                `;
                lista.appendChild(item);
            });
        });
}
