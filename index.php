<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tacos el patron- Sistema de Nómina</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #FFF8DC 0%, #FFEFD5 100%);
            min-height: 100vh;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #8B4513 0%, #A0522D 100%);
            color: #FFF8DC;
            padding: 20px 0;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar h1 {
            padding: 0 20px 20px;
            font-size: 24px;
            border-bottom: 2px solid #FFF8DC;
            margin-bottom: 20px;
        }

        .nav-item {
            padding: 15px 20px;
            cursor: pointer;
            transition: all 0.3s;
            border-left: 4px solid transparent;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-item:hover {
            background: rgba(255, 248, 220, 0.1);
            border-left-color: #FFE4B5;
        }

        .nav-item.active {
            background: rgba(255, 248, 220, 0.2);
            border-left-color: #FFF8DC;
            font-weight: bold;
        }

        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 30px;
        }

        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(139, 69, 19, 0.1);
            margin-bottom: 30px;
        }

        .header h2 {
            color: #8B4513;
            font-size: 28px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(139, 69, 19, 0.1);
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #8B4513;
            font-weight: 500;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #DEB887;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #A0522D;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .btn-primary {
            background: #8B4513;
            color: #FFF8DC;
        }

        .btn-primary:hover {
            background: #A0522D;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(139, 69, 19, 0.3);
        }

        .btn-success {
            background: #228B22;
            color: white;
        }

        .btn-success:hover {
            background: #2E8B57;
        }

        .btn-danger {
            background: #DC143C;
            color: white;
        }

        .btn-danger:hover {
            background: #B22222;
        }

        .btn-warning {
            background: #DAA520;
            color: white;
        }

        .btn-warning:hover {
            background: #B8860B;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #8B4513;
            color: #FFF8DC;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #DEB887;
        }

        tr:hover {
            background: #FFEFD5;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .section {
            display: none;
        }

        .section.active {
            display: block;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .input-small {
            width: 80px;
            text-align: right;
        }

        .total-cell {
            background: #FFE4B5;
            font-weight: bold;
            color: #8B4513;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #D4EDDA;
            color: #155724;
            border: 1px solid #C3E6CB;
        }

        .alert-error {
            background: #F8D7DA;
            color: #721C24;
            border: 1px solid #F5C6CB;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            color: #8B4513;
            font-size: 24px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #DEB887;
        }

        .close-modal {
            float: right;
            cursor: pointer;
            font-size: 28px;
            color: #8B4513;
            line-height: 20px;
        }

        .payroll-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
        }

        .select-wrapper {
            flex: 1;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="sidebar">
            <h1> Tacos el Patron</h1>
            <div class="nav-item active" onclick="showSection('sucursales')">
                🏢 Sucursales
            </div>
            <div class="nav-item" onclick="showSection('empleados')">
                👥 Gestión de Empleados
            </div>
            <div class="nav-item" onclick="showSection('nomina')">
                💰 Nómina Semanal
            </div>
            <a href="ver_historial.php" class="nav-item" style="text-decoration: none; color: inherit;">
                📂 Historial de Nóminas
            </a>
        </div>

        <div class="main-content">
            <!-- Sección Sucursales -->
            <div id="sucursales" class="section active">
                <div class="header">
                    <h2>Gestión de Sucursales</h2>
                </div>
                <div class="card">
                    <button class="btn btn-primary" onclick="openSucursalModal()">+ Nueva Sucursal</button>
                    <table id="tablaSucursales">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Dirección</th>
                                <th>Teléfono</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

            <!-- Sección Empleados -->
            <div id="empleados" class="section">
                <div class="header">
                    <h2>Gestión de Empleados</h2>
                </div>
                <div class="card">
                    <button class="btn btn-primary" onclick="openEmpleadoModal()">+ Nuevo Empleado</button>
                    <table id="tablaEmpleados">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Sueldo Base</th>
                                <th>Sucursal</th>
                                <th>Fecha Ingreso</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

            <!-- Sección Nómina -->
            <div id="nomina" class="section">
                <div class="header">
                    <h2>Nómina Semanal</h2>
                </div>
                <div class="card">
                    <div class="payroll-controls">
                        <div class="select-wrapper">
                            <label>Seleccionar Sucursal:</label>
                            <select id="sucursalNomina" onchange="cargarNomina()">
                                <option value="">-- Seleccione una sucursal --</option>
                            </select>
                        </div>
                        
                        <a href="ver_historial.php" class="btn btn-primary" style="text-decoration: none; display: inline-block;">
                            📂 Ver Historial
                        </a>
                        
                        <button class="btn btn-success" onclick="generarPDF()">📄 Generar PDF</button>
                    </div>
                    <div id="nominaContainer"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Sucursal -->
    <div id="modalSucursal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span class="close-modal" onclick="closeSucursalModal()">×</span>
                <span id="tituloModalSucursal">Nueva Sucursal</span>
            </div>
            <form id="formSucursal" onsubmit="guardarSucursal(event)">
                <input type="hidden" id="sucursalId">
                <div class="form-group">
                    <label>Nombre:</label>
                    <input type="text" id="sucursalNombre" required>
                </div>
                <div class="form-group">
                    <label>Dirección:</label>
                    <textarea id="sucursalDireccion" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label>Teléfono:</label>
                    <input type="text" id="sucursalTelefono">
                </div>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </form>
        </div>
    </div>

    <!-- Modal Empleado -->
    <div id="modalEmpleado" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span class="close-modal" onclick="closeEmpleadoModal()">×</span>
                <span id="tituloModalEmpleado">Nuevo Empleado</span>
            </div>
            <form id="formEmpleado" onsubmit="guardarEmpleado(event)">
                <input type="hidden" id="empleadoId">
                <div class="form-group">
                    <label>Nombre Completo:</label>
                    <input type="text" id="empleadoNombre" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Sueldo Base Semanal:</label>
                        <input type="number" id="empleadoSueldo" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label>Sucursal:</label>
                        <select id="empleadoSucursal" required>
                            <option value="">-- Seleccione --</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Fecha de Ingreso:</label>
                    <input type="date" id="empleadoFecha">
                </div>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </form>
        </div>
    </div>

    <script>
        // Variables globales para almacenar datos de la BD
        // Variables globales
        let sucursales = [];
        let empleados = [];
        let empleadosNomina = [];


        async function apiRequest(action, method = 'GET', data = null) {
            try {
                const options = {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json'
                    }
                };

                if (data && method !== 'GET') {
                    options.body = JSON.stringify(data);
                }

                const response = await fetch(`api.php?action=${action}`, options);
                const result = await response.json();
                return result;
            } catch (error) {
                console.error('Error en la petición:', error);
                alert('Error de conexión con el servidor');
                return {
                    success: false,
                    message: 'Error de conexión'
                };
            }
        }
        // Navegación
        function showSection(section) {
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
            document.getElementById(section).classList.add('active');
            event.target.classList.add('active');

            if (section === 'sucursales') cargarSucursales();
            if (section === 'empleados') cargarEmpleados();
            if (section === 'nomina') cargarSelectSucursales();
        }

        // CRUD Sucursales
