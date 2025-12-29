<?php
namespace models;
include_once APP.'entities/Actuadores.php';
use entities\Actuadores;

class ActuadoresModel
{
	private $connection;

	function __construct($con)
	{
		$this->connection=$con;
	}

	public function crear($objeto)
	{
		$result=false;
		$sql="INSERT INTO actuadores (DISPOSITIVO, ACTUADOR, ESTADO) VALUES (?,?,?)";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "iii", $val1, $val2, $val3);
		$val1 = $objeto->getAct_dispositivo();
		$val2 = $objeto->getAct_actuador();
		$val3 = $objeto->getAct_estado();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function actualizar($objeto)
	{
		$result=false;
		$sql="UPDATE actuadores SET DISPOSITIVO = ?, ACTUADOR = ?, ESTADO = ? WHERE ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "iiii", $val1, $val2, $val3, $val4);
		$val1 = $objeto->getAct_dispositivo();
		$val2 = $objeto->getAct_actuador();
		$val3 = $objeto->getAct_estado();
		$val4 = $objeto->getAct_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function eliminar($objeto)
	{
		$result=false;
		$sql="DELETE FROM actuadores WHERE ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "i", $val1);
		$val1 = $objeto->getAct_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function leerTabla()
	{
		$sql="SELECT * FROM actuadores";
		$result = mysqli_query($this->connection, $sql);
		$records=array();
		while($record = mysqli_fetch_array($result))
		{
			$objeto = new Actuadores();
			$objeto->setAct_dispositivo($record['DISPOSITIVO']);
			$objeto->setAct_actuador($record['ACTUADOR']);
			$objeto->setAct_estado($record['ESTADO']);
			$objeto->setAct_id($record['ID']);
			array_push($records,$objeto);
		}
		return $records;
	}

	public function leerIndividuo($id)
	{
		$sql="SELECT * FROM actuadores WHERE ID = ".$id;
		$result = mysqli_query($this->connection, $sql);
		$record = mysqli_fetch_array($result);
		$objeto = new Actuadores();
		$objeto->setAct_dispositivo($record['DISPOSITIVO']);
		$objeto->setAct_actuador($record['ACTUADOR']);
		$objeto->setAct_estado($record['ESTADO']);
		$objeto->setAct_id($record['ID']);
		return $objeto;
	}

	public function leerUltimoEstadoActuador($dispositivo,$actuador)
    {
        $sql="SELECT * FROM actuadores WHERE DISPOSITIVO = ".$dispositivo." AND ACTUADOR = ".$actuador." ORDER BY ID DESC";
        $result = mysqli_query($this->connection, $sql);
        $record = mysqli_fetch_array($result);
        $objeto = new Actuadores();
		$objeto->setAct_dispositivo($record['DISPOSITIVO']);
		$objeto->setAct_actuador($record['ACTUADOR']);
		$objeto->setAct_estado($record['ESTADO']);
		$objeto->setAct_id($record['ID']);
        return $objeto;
    }

    public function leerCantidadActuadores($dispositivo)
    {
    	$sql="SELECT MAX(ACTUADOR) FROM actuadores WHERE DISPOSITIVO = ".$dispositivo." GROUP BY DISPOSITIVO";
    	$result = mysqli_query($this->connection, $sql);
        $record = mysqli_fetch_array($result);
        return $record['MAX(ACTUADOR)'];
    }
}