<?php
    // Conectarse a la BD para obtener la lista de dueños
    include("conex.php");
    $resultado_dueños = mysqli_query($conex, "SELECT documento, nombre_apellido FROM info_dueno ORDER BY nombre_apellido ASC");

    // Obtener la hora actual
    date_default_timezone_set('America/Bogota'); 
    $hora_actual = date("H:i");

    mysqli_close($conex); // Cerramos la conexión que ya no necesitamos
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <form action="guarvehiculo.php" method="post">
        <center>
        <table>
             <i class="bi bi-car-front-fill"></i>
            <h1>Registre su vehiculo <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-car-front-fill" viewBox="0 0 16 16">
  <path d="M2.52 3.515A2.5 2.5 0 0 1 4.82 2h6.362c1 0 1.904.596 2.298 1.515l.792 1.848c.075.175.21.319.38.404.5.25.855.715.965 1.262l.335 1.679q.05.242.049.49v.413c0 .814-.39 1.543-1 1.997V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.338c-1.292.048-2.745.088-4 .088s-2.708-.04-4-.088V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.892c-.61-.454-1-1.183-1-1.997v-.413a2.5 2.5 0 0 1 .049-.49l.335-1.68c.11-.546.465-1.012.964-1.261a.8.8 0 0 0 .381-.404l.792-1.848ZM3 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2m10 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2M6 8a1 1 0 0 0 0 2h4a1 1 0 1 0 0-2zM2.906 5.189a.51.51 0 0 0 .497.731c.91-.073 3.35-.17 4.597-.17s3.688.097 4.597.17a.51.51 0 0 0 .497-.731l-.956-1.913A.5.5 0 0 0 11.691 3H4.309a.5.5 0 0 0-.447.276L2.906 5.19Z"/>
</svg></h1>
            <tr>
                Dueño del vehículo<br>
                <select name="documento_dueño" required>
                    <option value="">-- Seleccione un dueño --</option>
                    <?php while($dueño = mysqli_fetch_assoc($resultado_dueños)): ?>
                        <option value="<?php echo htmlspecialchars($dueño['documento']); ?>">
                            <?php echo htmlspecialchars($dueño['nombre_apellido']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <small> <a href="registro_dueño.php">¿No está en la lista? Registrar nuevo dueño.</a></small><br><br>
            </tr>
            <tr>
                Placa del vehiculo<br>
                <input type="text" name="placa"><br>
            </tr>
            Tipo de vehiculo<br>
            <select name="tipo">
                <option value="moto">Moto</option>
                <option value="carro">Carro</option>
                <option value="camioneta">Camioneta</option>
            </select>
           <br>
           
            hora de ingreso<br>
            <input type="time" name="hora_ingreso" value="<?php echo $hora_actual; ?>"><br><br>
        
        <input type="submit" value="Guardar">
        </table>
        </center>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>