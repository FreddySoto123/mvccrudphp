<h1 class="mb-4">Nueva Venta</h1>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="?c=venta">Ventas</a></li><li class="breadcrumb-item active">Nuevo Registro</li></ol></nav>

<form id="formVenta" action="?c=venta&a=Guardar" method="post">
    <!-- Selección del Cliente -->
    <div class="form-group">
        <label>Cliente</label>
        <select name="idCliente" class="form-control" required>
            <option value="">Seleccione un cliente</option>
            <?php foreach($clientes as $cliente): ?>
                <option value="<?php echo $cliente->idCliente; ?>"><?php echo $cliente->nombre . ' ' . $cliente->apellido; ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <hr />

    <!-- Sección para añadir productos -->
    <h4>Añadir Productos</h4>
    <div class="form-row align-items-end">
        <div class="col-md-5">
            <label>Producto</label>
            <select id="producto" class="form-control">
                <option value="">Seleccione un producto</option>
                <?php foreach($productos as $producto): ?>
                    <option value="<?php echo $producto->idProducto; ?>" data-precio="<?php echo $producto->precioU; ?>"><?php echo $producto->nomprod; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label>Cantidad</label>
            <input type="number" id="cantidad" class="form-control" min="1" value="1">
        </div>
        <div class="col-md-4">
            <button type="button" id="btn-agregar" class="btn btn-success">Añadir al Carrito</button>
        </div>
    </div>
    
    <hr />

    <!-- Carrito de Compras -->
    <h4>Detalle de la Venta</h4>
    <table class="table">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="carrito">
            <!-- Los productos añadidos aparecerán aquí -->
        </tbody>
    </table>

    <div class="text-right">
        <h3>Total: S/ <span id="total">0.00</span></h3>
        <input type="hidden" name="totalVenta" id="totalVentaInput" value="0">
    </div>

    <div class="text-right mt-3">
        <button type="submit" class="btn btn-primary btn-lg">Registrar Venta</button>
    </div>
</form>

<!-- JavaScript para el carrito dinámico -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnAgregar = document.getElementById('btn-agregar');
    const carritoBody = document.getElementById('carrito');
    const totalSpan = document.getElementById('total');
    const totalVentaInput = document.getElementById('totalVentaInput');

    btnAgregar.addEventListener('click', function() {
        const productoSelect = document.getElementById('producto');
        const cantidadInput = document.getElementById('cantidad');

        const productoId = productoSelect.value;
        const productoNombre = productoSelect.options[productoSelect.selectedIndex].text;
        const productoPrecio = parseFloat(productoSelect.options[productoSelect.selectedIndex].getAttribute('data-precio'));
        const cantidad = parseInt(cantidadInput.value);

        if (!productoId || cantidad <= 0) {
            alert('Por favor, seleccione un producto y una cantidad válida.');
            return;
        }

        const subtotal = productoPrecio * cantidad;
        
        const fila = `
            <tr>
                <td>
                    <input type="hidden" name="idProducto[]" value="${productoId}">
                    <input type="hidden" name="precio[]" value="${productoPrecio}">
                    ${productoNombre}
                </td>
                <td>
                    <input type="hidden" name="cantidad[]" value="${cantidad}">
                    ${cantidad}
                </td>
                <td>S/ ${productoPrecio.toFixed(2)}</td>
                <td>S/ ${subtotal.toFixed(2)}</td>
                <td><button type="button" class="btn btn-danger btn-sm btn-eliminar">X</button></td>
            </tr>
        `;

        carritoBody.innerHTML += fila;
        actualizarTotal();
    });

    carritoBody.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-eliminar')) {
            e.target.closest('tr').remove();
            actualizarTotal();
        }
    });

    function actualizarTotal() {
        let total = 0;
        const filas = carritoBody.querySelectorAll('tr');
        filas.forEach(fila => {
            const precio = parseFloat(fila.querySelector('input[name="precio[]"]').value);
            const cantidad = parseInt(fila.querySelector('input[name="cantidad[]"]').value);
            total += precio * cantidad;
        });
        totalSpan.textContent = total.toFixed(2);
        totalVentaInput.value = total.toFixed(2);
    }
});
</script>