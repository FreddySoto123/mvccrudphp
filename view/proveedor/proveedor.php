<h1 class="mb-4">Proveedores</h1>

<div class="mb-3 p-3 bg-light rounded border">
    <h5>Menú de Navegación</h5>
    <a class="btn btn-info" href="?c=producto">Productos</a>
    <a class="btn btn-success" href="?c=categoria">Categorías</a>
    <a class="btn btn-warning" href="?c=cliente">Clientes</a>
    <a class="btn btn-danger" href="?c=venta">Ir a Ventas</a> 
    <hr>
    <a class="btn btn-primary" href="?c=proveedor&a=Nuevo">Nuevo Proveedor</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>NIT</th>
            <th>Razón Social</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th style="width:60px;"></th>
            <th style="width:60px;"></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($this->model->Listar() as $r): ?>
        <tr>
            <td><?php echo $r->nit; ?></td>
            <td><?php echo $r->razonS; ?></td>
            <td><?php echo $r->dir; ?></td>
            <td><?php echo $r->tel; ?></td>
            <td><a href="?c=proveedor&a=Crud&nit=<?php echo $r->nit; ?>">Editar</a></td>
            <td><a onclick="javascript:return confirm('¿Seguro?');" href="?c=proveedor&a=Eliminar&nit=<?php echo $r->nit; ?>">Eliminar</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>