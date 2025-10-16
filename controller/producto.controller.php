<?php
require_once 'model/producto.php';
require_once 'model/categoria.php';

class ProductoController{
    
    private $model;
    private $modelCategoria;
    
    public function __CONSTRUCT(){
        $this->model = new producto();
        $this->modelCategoria = new categoria();
    }
    
    public function Index(){
        require_once 'view/header.php';
        require_once 'view/producto/producto.php';
        require_once 'view/footer.php';
    }
    
    public function Crud(){
        $prod = new producto();
        $categorias = $this->modelCategoria->Listar();
        
        if(isset($_REQUEST['idProducto'])){
            $prod = $this->model->Obtener($_REQUEST['idProducto']);
        }
        
        require_once 'view/header.php';
        require_once 'view/producto/producto-editar.php';
        require_once 'view/footer.php';
    }

    public function Nuevo(){
        $prod = new producto();
        $categorias = $this->modelCategoria->Listar(); 
        require_once 'view/header.php';
        require_once 'view/producto/producto-nuevo.php'; 
        require_once 'view/footer.php';
    }
    
    public function Guardar(){
        $prod = new producto();
        $prod->idProducto = $_REQUEST['idProducto'];
        $prod->nit = $_REQUEST['nit'];
        $prod->idCategoria = $_REQUEST['idCategoria'];
        $prod->nomprod = $_REQUEST['nomprod'];
        $prod->preciou = $_REQUEST['preciou'];
        $prod->descrip = $_REQUEST['descrip'];
        $this->model->Registrar($prod);
        header('Location: index.php?c=producto');
    }
    
    public function Editar(){
        $prod = new producto();
        $prod->idProducto = $_REQUEST['idProducto'];
        $prod->nit = $_REQUEST['nit'];
        $prod->idCategoria = $_REQUEST['idCategoria'];
        $prod->nomprod = $_REQUEST['nomprod'];
        $prod->preciou = $_REQUEST['preciou'];
        $prod->descrip = $_REQUEST['descrip'];
        $this->model->Actualizar($prod);
        header('Location: index.php?c=producto');
    }
    
    public function Eliminar(){
        $this->model->Eliminar($_REQUEST['idProducto']);
        header('Location: index.php?c=producto');
    }
}