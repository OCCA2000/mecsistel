<?php
namespace controllers;

use core\Controller;
use models\DispositivosModel;
use entities\Dispositivos;

class DispositivosController extends Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->loadModel("DispositivosModel.php");
		$this->con = $this->connectDb();
		$this->model = new DispositivosModel($this->con);
	}

	public function __destruct()
	{
		$this->disconnectDb($this->con);
	}

	public function obtenerEstadoDispositivo($numero)
	{
		$objeto=$this->model->leerUltimoEstadoDispositivo($numero);
		return $objeto->getDis_estado();
	}

	public function encenderDispositivo($dispositivo)
    {
        $objeto = new Dispositivos();
		$objeto->setDis_dispositivo($dispositivo);
		$objeto->setDis_estado(1);
        $this->model->crear($objeto);
        header("Location: ".URL."DomoticaController");
    } 

    public function apagarDispositivo($dispositivo)
    {
    	$objeto = new Dispositivos();
		$objeto->setDis_dispositivo($dispositivo);
		$objeto->setDis_estado(2);
        $this->model->crear($objeto);
        header("Location: ".URL."DomoticaController");
    }
    
    public function obtenerCantidadDispositivos()
	{
		$valor=$this->model->leerCantidadDispositivos();
		return $valor;
	}
}