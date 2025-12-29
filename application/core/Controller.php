<?php
namespace core;

class Controller
{
    private $host;
    private $user;
    private $password;
    private $db;
    public $model;

    public function __construct()
    {
        $this->host=DBHOST;
        $this->user=DBUSER;
        $this->password=DBPASS;
        $this->db=DBBASE;
    }
    function connectDb(){
        $con = mysqli_connect($this->host, $this->user, $this->password) or die("Error en la conexión a MySql");
        mysqli_select_db($con,$this->db);
        return $con;
    }
    function  disconnectDb($con){
        mysqli_close($con);
    }
    public function loadModel($m)
    {
        require APP . 'models'.DIRECTORY_SEPARATOR. $m;
        
    }
    function __destruct()
    {

    }
    
}

