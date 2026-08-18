<?php
// Configuración de Base de Datos
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'payroll_system';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Obtener la fecha del filtro si existe
    $filtro_fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
    
    // Preparar la consulta (usando las columnas correctas)
    if ($filtro_fecha) {
        $sql = "SELECT * FROM historial_pdfs WHERE fecha_nomina = :fecha ORDER BY creado_en DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':fecha' => $filtro_fecha]);
    } else {
        $sql = "SELECT * FROM historial_pdfs ORDER BY creado_en DESC LIMIT 50";
        $stmt = $pdo->query($sql);
    }
    
    $nominas = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Nóminas - Tacos el Patron</title>
    <style>
        /* === ESTILOS BASE DE TU SISTEMA === */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #FFF8DC 0%, #FFEFD5 100%);
            min-height: 100vh;
        }
        .container { display: flex; min-height: 100vh; }
        
        /* === SIDEBAR === */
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
            text-decoration: none;
            color: inherit;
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

        /* === CONTENIDO PRINCIPAL === */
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h2 { color: #8B4513; font-size: 28px; }
        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(139, 69, 19, 0.1);
            margin-bottom: 20px;
        }

        /* === ESTILOS ESPECÍFICOS DEL HISTORIAL === */
        .filtro-container {
            background: #FFEFD5;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #DEB887;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .filtro-container label {
            color: #8B4513;
            font-weight: bold;
            margin: 0;
        }
        .filtro-container input[type="date"] {
            padding: 8px;
            border: 2px solid #DEB887;
            border-radius: 5px;
            outline: none;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary { background: #8B4513; color: #FFF8DC; }
        .btn-primary:hover { background: #A0522D; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(139, 69, 19, 0.3); }
        .btn-secondary { background: #666; color: white; }
        .btn-secondary:hover { background: #555; }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background: #8B4513;
            color: #FFF8DC;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #DEB887;
            color: #333;
        }
        tr:hover { background: #FFEFD5; }
        .total-cell {
            font-weight: bold;
            color: #2E8B57; /* Verde para el dinero */
        }
        .total-cell-base {
            font-weight: bold;
            color: #B8860B; /* Dorado para sueldos base */
        }
    </style>
</head>
<body>

<div class="container">
    
    <div class="sidebar">
        <h1> Tacos el Patron</h1>
        <a href="index.php" class="nav-item">
            🏢 Volver al Sistema
        </a>
        <a href="ver_historial.php" class="nav-item active">
            📂 Historial de Nóminas
        </a>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>📄 Historial de Nóminas Generadas</h2>
        </div>

        <div class="card">
            <div class="filtro-container">
                <form method="GET" action="" style="display: flex; gap: 15px; align-items: center; width: 100%;">
                    <label for="fecha">Filtrar por Fecha:</label>
                    <input type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($filtro_fecha); ?>">
                    <button type="submit" class="btn btn-primary">🔍 Buscar</button>
                    <a href="ver_historial.php" class="btn btn-secondary">Limpiar Filtro</a>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sucursal</th>
                        <th>Fecha Nómina</th>
                        <th>Total Sueldos Base</th>
                        <th>Total Neto a Pagar</th>
                        <th>Generado el</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($nominas) > 0): ?>
                        <?php foreach ($nominas as $nomina): ?>
                            <tr>
                                <td><?php echo $nomina['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($nomina['sucursal']); ?></strong></td>
                                <td><?php echo date('d/m/Y', strtotime($nomina['fecha_nomina'])); ?></td>
                                <td class="total-cell-base">$<?php echo number_format($nomina['total_sueldos_base'] ?? 0, 2); ?></td>
                                <td class="total-cell">$<?php echo number_format($nomina['total_neto'] ?? 0, 2); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($nomina['creado_en'])); ?></td>
                                <td>
                                    <a href="<?php echo htmlspecialchars($nomina['ruta_archivo']); ?>" class="btn btn-primary" target="_blank" style="padding: 6px 12px; font-size: 13px;">
                                        📥 Descargar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: #666;">
                                No se encontraron nóminas registradas en esta fecha.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html><?php
// Configuración de Base de Datos
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'payroll_system';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Obtener la fecha del filtro si existe
    $filtro_fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
    
    // Preparar la consulta (usando las columnas correctas)
    if ($filtro_fecha) {
        $sql = "SELECT * FROM historial_pdfs WHERE fecha_nomina = :fecha ORDER BY creado_en DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':fecha' => $filtro_fecha]);
    } else {
        $sql = "SELECT * FROM historial_pdfs ORDER BY creado_en DESC LIMIT 50";
        $stmt = $pdo->query($sql);
    }
    
    $nominas = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Nóminas - Tacos el Patron</title>
    <style>
        /* === ESTILOS BASE DE TU SISTEMA === */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #FFF8DC 0%, #FFEFD5 100%);
            min-height: 100vh;
        }
        .container { display: flex; min-height: 100vh; }
        
        /* === SIDEBAR === */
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
            text-decoration: none;
            color: inherit;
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

        /* === CONTENIDO PRINCIPAL === */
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h2 { color: #8B4513; font-size: 28px; }
        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(139, 69, 19, 0.1);
            margin-bottom: 20px;
        }

        /* === ESTILOS ESPECÍFICOS DEL HISTORIAL === */
        .filtro-container {
            background: #FFEFD5;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #DEB887;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .filtro-container label {
            color: #8B4513;
            font-weight: bold;
            margin: 0;
        }
        .filtro-container input[type="date"] {
            padding: 8px;
            border: 2px solid #DEB887;
            border-radius: 5px;
            outline: none;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary { background: #8B4513; color: #FFF8DC; }
        .btn-primary:hover { background: #A0522D; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(139, 69, 19, 0.3); }
        .btn-secondary { background: #666; color: white; }
        .btn-secondary:hover { background: #555; }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background: #8B4513;
            color: #FFF8DC;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #DEB887;
            color: #333;
        }
        tr:hover { background: #FFEFD5; }
        .total-cell {
            font-weight: bold;
            color: #2E8B57; /* Verde para el dinero */
        }
        .total-cell-base {
            font-weight: bold;
            color: #B8860B; /* Dorado para sueldos base */
        }
    </style>
</head>
<body>

<div class="container">
    
    <div class="sidebar">
        <h1> Tacos el Patron</h1>
        <a href="index.php" class="nav-item">
            🏢 Volver al Sistema
        </a>
        <a href="ver_historial.php" class="nav-item active">
            📂 Historial de Nóminas
        </a>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>📄 Historial de Nóminas Generadas</h2>
        </div>

        <div class="card">
            <div class="filtro-container">
                <form method="GET" action="" style="display: flex; gap: 15px; align-items: center; width: 100%;">
                    <label for="fecha">Filtrar por Fecha:</label>
                    <input type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($filtro_fecha); ?>">
                    <button type="submit" class="btn btn-primary">🔍 Buscar</button>
                    <a href="ver_historial.php" class="btn btn-secondary">Limpiar Filtro</a>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sucursal</th>
                        <th>Fecha Nómina</th>
                        <th>Total Sueldos Base</th>
                        <th>Total Neto a Pagar</th>
                        <th>Generado el</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($nominas) > 0): ?>
                        <?php foreach ($nominas as $nomina): ?>
                            <tr>
                                <td><?php echo $nomina['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($nomina['sucursal']); ?></strong></td>
                                <td><?php echo date('d/m/Y', strtotime($nomina['fecha_nomina'])); ?></td>
                                <td class="total-cell-base">$<?php echo number_format($nomina['total_sueldos_base'] ?? 0, 2); ?></td>
                                <td class="total-cell">$<?php echo number_format($nomina['total_neto'] ?? 0, 2); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($nomina['creado_en'])); ?></td>
                                <td>
                                    <a href="<?php echo htmlspecialchars($nomina['ruta_archivo']); ?>" class="btn btn-primary" target="_blank" style="padding: 6px 12px; font-size: 13px;">
                                        📥 Descargar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: #666;">
                                No se encontraron nóminas registradas en esta fecha.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>