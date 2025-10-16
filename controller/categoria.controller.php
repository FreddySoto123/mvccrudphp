<?php
require_once 'model/categoria.php';

class CategoriaController{
    
    private $model;
    
    public function __CONSTRUCT(){
        $this->model = new categoria();
    }
    
    public function Index(){
        require_once 'view/header.php';
        require_once 'view/categoria/categoria.php';
        require_once 'view/footer.php';
    }
    
    public function Crud(){
        $cat = new categoria();
        
        if(isset($_REQUEST['idCategoria'])){
            $cat = $this->model->Obtener($_REQUEST['idCategoria']);
        }
        
        require_once 'view/header.php';
        require_once 'view/categoria/categoria-editar.php';
        require_once 'view/footer.php';
    }

    public function Nuevo(){
        $cat = new categoria();
        
        require_once 'view/header.php';
        require_once 'view/categoria/categoria-nuevo.php';
        require_once 'view/footer.php';
    }
    
    public function Guardar(){
        $cat = new categoria();
        
        $cat->nombre = $_REQUEST['nombre'];

        $this->model->Registrar($cat);
        
        header('Location: index.php?c=categoria');
    }
    
    public function Editar(){
        $cat = new categoria();
        
        $cat->idCategoria = $_REQUEST['idCategoria'];
        $cat->nombre = $_REQUEST['nombre'];
        
        $this->model->Actualizar($cat);
        
        header('Location: index.php?c=categoria');
    }
    
    public function Eliminar(){
        $this->model->Eliminar($_REQUEST['idCategoria']);
        header('Location: index.php?c=categoria');
    }
}