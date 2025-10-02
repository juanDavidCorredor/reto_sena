<?php
    include("conex.php");
    
    // Recibir todos los datos del formulario
    $placa = $_POST["placa"];
    $documento_dueño = $_POST["documento_dueño"];
    $tipo = $_POST["tipo"];
    $hora_ingreso = $_POST["hora_ingreso"];
    
    // Consulta preparada para insertar de forma segura
    $stmt = mysqli_prepare($conex, "INSERT INTO info_vehiculo (placa, documento_dueño, tipo_vehículo, hora_entrada) VALUES (?, ?, ?, ?)");
    
    // Vincular parámetros (s = string, i = integer)
    mysqli_stmt_bind_param($stmt, "siss", $placa, $documento_dueño, $tipo, $hora_ingreso);
    
    if (mysqli_stmt_execute($stmt)) {
        // Si se guarda bien, redirigir a la página de bienvenida
        header("location:inicio.php?placa=" . urlencode($placa) . "&hora_ingreso=" . urlencode($hora_ingreso));
    } else {
        die("Problemas en el insert: " . mysqli_stmt_error($stmt));
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($conex);
?>