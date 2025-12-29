<?php
namespace models;
include_once APP.'entities/Dispositivos.php';
use entities\Dispositivos;

class DispositivosModel
{
	private $connection;

	function __construct($con)
	{
		$this->connection=$con;
	}

	public function crear($objeto)
	{
		$result=false;
		$sql="INSERT INTO dispositivos (DISPOSITIVO, ESTADO) VALUES (?,?)";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "ii", $val1, $val2);
		$val1 = $objeto->getDis_dispositivo();
		$val2 = $objeto->getDis_estado();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function actualizar($objeto)
	{
		$result=false;
		$sql="UPDATE dispositivos SET DISPOSITIVO = ?, ESTADO = ? WHERE ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "iii", $val1, $val2, $val3);
		$val1 = $objeto->getDis_dispositivo();
		$val2 = $objeto->getDis_estado();
		$val3 = $objeto->getDis_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function eliminar($objeto)
	{
		$result=false;
		$sql="DELETE FROM dispositivos WHERE ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "i", $val1);
		$val1 = $objeto->getDis_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function leerTabla()
	{
		$sql="SELECT * FROM dispositivos";
		$result = mysqli_query($this->connection, $sql);
		$records=array();
		while($record = mysqli_fetch_array($result))
		{
			$objeto = new Dispositivos();
			$objeto->setDis_dispositivo($record['DISPOSITIVO']);
			$objeto->setDis_estado($record['ESTADO']);
			$objeto->setDis_id($record['ID']);
			array_push($records,$objeto);
		}
		return $records;
	}

	public function leerIndividuo($id)
	{
		$sql="SELECT * FROM dispositivos WHERE ID = ".$id;
		$result = mysqli_query($this->connection, $sql);
		$record = mysqli_fetch_array($result);
		$objeto = new Dispositivos();
		$objeto->setDis_dispositivo($record['DISPOSITIVO']);
		$objeto->setDis_estado($record['ESTADO']);
		$objeto->setDis_id($record['ID']);
		return $objeto;
	}

	public function leerUltimoEstadoDispositivo($dispositivo)
    {
        $sql="SELECT * FROM dispositivos WHERE DISPOSITIVO = ".$dispositivo." ORDER BY ID DESC";
        $result = mysqli_query($this->connection, $sql);
        $record = mysqli_fetch_array($result);
        $objeto = new Dispositivos();
        $objeto->setDis_dispositivo($record['DISPOSITIVO']);
        $objeto->setDis_estado($record['ESTADO']);
        $objeto->setDis_id($record['ID']);
        return $objeto;
    }
    
    public function leerCantidadDispositivos()
    {
    	$sql="SELECT MAX(DISPOSITIVO) FROM dispositivos GROUP BY DISPOSITIVO ORDER BY DISPOSITIVO DESC";
    	$result = mysqli_query($this->connection, $sql);
        $record = mysqli_fetch_array($result);
        return $record['MAX(DISPOSITIVO)'];
    }
}