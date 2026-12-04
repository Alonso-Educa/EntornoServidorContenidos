<?php

$nombre = strip_tags(trim($_GET["nombre"])) ?? "";
$apellidos = strip_tags(trim($_GET["apellidos"])) ?? "";
$especialidad = strip_tags(trim($_GET["especialidad"])) ?? "";
$errores = strip_tags(trim($_GET["errores"])) ?? "";
$errorNombre = strip_tags(trim($_GET["errorNombre"])) ?? "";
$errorApellidos = strip_tags(trim($_GET["errorApellidos"])) ?? "";
$errorEspecialidad = strip_tags(trim($_GET["errorEspecialidad"])) ?? "";

$especialidades = ["velocidad", "derrape", "mecánica"];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertar piloto</title>
    <style>
        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <header>
        <h1>Insertar piloto</h1>
    </header>
    <table></table>
    <form action="../controlador/piloto_controlador.php" method="post">
        <big class="error"><?= $errores ?></big>
        <p>
            <label for="nombre">Nombre: </label>
            <input type="text" id="nombre" name="nombre" value="<?= $nombre ?>" required>
            <span class="error"><?= $errorNombre ?></span>
        </p>
        <p>
            <label for="apellidos">Apellidos: </label>
            <input type="text" id="apellidos" name="apellidos" value="<?= $apellidos ?>" required>
            <span class="error"><?= $errorApellidos ?></span>
        </p>
        <p>
            <label for="fecha">Especialidad: </label>
            <select name="especialidad" id="especialidad" required>
                <?php
                foreach ($especialidades as $e) {
                    ?>
                    <option selected=<?= $e === $especialidad ?> name='especialidad' value="<?= $e ?>">
                        <?= $e ?>
                    </option>
                    <?php
                }
                ?>
            </select>
            <span class="error"><?= $errorEspecialidad ?></span>
        </p>
        <input type="hidden" id="accion" name="accion" value="create">
        <button type="submit">Insertar</button>
    </form>
</body>

</html>