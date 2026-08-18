<?php

require_once('vendor/tecnickcom/tcpdf/tcpdf.php');

// ==================== CONFIGURACIÓN ====================
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'payroll_system';

// ==================== VALIDACIÓN DE ENTRADA ====================
if (!isset($_POST['sucursal']) || !isset($_POST['datos'])) {
    die(json_encode(['success' => false, 'message' => 'Datos incompletos']));
}

$sucursal = trim($_POST['sucursal']);
$datos = json_decode($_POST['datos'], true);

if (!is_array($datos) || count($datos) === 0) {
    die(json_encode(['success' => false, 'message' => 'No hay datos de empleados']));
}

// Validar estructura de cada empleado
$requiredKeys = ['nombre', 'sueldo_base', 'dias', 'sanciones', 'prestamo', 'extra', 'adelanto'];
foreach ($datos as $idx => $emp) {
    foreach ($requiredKeys as $key) {
        if (!array_key_exists($key, $emp)) {
            die(json_encode(['success' => false, 'message' => "Empleado $idx: falta el campo '$key'"]));
        }
    }
}

// ==================== CREAR TABLA SI NO EXISTE ====================
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sqlCreate = "CREATE TABLE IF NOT EXISTS historial_pdfs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        sucursal VARCHAR(100) NOT NULL,
        fecha_nomina DATE NOT NULL,
        total_sueldos_base DECIMAL(10,2) NOT NULL,
        total_neto DECIMAL(10,2) NOT NULL,
        nombre_archivo VARCHAR(255) NOT NULL,
        ruta_archivo VARCHAR(255) NOT NULL,
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    $pdo->exec($sqlCreate);
} catch (PDOException $e) {
    die(json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]));
}

