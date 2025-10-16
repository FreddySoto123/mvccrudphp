<?php
class categoria
{
    private $pdo;
    
    public $idCategoria;
    public $nombre;

     public function __CONSTRUCT()
    {
        try { $this->pdo = Database::Conectar(); }
        catch(Exception $e) { die($e->getMessage()); }
    }

    public function Listar()
    {
        try
        {
            $stm = $this->pdo->prepare("SELECT * FROM categoria");
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_OBJ);
        }
        catch(Exception $e) { die($e->getMessage()); }
    }

    public function Obtener($idCategoria)
    {
        try 
        {
            $stm = $this->pdo->prepare("SELECT * FROM categoria WHERE idCategoria = ?");
            $stm->execute(array($idCategoria));
            return $stm->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) 
        {
            die($e->getMessage());
        }
    }

    public function Eliminar($idCategoria)
    {
        try 
        {
            $stm = $this->pdo->prepare("DELETE FROM categoria WHERE idCategoria = ?");			          
            $stm->execute(array($idCategoria));
        } catch (Exception $e) 
        {
            die($e->getMessage());
        }
    }

    public function Actualizar($data)
    {
        try 
        {
            $sql = "UPDATE categoria SET 
                        nombre = ?
                    WHERE idCategoria = ?";

            $this->pdo->prepare($sql)
                 ->execute(
                    array(
                        $data->nombre, 
                        $data->idCategoria
                    )
                );
        } catch (Exception $e) 
        {
            die($e->getMessage());
        }
    }

    public function Registrar(categoria $data)
    {
        try 
        {
        $sql = "INSERT INTO categoria (nombre) VALUES (?)";

        $this->pdo->prepare($sql)
             ->execute(
                array(
                    $data->nombre
                )
            );
        } catch (Exception $e) 
        {
            die($e->getMessage());
        }
    }
}