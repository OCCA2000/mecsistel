<?php
namespace controllers;

use core\Controller;
use models\PublicacionesModel;
use entities\Publicaciones;

class PublicacionesController extends Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->loadModel("PublicacionesModel.php");
        // create new "model" (and pass the database connection)
        $this->con = $this->connectDb();
        $this->model = new PublicacionesModel($this->con);
    }

    public function __destruct()
    {
        $this->disconnectDb($this->con);
    }

    public function index()
    {
        $titulo="MECSISTEL | Publicaciones";
        $mostrarPublicaciones = $this->model->getPublicaciones();
        $ultimaPublicacion = $this->model->getUltimaPublicacion();
        $categorias = $this->model->getCategorias();
        $identificadores = $this->model->getIDCategorias();
        require_once '../application/views/cabeza.php';
        require_once '../application/views/publicaciones/publicaciones.php';
        require_once '../application/views/pie.php';
    }
    
    public function publicacion($id)
    {
        $titulo="MECSISTEL | Publicaciones";
        $mostrarPublicaciones = $this->model->getPublicacion($id);
        $publicaciones = $this;
        require_once '../application/views/cabeza.php';
        require_once '../application/views/publicaciones/publicacion.php';
        require_once '../application/views/pie.php';
    }

    public function publicacionCarta($id)
    {
        return $this->model->getPublicacion($id);
    }

    public function ultimoValor()
    {
        return $this->model->getUltimoValor();
    }

    public function comprobarValor($valor)
    {
        $vector=$this->model->getComprobarValor($valor);
        if($vector[0]==1 && $vector[1]==0)
            return true;
        else
            return false;
    }

    public function create($result="")
    {
        $crud = "save";
        $r = $result;
        require_once '../application/views/header/index.php';
        require_once '../application/views/product/maintenance.php';
        require_once '../application/views/footer/index.php';
    }

    public function save()
    {
        $result = "";
        if (isset($_POST['txtDescription'])) {
            $objectProduct = new Product();
            $objectProduct->setDescription($_POST['txtDescription']);
            $objectProduct->setPrice($_POST['txtPrice']);
            $objectProduct->setStatus($_POST['txtStatus']);
            if ($this->model->save($objectProduct)) {
                $result = "saved";
            }
            $this->index($result);
        }else {
           $result = "Error faltan de llenar campos."; 
           $this->create($result);
        }
        
    }

    public function edit($id)
    {
        $recordProduct = array();
        $recordProduct = $this->model->getProduct($id);
        $crud = "update";
        require_once '../application/views/header/index.php';
        require_once '../application/views/product/maintenance.php';
        require_once '../application/views/footer/index.php';
    }

    public function update()
    {
        $result = "";
        $objectProduct = new Product();
        $objectProduct->setId($_POST['txtId']);
        $objectProduct->setDescription($_POST['txtDescription']);
        $objectProduct->setPrice($_POST['txtPrice']);
        $objectProduct->setStatus($_POST['txtStatus']);
        if ($this->model->update($objectProduct)) {
            $result = "updated";
        }
        $this->index($result);
    }
    
    public function deleted($id)
    {
        $recordProduct = array();
        $recordProduct = $this->model->getProduct($id);
        $crud = "delete";
        require_once '../application/views/header/index.php';
        require_once '../application/views/product/maintenance.php';
        require_once '../application/views/footer/index.php';
    }
    
    public function delete($id="")
    {
        $result = "";
        if (isset($id) and !empty($id) and is_numeric($id)) {
            $objectProduct = new Product();
            $objectProduct->setId($id);
            if ($this->model->delete($objectProduct)) {
                $result = "deleted";
            }
            $this->index($result);
        }else {
            $result = "Error faltan de llenar campos.";
            $this->index($result);
        }
    }
}