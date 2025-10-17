<?php
// api/crear_factura.php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

try {
    $empresa_id = $_SESSION['empresa_id'];
    $cliente_id = $_POST['cliente_id'];
    $items = $_POST['items'];
    
    // 1. Obtener número de factura consecutivo
    $sql = "SELECT MAX(numero) as ultimo_numero FROM facturas WHERE empresa_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$empresa_id]);
    $ultimo_numero = $stmt->fetch()['ultimo_numero'] ?? 0;
    $nuevo_numero = $ultimo_numero + 1;
    
    // 2. Insertar factura
    $sql = "INSERT INTO facturas (empresa_id, cliente_id, numero, fecha, estado, total) 
            VALUES (?, ?, ?, NOW(), 'pendiente', 0)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$empresa_id, $cliente_id, $nuevo_numero]);
    $factura_id = $pdo->lastInsertId();
    
    $total = 0;
    
    // 3. Insertar items y calcular total
    foreach ($items as $item) {
        $subtotal = $item['cantidad'] * $item['precio'];
        $total += $subtotal;
        
        $sql = "INSERT INTO items_factura (factura_id, descripcion, cantidad, precio, subtotal) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$factura_id, $item['descripcion'], $item['cantidad'], $item['precio'], $subtotal]);
    }
    
    // 4. Actualizar total de la factura
    $sql = "UPDATE facturas SET total = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$total, $factura_id]);
    
    // 5. Generar PDF
    $ruta_pdf = generarPDF($factura_id);
    
    // 6. Enviar email al cliente
    enviarEmailFactura($factura_id);
    
    echo json_encode(['success' => true, 'factura_id' => $factura_id, 'pdf_url' => $ruta_pdf]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error interno: ' . $e->getMessage()]);
}
?>