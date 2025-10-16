<h1 class="mb-4">Nuevo Proveedor</h1>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Proveedores</a></li>
        <li class="breadcrumb-item active" aria-current="page">Nuevo Registro</li>
    </ol>
</nav>

<form action="?c=proveedor&a=Guardar" method="post">
    <div class="form-group">
        <label>NIT</label>
        <input type="text" name="nit" class="form-control" placeholder="Ingrese NIT" required>
    </div>

    <div class="form-group">
        <label>Razón Social</label>
        <input type="text" name="razonS" class="form-control" placeholder="Ingrese Razón Social" required>
    </div>

    <div class="form-group">
        <label>Dirección</label>
        <input type="text" name="dir" class="form-control" placeholder="Ingrese dirección" required>
    </div>

    <div class="form-group">
        <label>Teléfono</label>
        <input type="text" name="tel" class="form-control" placeholder="Ingrese teléfono" required>
    </div>

    <hr />

    <div class="text-right">
        <button class="btn btn-primary">Guardar</button>
    </div>
</form>