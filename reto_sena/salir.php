<?php
include("conex.php");

date_default_timezone_set('America/Bogota');
define("TARIFA_POR_HORA", 2000); 


$placa = $_POST['placa'] ?? null;
$hora_ingreso_str = $_POST['hora_ingreso'] ?? null;
$mensaje_html = "";

if ($placa && $hora_ingreso_str) {
    // 1. OBTENER HORA ACTUAL Y FECHA
    $hora_salida_str = date("H:i:s");
    $fecha_actual = date("d/m/Y");
    
    $query = "SELECT v.placa, v.hora_entrada, v.hora_salida, d.nombre_apellido 
              FROM info_vehiculo v
              JOIN info_dueno d ON v.documento_dueño = d.documento 
              WHERE v.placa = ?";
    
    $stmt_select = mysqli_prepare($conex, $query);
    mysqli_stmt_bind_param($stmt_select, "s", $placa);
    mysqli_stmt_execute($stmt_select);
    $resultado = mysqli_stmt_get_result($stmt_select);
    $datos = mysqli_fetch_assoc($resultado);

    if ($datos) {
        // Ahora que sabemos que el vehículo existe, actualizamos la hora de salida
        $stmt_update = mysqli_prepare($conex, "UPDATE info_vehiculo SET hora_salida = ? WHERE placa = ? AND hora_salida IS NULL");
        mysqli_stmt_bind_param($stmt_update, "ss", $hora_salida_str, $placa);
        mysqli_stmt_execute($stmt_update);
        mysqli_stmt_close($stmt_update);

        // 4. CALCULAR TIEMPO Y COSTO
        $ingreso = new DateTime($datos['hora_entrada']);
        $salida = new DateTime($datos['hora_salida']);
        $intervalo = $ingreso->diff($salida);
        
        $horas_totales = $intervalo->h + ($intervalo->days * 24);
        if ($intervalo->i > 0 || $intervalo->s > 0) {
            $horas_totales++; // Redondear hacia arriba: si pasaron minutos, se cobra la hora completa.
        }
        if ($horas_totales == 0) $horas_totales = 1; // Mínimo se cobra una hora

        $costo_total = $horas_totales * 5000;

        $mensaje_html = "<h1>Recibo de Salida</h1>";
        $mensaje_html .= "<p><strong>Fecha:</strong> " . htmlspecialchars($fecha_actual) . "</p>";
        $mensaje_html .= "<p><strong>Dueño:</strong> " . htmlspecialchars($datos['nombre_apellido']) . "</p>";
        $mensaje_html .= "<p><strong>Placa:</strong> " . htmlspecialchars($datos['placa']) . "</p>";
        $mensaje_html .= "<p><strong>Hora Ingreso:</strong> " . htmlspecialchars($ingreso->format('h:i A')) . "</p>";
        $mensaje_html .= "<p><strong>Hora Salida:</strong> " . htmlspecialchars($salida->format('h:i A')) . "</p>";
        $mensaje_html .= "<h3>Total a Pagar: $" . number_format($costo_total, 0, ',', '.') . "</h3>";
        
    } else {
        $mensaje_html = "<h1>Error</h1><p>No se pudieron encontrar los datos del vehículo o del dueño.</p>";
    }
    mysqli_stmt_close($stmt_select);
} else {
    $mensaje_html = "<h1>Error</h1><p>Faltan datos para procesar la salida.</p>";
}
mysqli_close($conex);
?>
