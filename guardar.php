<?php
    require_once 'conexion.php';

   if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo = $_POST['codigo'];
    $nombrecomercial = $_POST['nombrecomercial'];
    $nombregenerico = $_POST['nombregenerico'];
    $formafarmaceutica = $_POST['formafarmaceutica'];
    $concentracion = $_POST['concentracion'];
    $receta = $_POST['receta'];
    $process = $_POST['process'];
    $id = $_POST['id'];
   }

   // Almacenamos o actualizamos el registro en la base de datos
   if($process == 'new') {
        $stmt = $conn->prepare("INSERT INTO medicamentos(codigo, nombre_comercial, nombre_generico forma_farmaceutica, concentracion, receta) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssssss', $codigo, $nombrecomercial, $nombregenerico, $formafarmaceutica, $concentracion, $receta);
   } else {
        $stmt = $conn->prepare("UPDATE medicamentos SET nombre_comercial = ?, nombre_generico forma_farmaceutica = ?, concentracion = ?, receta = ? WHERE codigo = ?");
        $stmt->bind_param('ssssd', $nombrecomercial, $nombregenerico, $formafarmaceutica, $concentracion, $receta, $id);
   }
  
   if($stmt->execute()) {
    // cerramos las conexiones
       $stmt->close();
       $conn->close();
   
       // enviamos la respuesta
       echo json_encode(['res'  => true]);
   } else
        echo json_encode(['res' => false]);