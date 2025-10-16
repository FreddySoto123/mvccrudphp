<h1 class="mb-4">Editando: <?php echo $cli->nombre; ?></h1>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="?c=cliente">Clientes</a></li><li class="breadcrumb-item active"><?php echo $cli->nombre; ?></li></ol></nav>

<form action="?c=cliente&a=Editar" method="post">
    <input type="hidden" name="idCliente" value="<?php echo $cli->idCliente; ?>" />
    <div class="form-group"><label>Nombre</label><input type="text" name="nombre" value="<?php echo $cli->nombre; ?>" class="form-control" required></div>
    <div class="form-group"><label>Apellido</label><input type="text" name="apellido" value="<?php echo $cli->apellido; ?>" class="form-control" required></div>
    <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo $cli->email; ?>" class="form-control" required></div>
    <div class="form-group"><label>Teléfono</label><input type="text" name="telefono" value="<?php echo $cli->telefono; ?>" class="form-control" required></div>
    <hr /><div class="text-right"><button class="btn btn-success">Actualizar</button></div>
</form>