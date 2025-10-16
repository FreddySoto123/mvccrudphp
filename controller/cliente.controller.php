<?php
require_once 'model/cliente.php';

class ClienteController{
    
    private $model;
    
    public function __CONSTRUCT(){
        $this->model = new cliente();
    }
    
    public function Index(){
        require_once 'view/header.php';
        require_once 'view/cliente/cliente.php';
        require_once 'view/footer.php';
    }
    
    public function Crud(){
        $cli = new cliente();
        if(isset($_REQUEST['idCliente'])){
            $cli = $this->model->Obtener($_REQUEST['idCliente']);
        }
        require_once 'view/header.php';
        require_once 'view/cliente/cliente-editar.php';
        require_once 'view/footer.php';
    }

    public function Nuevo(){
        $cli = new cliente();
        require_once 'view/header.php';
        require_once 'view/cliente/cliente-nuevo.php';
        require_once 'view/footer.php';
    }
    
    public function Guardar(){
        $cli = new cliente();
        $cli->nombre = $_REQUEST['nombre'];
        $cli->apellido = $_REQUEST['apellido'];
        $cli->email = $_REQUEST['email'];
        $cli->telefono = $_REQUEST['telefono'];
        $this->model->Registrar($cli);
        header('Location: index.php?c=cliente');
    }
    
    public function Editar(){
        $cli = new cliente();
        $cli->idCliente = $_REQUEST['idCliente'];
        $cli->nombre = $_REQUEST['nombre'];
        $cli->apellido = $_REQUEST['apellido'];
        $cli->email = $_REQUEST['email'];
        $cli->telefono = $_REQUEST['telefono'];
        $this->model->Actualizar($cli);
        header('Location: index.php?c=cliente');
    }
    
    public function Eliminar(){
        $this->model->Eliminar($_REQUEST['idCliente']);
        header('Location: index.php?c=cliente');
    }
}