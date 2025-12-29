<?php
namespace controllers;

use core\Controller;
use models\ActuadoresModel;
use entities\Actuadores;

class ActuadoresController extends Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->loadModel("ActuadoresModel.php");
		$this->con = $this->connectDb();
		$this->model = new ActuadoresModel($this->con);
	}

	public function __destruct()
	{
		$this->disconnectDb($this->con);
	}
	
    public function encenderActuador($dispositivo,$actuador)
    {
    	$objeto = new Actuadores();
		$objeto->setAct_dispositivo($dispositivo);
		$objeto->setAct_actuador($actuador);
		$objeto->setAct_estado(1);
        $this->model->crear($objeto);
        header("Location: ".URL."DomoticaController");
    } 

    public function apagarActuador($dispositivo,$actuador)
    {
    	$objeto = new Actuadores();
		$objeto->setAct_dispositivo($dispositivo);
		$objeto->setAct_actuador($actuador);
		$objeto->setAct_estado(2);
        $this->model->crear($objeto);
        header("Location: ".URL."DomoticaController");
    }

	public function obtenerEstadoActuadores($dispositivo)
	{
		$cantidad_actuadores=$this->model->leerCantidadActuadores($dispositivo);
		$estados=array();
		for ($actuador=1; $actuador <= $cantidad_actuadores; $actuador++) 
		{ 
			$objeto=$this->model->leerUltimoEstadoActuador($dispositivo,$actuador);
			array_push($estados,$objeto->getAct_estado());
		}
		return $estados;
	}
}