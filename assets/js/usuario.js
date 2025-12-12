let habitacionSeleccionada = null;
let fechaEntradaReserva = null;
let fechaSalidaReserva = null;
let huespedActual = [];
let diasReserva = 0;

document.addEventListener('DOMContentLoaded', function() {
    cargarMisReservas();
    
    const hoy = new Date().toISOString().split('T')[0];
    document.getElementById('fechaEntrada').min = hoy;
    document.getElementById('fechaSalida').min = hoy;
    
    document.getElementById('fechaEntrada').addEventListener('change', function() {
        const entrada = new Date(this.value);
        entrada.setDate(entrada.getDate() + 1);
        document.getElementById('fechaSalida').min = entrada.toISOString().split('T')[0];
    });
    
    document.getElementById('formBusqueda').addEventListener('submit', buscarHabitaciones);
    
    document.getElementById('reservasTab').addEventListener('click', cargarMisReservas);
});

function buscarHabitaciones(event) {
    event.preventDefault();
    
    const fechaEntrada = document.getElementById('fechaEntrada').value;
    const fechaSalida = document.getElementById('fechaSalida').value;
    const tipo = document.getElementById('tipoHabitacion').value;
    
    if (new Date(fechaEntrada) >= new Date(fechaSalida)) {
        alert('La fecha de salida debe ser posterior a la de entrada');
        return;
    }
    
    fechaEntradaReserva = fechaEntrada;
    fechaSalidaReserva = fechaSalida;
    
    const params = new URLSearchParams({
        action: 'buscar',
        fecha_entrada: fechaEntrada,
        fecha_salida: fechaSalida,
        tipo: tipo
    });
    
    fetch('api_habitaciones.php?' + params)
        .then(response => response.json())
        .then(data => mostrarHabitacionesDisponibles(data, fechaEntrada, fechaSalida))
        .catch(error => console.error('Error:', error));
}

