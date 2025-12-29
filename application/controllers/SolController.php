<?php
namespace controllers;

use core\Controller;
use models\SolModel;
use entities\Sol;

class SolController extends Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->loadModel("SolModel.php");
		$this->con = $this->connectDb();
		$this->model = new SolModel($this->con);
	}

	public function subir()
	{
		if($_SERVER['REQUEST_METHOD']=='POST')
		{
			$json = file_get_contents('php://input');
			require_once APP.'controllers/TokenController.php';
			$tokenController=new TokenController();
			$datos=json_decode($json,true);
			if($tokenController->validateToken($datos['token']))
			{
				$sol = new Sol();
				$sol->setSol_sol_datetime($datos['datetime']);
				$sol->setSol_sol_date($datos['date']);
				$sol->setSol_sol_time($datos['time']);
				$sol->setSol_sol_elevation($datos['elevation']);
				$sol->setSol_sol_azimut($datos['azimut']);
				if($this->model->crear($sol))
					echo "Éxito.";
			}
			$tokenController->deactivateToken();
		}
	}

	public function __destruct()
	{
		$this->disconnectDb($this->con);
	}
}