<?php
namespace controllers;

use core\Controller;
use models\UsuarioModel;
use entities\Usuario;

class UsuarioController extends Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->loadModel("UsuarioModel.php");
		$this->con = $this->connectDb();
		$this->model = new UsuarioModel($this->con);
	}

	public function index($result = "")
    {
		$titulo="MECSISTEL | Iniciar Sesión";
		require_once '../application/views/cabeza.php';
        require_once '../application/views/usuarios/ingresar.php';
		require_once '../application/views/pie.php';
    }

	public function ingresar()
    {
        $result = "";
		$usuario = $_POST['txtUsuarioCorreo'];
		$clave = $_POST['txtUsuarioClave'];
        if(isset($usuario, $clave) && !empty($usuario) && !empty($clave))
        {
            $recordUser = $this->model->obtenerUsuario($usuario, $clave);
			if (!empty($recordUser->getUsu_usu_ingreso()))
			{
				session_start();
				$_SESSION['usuario'] = $recordUser->getUsu_usu_ingreso();
				$_SESSION['nombre'] = $recordUser->getUsu_usu_nombre();
				$_SESSION['id'] = $recordUser->getUsu_usu_id();
				$_SESSION['perfil'] = $recordUser->getUsu_usu_perfil();
				$this->perfil();
			}
			else
			{
				$result="Datos erroneos. Por favor, ingréselos nuevamente.";
            	$this->index($result);
			}
        }
        else 
        {
            $result="No se han completado todos los campos. Por favor, llénelos";
            $this->index($result);
        }
    }

	public function perfil()
    {
		$titulo="MECSISTEL | Perfil";
		require_once '../application/views/cabeza.php';
		require_once APP.'controllers/PerfilController.php';
		$perfilController=new PerfilController();
		$permisos=$perfilController->model->obtenerPermisos($_SESSION['perfil']);
		$vector_permisos=[$permisos->getPer_per_domotica(),
						  $permisos->getPer_per_compras(),
						  $permisos->getPer_per_panel(),
						  $permisos->getPer_per_editar()
						];
        require_once '../application/views/usuarios/perfil.php';
		require_once '../application/views/pie.php';
    }

	public function autorizar($json)
	{
		$datos=json_decode($json,true);
		if(!isset($datos['usuario']) || !isset($datos['clave']))
			return false;
		else
		{
			$usuario=$datos['usuario'];
			$clave=$datos['clave'];
			$recordUser = $this->model->obtenerUsuario($usuario, $clave);
			if (!empty($recordUser->getUsu_usu_ingreso()))
			{
				if($recordUser->getUsu_usu_perfil()=="110")
					return $recordUser->getUsu_usu_id();
				else
					return false;
			}
			else
				return false;
		}
	}

	public function salir()
    {
		session_start();
		session_destroy();
		$_SESSION['nombre']="";
		$this->index();
	}

	public function __destruct()
	{
		$this->disconnectDb($this->con);
	}
}