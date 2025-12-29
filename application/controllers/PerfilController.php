<?php
namespace controllers;

use core\Controller;
use models\PerfilModel;
use entities\Perfil;

class PerfilController extends Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->loadModel("PerfilModel.php");
		$this->con = $this->connectDb();
		$this->model = new PerfilModel($this->con);
	}

	public function __destruct()
	{
		$this->disconnectDb($this->con);
	}
}