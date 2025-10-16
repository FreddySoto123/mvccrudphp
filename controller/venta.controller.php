<?php
require_once 'model/venta.php';
require_once 'model/cliente.php';
require_once 'model/producto.php';

class VentaController{
    
    private $model;
    
    public function __CONSTRUCT(){
        $this->model = new venta();
    }
    
    public function Index(){
        require_once 'view/header.php';
        require_once 'view/venta/venta.php';
        require_once 'view/footer.php';
    }
    
    public function Nuevo(){
        $clienteModel = new cliente();
        $productoModel = new producto();
        
        $clientes = $clienteModel->Listar();
        $productos = $productoModel->Listar(); 

        require_once 'view/header.php';
        require_once 'view/venta/venta-nuevo.php';
        require_once 'view/footer.php';
    }
    
    public function Guardar(){
        $venta = new venta();
        $venta->idCliente = $_REQUEST['idCliente'];
        $venta->total = $_REQUEST['totalVenta'];

        $detalles = [];
        $idProductos = $_REQUEST['idProducto'];
        $cantidades = $_REQUEST['cantidad'];
        $precios = $_REQUEST['precio'];

        for($i = 0; $i < count($idProductos); $i++) {
            $detalles[] = [
                'idProducto' => $idProductos[$i],
                'cantidad' => $cantidades[$i],
                'precioUnitario' => $precios[$i]
            ];
        }
                $this->model->Registrar($venta, $detalles);
        
        header('Location: index.php?c=venta');
    }
}