function mostrarHabitacionesDisponibles(habitaciones, fechaEntrada, fechaSalida) {
    const contenedor = document.getElementById('habitacionesDisponibles');
    contenedor.innerHTML = '';
    
    if (habitaciones.length === 0) {
        contenedor.innerHTML = '<p class="text-muted">No hay habitaciones disponibles para esas fechas</p>';
        return;
    }
    
    const dias = Math.ceil((new Date(fechaSalida) - new Date(fechaEntrada)) / (1000 * 60 * 60 * 24));
    
    habitaciones.forEach(hab => {
        fetch(`api_habitaciones.php?action=calcular_precio&habitacion_id=${hab.id}&fecha_entrada=${fechaEntrada}&fecha_salida=${fechaSalida}`)
            .then(response => response.json())
            .then(precio => {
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
                            <span class="habitacion-info-label">Precio/noche:</span>
                            <span>$${precio.precio_noche.toFixed(2)}</span>
                        </div>
                        <div class="habitacion-info-item">
                            <span class="habitacion-info-label">Total (${dias} noches):</span>
                            <span style="font-weight: 700; color: #333;">$${precio.total.toFixed(2)}</span>
                        </div>
                    </div>
                    <p class="habitacion-descripcion">${hab.descripcion}</p>
                    <div class="habitacion-actions">
                        <button class="btn btn-primary" onclick="abrirReserva(${hab.id}, '${hab.numero}', ${precio.precio_noche}, ${dias}, ${precio.total})">
                            <i class="fas fa-calendar-check"></i> Reservar
                        </button>
                    </div>
                `;
                contenedor.appendChild(item);
            });
    });
}

function abrirReserva(habitacionId, numero, precioNoche, dias, total) {
    habitacionSeleccionada = habitacionId;
    diasReserva = dias;
    huespedActual = [];
    
    // Obtener datos del usuario actual
    fetch('api_usuario.php')
        .then(response => response.json())
        .then(usuario => {
            huespedActual.push({
                nombre: usuario.nombre,
                email: usuario.email,
                telefono: usuario.telefono,
                documento: ''
            });
            
            document.getElementById('habitacionSeleccionada').textContent = numero;
            document.getElementById('precioNoche').textContent = precioNoche.toFixed(2);
            document.getElementById('totalReserva').textContent = total.toFixed(2);
            document.getElementById('habitacionId').value = habitacionId;
            document.getElementById('fechaEntradaReserva').value = fechaEntradaReserva;
            document.getElementById('fechaSalidaReserva').value = fechaSalidaReserva;
            
            mostrarHuespedes();
            
            const modal = new bootstrap.Modal(document.getElementById('modalReserva'));
            modal.show();
        });
}

function mostrarHuespedes() {
    const lista = document.getElementById('listaHuespedes');
    lista.innerHTML = '';
    
    huespedActual.forEach((h, index) => {
        const div = document.createElement('div');
        div.className = 'card mb-2';
        div.innerHTML = `
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <input type="text" class="form-control form-control-sm" placeholder="Nombre" value="${h.nombre}" onchange="actualizarHuesped(${index}, 'nombre', this.value)">
                    </div>
                    <div class="col-md-3">
                        <input type="email" class="form-control form-control-sm" placeholder="Email" value="${h.email}" onchange="actualizarHuesped(${index}, 'email', this.value)">
                    </div>
                    <div class="col-md-2">
                        <input type="tel" class="form-control form-control-sm" placeholder="Teléfono" value="${h.telefono}" onchange="actualizarHuesped(${index}, 'telefono', this.value)">
                    </div>
                    <div class="col-md-2">
                        <input type="text" class="form-control form-control-sm" placeholder="Documento" value="${h.documento}" onchange="actualizarHuesped(${index}, 'documento', this.value)">
                    </div>
                    <div class="col-md-2">
                        ${index > 0 ? `<button type="button" class="btn btn-sm btn-danger w-100" onclick="eliminarHuesped(${index})">Eliminar</button>` : ''}
                    </div>
                </div>
            </div>
        `;
        lista.appendChild(div);
    });
}

function actualizarHuesped(index, campo, valor) {
    huespedActual[index][campo] = valor;
}

function agregarHuesped() {
    huespedActual.push({
        nombre: '',
        email: '',
        telefono: '',
        documento: ''
    });
    mostrarHuespedes();
}

function eliminarHuesped(index) {
    huespedActual.splice(index, 1);
    mostrarHuespedes();
}

document.addEventListener('DOMContentLoaded', function() {
    const formReserva = document.getElementById('formReserva');
    if (formReserva) {
        formReserva.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (huespedActual.some(h => !h.nombre || !h.email)) {
                alert('Por favor complete los datos de todos los huéspedes');
                return;
            }
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'huespedes';
            input.value = JSON.stringify(huespedActual);
            this.appendChild(input);
            
            this.submit();
        });
    }
});

function cargarMisReservas() {
    fetch('api_reservas.php?action=listar')
        .then(response => response.json())
        .then(data => {
            const lista = document.getElementById('misReservas');
            lista.innerHTML = '';
            
            if (data.length === 0) {
                lista.innerHTML = '<p class="text-muted">No tienes reservas</p>';
                return;
            }
            
            data.forEach(res => {
                const item = document.createElement('div');
                item.className = 'reserva-item';
                
                const huespedes = res.huespedes.map(h => h.nombre).join(', ');
                
                item.innerHTML = `
                    <div class="reserva-header">
                        <div class="reserva-id">Reserva #${res.id}</div>
                        <span class="reserva-estado">${res.estado}</span>
                    </div>
                    <div class="reserva-grid">
                        <div class="reserva-field">
                            <span class="reserva-label">Habitaciones</span>
                            <span class="reserva-value">${res.habitaciones}</span>
                        </div>
                        <div class="reserva-field">
                            <span class="reserva-label">Fechas</span>
                            <span class="reserva-value">${res.fecha_entrada} → ${res.fecha_salida}</span>
                        </div>
                        <div class="reserva-field">
                            <span class="reserva-label">Total</span>
                            <span class="reserva-value">$${parseFloat(res.total).toFixed(2)}</span>
                        </div>
                        <div class="reserva-field">
                            <span class="reserva-label">Huéspedes</span>
                            <span class="reserva-value">${res.cantidad_huespedes} (${huespedes})</span>
                        </div>
                    </div>
                    ${res.notas ? `<div class="reserva-field" style="margin-top: 12px;"><span class="reserva-label">Notas</span><span class="reserva-value">${res.notas}</span></div>` : ''}
                    ${res.estado === 'confirmada' ? `<div style="margin-top: 16px;"><button class="btn btn-danger btn-sm" onclick="cancelarReserva(${res.id})"><i class="fas fa-times"></i> Cancelar Reserva</button></div>` : ''}
                `;
                lista.appendChild(item);
            });
        });
}

function confirmarReserva(event) {
    event.preventDefault();
    
    if (huespedActual.some(h => !h.nombre || !h.email)) {
        alert('Por favor complete los datos de todos los huéspedes');
        return;
    }
    
    const formData = new FormData();
    formData.append('habitacion_id', document.getElementById('habitacionId').value);
    formData.append('fecha_entrada', document.getElementById('fechaEntradaReserva').value);
    formData.append('fecha_salida', document.getElementById('fechaSalidaReserva').value);
    formData.append('notas', document.querySelector('textarea[name="notas"]').value);
    formData.append('huespedes', JSON.stringify(huespedActual));
    
    fetch('api_reservas.php?action=crear', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Reserva confirmada exitosamente');
            bootstrap.Modal.getInstance(document.getElementById('modalReserva')).hide();
            document.getElementById('formReserva').reset();
            cargarMisReservas();
        } else {
            alert('Error: ' + data.error);
        }
    });
}

function cancelarReserva(id) {
    if (confirm('¿Desea cancelar esta reserva?')) {
        fetch('api_reservas.php?action=cancelar', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'reserva_id=' + id
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Reserva cancelada');
                cargarMisReservas();
            } else {
                alert('Error: ' + data.error);
            }
        });
    }
}
