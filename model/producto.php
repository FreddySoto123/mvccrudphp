<?php
class producto
{
    private $pdo;
    
    public $idProducto;
    public $nit;
    public $idCategoria;
    public $nomprod;
    public $preciou;
    public $descrip;

    public function __CONSTRUCT()
    {
        try
        {
            $this->pdo = Database::Conectar();     
        }
        catch(Exception $e)
        {
            die($e->getMessage());
        }
    }

    public function Listar()
    {
        try
        {
            $stm = $this->pdo->prepare("
                SELECT 
                    p.idProducto,
                    p.nomprod,
                    p.precioU,
                    p.descrip,
                    c.nombre as categoria_nombre 
                FROM producto p 
                INNER JOIN categoria c ON p.idCategoria = c.idCategoria
            ");
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_OBJ);
        }
        catch(Exception $e)
        {
            die($e->getMessage());
        }
    }

    public function Obtener($idProducto)
    {
        try 
        {
            $stm = $this->pdo->prepare("SELECT * FROM producto WHERE idProducto = ?");
            $stm->execute(array($idProducto));
            return $stm->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) 
        {
            die($e->getMessage());
        }
    }

    public function Eliminar($idProducto)
    {
        try 
        {
            $stm = $this->pdo->prepare("DELETE FROM producto WHERE idProducto = ?");			          
            $stm->execute(array($idProducto));
        } catch (Exception $e) 
        {
            die($e->getMessage());
        }
    }

    public function Actualizar($data)
    {
        try 
        {
            $sql = "UPDATE producto SET 
                        nit         = ?,
                        idCategoria = ?,
                        nomprod     = ?,
                        preciou     = ?,
                        descrip     = ?
                    WHERE idProducto = ?";

            $this->pdo->prepare($sql)
                 ->execute(
                    array(
                        $data->nit,
                        $data->idCategoria, 
                        $data->nomprod, 
                        $data->preciou,
                        $data->descrip,
                        $data->idProducto
                    )
                );
        } catch (Exception $e) 
        {
            die($e->getMessage());
        }
    }

    public function Registrar(producto $data)
    {
        try 
        {
        $sql = "INSERT INTO producto (idProducto, nit, idCategoria, nomprod, preciou, descrip) 
                VALUES (?, ?, ?, ?, ?, ?)";

        $this->pdo->prepare($sql)
             ->execute(
                array(
                    $data->idProducto,
                    $data->nit,
                    $data->idCategoria, 
                    $data->nomprod,
                    $data->preciou,
                    $data->descrip
                )
            );
        } catch (Exception $e) 
        {
            die($e->getMessage());
        }
    }
}