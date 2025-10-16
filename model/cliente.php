<?php
class cliente
{
    private $pdo;
    
    public $idCliente;
    public $nombre;
    public $apellido;
    public $email;
    public $telefono;

    public function __CONSTRUCT()
    {
        try { $this->pdo = Database::Conectar(); }
        catch(Exception $e) { die($e->getMessage()); }
    }

    public function Listar()
    {
        try
        {
            $stm = $this->pdo->prepare("SELECT * FROM cliente");
            $stm->execute();
            return $stm->fetchAll(PDO::FETCH_OBJ);
        }
        catch(Exception $e) { die($e->getMessage()); }
    }

    public function Obtener($idCliente)
    {
        try 
        {
            $stm = $this->pdo->prepare("SELECT * FROM cliente WHERE idCliente = ?");
            $stm->execute(array($idCliente));
            return $stm->fetch(PDO::FETCH_OBJ);
        } catch (Exception $e) { die($e->getMessage()); }
    }

    public function Eliminar($idCliente)
    {
        try 
        {
            $stm = $this->pdo->prepare("DELETE FROM cliente WHERE idCliente = ?");			          
            $stm->execute(array($idCliente));
        } catch (Exception $e) { die($e->getMessage()); }
    }

    public function Actualizar($data)
    {
        try 
        {
            $sql = "UPDATE cliente SET 
                        nombre = ?, 
                        apellido = ?,
                        email = ?,
                        telefono = ?
                    WHERE idCliente = ?";
            $this->pdo->prepare($sql)->execute(array(
                $data->nombre, 
                $data->apellido,
                $data->email,
                $data->telefono,
                $data->idCliente
            ));
        } catch (Exception $e) { die($e->getMessage()); }
    }

    public function Registrar(cliente $data)
    {
        try 
        {
            $sql = "INSERT INTO cliente (nombre, apellido, email, telefono) VALUES (?, ?, ?, ?)";
            $this->pdo->prepare($sql)->execute(array(
                $data->nombre,
                $data->apellido,
                $data->email,
                $data->telefono
            ));
        } catch (Exception $e) { die($e->getMessage()); }
    }
}