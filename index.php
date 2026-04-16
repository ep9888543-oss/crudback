<?php include "Crud.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poryecto crud</title>
</head>
<body>

    <form action="guardar.php" method="post">
        <input type="text" name="nombre">
        <button>guardar</button>
    </form>

    <table>
        <tr>
            <th>nombre</th>
            <th>actualizar</th>
            <th>eliminar</th>
        </tr>

        <?php 
        $crud = new Crud();
        $datos = $crud->mostrar();

        foreach ($datos as $dato):
            $id = $dato['id'];
        ?>

        <tr>
            <td>
                <form action="actualizar.php" method="post">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <input type="text" name="nombre" value="<?php echo $dato['nombre']; ?>">
            </td>

            <td>
                <button type="submit">Actualizar</button>
                </form>
            </td>

            <td>
                <a href="eliminar.php?id=<?php echo $id; ?>">Eliminar</a>
            </td>
        </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>