<?php 
use core\Application;

define('ROOT', dirname(__DIR__) . DIRECTORY_SEPARATOR);//C:\xampp\htdocs\cursophplaravel\
// set a constant that holds the project's "application" folder, like "/var/www/application".
define('APP', ROOT . 'application' . DIRECTORY_SEPARATOR);//C:\xampp\htdocs\cursophplaravel\application\

require APP.'conf/dbconfig.php';
require APP.'conf/general.php';

require APP.'core/Application.php';
require APP.'core/Controller.php';


$app = new Application("DefaultController");


?>