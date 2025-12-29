<?php
namespace models;
include_once APP.'entities/Perfil.php';
use entities\Perfil;

class PerfilModel
{
	private $connection;

	function __construct($con)
	{
		$this->connection=$con;
	}

	public function crear($objeto)
	{
		$result=false;
		$sql="INSERT INTO perfil (DIC_ID, PER_DOMOTICA, PER_COMPRAS, PER_PANEL, PER_EDITAR) VALUES (?,?,?,?,?)";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "iiiii", $val1, $val2, $val3, $val4, $val5);
		$val1 = $objeto->getPer_dic_id();
		$val2 = $objeto->getPer_per_domotica();
		$val3 = $objeto->getPer_per_compras();
		$val4 = $objeto->getPer_per_panel();
		$val5 = $objeto->getPer_per_editar();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function actualizar($objeto)
	{
		$result=false;
		$sql="UPDATE perfil SET DIC_ID = ?, PER_DOMOTICA = ?, PER_COMPRAS = ?, PER_PANEL = ?, PER_EDITAR = ? WHERE PER_ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "iiiiii", $val1, $val2, $val3, $val4, $val5, $val6);
		$val1 = $objeto->getPer_dic_id();
		$val2 = $objeto->getPer_per_domotica();
		$val3 = $objeto->getPer_per_compras();
		$val4 = $objeto->getPer_per_panel();
		$val5 = $objeto->getPer_per_editar();
		$val6 = $objeto->getPer_per_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function eliminar($objeto)
	{
		$result=false;
		$sql="DELETE FROM perfil WHERE PER_ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "i", $val1);
		$val1 = $objeto->getPer_per_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function leerTabla()
	{
		$sql="SELECT * FROM perfil";
		$result = mysqli_query($this->connection, $sql);
		$records=array();
		while($record = mysqli_fetch_array($result))
		{
			$objeto = new Perfil();
			$objeto->setPer_dic_id($record['DIC_ID']);
			$objeto->setPer_per_domotica($record['PER_DOMOTICA']);
			$objeto->setPer_per_compras($record['PER_COMPRAS']);
			$objeto->setPer_per_panel($record['PER_PANEL']);
			$objeto->setPer_per_editar($record['PER_EDITAR']);
			$objeto->setPer_per_id($record['PER_ID']);
			array_push($records,$objeto);
		}
		return $records;
	}

	public function leerIndividuo($id)
	{
		$sql="SELECT * FROM perfil WHERE PER_ID = ".$id;
		$result = mysqli_query($this->connection, $sql);
		$record = mysqli_fetch_array($result);
		$objeto = new Perfil();
		$objeto->setPer_dic_id($record['DIC_ID']);
		$objeto->setPer_per_domotica($record['PER_DOMOTICA']);
		$objeto->setPer_per_compras($record['PER_COMPRAS']);
		$objeto->setPer_per_panel($record['PER_PANEL']);
		$objeto->setPer_per_editar($record['PER_EDITAR']);
		$objeto->setPer_per_id($record['PER_ID']);
		return $objeto;
	}

	public function obtenerPermisos($perfil)
	{
		$sql="SELECT * FROM perfil WHERE DIC_ID = ".$perfil;
		$result = mysqli_query($this->connection, $sql);
		$record = mysqli_fetch_array($result);
		$objeto = new Perfil();
		$objeto->setPer_dic_id($record['DIC_ID']);
		$objeto->setPer_per_domotica($record['PER_DOMOTICA']);
		$objeto->setPer_per_compras($record['PER_COMPRAS']);
		$objeto->setPer_per_panel($record['PER_PANEL']);
		$objeto->setPer_per_editar($record['PER_EDITAR']);
		$objeto->setPer_per_id($record['PER_ID']);
		return $objeto;
	}
}