<h1 class="mb-4">Nuevo Cliente</h1>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="?c=cliente">Clientes</a></li><li class="breadcrumb-item active">Nuevo Registro</li></ol></nav>

<form action="?c=cliente&a=Guardar" method="post">
    <div class="form-group"><label>Nombre</label><input type="text" name="nombre" class="form-control" placeholder="Nombre" required></div>
    <div class="form-group"><label>Apellido</label><input type="text" name="apellido" class="form-control" placeholder="Apellido" required></div>
    <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" placeholder="Email" required></div>
    <div class="form-group"><label>Teléfono</label><input type="text" name="telefono" class="form-control" placeholder="Teléfono" required></div>
    <hr /><div class="text-right"><button class="btn btn-primary">Guardar</button></div>
</form>