async function cargarSucursales() {
    const tbody = document.querySelector('#tablaSucursales tbody');
    tbody.innerHTML = '<tr><td colspan="5" style="text-align:center">Cargando...</td></tr>';

    const response = await apiRequest('getSucursales');

    if (response.success) {
        sucursales = response.data;
        tbody.innerHTML = '';
        sucursales.forEach(s => {
            tbody.innerHTML += `
                <tr>
                    <td>${s.id}</td>
                    <td>${s.nombre}</td>
                    <td>${s.direccion || '-'}</td>
                    <td>${s.telefono || '-'}</td>
                    <td class="actions">
                        <button class="btn btn-warning" onclick="editarSucursal(${s.id})">✏️ Editar</button>
                        <button class="btn btn-danger" onclick="eliminarSucursal(${s.id})">🗑️ Eliminar</button>
                    </td>
                </tr>
            `;
        });
    } else {
        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:red">Error al cargar datos</td></tr>';
    }
}

function openSucursalModal(id = null) {
    document.getElementById('modalSucursal').classList.add('active');
    document.getElementById('formSucursal').reset();
    document.getElementById('sucursalId').value = '';
    document.getElementById('tituloModalSucursal').textContent = 'Nueva Sucursal';

    if (id !== null) {
        const s = sucursales.find(x => x.id == id); // Corrección clave

        if (s) {
            document.getElementById('sucursalId').value = s.id;
            document.getElementById('sucursalNombre').value = s.nombre;
            document.getElementById('sucursalDireccion').value = s.direccion || '';
            document.getElementById('sucursalTelefono').value = s.telefono || '';
            document.getElementById('tituloModalSucursal').textContent = 'Editar Sucursal';
        }
    }
}

