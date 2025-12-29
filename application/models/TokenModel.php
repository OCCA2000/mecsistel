<?php
namespace models;
include_once APP.'entities/Token.php';
use entities\Token;

class TokenModel
{
	private $connection;

	function __construct($con)
	{
		$this->connection=$con;
	}

	public function crear($objeto)
	{
		$result=false;
		$sql="INSERT INTO token (USU_ID, TOK_TOKEN, TOK_ESTADO, TOK_FECHA) VALUES (?,?,?,?)";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "isis", $val1, $val2, $val3, $val4);
		$val1 = $objeto->getTok_usu_id();
		$val2 = $objeto->getTok_tok_token();
		$val3 = $objeto->getTok_tok_estado();
		$val4 = $objeto->getTok_tok_fecha();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function actualizar($objeto)
	{
		$result=false;
		$sql="UPDATE token SET USU_ID = ?, TOK_TOKEN = ?, TOK_ESTADO = ?, TOK_FECHA = ? WHERE TOK_ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "isisi", $val1, $val2, $val3, $val4, $val5);
		$val1 = $objeto->getTok_usu_id();
		$val2 = $objeto->getTok_tok_token();
		$val3 = $objeto->getTok_tok_estado();
		$val4 = $objeto->getTok_tok_fecha();
		$val5 = $objeto->getTok_tok_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function eliminar($objeto)
	{
		$result=false;
		$sql="DELETE FROM token WHERE TOK_ID = ?";
		$query = mysqli_prepare($this->connection, $sql);
		mysqli_stmt_bind_param($query, "i", $val1);
		$val1 = $objeto->getTok_tok_id();
		mysqli_stmt_execute($query);
		if(mysqli_affected_rows($this->connection)>0)
			$result=true;
		return $result;
	}

	public function leerTabla()
	{
		$sql="SELECT * FROM token";
		$result = mysqli_query($this->connection, $sql);
		$records=array();
		while($record = mysqli_fetch_array($result))
		{
			$objeto = new Token();
			$objeto->setTok_usu_id($record['USU_ID']);
			$objeto->setTok_tok_token($record['TOK_TOKEN']);
			$objeto->setTok_tok_estado($record['TOK_ESTADO']);
			$objeto->setTok_tok_fecha($record['TOK_FECHA']);
			$objeto->setTok_tok_id($record['TOK_ID']);
			array_push($records,$objeto);
		}
		return $records;
	}

	public function leerIndividuo($id)
	{
		$sql="SELECT * FROM token WHERE TOK_ID = ".$id;
		$result = mysqli_query($this->connection, $sql);
		$record = mysqli_fetch_array($result);
		$objeto = new Token();
		$objeto->setTok_usu_id($record['USU_ID']);
		$objeto->setTok_tok_token($record['TOK_TOKEN']);
		$objeto->setTok_tok_estado($record['TOK_ESTADO']);
		$objeto->setTok_tok_fecha($record['TOK_FECHA']);
		$objeto->setTok_tok_id($record['TOK_ID']);
		return $objeto;
	}

	public function leerIndividuoPorToken($token)
	{
		$sql="SELECT * FROM token WHERE TOK_TOKEN = '$token' AND TOK_ESTADO = 1";
		$result = mysqli_query($this->connection, $sql);
		$record = mysqli_fetch_array($result);
		$objeto = new Token();
		$objeto->setTok_usu_id($record['USU_ID']);
		$objeto->setTok_tok_token($record['TOK_TOKEN']);
		$objeto->setTok_tok_estado($record['TOK_ESTADO']);
		$objeto->setTok_tok_fecha($record['TOK_FECHA']);
		$objeto->setTok_tok_id($record['TOK_ID']);
		return $objeto;
	}

	public function leerTablaFecha($fecha)
	{
		$sql="SELECT * FROM token WHERE TOK_FECHA<='$fecha' AND TOK_ESTADO=1";
		$result = mysqli_query($this->connection, $sql);
		$records=array();
		while($record = mysqli_fetch_array($result))
		{
			$objeto = new Token();
			$objeto->setTok_usu_id($record['USU_ID']);
			$objeto->setTok_tok_token($record['TOK_TOKEN']);
			$objeto->setTok_tok_estado($record['TOK_ESTADO']);
			$objeto->setTok_tok_fecha($record['TOK_FECHA']);
			$objeto->setTok_tok_id($record['TOK_ID']);
			array_push($records,$objeto);
		}
		return $records;
	}
}