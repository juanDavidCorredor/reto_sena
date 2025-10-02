<?php
// Recibimos los datos de la URL. Usamos el operador de fusión de null (??) para evitar errores si no llegan los datos.
$placa = $_GET['placa'] ?? 'N/A';
$hora_ingreso = $_GET['hora_ingreso'] ?? 'N/A';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido</title>
</head>
<body>
    <center>
        <h1>Bienvenido</h1>
        <h2>Se ha registrado el ingreso del vehículo.</h2>

        <p><strong>Placa:</strong> <?php echo htmlspecialchars($placa); ?></p>
        <p><strong>Hora de Ingreso:</strong> <?php echo htmlspecialchars($hora_ingreso); ?></p>

        <h2>deseas salir</h2>
        <form action="salir.php" method="post">
            <input type="hidden" name="placa" value="<?php echo htmlspecialchars($placa); ?>">
            <input type="hidden" name="hora_ingreso" value="<?php echo htmlspecialchars($hora_ingreso); ?>">
            <input type="submit" value="Salir">
        </form>
    </center>
</body>
</html>