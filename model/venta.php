<?php
class venta
{
    private $pdo;
    
    public $idVenta;
    public $idCliente;
    public $fecha;
    public $total;

    public function __CONSTRUCT()
    {
        try { $this->pdo = Database::Conectar(); }
        catch(Exception $e) { die($e->getMessage()); }
    }

    public function Listar()
    {
        try
        {
            $stm = $this->pdo->prepare("
                SELECT v.idVenta, v.fecha, v.total, c.nombre, c.apellido 
                FROM venta v 
                JOIN cliente c ON v.idCliente = c.idCliente
                ORDER BY v.fecha DESC
            ");
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_OBJ);
        }
        catch(Exception $e) { die($e->getMessage()); }
    }

    public function Registrar(venta $data, $detalles)
    {
        try 
        {
            $this->pdo->beginTransaction();

            $sql = "INSERT INTO venta (idCliente, total) VALUES (?, ?)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(array($data->idCliente, $data->total));
            
            $idVentaRegistrada = $this->pdo->lastInsertId();

            foreach ($detalles as $detalle) {
                $sql_detalle = "INSERT INTO detalle_venta (idVenta, idProducto, cantidad, precioUnitario) VALUES (?, ?, ?, ?)";
                $stmt_detalle = $this->pdo->prepare($sql_detalle);
                $stmt_detalle->execute(array(
                    $idVentaRegistrada,
                    $detalle['idProducto'],
                    $detalle['cantidad'],
                    $detalle['precioUnitario']
                ));
            }

            $this->pdo->commit();
            return true;

        } catch (Exception $e) 
        {
            $this->pdo->rollBack();
            die($e->getMessage());
        }
    }
}