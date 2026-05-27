<?php

include("conexion.php");

if ($_POST) {

    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];

    $sql = "INSERT INTO usuarios(nombre, correo)
            VALUES('$nombre', '$correo')";

    mysqli_query($conexion, $sql);

    echo "Usuario guardado";

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Crear Usuario</title>
</head>
<body>

    <h2>Crear Usuario</h2>

    <form method="POST">

        <label>Nombre:</label><br>
        <input type="text" name="nombre"><br><br>

        <label>Correo:</label><br>
        <input type="email" name="correo"><br><br>

        <button type="submit">
            Guardar
        </button>

    </form>

</body>
</html>