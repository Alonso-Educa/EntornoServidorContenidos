<?php

require_once 'agenda_controlador.php';

// leer datos
$nombre = strip_tags($_GET["nombre"] ?? "");
$telefono = strip_tags($_GET["telefono"] ?? "");
$errorNom = strip_tags($_GET["errorNom"] ?? "");
$errorTel = strip_tags($_GET["errorTel"] ?? "");
$mensaje = strip_tags($_GET["mensaje"] ?? "");

// agenda es un array asociativo pasado con pares clave-valor: nombre => telefono
// se lee de la base de datos
$agenda = leerAgenda();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica de repaso: Ampliación de agenda</title>
    <style>
        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h1>Práctica de repaso: Ampliación de la agenda de contactos</h1>
    <h3>Contactos de la agenda</h3>
    <textarea rows="<?= count($agenda) > 10 ? count($agenda) : 10 ?>" cols="50" disabled>
        <?php
        if (!empty($agenda)) {
            foreach ($agenda as $datos) {
                echo htmlspecialchars($datos["nombre"]) . " - " . htmlspecialchars($datos["telefono"]) . "\n";
            }
        }
        ?>
    </textarea>

    <h3>Formulario</h3>
    <form action="leerAgenda.php" method="post">

        <?php
        if ($mensaje != "") {
            echo "<big class='error'>$mensaje</big>";
        }
        ?>

        <p>
            <label for="nombre">Nombre: </label>
            <input type="text" name="nombre" id="nombre" value="<?= $nombre ?>">
            <?php
            if ($errorNom != "") {
                echo "<span class='error'>" . $errorNom . "</span>";
            }
            ?>
        </p>

        <p>
            <label for="telefono">Teléfono:</label>
            <input type="number" id="telefono" name="telefono" value="<?= $telefono ?>" min="0" max="999999999">
            <?php
            if ($errorTel != "") {
                echo "<span class='error'>" . $errorTel . "</span>";
            }
            ?>
        </p>

        <button type="submit">Enviar</button>
    </form>
</body>

</html>