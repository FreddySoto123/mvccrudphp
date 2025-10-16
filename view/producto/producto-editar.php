<h1 class="mb-4">Editando: <?php echo $prod->nomprod; ?></h1>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="?c=producto">Productos</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo $prod->nomprod; ?></li>
    </ol>
</nav>

<form action="?c=producto&a=Editar" method="post">
    <input type="hidden" name="idProducto" value="<?php echo $prod->idProducto; ?>" />
    
    <div class="form-group">
        <label>NIT Proveedor</label>
        <input type="text" name="nit" value="<?php echo $prod->nit; ?>" class="form-control" placeholder="Ingrese NIT del proveedor" required>
    </div>

    <div class="form-group">
        <label>Categoría</label>
        <select name="idCategoria" class="form-control" required>
            <option value="">Seleccione una categoría</option>
            <?php foreach($categorias as $cat): ?>
                <option <?php echo $cat->idCategoria == $prod->idCategoria ? 'selected' : ''; ?> value="<?php echo $cat->idCategoria; ?>">
                    <?php echo $cat->nombre; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label>Nombre Producto</label>
        <input type="text" name="nomprod" value="<?php echo $prod->nomprod; ?>" class="form-control" placeholder="Ingrese nombre del producto" required>
    </div>

    <div class="form-group">
        <label>Precio Unitario</label>
        <input type="text" name="precioU" value="<?php echo $prod->precioU; ?>" class="form-control" placeholder="Ingrese precio" required>
    </div>

    <div class="form-group">
        <label>Descripción</label>
        <textarea name="descrip" class="form-control" placeholder="Ingrese descripción" required><?php echo $prod->descrip; ?></textarea>
    </div>
    
    <hr />
    
    <div class="text-right">
        <button class="btn btn-success">Actualizar</button>
    </div>
</form>