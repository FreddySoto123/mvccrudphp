<h1 class="mb-4">Nuevo Producto</h1>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="?c=producto">Productos</a></li>
        <li class="breadcrumb-item active" aria-current="page">Nuevo Registro</li>
    </ol>
</nav>

<form action="?c=producto&a=Guardar" method="post">
    <div class="form-group">
        <label>ID Producto</label>
        <input type="text" name="idProducto" class="form-control" placeholder="Ingrese ID del producto" required>
    </div>
    
    <div class="form-group">
        <label>NIT Proveedor</label>
        <input type="text" name="nit" class="form-control" placeholder="Ingrese NIT del proveedor" required>
    </div>

    <div class="form-group">
        <label>Categoría</label>
        <select name="idCategoria" class="form-control" required>
            <option value="">Seleccione una categoría</option>
            
            <?php foreach($categorias as $cat): ?>
                <option value="<?php echo $cat->idCategoria; ?>"><?php echo $cat->nombre; ?></option>
            <?php endforeach; ?>

        </select>
    </div>
    
    <div class="form-group">
        <label>Nombre Producto</label>
        <input type="text" name="nomprod" class="form-control" placeholder="Ingrese nombre del producto" required>
    </div>

    <div class="form-group">
        <label>Precio Unitario</label>
        <input type="text" name="preciou" class="form-control" placeholder="Ingrese precio" required>
    </div>

    <div class="form-group">
        <label>Descripción</label>
        <textarea name="descrip" class="form-control" placeholder="Ingrese descripción" required></textarea>
    </div>
    
    <hr />
    
    <div class="text-right">
        <button class="btn btn-primary">Guardar</button>
    </div>
</form>