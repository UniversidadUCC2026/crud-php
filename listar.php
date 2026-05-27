<?php

include("conexion.php");

$sql = "SELECT * FROM usuarios";

$resultado = mysqli_query($conexion, $sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Lista de Usuarios</title>
</head>
<body>

    <h2>Usuarios Registrados</h2>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
	    <th>Acciones</th>
        </tr>

        <?php while($fila = mysqli_fetch_assoc($resultado)) { ?>

        <tr>

            <td>
                <?php echo $fila["id"]; ?>
            </td>

            <td>
                <?php echo $fila["nombre"]; ?>
            </td>

            <td>
                <?php echo $fila["correo"]; ?>
            </td>
	    <td>

   		 <a href="actualizar.php?id=<?php echo $fila['id']; ?>">
        	Editar
  	    </a>

    	    |

    		<a href="eliminar.php?id=<?php echo $fila['id']; ?>">
	           Eliminar
    	    </a>

            </td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>