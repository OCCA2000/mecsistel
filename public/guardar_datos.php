<?php

$servername = "localhost";
$dbname = "mecsiste_mecsistel";
$username = "mecsistel";
$password = "u~J]Y(HTm=FU";

$api_key_value = "tPmAT5Ab3j7F9";

$api_key= $temperatura = $radiacion = $humedad = $presion = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $api_key = test_input($_POST["api_key"]);
    if($api_key == $api_key_value) 
    {
        $temperatura = test_input($_POST["temperatura"]);
        $radiacion = test_input($_POST["radiacion"]);
        $humedad = test_input($_POST["humedad"]);
        $presion = test_input($_POST["presion"]);
        
        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) 
            die("Conexión fallida: " . $conn->connect_error);
        
        $sql = "INSERT INTO condiciones_ambientales (SEN_TEMPERATURA, SEN_RADIACION, SEN_HUMEDAD, SEN_PRESION)
        VALUES ({$temperatura}, {$radiacion}, {$humedad}, {$presion})";
        
        if ($conn->query($sql) === TRUE) 
            echo "Datos guardados con éxito.";
        else
            echo "Error: " . $sql . "<br>" . $conn->error;
    
        $conn->close();
    }
    else
        echo "API key incorrecta.";
}
else 
    echo "No se publicó nada con HTTP POST.";

function test_input($data) 
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}