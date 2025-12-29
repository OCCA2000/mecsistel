<?php
namespace controllers;

use core\Controller;
use models\TokenModel;
use entities\Token;

class TokenController extends Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->loadModel("TokenModel.php");
		$this->con = $this->connectDb();
		$this->model = new TokenModel($this->con);
	}

	public function getToken($user_id)
	{
		$boolean=true;
		$token=bin2hex(openssl_random_pseudo_bytes(16,$boolean));
		$date=date('Y-m-d H:i:s');
		$token_object=new Token();
		$token_object->setTok_usu_id($user_id);
		$token_object->setTok_tok_token($token);
		$token_object->setTok_tok_estado(1);
		$token_object->setTok_tok_fecha($date);
		$this->model->crear($token_object);
		return $token;
	}

	public function validateToken($token)
	{
		$token_object=$this->model->leerIndividuoPorToken($token);
		if($token_object->getTok_tok_token()==$token)
			return true;
		else
			return false;
	}

	public function deactivateToken()
	{
		$date=date('Y-m-d H:i:s');
		$tokens=$this->model->leerTablaFecha($date);
		foreach ($tokens as $token) 
		{
			$token->setTok_tok_estado(0);
			$this->model->actualizar($token);
		}
	}

	public function __destruct()
	{
		$this->disconnectDb($this->con);
	}
}