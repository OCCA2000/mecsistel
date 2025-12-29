<?php
namespace models;
include_once APP.'entities/Panel.php';
use entities\Panel;

class PanelModel
{
	private $connection;

	function __construct($con)
	{
		$this->connection=$con;
	}

	public function crear($objeto)
	{
		$result=false;
		$sql="INSERT INTO panel (PAN_DATETIME, PAN_DATE, PAN_TIME, PAN_PRESSURE, PAN_RADIATION, PAN_HUMIDITY, PAN_TEMPERATURE, PAN_ANGLE) VALUES (?,?,?,?,?,?,?,?)";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "sssddddd", $val1, $val2, $val3, $val4, $val5, $val6, $val7, $val8);
		$val1 = $objeto->getPan_pan_datetime();
		$val2 = $objeto->getPan_pan_date();
		$val3 = $objeto->getPan_pan_time();
		$val4 = $objeto->getPan_pan_pressure();
		$val5 = $objeto->getPan_pan_radiation();
		$val6 = $objeto->getPan_pan_humidity();
		$val7 = $objeto->getPan_pan_temperature();
		$val8 = $objeto->getPan_pan_angle();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function actualizar($objeto)
	{
		$result=false;
		$sql="UPDATE panel SET PAN_DATETIME = ?, PAN_DATE = ?, PAN_TIME = ?, PAN_PRESSURE = ?, PAN_RADIATION = ?, PAN_HUMIDITY = ?, PAN_TEMPERATURE = ?, PAN_ANGLE = ? WHERE PAN_ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "sssdddddi", $val1, $val2, $val3, $val4, $val5, $val6, $val7, $val8, $val9);
		$val1 = $objeto->getPan_pan_datetime();
		$val2 = $objeto->getPan_pan_date();
		$val3 = $objeto->getPan_pan_time();
		$val4 = $objeto->getPan_pan_pressure();
		$val5 = $objeto->getPan_pan_radiation();
		$val6 = $objeto->getPan_pan_humidity();
		$val7 = $objeto->getPan_pan_temperature();
		$val8 = $objeto->getPan_pan_angle();
		$val9 = $objeto->getPan_pan_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function eliminar($objeto)
	{
		$result=false;
		$sql="DELETE FROM panel WHERE PAN_ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "i", $val1);
		$val1 = $objeto->getPan_pan_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function leerTabla()
	{
		$sql="SELECT * FROM panel";
		$result = mysqli_query($this->connection, $sql);
		$records=array();
		while($record = mysqli_fetch_array($result))
		{
			$objeto = new Panel();
			$objeto->setPan_pan_datetime($record['PAN_DATETIME']);
			$objeto->setPan_pan_date($record['PAN_DATE']);
			$objeto->setPan_pan_time($record['PAN_TIME']);
			$objeto->setPan_pan_pressure($record['PAN_PRESSURE']);
			$objeto->setPan_pan_radiation($record['PAN_RADIATION']);
			$objeto->setPan_pan_humidity($record['PAN_HUMIDITY']);
			$objeto->setPan_pan_temperature($record['PAN_TEMPERATURE']);
			$objeto->setPan_pan_angle($record['PAN_ANGLE']);
			$objeto->setPan_pan_id($record['PAN_ID']);
			array_push($records,$objeto);
		}
		return $records;
	}

	public function leerIndividuo($id)
	{
		$sql="SELECT * FROM panel WHERE PAN_ID = ".$id;
		$result = mysqli_query($this->connection, $sql);
		$record = mysqli_fetch_array($result);
		$objeto = new Panel();
		$objeto->setPan_pan_datetime($record['PAN_DATETIME']);
		$objeto->setPan_pan_date($record['PAN_DATE']);
		$objeto->setPan_pan_time($record['PAN_TIME']);
		$objeto->setPan_pan_pressure($record['PAN_PRESSURE']);
		$objeto->setPan_pan_radiation($record['PAN_RADIATION']);
		$objeto->setPan_pan_humidity($record['PAN_HUMIDITY']);
		$objeto->setPan_pan_temperature($record['PAN_TEMPERATURE']);
		$objeto->setPan_pan_angle($record['PAN_ANGLE']);
		$objeto->setPan_pan_id($record['PAN_ID']);
		return $objeto;
	}

	public function getDataByDate($date)
	{
		$sql="SELECT * FROM panel WHERE PAN_DATE = '".$date."' ORDER BY PAN_TIME ASC";
		$result = mysqli_query($this->connection, $sql);
		$records=array();
		while($record = mysqli_fetch_array($result))
		{
			$objeto = new Panel();
			$objeto->setPan_pan_datetime($record['PAN_DATETIME']);
			$objeto->setPan_pan_date($record['PAN_DATE']);
			$objeto->setPan_pan_time($record['PAN_TIME']);
			$objeto->setPan_pan_pressure($record['PAN_PRESSURE']);
			$objeto->setPan_pan_radiation($record['PAN_RADIATION']);
			$objeto->setPan_pan_humidity($record['PAN_HUMIDITY']);
			$objeto->setPan_pan_temperature($record['PAN_TEMPERATURE']);
			$objeto->setPan_pan_angle($record['PAN_ANGLE']);
			$objeto->setPan_pan_id($record['PAN_ID']);
			array_push($records,$objeto);
		}
		return $records;
	}

	public function getDataByWeek($present)
	{
		$past=date("Y-m-d", strtotime($present."- 1 week"));
		$sql="SELECT * FROM panel WHERE PAN_DATE BETWEEN '".$past."' AND '".$present."'";
		$result = mysqli_query($this->connection, $sql);
		$records=array();
		while($record = mysqli_fetch_array($result))
		{
			$objeto = new Panel();
			$objeto->setPan_pan_datetime($record['PAN_DATETIME']);
			$objeto->setPan_pan_date($record['PAN_DATE']);
			$objeto->setPan_pan_time($record['PAN_TIME']);
			$objeto->setPan_pan_pressure($record['PAN_PRESSURE']);
			$objeto->setPan_pan_radiation($record['PAN_RADIATION']);
			$objeto->setPan_pan_humidity($record['PAN_HUMIDITY']);
			$objeto->setPan_pan_temperature($record['PAN_TEMPERATURE']);
			$objeto->setPan_pan_angle($record['PAN_ANGLE']);
			$objeto->setPan_pan_id($record['PAN_ID']);
			array_push($records,$objeto);
		}
		return $records;
	}
}