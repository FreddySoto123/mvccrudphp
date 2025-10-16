<h1 class="mb-4">Registro de Ventas</h1>
<div class="mb-3 p-3 bg-light rounded border">
    <h5>Menú de Navegación</h5>
    <a class="btn btn-secondary" href="?c=proveedor">Proveedores</a>
    <a class="btn btn-info" href="?c=producto">Productos</a>
    <a class="btn btn-success" href="?c=categoria">Categorías</a>
    <a class="btn btn-warning" href="?c=cliente">Clientes</a>
    <hr>
    <a class="btn btn-primary" href="?c=venta&a=Nuevo">Nueva Venta</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID Venta</th>
            <th>Cliente</th>
            <th>Fecha</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($this->model->Listar() as $r): ?>
        <tr>
            <td><?php echo $r->idVenta; ?></td>
            <td><?php echo $r->nombre . ' ' . $r->apellido; ?></td>
            <td><?php echo $r->fecha; ?></td>
            <td>S/ <?php echo number_format($r->total, 2); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>