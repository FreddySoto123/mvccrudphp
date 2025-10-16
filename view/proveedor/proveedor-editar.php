<h1 class="mb-4"><?php echo $pvd->nit != null ? $pvd->razonS : 'Nuevo Registro'; ?></h1>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Proveedores</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo $pvd->nit != null ? $pvd->razonS : 'Nuevo Registro'; ?></li>
    </ol>
</nav>

<form action="?c=proveedor&a=Editar" method="post">
    <input type="hidden" name="nit" value="<?php echo $pvd->nit; ?>" />

    <div class="form-group">
        <label>Razón Social</label>
        <input type="text" name="razonS" value="<?php echo $pvd->razonS; ?>" class="form-control" placeholder="Ingrese Razón Social" required>
    </div>

    <div class="form-group">
        <label>Dirección</label>
        <input type="text" name="dir" value="<?php echo $pvd->dir; ?>" class="form-control" placeholder="Ingrese dirección" required>
    </div>

    <div class="form-group">
        <label>Teléfono</label>
        <input type="text" name="tel" value="<?php echo $pvd->tel; ?>" class="form-control" placeholder="Ingrese teléfono" required>
    </div>

    <hr />

    <div class="text-right">
        <button class="btn btn-success">Actualizar</button>
    </div>
</form>