// ==================== GENERAR PDF ====================
try {
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    $pdf->SetCreator('Tacos del Patron');
    $pdf->SetAuthor('Sistema de Nómina');
    $pdf->SetTitle('Nómina - ' . $sucursal);
    $pdf->SetSubject('Reporte de Nómina');

    // Márgenes ligeramente reducidos (de 15 a 12)
    $pdf->SetMargins(12, 12, 12);
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->AddPage();

    // Colores
    $colorCafe  = [139, 69, 19];
    $colorCrema = [255, 248, 220];
    $colorAmarillo = [255, 228, 181];

    // ==================== ENCABEZADO (TAMAÑOS REDUCIDOS) ====================
    // Título principal: de 20 a 14
    $pdf->SetFillColor($colorCafe[0], $colorCafe[1], $colorCafe[2]);
    $pdf->SetTextColor(255, 248, 220);
    $pdf->SetFont('helvetica', 'B', 14);
    $pdf->Cell(0, 10, 'Tacos del Patron', 0, 1, 'C', 1);
    $pdf->Ln(2); // reducido de 3

    // Subtítulo: de 16 a 11
    $pdf->SetFillColor($colorAmarillo[0], $colorAmarillo[1], $colorAmarillo[2]);
    $pdf->SetTextColor($colorCafe[0], $colorCafe[1], $colorCafe[2]);
    $pdf->SetFont('helvetica', 'B', 11);
    $pdf->Cell(0, 7, 'NÓMINA', 0, 1, 'C', 1);
    $pdf->Ln(1); // reducido de 2

    // Información de sucursal y fecha (fuente más pequeña: 10 en lugar de 12)
    $pdf->SetFillColor(255, 255, 255);
    $pdf->SetFont('helvetica', 'B', 10);
    $pdf->Cell(35, 6, 'Sucursal:', 0, 0, 'L', 1);
    $pdf->SetFont('helvetica', '', 10);
    $pdf->Cell(0, 6, $sucursal, 0, 1, 'L', 1);

    $pdf->SetFont('helvetica', 'B', 10);
    $pdf->Cell(35, 6, 'Fecha:', 0, 0, 'L', 1);
    $pdf->SetFont('helvetica', '', 10);
    $pdf->Cell(0, 6, date('d/m/Y'), 0, 1, 'L', 1);
    $pdf->Ln(3); // reducido de 5

    // ==================== TABLA (SIN CAMBIOS) ====================
    $w = [38, 20, 10, 22, 18, 14, 14, 24, 22, 20];
    $totalWidth = array_sum($w);
    $pageWidth = $pdf->getPageWidth();
    $leftMargin = ($pageWidth - $totalWidth) / 2;

    // Encabezados (mismos tamaños)
    $pdf->SetX($leftMargin);
    $pdf->SetFillColor($colorCafe[0], $colorCafe[1], $colorCafe[2]);
    $pdf->SetTextColor(255, 248, 220);
    $pdf->SetFont('helvetica', 'B', 7);
    $headers = ['Empleado', 'Sueldo Base', 'Días', 'Sanciones', 'Préstamo', 'Extra', 'Adelanto', 'Total a Pagar', 'Firma', 'Huella'];
    foreach ($headers as $i => $header) {
        $pdf->Cell($w[$i], 8, $header, 1, 0, 'C', 1);
    }
    $pdf->Ln();

    // Datos (mismos tamaños)
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', '', 7);
    $totalSueldosBase = 0;
    $totalNeto = 0;
    $fill = false;

    foreach ($datos as $empleado) {
        $sueldoBase = floatval($empleado['sueldo_base']);
        $dias       = intval($empleado['dias']);
        $sanciones  = intval($empleado['sanciones']);
        $prestamo   = floatval($empleado['prestamo']);
        $extra      = floatval($empleado['extra']);
        $adelanto   = floatval($empleado['adelanto']);

        $pagoAsistencia = ($sueldoBase / 7) * $dias;
        $total          = ($pagoAsistencia - $sanciones - $prestamo - $adelanto) + $extra;

        $totalSueldosBase += $sueldoBase;
        $totalNeto        += $total;

        $fillColor = $fill ? $colorAmarillo : [255, 255, 255];
        $pdf->SetFillColor($fillColor[0], $fillColor[1], $fillColor[2]);
        $pdf->SetX($leftMargin);

        $pdf->Cell($w[0], 10, mb_substr($empleado['nombre'], 0, 22, 'UTF-8'), 1, 0, 'L', 1);
        $pdf->Cell($w[1], 10, '$' . number_format($sueldoBase, 2), 1, 0, 'R', 1);
        $pdf->Cell($w[2], 10, $dias, 1, 0, 'C', 1);
        $pdf->Cell($w[3], 10, '$' . number_format($sanciones, 2), 1, 0, 'R', 1);
        $pdf->Cell($w[4], 10, '$' . number_format($prestamo, 2), 1, 0, 'R', 1);
        $pdf->Cell($w[5], 10, '$' . number_format($extra, 2), 1, 0, 'R', 1);
        $pdf->Cell($w[6], 10, '$' . number_format($adelanto, 2), 1, 0, 'R', 1);

        $pdf->SetFont('helvetica', 'B', 7);
        $pdf->SetFillColor($colorAmarillo[0], $colorAmarillo[1], $colorAmarillo[2]);
        $pdf->Cell($w[7], 10, '$' . number_format($total, 2), 1, 0, 'R', 1);
        $pdf->SetFont('helvetica', '', 7);

        $pdf->SetFillColor($fillColor[0], $fillColor[1], $fillColor[2]);
        $pdf->Cell($w[8], 10, '', 1, 0, 'C', 1);
        $pdf->Cell($w[9], 10, '', 1, 0, 'C', 1);
        $pdf->Ln();
        $fill = !$fill;
    }

    // ==================== FILAS DE TOTALES (MISMO TAMAÑO) ====================
    $pdf->SetX($leftMargin);
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->SetFillColor($colorCrema[0], $colorCrema[1], $colorCrema[2]);
    $pdf->SetTextColor($colorCafe[0], $colorCafe[1], $colorCafe[2]);

    $pdf->Cell($w[0], 8, 'TOTAL DE SUELDOS', 1, 0, 'C', 1);
    $pdf->Cell($w[1], 8, '$' . number_format($totalSueldosBase, 2), 1, 0, 'R', 1);
    for ($i=2; $i<=9; $i++) {
        $pdf->Cell($w[$i], 8, '', 1, 0, 'C', 1);
    }
    $pdf->Ln();

    $pdf->SetX($leftMargin);
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->SetFillColor($colorCafe[0], $colorCafe[1], $colorCafe[2]);
    $pdf->SetTextColor(255, 248, 220);

    $pdf->Cell($w[0], 8, 'TOTAL A PAGAR', 1, 0, 'C', 1);
    for ($i=1; $i<=6; $i++) {
        $pdf->Cell($w[$i], 8, '', 1, 0, 'C', 1);
    }
    $pdf->Cell($w[7], 8, '$' . number_format($totalNeto, 2), 1, 0, 'R', 1);
    $pdf->Cell($w[8], 8, '', 1, 0, 'C', 1);
    $pdf->Cell($w[9], 8, '', 1, 0, 'C', 1);
    $pdf->Ln();

    // ==================== PIE DE PÁGINA (MÁS COMPACTO) ====================
    $pdf->Ln(8); // reducido de 10
    $pdf->SetTextColor(100, 100, 100);
    $pdf->SetFont('helvetica', 'I', 7); // reducido de 8
    $pdf->Cell(0, 4, 'Generado automáticamente por Tacos el Patrón Nomina - ' . date('d/m/Y H:i:s'), 0, 1, 'C');
    $pdf->Ln(3); // reducido de 5

    // Sección de firmas (alturas reducidas)
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('helvetica', '', 8); // reducido de 9

    $pdf->Cell(90, 15, '', 0, 0, 'C');
    $pdf->Cell(90, 15, '', 0, 1, 'C');

    $pdf->Cell(90, 1, '', 'T', 0, 'C');
    $pdf->Cell(90, 1, '', 'T', 1, 'C');

    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->Cell(90, 4, 'Elaboró', 0, 0, 'C');
    $pdf->Cell(90, 4, 'Autorizó', 0, 1, 'C');

    // ==================== GUARDAR Y DESCARGAR ====================
    $directorio = __DIR__ . '/nominas_guardadas/';
    if (!file_exists($directorio)) {
        mkdir($directorio, 0777, true);
    }

    $sucursalLimpia = preg_replace('/[^a-zA-Z0-9]/', '_', $sucursal);
    $filename = 'Nomina_' . $sucursalLimpia . '_' . date('Y-m-d_H-i-s') . '.pdf';
    $rutaCompleta = $directorio . $filename;
    $rutaRelativa = 'nominas_guardadas/' . $filename;

    $pdf->Output($rutaCompleta, 'F');

    // Guardar en BD con ruta relativa
    $sql = "INSERT INTO historial_pdfs (sucursal, fecha_nomina, total_sueldos_base, total_neto, nombre_archivo, ruta_archivo)
            VALUES (:sucursal, :fecha_nomina, :total_sueldos_base, :total_neto, :nombre_archivo, :ruta_archivo)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':sucursal' => $sucursal,
        ':fecha_nomina' => date('Y-m-d'),
        ':total_sueldos_base' => $totalSueldosBase,
        ':total_neto' => $totalNeto,
        ':nombre_archivo' => $filename,
        ':ruta_archivo' => $rutaRelativa
    ]);

    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($rutaCompleta));
    readfile($rutaCompleta);
    exit;

} catch (Exception $e) {
    die(json_encode(['success' => false, 'message' => 'Error al generar el PDF: ' . $e->getMessage()]));
}
?>