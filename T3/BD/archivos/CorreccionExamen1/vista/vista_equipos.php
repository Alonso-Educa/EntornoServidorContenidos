<?php

require_once '../controlador/equipo_controlador.php';
require_once '../controlador/funciones_equipos.php';

$equipos = listarEquipos();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de equipos</title>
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
        <h1>Lista de equipos</h1>
    </header>
    <form action="equipo_form_insertar.php">
        <button type="submit">Insertar</button>
    </form>
    <table border="1">
        <tr>
            <th>Piloto</th>
            <th>Copiloto</th>
            <th>Lema</th>
            <th>Nombre en clave</th>
            <th>Matrícula</th>
            <th>Modificar</th>
            <th>Eliminar</th>
        </tr>
        <?php
        foreach ($equipos as $equipo) {
            echo "<tr>";
            echo "<td>" . $equipo["piloto_principal"] . "</td>";
            echo "<td>" . $equipo["copiloto"] . "</td>";
            echo "<td>" . $equipo["lema"] . "</td>";
            echo "<td>" . nombre_clave($equipo["piloto_principal"], $equipo["copiloto"]) . "</td>";
            echo "<td>" . matricula($equipo["lema"]) . "</td>";
            ?>
            <td>
                <form action="equipo_form_modificar.php" method="get">
                    <input type="hidden" id="codigo" name="codigo" value=<?= $equipo["codigo"] ?>>
                    <input type="hidden" id="piloto_principalId" name="piloto_principalId"
                        value=<?= $equipo["piloto_principal"] ?>>
                    <input type="hidden" id="copilotoId" name="copilotoId" value=<?= $equipo["copiloto"] ?>>
                    <input type="hidden" id="lema" name="lema" value=<?= $equipo["lema"] ?>>
                    <button type="submit">Modificar</button>
                </form>
            </td>
            <td>
                <form action="carrera_form_eliminar.php" method="get">
                    <input type="hidden" id="codigo" name="codigo" value=<?= $equipo["codigo"] ?>>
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