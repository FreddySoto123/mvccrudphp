<h1 class="mb-4">Categorías</h1>
<div class="mb-3 p-3 bg-light rounded border">
    <h5>Menú de Navegación</h5>
    <a class="btn btn-secondary" href="?c=proveedor">Proveedores</a>
    <a class="btn btn-info" href="?c=producto">Productos</a>
    <a class="btn btn-warning" href="?c=cliente">Clientes</a>
    <a class="btn btn-danger" href="?c=venta">Ir a Ventas</a>
    <hr>
    <a class="btn btn-primary" href="?c=categoria&a=Nuevo">Nueva Categoría</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th style="width:60px;"></th>
            <th style="width:60px;"></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($this->model->Listar() as $r): ?>
        <tr>
            <td><?php echo $r->idCategoria; ?></td>
            <td><?php echo $r->nombre; ?></td>
            <td><a href="?c=categoria&a=Crud&idCategoria=<?php echo $r->idCategoria; ?>">Editar</a></td>
            <td><a onclick="javascript:return confirm('¿Seguro?');" href="?c=categoria&a=Eliminar&idCategoria=<?php echo $r->idCategoria; ?>">Eliminar</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>