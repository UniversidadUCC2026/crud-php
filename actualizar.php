<?php

include("conexion.php");

$id = $_GET["id"];

$sql = "SELECT * FROM usuarios WHERE id=$id";

$resultado = mysqli_query($conexion, $sql);

$usuario = mysqli_fetch_assoc($resultado);

if ($_POST) {

    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];

    $update = "UPDATE usuarios
               SET nombre='$nombre',
                   correo='$correo'
               WHERE id=$id";

    mysqli_query($conexion, $update);

    echo "Usuario actualizado";

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Actualizar Usuario</title>
</head>
<body>

    <h2>Actualizar Usuario</h2>

    <form method="POST">

        <label>Nombre:</label><br>

        <input
            type="text"
            name="nombre"
            value="<?php echo $usuario['nombre']; ?>"
        >

        <br><br>

        <label>Correo:</label><br>

        <input
            type="email"
            name="correo"
            value="<?php echo $usuario['correo']; ?>"
        >

        <br><br>

        <button type="submit">
            Actualizar
        </button>

    </form>

</body>
</html>