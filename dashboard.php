<!-- dashboard.php -->
<div class="factura-form">
    <h3>Nueva Factura</h3>
    <form id="formFactura">
        <select id="cliente_id" name="cliente_id" required>
            <option value="">Seleccionar cliente...</option>
        </select>
        
        <div id="items-factura">
            <div class="item">
                <input type="text" name="items[0][descripcion]" placeholder="Descripción" required>
                <input type="number" name="items[0][cantidad]" placeholder="Cantidad" step="0.01" required>
                <input type="number" name="items[0][precio]" placeholder="Precio" step="0.01" required>
                <button type="button" onclick="eliminarItem(this)">×</button>
            </div>
        </div>
        
        <button type="button" onclick="agregarItem()">+ Agregar Item</button>
        <button type="submit">Generar Factura</button>
    </form>
</div>

<script src="js/facturas.js"></script>