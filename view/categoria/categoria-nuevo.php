<h1 class="mb-4">Nueva Categoría</h1>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="?c=categoria">Categorías</a></li>
        <li class="breadcrumb-item active" aria-current="page">Nuevo Registro</li>
    </ol>
</nav>

<form action="?c=categoria&a=Guardar" method="post">
    <div class="form-group">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" placeholder="Ingrese nombre de la categoría" required>
    </div>
    
    <hr />
    
    <div class="text-right">
        <button class="btn btn-primary">Guardar</button>
    </div>
</form>