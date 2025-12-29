<?php
namespace models;
include_once APP.'entities/Potencia.php';
use entities\Potencia;

class PotenciaModel
{
	private $connection;

	function __construct($con)
	{
		$this->connection=$con;
	}

	public function crear($objeto)
	{
		$result=false;
		$sql="INSERT INTO potencia (POT_DATETIME, POT_DATE, POT_TIME, POT_VOLTAGE, POT_CURRENT, POT_POWER, POT_CASE) VALUES (?,?,?,?,?,?,?)";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "sssdddi", $val1, $val2, $val3, $val4, $val5, $val6, $val7);
		$val1 = $objeto->getPot_pot_datetime();
		$val2 = $objeto->getPot_pot_date();
		$val3 = $objeto->getPot_pot_time();
		$val4 = $objeto->getPot_pot_voltage();
		$val5 = $objeto->getPot_pot_current();
		$val6 = $objeto->getPot_pot_power();
		$val7 = $objeto->getPot_pot_case();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function actualizar($objeto)
	{
		$result=false;
		$sql="UPDATE potencia SET POT_DATETIME = ?, POT_DATE = ?, POT_TIME = ?, POT_VOLTAGE = ?, POT_CURRENT = ?, POT_POWER = ?, POT_CASE = ? WHERE POT_ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "sssdddii", $val1, $val2, $val3, $val4, $val5, $val6, $val7, $val8);
		$val1 = $objeto->getPot_pot_datetime();
		$val2 = $objeto->getPot_pot_date();
		$val3 = $objeto->getPot_pot_time();
		$val4 = $objeto->getPot_pot_voltage();
		$val5 = $objeto->getPot_pot_current();
		$val6 = $objeto->getPot_pot_power();
		$val7 = $objeto->getPot_pot_case();
		$val8 = $objeto->getPot_pot_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function eliminar($objeto)
	{
		$result=false;
		$sql="DELETE FROM potencia WHERE POT_ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "i", $val1);
		$val1 = $objeto->getPot_pot_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function leerTabla()
	{
		$sql="SELECT * FROM potencia";
		$result = mysqli_query($this->connection, $sql);
		$records=array();
		while($record = mysqli_fetch_array($result))
		{
			$objeto = new Potencia();
			$objeto->setPot_pot_datetime($record['POT_DATETIME']);
			$objeto->setPot_pot_date($record['POT_DATE']);
			$objeto->setPot_pot_time($record['POT_TIME']);
			$objeto->setPot_pot_voltage($record['POT_VOLTAGE']);
			$objeto->setPot_pot_current($record['POT_CURRENT']);
			$objeto->setPot_pot_power($record['POT_POWER']);
			$objeto->setPot_pot_case($record['POT_CASE']);
			$objeto->setPot_pot_id($record['POT_ID']);
			array_push($records,$objeto);
		}
		return $records;
	}

	public function leerIndividuo($id)
	{
		$sql="SELECT * FROM potencia WHERE POT_ID = ".$id;
		$result = mysqli_query($this->connection, $sql);
		$record = mysqli_fetch_array($result);
		$objeto = new Potencia();
		$objeto->setPot_pot_datetime($record['POT_DATETIME']);
		$objeto->setPot_pot_date($record['POT_DATE']);
		$objeto->setPot_pot_time($record['POT_TIME']);
		$objeto->setPot_pot_voltage($record['POT_VOLTAGE']);
		$objeto->setPot_pot_current($record['POT_CURRENT']);
		$objeto->setPot_pot_power($record['POT_POWER']);
		$objeto->setPot_pot_case($record['POT_CASE']);
		$objeto->setPot_pot_id($record['POT_ID']);
		return $objeto;
	}

	public function getDataByDate($date,$case)
	{
		$sql="SELECT * FROM potencia WHERE POT_DATE = '$date' AND POT_CASE = $case ORDER BY POT_TIME ASC";
		$result = mysqli_query($this->connection, $sql);
		$records=array();
		while($record = mysqli_fetch_array($result))
		{
			$objeto = new Potencia();
			$objeto->setPot_pot_datetime($record['POT_DATETIME']);
			$objeto->setPot_pot_date($record['POT_DATE']);
			$objeto->setPot_pot_time($record['POT_TIME']);
			$objeto->setPot_pot_voltage($record['POT_VOLTAGE']);
			$objeto->setPot_pot_current($record['POT_CURRENT']);
			$objeto->setPot_pot_power($record['POT_POWER']);
			$objeto->setPot_pot_case($record['POT_CASE']);
			$objeto->setPot_pot_id($record['POT_ID']);
			array_push($records,$objeto);
		}
		return $records;
	}
}