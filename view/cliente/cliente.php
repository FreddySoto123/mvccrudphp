<h1 class="mb-4">Clientes</h1>
<div class="mb-3 p-3 bg-light rounded border">
    <h5>Menú de Navegación</h5>
    <a class="btn btn-secondary" href="?c=proveedor">Proveedores</a>
    <a class="btn btn-info" href="?c=producto">Productos</a>
    <a class="btn btn-success" href="?c=categoria">Categorías</a>
    <a class="btn btn-danger" href="?c=venta">Ir a Ventas</a>
    <hr>
    <a class="btn btn-primary" href="?c=cliente&a=Nuevo">Nuevo Cliente</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th style="width:60px;"></th>
            <th style="width:60px;"></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($this->model->Listar() as $r): ?>
        <tr>
            <td><?php echo $r->idCliente; ?></td>
            <td><?php echo $r->nombre; ?></td>
            <td><?php echo $r->apellido; ?></td>
            <td><?php echo $r->email; ?></td>
            <td><?php echo $r->telefono; ?></td>
            <td><a href="?c=cliente&a=Crud&idCliente=<?php echo $r->idCliente; ?>">Editar</a></td>
            <td><a onclick="javascript:return confirm('¿Seguro?');" href="?c=cliente&a=Eliminar&idCliente=<?php echo $r->idCliente; ?>">Eliminar</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>