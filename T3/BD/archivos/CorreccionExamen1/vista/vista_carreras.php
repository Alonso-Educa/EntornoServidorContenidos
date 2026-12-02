<?php

require_once '../controlador/carrera_controlador.php';

$carreras = listarCarreras();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de carreras</title>
</head>

<body>
    <header>
        <nav>
            <p>
            <ul><a href="vista_carreras.php">Carreras</a></ul>
            <ul><a href="vista_equipos.php">Equipos</a></ul>
            <ul><a href="vista_pilotos.php">Pilotos</a></ul>
            </p>
        </nav>
        <h1>Lista de carreras</h1>
    </header>
    <form action="carrera_form_insertar.php">
        <button type="submit">Insertar</button>
    </form>
    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Barrio</th>
            <th>Fecha</th>
            <th>Modificar</th>
            <th>Eliminar</th>
        </tr>
        <?php
        foreach ($carreras as $carrera) {
            echo "<tr>";
            echo "<td>" . $carrera["nombre"] . "</td>";
            echo "<td>" . $carrera["barrio"] . "</td>";
            echo "<td>" . $carrera["fecha"] . "</td>";
            ?>
            <td>
                <form action="carrera_form_modificar.php" method="get">
                    <input type="hidden" id="id" name="id" value=<?= $carrera["id"] ?>>
                    <input type="hidden" id="nombre" name="nombre" value=<?= $carrera["nombre"] ?>>
                    <input type="hidden" id="barrio" name="barrio" value=<?= $carrera["barrio"] ?>>
                    <input type="hidden" id="fecha" name="fecha" value=<?= $carrera["fecha"] ?>>
                    <button type="submit">Modificar</button>
                </form>
            </td>
            <td>
                <form action="carrera_form_eliminar.php" method="get">
                    <input type="hidden" id="id" name="id" value=<?= $carrera["id"] ?>>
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