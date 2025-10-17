<?php
// includes/functions.php
function generarPDF($factura_id) {
    require_once 'tcpdf/tcpdf.php';
    
    // Obtener datos de la factura
    $factura = obtenerFactura($factura_id);
    $items = obtenerItemsFactura($factura_id);
    $empresa = obtenerEmpresa($factura['empresa_id']);
    $cliente = obtenerCliente($factura['cliente_id']);
    
    // Crear PDF
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    $pdf->SetCreator('Sistema de Facturación');
    $pdf->SetAuthor($empresa['nombre']);
    $pdf->SetTitle("Factura #{$factura['numero']}");
    $pdf->AddPage();
    
    // HTML del PDF
    $html = "
        <h1>FACTURA #{$factura['numero']}</h1>
        <div style='float: left; width: 50%;'>
            <strong>Emisor:</strong><br>
            {$empresa['nombre']}<br>
            {$empresa['direccion']}<br>
            {$empresa['cif']}
        </div>
        <div style='float: right; width: 50%;'>
            <strong>Cliente:</strong><br>
            {$cliente['nombre']}<br>
            {$cliente['email']}<br>
            {$cliente['cif']}
        </div>
        <br clear='all'>
        <table border='1' style='width: 100%;'>
            <tr>
                <th>Descripción</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Subtotal</th>
            </tr>
    ";
    
    foreach ($items as $item) {
        $html .= "
            <tr>
                <td>{$item['descripcion']}</td>
                <td>{$item['cantidad']}</td>
                <td>{$item['precio']} €</td>
                <td>{$item['subtotal']} €</td>
            </tr>
        ";
    }
    
    $html .= "
            <tr>
                <td colspan='3'><strong>TOTAL</strong></td>
                <td><strong>{$factura['total']} €</strong></td>
            </tr>
        </table>
        <br>
        <div>Firma digital: <img src='{$empresa['firma_digital']}' width='100'></div>
    ";
    
    $pdf->writeHTML($html, true, false, true, false, '');
    
    // Guardar archivo
    $ruta = "facturas_pdf/factura_{$factura_id}.pdf";
    $pdf->Output(__DIR__ . '/../' . $ruta, 'F');
    
    return $ruta;
}
?>