<?php
namespace models;
include_once APP.'entities/Usuario.php';
use entities\Usuario;

class UsuarioModel
{
	private $connection;

	function __construct($con)
	{
		$this->connection=$con;
	}

	public function crear($objeto)
	{
		$result=false;
		$sql="INSERT INTO usuario (USU_PERFIL, USU_INGRESO, USU_CLAVE, USU_NOMBRE, USU_EMAIL, USU_TELEFONO, IS_ACTIVE_YN, IS_DELETED_YN, CREATION_DATE, CREATOR, LASTKEY_DATE, LASTKEYER, USU_EDITAR) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "isssssss", $val1, $val2, $val3, $val4, $val5, $val6, $val7, $val8, $val9, $val10, $val11, $val12, $val13);
		$val1 = $objeto->getUsu_usu_perfil();
		$val2 = $objeto->getUsu_usu_ingreso();
		$val3 = $objeto->getUsu_usu_clave();
		$val4 = $objeto->getUsu_usu_nombre();
		$val5 = $objeto->getUsu_usu_email();
		$val6 = $objeto->getUsu_usu_telefono();
		$val7 = $objeto->getUsu_is_active_yn();
		$val8 = $objeto->getUsu_is_deleted_yn();
		$val9 = $objeto->getUsu_creation_date();
		$val10 = $objeto->getUsu_creator();
		$val11 = $objeto->getUsu_lastkey_date();
		$val12 = $objeto->getUsu_lastkeyer();
		$val13 = $objeto->getUsu_usu_editar();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function actualizar($objeto)
	{
		$result=false;
		$sql="UPDATE usuario SET USU_PERFIL = ?, USU_INGRESO = ?, USU_CLAVE = ?, USU_NOMBRE = ?, USU_EMAIL = ?, USU_TELEFONO = ?, IS_ACTIVE_YN = ?, IS_DELETED_YN = ?, CREATION_DATE = ?, CREATOR = ?, LASTKEY_DATE = ?, LASTKEYER = ?, USU_EDITAR = ? WHERE USU_ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "isssssssi", $val1, $val2, $val3, $val4, $val5, $val6, $val7, $val8, $val9, $val10, $val11, $val12, $val13, $val14);
		$val1 = $objeto->getUsu_usu_perfil();
		$val2 = $objeto->getUsu_usu_ingreso();
		$val3 = $objeto->getUsu_usu_clave();
		$val4 = $objeto->getUsu_usu_nombre();
		$val5 = $objeto->getUsu_usu_email();
		$val6 = $objeto->getUsu_usu_telefono();
		$val7 = $objeto->getUsu_is_active_yn();
		$val8 = $objeto->getUsu_is_deleted_yn();
		$val9 = $objeto->getUsu_creation_date();
		$val10 = $objeto->getUsu_creator();
		$val11 = $objeto->getUsu_lastkey_date();
		$val12 = $objeto->getUsu_lastkeyer();
		$val13 = $objeto->getUsu_usu_editar();
		$val14 = $objeto->getUsu_usu_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function eliminar($objeto)
	{
		$result=false;
		$sql="DELETE FROM usuario WHERE USU_ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "i", $val1);
		$val1 = $objeto->getUsu_usu_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function leerTabla()
	{
		$sql="SELECT * FROM usuario";
		$result = mysqli_query($this->connection, $sql);
		$records=array();
		while($record = mysqli_fetch_array($result))
		{
			$objeto = new Usuario();
			$objeto->setUsu_usu_perfil($record['USU_PERFIL']);
			$objeto->setUsu_usu_ingreso($record['USU_INGRESO']);
			$objeto->setUsu_usu_clave($record['USU_CLAVE']);
			$objeto->setUsu_usu_nombre($record['USU_NOMBRE']);
			$objeto->setUsu_usu_email($record['USU_EMAIL']);
			$objeto->setUsu_usu_telefono($record['USU_TELEFONO']);
			$objeto->setUsu_is_active_yn($record['IS_ACTIVE_YN']);
			$objeto->setUsu_is_deleted_yn($record['IS_DELETED_YN']);
			$objeto->setUsu_creation_date($record['CREATION_DATE']);
			$objeto->setUsu_creator($record['CREATOR']);
			$objeto->setUsu_lastkey_date($record['LASTKEY_DATE']);
			$objeto->setUsu_lastkeyer($record['LASTKEYER']);
			$objeto->setUsu_usu_editar($record['USU_EDITAR']);
			$objeto->setUsu_usu_id($record['USU_ID']);
			array_push($records,$objeto);
		}
		return $records;
	}

	public function leerIndividuo($id)
	{
		$sql="SELECT * FROM usuario WHERE USU_ID = ".$id;
		$result = mysqli_query($this->connection, $sql);
		$record = mysqli_fetch_array($result);
		$objeto = new Usuario();
		$objeto->setUsu_usu_perfil($record['USU_PERFIL']);
		$objeto->setUsu_usu_ingreso($record['USU_INGRESO']);
		$objeto->setUsu_usu_clave($record['USU_CLAVE']);
		$objeto->setUsu_usu_nombre($record['USU_NOMBRE']);
		$objeto->setUsu_usu_email($record['USU_EMAIL']);
		$objeto->setUsu_usu_telefono($record['USU_TELEFONO']);
		$objeto->setUsu_is_active_yn($record['IS_ACTIVE_YN']);
		$objeto->setUsu_is_deleted_yn($record['IS_DELETED_YN']);
		$objeto->setUsu_creation_date($record['CREATION_DATE']);
		$objeto->setUsu_creator($record['CREATOR']);
		$objeto->setUsu_lastkey_date($record['LASTKEY_DATE']);
		$objeto->setUsu_lastkeyer($record['LASTKEYER']);
		$objeto->setUsu_usu_editar($record['USU_EDITAR']);
		$objeto->setUsu_usu_id($record['USU_ID']);
		return $objeto;
	}

	public function obtenerUsuario($usuario,$clave)
	{
		$sql="SELECT * FROM usuario WHERE (USU_INGRESO = '".$usuario."' OR USU_EMAIL = '".$usuario."') AND USU_CLAVE = '".$clave."'";
		$result = mysqli_query($this->connection, $sql);
		$record = mysqli_fetch_array($result);
		$objeto = new Usuario();
		$objeto->setUsu_usu_perfil($record['USU_PERFIL']);
		$objeto->setUsu_usu_ingreso($record['USU_INGRESO']);
		$objeto->setUsu_usu_clave($record['USU_CLAVE']);
		$objeto->setUsu_usu_nombre($record['USU_NOMBRE']);
		$objeto->setUsu_usu_email($record['USU_EMAIL']);
		$objeto->setUsu_usu_telefono($record['USU_TELEFONO']);
		$objeto->setUsu_is_active_yn($record['IS_ACTIVE_YN']);
		$objeto->setUsu_is_deleted_yn($record['IS_DELETED_YN']);
		$objeto->setUsu_creation_date($record['CREATION_DATE']);
		$objeto->setUsu_creator($record['CREATOR']);
		$objeto->setUsu_lastkey_date($record['LASTKEY_DATE']);
		$objeto->setUsu_lastkeyer($record['LASTKEYER']);
		$objeto->setUsu_usu_editar($record['USU_EDITAR']);
		$objeto->setUsu_usu_id($record['USU_ID']);
		return $objeto;
	}
}