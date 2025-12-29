<?php
namespace models;
include_once APP.'entities/Sol.php';
use entities\Sol;

class SolModel
{
	private $connection;

	function __construct($con)
	{
		$this->connection=$con;
	}

	public function crear($objeto)
	{
		$result=false;
		$sql="INSERT INTO sol (SOL_DATETIME, SOL_DATE, SOL_TIME, SOL_ELEVATION, SOL_AZIMUT) VALUES (?,?,?,?,?)";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "sssdd", $val1, $val2, $val3, $val4, $val5);
		$val1 = $objeto->getSol_sol_datetime();
		$val2 = $objeto->getSol_sol_date();
		$val3 = $objeto->getSol_sol_time();
		$val4 = $objeto->getSol_sol_elevation();
		$val5 = $objeto->getSol_sol_azimut();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function actualizar($objeto)
	{
		$result=false;
		$sql="UPDATE sol SET SOL_DATETIME = ?, SOL_DATE = ?, SOL_TIME = ?, SOL_ELEVATION = ?, SOL_AZIMUT = ? WHERE SOL_ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "sssddi", $val1, $val2, $val3, $val4, $val5, $val6);
		$val1 = $objeto->getSol_sol_datetime();
		$val2 = $objeto->getSol_sol_date();
		$val3 = $objeto->getSol_sol_time();
		$val4 = $objeto->getSol_sol_elevation();
		$val5 = $objeto->getSol_sol_azimut();
		$val6 = $objeto->getSol_sol_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function eliminar($objeto)
	{
		$result=false;
		$sql="DELETE FROM sol WHERE SOL_ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "i", $val1);
		$val1 = $objeto->getSol_sol_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function leerTabla()
	{
		$sql="SELECT * FROM sol";
		$result = mysqli_query($this->connection, $sql);
		$records=array();
		while($record = mysqli_fetch_array($result))
		{
			$objeto = new Sol();
			$objeto->setSol_sol_datetime($record['SOL_DATETIME']);
			$objeto->setSol_sol_date($record['SOL_DATE']);
			$objeto->setSol_sol_time($record['SOL_TIME']);
			$objeto->setSol_sol_elevation($record['SOL_ELEVATION']);
			$objeto->setSol_sol_azimut($record['SOL_AZIMUT']);
			$objeto->setSol_sol_id($record['SOL_ID']);
			array_push($records,$objeto);
		}
		return $records;
	}

	public function leerIndividuo($id)
	{
		$sql="SELECT * FROM sol WHERE SOL_ID = ".$id;
		$result = mysqli_query($this->connection, $sql);
		$record = mysqli_fetch_array($result);
		$objeto = new Sol();
		$objeto->setSol_sol_datetime($record['SOL_DATETIME']);
		$objeto->setSol_sol_date($record['SOL_DATE']);
		$objeto->setSol_sol_time($record['SOL_TIME']);
		$objeto->setSol_sol_elevation($record['SOL_ELEVATION']);
		$objeto->setSol_sol_azimut($record['SOL_AZIMUT']);
		$objeto->setSol_sol_id($record['SOL_ID']);
		return $objeto;
	}

	public function getDataByDate($date)
	{
		$sql="SELECT * FROM sol WHERE SOL_DATE = '$date'";
		$result = mysqli_query($this->connection, $sql);
		$records=array();
		while($record = mysqli_fetch_array($result))
		{
			$objeto = new Sol();
			$objeto->setSol_sol_datetime($record['SOL_DATETIME']);
			$objeto->setSol_sol_date($record['SOL_DATE']);
			$objeto->setSol_sol_time($record['SOL_TIME']);
			$objeto->setSol_sol_elevation($record['SOL_ELEVATION']);
			$objeto->setSol_sol_azimut($record['SOL_AZIMUT']);
			$objeto->setSol_sol_id($record['SOL_ID']);
			array_push($records,$objeto);
		}
		return $records;
	}
}