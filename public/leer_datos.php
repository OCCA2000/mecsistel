<?php

$servername = "localhost";
$dbname = "mecsiste_mecsistel";
$username = "mecsistel";
$password = "u~J]Y(HTm=FU";

$api_key_value = "eMflGucEVfE63";

$api_key = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $api_key = test_input($_POST["api_key"]);
    if($api_key == $api_key_value) 
    {
        echo "Acceso aprobado.";
        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) 
            die("Conexión fallida: " . $conn->connect_error);
        
        $sql = "SELECT * FROM `condiciones_ambientales` ORDER BY `condiciones_ambientales`.`SEN_FECHA` DESC";
        $result = mysqli_query($conn, $sql);
        $records=array();
		while($record = mysqli_fetch_array($result))
		{
            echo "<br>";
			echo "{$record['SEN_FECHA']}|{$record['SEN_TEMPERATURA']}|{$record['SEN_HUMEDAD']}|{$record['SEN_PRESION']}|{$record['SEN_RADIACION']}";			
		}
    }
    else
        echo "API key incorrecta.";
}
else 
    echo "No se leyó nada con HTTP POST.";

function test_input($data) 
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}