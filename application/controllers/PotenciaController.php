<?php
namespace controllers;

use core\Controller;
use models\PotenciaModel;
use entities\Potencia;

class PotenciaController extends Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->loadModel("PotenciaModel.php");
		$this->con = $this->connectDb();
		$this->model = new PotenciaModel($this->con);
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
				$potencia = new Potencia();
				$potencia->setPot_pot_datetime($datos['datetime']);
				$potencia->setPot_pot_date($datos['date']);
				$potencia->setPot_pot_time($datos['time']);
				$potencia->setPot_pot_voltage($datos['voltage']);
				$potencia->setPot_pot_current($datos['current']);
				$potencia->setPot_pot_power($datos['power']);
				$potencia->setPot_pot_case($datos['case']);
				if($this->model->crear($potencia))
					echo "Éxito.";
			}
			$tokenController->deactivateToken();
		}
	}

	public function showTable($data_array)
	{
		foreach ($data_array as $data) 
		{
			echo '<tr>
            		<th>';
			echo $data->getPot_pot_time();	
			echo '</th>
            		<td>';
			echo $data->getPot_pot_voltage();
			echo '</td>
           			<td>';
			echo $data->getPot_pot_current();
			echo '</td>
            <td>';
			echo $data->getPot_pot_power();
			echo'</td>
            </tr>';
		}
	}

	public function __destruct()
	{
		$this->disconnectDb($this->con);
	}
}