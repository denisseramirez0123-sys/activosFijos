<?php
    // Realizamos la conexion con la base utilizando la extensión sqli
    // Declaramos las variables que se necesitan para indicar la informacion de nuestra base de datos
    $host = 'localhost';
    $user = 'root';
    $pass = 'root';
    $db = 'farmaceuticadb';

    // Guardamos en una variable el objeto de la conexion
    $conn = new mysqli($host, $user, $pass, $db);

    // Verificamos si la conexion se realizo correctamente

    if($conn->connect_error) 
        die('Conexión fallida: ' . $conn->connect_error);
