<h1 class="mb-4"><?php echo $cat->idCategoria != null ? 'Editando: ' . $cat->nombre : 'Nuevo Registro'; ?></h1>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="?c=categoria">Categorías</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo $cat->idCategoria != null ? $cat->nombre : 'Nuevo Registro'; ?></li>
    </ol>
</nav>

<form action="?c=categoria&a=Editar" method="post">
    <input type="hidden" name="idCategoria" value="<?php echo $cat->idCategoria; ?>" />
    
    <div class="form-group">
        <label>Nombre</label>
        <input type="text" name="nombre" value="<?php echo $cat->nombre; ?>" class="form-control" placeholder="Ingrese nombre de la categoría" required>
    </div>
    
    <hr />
    
    <div class="text-right">
        <button class="btn btn-success">Actualizar</button>
    </div>
</form>