function closeSucursalModal() {
    document.getElementById('modalSucursal').classList.remove('active');
}

async function guardarSucursal(e) {
    e.preventDefault();
    const id = document.getElementById('sucursalId').value;
    const data = {
        nombre: document.getElementById('sucursalNombre').value,
        direccion: document.getElementById('sucursalDireccion').value,
        telefono: document.getElementById('sucursalTelefono').value
    };

    let response;
    if (id) {
        data.id = parseInt(id); // Corrección clave
        response = await apiRequest('updateSucursal', 'POST', data);
    } else {
        response = await apiRequest('createSucursal', 'POST', data);
    }

    if (response.success) {
        alert('Sucursal guardada correctamente');
        closeSucursalModal();
        cargarSucursales();
    } else {
        alert('Error: ' + response.message);
    }
}

function editarSucursal(id) {
    openSucursalModal(id);
}

async function eliminarSucursal(id) {
    if (confirm('¿Está seguro de eliminar esta sucursal?')) {
        const response = await apiRequest(`deleteSucursal&id=${id}`, 'GET');
        if (response.success) {
            alert('Sucursal eliminada correctamente');
            cargarSucursales();
        } else {
            alert('Error: ' + response.message);
        }
    }
}


        // CRUD Empleados
        async function cargarEmpleados() {
            const tbody = document.querySelector('#tablaEmpleados tbody');
            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center">Cargando...</td></tr>';

            const response = await apiRequest('getEmpleados');

            if (response.success) {
                empleados = response.data;
                tbody.innerHTML = '';
                empleados.forEach(e => {
                    tbody.innerHTML += `
                <tr>
                    <td>${e.id}</td>
                    <td>${e.nombre}</td>
                    <td>$${parseFloat(e.sueldo_base).toFixed(2)}</td>
                    <td>${e.sucursal_nombre || 'N/A'}</td>
                    <td>${e.fecha_ingreso || '-'}</td>
                    <td class="actions">
                        <button class="btn btn-warning" onclick="editarEmpleado(${e.id})">✏️ Editar</button>
                        <button class="btn btn-danger" onclick="eliminarEmpleado(${e.id})">🗑️ Eliminar</button>
                    </td>
                </tr>
            `;
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:red">Error al cargar empleados</td></tr>';
            }
        }

        async function openEmpleadoModal(id = null) {
            document.getElementById('modalEmpleado').classList.add('active');
            document.getElementById('formEmpleado').reset();
            document.getElementById('empleadoId').value = '';
            document.getElementById('tituloModalEmpleado').textContent = 'Nuevo Empleado';

            const select = document.getElementById('empleadoSucursal');
            select.innerHTML = '<option value="">-- Cargando sucursales... --</option>';

            // Cargar sucursales si no están en memoria
            if (sucursales.length === 0) {
                const response = await apiRequest('getSucursales');
                if (response.success) {
                    sucursales = response.data;
                }
            }

            // Llenar el select
            select.innerHTML = '<option value="">-- Seleccione --</option>';
            sucursales.forEach(s => {
                select.innerHTML += `<option value="${s.id}">${s.nombre}</option>`;
            });

            if (id) {
                const e = empleados.find(x => x.id == id);
                if (e) {
                    document.getElementById('empleadoId').value = e.id;
                    document.getElementById('empleadoNombre').value = e.nombre;
                    document.getElementById('empleadoSueldo').value = e.sueldo_base;
                    document.getElementById('empleadoSucursal').value = e.sucursal_id;
                    document.getElementById('empleadoFecha').value = e.fecha_ingreso || '';
                    document.getElementById('tituloModalEmpleado').textContent = 'Editar Empleado';
                }
            }
        }

        function closeEmpleadoModal() {
            document.getElementById('modalEmpleado').classList.remove('active');
        }

        async function guardarEmpleado(e) {
            e.preventDefault();
            const id = document.getElementById('empleadoId').value;
            const data = {
                nombre: document.getElementById('empleadoNombre').value,
                sueldo_base: parseFloat(document.getElementById('empleadoSueldo').value),
                sucursal_id: parseInt(document.getElementById('empleadoSucursal').value),
                fecha_ingreso: document.getElementById('empleadoFecha').value
            };

            let response;
            if (id) {
                data.id = id;
                response = await apiRequest('updateEmpleado', 'POST', data);
            } else {
                response = await apiRequest('createEmpleado', 'POST', data);
            }

            if (response.success) {
                alert('Empleado guardado correctamente');
                closeEmpleadoModal();
                cargarEmpleados();
            } else {
                alert('Error: ' + response.message);
            }
        }

        function editarEmpleado(id) {
            openEmpleadoModal(id);
        }

        async function eliminarEmpleado(id) {
            if (confirm('¿Está seguro de eliminar este empleado?')) {
                const response = await apiRequest(`deleteEmpleado&id=${id}`, 'GET');
                if (response.success) {
                    alert('Empleado eliminado correctamente');
                    cargarEmpleados();
                } else {
                    alert('Error: ' + response.message);
                }
            }
        }
        // Nómina
        function cargarSelectSucursales() {
            const select = document.getElementById('sucursalNomina');
            select.innerHTML = '<option value="">-- Seleccione una sucursal --</option>';
            sucursales.forEach(s => {
                select.innerHTML += `<option value="${s.id}">${s.nombre}</option>`;
            });
        }

       async function cargarNomina() {
    const sucursalId = parseInt(document.getElementById('sucursalNomina').value);
    const container = document.getElementById('nominaContainer');

    // validar selección
    if (!sucursalId) {
        container.innerHTML = '';
        return;
    }

    container.innerHTML = '<p>Cargando...</p>';

    // ahora sí se declara primero response
    const response = await apiRequest(`getEmpleadosBySucursal&sucursal_id=${sucursalId}`);

    if (!response.success) {
        container.innerHTML = '<p style="color:red">Error al cargar empleados</p>';
        return;
    }

    // solo UNA declaración de empleadosSucursal
    const empleadosSucursal = response.data;
    empleadosNomina = empleadosSucursal; // aquí almacenamos la lista real de nómina

    if (empleadosSucursal.length === 0) {
        container.innerHTML = '<p>No hay empleados en esta sucursal.</p>';
        return;
    }

    let html = `
        <table id="tablaNomina">
            <thead>
                <tr>
                    <th>Empleado</th>
                    <th>Sueldo Base</th>
                    <th>Días (Asist.)</th>
                    <th>Sanciones</th>
                    <th>Préstamo</th>
                    <th>Extra</th>
                    <th>Adelanto</th>
                    <th>Total a Pagar</th>
                </tr>
            </thead>
            <tbody>
    `;

    empleadosSucursal.forEach(e => {
        const sueldoBase = Number(e.sueldo_base) || 0;

        html += `
            <tr data-empleado-id="${e.id}" data-sueldo="${sueldoBase}">
                <td>${e.nombre}</td>
                <td>$${sueldoBase.toFixed(2)}</td>
                <td><input type="number" class="input-small dias" min="0" max="7" value="7" onchange="calcularTotal(this)"></td>
                <td><input type="number" class="input-small sanciones" min="0" value="0" onchange="calcularTotal(this)"></td>
                <td><input type="number" class="input-small prestamo" min="0" step="0.01" value="0" onchange="calcularTotal(this)"></td>
                <td><input type="number" class="input-small extra" min="0" step="0.01" value="0" onchange="calcularTotal(this)"></td>
                <td><input type="number" class="input-small adelanto" min="0" step="0.01" value="0" onchange="calcularTotal(this)"></td>
                <td class="total-cell total-pagar">$${sueldoBase.toFixed(2)}</td>
            </tr>
        `;
    });

    html += '</tbody></table>';
    container.innerHTML = html;
}


        function calcularTotal(input) {
            const row = input.closest('tr');
            const sueldoBase = parseFloat(row.dataset.sueldo);
            const dias = parseFloat(row.querySelector('.dias').value) || 0;
            const sanciones = parseFloat(row.querySelector('.sanciones').value) || 0;
            const prestamo = parseFloat(row.querySelector('.prestamo').value) || 0;
            const extra = parseFloat(row.querySelector('.extra').value) || 0;
            const adelanto = parseFloat(row.querySelector('.adelanto').value) || 0;

            // Cálculos
            const pagoDiario = sueldoBase / 7;
            const pagoAsistencia = pagoDiario * dias;
            const totalSanciones = sanciones;
            const total = (pagoAsistencia - totalSanciones - prestamo - adelanto) + extra;

            row.querySelector('.total-pagar').textContent = '$' + total.toFixed(2);
        }

        function generarPDF() {
    const sucursalId = document.getElementById('sucursalNomina').value;
    if (!sucursalId) {
        alert('Debe seleccionar una sucursal primero');
        return;
    }

    const tabla = document.getElementById('tablaNomina');
    if (!tabla) {
        alert('No hay datos de nómina para generar');
        return;
    }

    const sucursal = sucursales.find(s => s.id == sucursalId);
    const rows = tabla.querySelectorAll('tbody tr');
    const datos = [];

    rows.forEach(row => {
        const empleadoId = row.dataset.empleadoId;
        const empleado = empleadosNomina.find(e => e.id == empleadoId);

        if (!empleado) {
            console.warn("Empleado no encontrado para PDF:", empleadoId);
            return;
        }

        datos.push({
            nombre: empleado.nombre,
            sueldo_base: empleado.sueldo_base,
            dias: row.querySelector('.dias').value,
            sanciones: row.querySelector('.sanciones').value,
            prestamo: row.querySelector('.prestamo').value,
            extra: row.querySelector('.extra').value,
            adelanto: row.querySelector('.adelanto').value,
            total: row.querySelector('.total-pagar').textContent.replace('$', '')
        });
    });

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'generar_pdf.php';
    form.target = '_blank';

    let inputSucursal = document.createElement('input');
    inputSucursal.type = 'hidden';
    inputSucursal.name = 'sucursal';
    inputSucursal.value = sucursal.nombre;
    form.appendChild(inputSucursal);

    let inputDatos = document.createElement('input');
    inputDatos.type = 'hidden';
    inputDatos.name = 'datos';
    inputDatos.value = JSON.stringify(datos);
    form.appendChild(inputDatos);

    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

        // Inicializar
        cargarSucursales();
    </script>
</body>

</html>