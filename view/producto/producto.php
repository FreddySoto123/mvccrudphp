<h1 class="mb-4">Productos</h1>
<div class="mb-3 p-3 bg-light rounded border">
    <h5>Menú de Navegación</h5>
    <a class="btn btn-secondary" href="?c=proveedor">Proveedores</a>
    <a class="btn btn-success" href="?c=categoria">Categorías</a>
    <a class="btn btn-warning" href="?c=cliente">Clientes</a>
     <a class="btn btn-danger" href="?c=venta">Ir a Ventas</a> 
    <hr>
    <a class="btn btn-primary" href="?c=producto&a=Nuevo">Nuevo Producto</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Descripción</th>
            <th style="width:60px;"></th>
            <th style="width:60px;"></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($this->model->Listar() as $r): ?>
        <tr>
            <td><?php echo $r->idProducto; ?></td>
            <td><?php echo $r->nomprod; ?></td>
            <td><?php echo $r->categoria_nombre; ?></td>
            <td><?php echo $r->precioU; ?></td>
            <td><?php echo $r->descrip; ?></td>
            <td><a href="?c=producto&a=Crud&idProducto=<?php echo $r->idProducto; ?>">Editar</a></td>
            <td><a onclick="javascript:return confirm('¿Seguro?');" href="?c=producto&a=Eliminar&idProducto=<?php echo $r->idProducto; ?>">Eliminar</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>