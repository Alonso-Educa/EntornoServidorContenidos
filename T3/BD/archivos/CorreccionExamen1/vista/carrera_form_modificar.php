<?php

require_once('../controlador/piloto_controlador.php');

if (!isset($_GET["codigo"]) || empty($_GET["codigo"])) {
    $http = "Location: ../vista/vista_equipos.php";
    header($http);
} else {
    $codigo = strip_tags(strip_tags(trim($_GET["codigo"])));
}

$piloto_principal = strip_tags(trim($_GET["piloto_principal"])) ?? "";
$copiloto = strip_tags(trim($_GET["copiloto"])) ?? "";
$lema = strip_tags(trim($_GET["lema"])) ?? "";

$errores = strip_tags(trim($_GET["errores"])) ?? "";
$errorPiloto = strip_tags(trim($_GET["errorPiloto"])) ?? "";
$errorCopiloto = strip_tags(trim($_GET["errorCopiloto"])) ?? "";
$errorLema = strip_tags(trim($_GET["errorLema"])) ?? "";

$pilotos = listarPilotos();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar equipo</title>
    <style>
        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <header>
        <h1>Modificar equipo</h1>
    </header>
    <table></table>
    <form action="../controlador/equipo_controlador.php" method="post">
        <big class="error"><?= $errores ?></big>
        <p>
            <label for="piloto_principal">Piloto: </label>
            <select name="piloto_principal" id="piloto_principal" required>
                <?php
                foreach ($pilotos as $piloto) {
                    ?>
                    <option selected=<?= $piloto['id'] === $pilotoId ?> name='piloto_principal' value="<?= $piloto['id'] ?>">
                        <?= $piloto['nombre'] . $piloto['apellidos'] ?>
                    </option>
                    <?php
                }
                ?>
            </select>
            <span class="error"><?= $errorPiloto ?></span>
        </p>
        <p>
            <label for="copiloto">Copiloto: </label>
            <select name="copiloto" id="copiloto" required>
                <?php
                foreach ($pilotos as $piloto) {
                    ?>
                    <option selected=<?= $piloto['id'] === $pilotoId ?> id='copiloto' name='copiloto' value="<?= $piloto['id'] ?>">
                        <?= $piloto['nombre'] . $piloto['apellidos'] ?>
                    </option>
                    <?php
                }
                ?>
            </select>
            <span class="error"><?= $errorCopiloto ?></span>
        </p>
        <p>
            <label for="lema">Lema: </label>
            <input type="text" id="lema" name="lema" value="<?= $lema ?>" required>
            <span class="error"><?= $errorLema ?></span>
        </p>
        <input type="hidden" id="accion" name="accion" value="update">
        <input type="hidden" id="codigo" name="codigo" value=<?= $codigo ?>>
        <button type="submit">Modificar</button>
    </form>
</body>

</html>