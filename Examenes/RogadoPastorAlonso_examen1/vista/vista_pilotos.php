<?php

require_once '../controlador/piloto_controlador.php';

$pilotos = listarPilotos();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de pilotos</title>
</head>

<body>
    <header>
        <nav>
            <p><ul><a href="vista_carreras.php">Carreras</a></ul>
            <ul><a href="vista_equipos.php">Equipos</a></ul>
            <ul><a href="vista_pilotos.php">Pilotos</a></ul></p>
        </nav>
        <h1>Lista de pilotos</h1>
    </header>
    <form action="piloto_form_insertar.php">
        <button type="submit">Insertar</button>
    </form>
    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Apellidos</th>
            <th>Especialidad</th>
            <th>Modificar</th>
            <th>Eliminar</th>
        </tr>
        <?php
        foreach ($pilotos as $piloto) {
            echo "<tr>";
            echo "<td>" . $piloto["nombre"] . "</td>";
            echo "<td>" . $piloto["apellidos"] . "</td>";
            echo "<td>" . $piloto["especialidad"] . "</td>";
            ?>
            <td>
                <form action="piloto_form_modificar.php" method="get">
                    <input type="hidden" id="codigo" name="codigo" value=<?= $piloto["codigo"] ?>>
                    <input type="hidden" id="nombre" name="nombre" value=<?= $piloto["nombre"] ?>>
                    <input type="hidden" id="apellidos" name="apellidos" value=<?= $piloto["apellidos"] ?>>
                    <input type="hidden" id="especialidad" name="especialidad" value=<?= $piloto["especialidad"] ?>>
                    <button type="submit">Modificar</button>
                </form>
            </td>
            <td>
                <form action="piloto_form_eliminar.php" method="get">
                    <input type="hidden" id="codigo" name="codigo" value=<?= $piloto["codigo"] ?>>
                    <button type="submit">Eliminar</button>
                </form>
            </td>
            </tr>
            <?php
        }
        ?>
        </tr>
    </table>
</body>

</html>