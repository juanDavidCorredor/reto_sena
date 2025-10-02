<?php
    include("conex.php");
    
    $documento = $_POST["documento"];
    $nombre = $_POST["nombre"];
    $telefono = $_POST["telefono"];

    $stmt = mysqli_prepare($conex, "INSERT INTO info_dueno (documento, nombre_apellido, telefono) VALUES (?, ?, ?)");
    
    mysqli_stmt_bind_param($stmt, "isi", $documento, $nombre, $telefono);
    
   
    if (mysqli_stmt_execute($stmt)) {
        header("location:registro_vehiculo.php?status=success");
    } else {
        die("Problemas en el insert: " . mysqli_stmt_error($stmt));
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($conex);
?>