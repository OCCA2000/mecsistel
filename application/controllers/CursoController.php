<?php
namespace controllers;

use core\Controller;
use models\CursoModel;
use entities\Curso;

class CursoController extends Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->loadModel("CursoModel.php");
        // create new "model" (and pass the database connection)
        $this->con = $this->connectDb();
        $this->model = new CursoModel($this->con);
    }

    public function __destruct()
    {
        $this->disconnectDb($this->con);
    }

    public function index($result = "")
    {
        $titulo="MECSISTEL | Cursos";
        $mostrarCurso = $this->model->getCurso($result);
        require_once '../application/views/cabeza.php';
        require_once '../application/views/curso.php';
        require_once '../application/views/pie.php';
    }

    public function mostrar()
    {
        $mostrarCursos = $this->model->getCursos();
        echo '<br>';
        foreach ($mostrarCursos as $curso)
        {
            echo '<div>';
//            echo '<a href="'.URL.'CursoController/index/'.$curso->getCur_id().'/'.$curso->getCur_nombre().'" class="curso">';
            echo '<a href="'.URL.'CursoController/index/'.$curso->getCur_id().'" class="curso">';
            echo $curso->getCur_nombre();
            echo "</a>";
            echo '</div>';
            echo '<hr>';
        }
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