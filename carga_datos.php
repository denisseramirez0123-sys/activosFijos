<?php

 
    require_once 'conexion.php';

    $datos = $_POST['datos'];

    if($datos == 'categorias')
        $stmt = $conn->prepare('SELECT * FROM categorias');
    else if($datos == 'medicamentos')
        $stmt = $conn->prepare('SELECT * FROM medicamentos');
    else if($datos == 'lotesinventario')
        $stmt = $conn->prepare('SELECT * FROM lotesinventario');

    $stmt->execute();
    $results = $stmt->get_result();

    $activos = [];
    foreach($results as $row)
        $activos[] = $row;
    echo json_encode($activos);