<?php
namespace controllers;

use core\Controller;
use models\PanelModel;
use entities\Panel;

class PanelController extends Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->loadModel("PanelModel.php");
		$this->con = $this->connectDb();
		$this->model = new PanelModel($this->con);
	}

	public function index($result = "")
    {
		session_start();
		if(isset($_SESSION['perfil']) && $_SESSION['perfil']=="101" || $_SESSION['perfil']=="111")
		{
			date_default_timezone_set('America/Guayaquil');
			
			if(!isset($_POST['chose_a_date']))
				$chosen_date=date("Y-m-d",mktime(0, 0, 0, date("m")  , date("d"), date("Y")));
			else
				$chosen_date=$_POST['chose_a_date'];
			$dias = array('lunes', 'martes', 'mi&eacute;rcoles', 'jueves', 'viernes', 's&aacute;bado','domingo');
			$meses = array('enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre');
			
			$data_array=$this->model->getDataByDate($chosen_date);

			require_once APP.'controllers/PotenciaController.php';
			$potenciaController=new PotenciaController();

			$power_case_1_array=$potenciaController->model->getDataByDate($chosen_date,1);
			$power_case_2_array=$potenciaController->model->getDataByDate($chosen_date,2);

			require_once APP.'controllers/SolController.php';
			$solController=new SolController();
			
			$angles=$solController->model->getDataByDate($chosen_date);

			$titulo="MECSISTEL | Panel";
			require_once '../application/views/cabeza.php';
			require_once '../application/views/panel.php';
			require_once '../application/views/pie.php';
		}
		else
		{
			require_once APP.'controllers/UsuarioController.php';
			$usuarioController=new UsuarioController();
			$usuarioController->index("Tu usuario no tiene los permisos necesarios para esa opción. Ingresa con otra cuenta.");
		}
    }

	public function autentificar()
    {
		if($_SERVER['REQUEST_METHOD']=='POST')
		{
			$datos = file_get_contents('php://input');
			require_once APP.'controllers/UsuarioController.php';
			$usuarioController=new UsuarioController();
			$id=$usuarioController->autorizar($datos);
			if($id)
			{
				require_once APP.'controllers/TokenController.php';
				$tokenController=new TokenController();
				echo json_encode(array("token"=>$tokenController->getToken($id)));
			}
			else
				echo "Error con el usuario.";
		}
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
				$panel = new Panel();
				$panel->setPan_pan_datetime($datos['datetime']);
				$panel->setPan_pan_date($datos['date']);
				$panel->setPan_pan_time($datos['time']);
				$panel->setPan_pan_pressure($datos['pressure']);
				$panel->setPan_pan_radiation($datos['radiation']);
				$panel->setPan_pan_humidity($datos['humidity']);
				$panel->setPan_pan_temperature($datos['temperature']);
				$panel->setPan_pan_angle($datos['angle']);
				if($this->model->crear($panel))
					echo "Éxito.";
			}
			$tokenController->deactivateToken();
		}
	}

	public function showTable($data_array,$chosen_date)
	{
		require_once APP.'controllers/SolController.php';
		$solController=new SolController();
		$angles=$solController->model->getDataByDate($chosen_date);
		$i=0;
		foreach ($data_array as $data) 
		{
			echo '<tr>
            		<th>';
			echo $data->getPan_pan_time();	
			echo '</th>
            		<td>';
			echo $data->getPan_pan_pressure();
			echo '</td>
           			<td>';
			echo $data->getPan_pan_radiation();
			echo '</td>
            <td>';
			echo $data->getPan_pan_humidity();
			echo'</td>
            <td>';
			echo $data->getPan_pan_temperature();
			echo '</td>
            <td>';
			echo $angles[$i]->getSol_sol_elevation();
			echo '</td>
            <td>';
			echo $angles[$i]->getSol_sol_azimut();
			echo '</td>
            </tr>';
			$i++;
		}
	}

	public function showChartDay($data_array, $option)
	{
		foreach ($data_array as $data) 
		{
			switch ($option) 
			{
				case 'R':
					echo '{ x: "'.$data->getPan_pan_time().'", y: '.$data->getPan_pan_radiation().' },';
					break;
				case 'P':
					echo '{ x: "'.$data->getPan_pan_time().'", y: '.$data->getPan_pan_pressure().' },';
					break;
				case 'H':
					echo '{ x: "'.$data->getPan_pan_time().'", y: '.$data->getPan_pan_humidity().' },';
					break;
				case 'T':
					echo '{ x: "'.$data->getPan_pan_time().'", y: '.$data->getPan_pan_temperature().' },';
					break;
				case 'M':
					echo '{ x: "'.$data->getPan_pan_time().'", y: '.$data->getPan_pan_angle().' },';
					break;
				case 'A':
					echo '{ x: "'.$data->getSol_sol_time().'", y: '.$data->getSol_sol_azimut().' },';
					break;
				case 'E':
					echo '{ x: "'.$data->getSol_sol_time().'", y: '.$data->getSol_sol_elevation().' },';
					break;
				case 'V':
					echo '{ x: "'.$data->getPot_pot_time().'", y: '.$data->getPot_pot_voltage().' },';
					break;
				case 'C':
					echo '{ x: "'.$data->getPot_pot_time().'", y: '.$data->getPot_pot_current().' },';
					break;
				case 'Q':
					echo '{ x: "'.$data->getPot_pot_time().'", y: '.$data->getPot_pot_power().' },';
					break;

			}
		}
	}

	public function showChartWeek($data_array, $option, $hours=0)
	{
		$day=$data_array[0]->getPan_pan_date();
    	$datetime=$data_array[0]->getPan_pan_datetime();
		$sum=0;
    	$counter=0;
		foreach ($data_array as $data) 
		{
			if($data->getPan_pan_date()==$day)
			{
				switch ($option) 
				{
					case 'R':
						$sum+=$data->getPan_pan_radiation();
						break;
					case 'P':
						$sum+=$data->getPan_pan_pressure();
						break;
					case 'H':
						$sum+=$data->getPan_pan_humidity();
						break;
					case 'T':
						$sum+=$data->getPan_pan_temperature();
						break;
				}
				$counter++;
			}
			else
			{
				if($hours==12)
					$average=$sum/$counter*2;
				else
					$average=$sum/$counter;
				echo '{ x: new Date("'.$datetime.'"), y: '.sprintf("%.2f", $average).' },';
				$datetime=$data->getPan_pan_datetime();
                $day=$data->getPan_pan_date();
				$sum=0;
				$counter=0;
			}
		}
        if($hours==12)
			$average=$sum/$counter*2;
		else
			$average=$sum/$counter;
		echo '{ x: new Date("'.$datetime.'"), y: '.sprintf("%.2f", $average).' },';
	}

	public function __destruct()
	{
		$this->disconnectDb($this->con);
	}
}