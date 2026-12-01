<?php

require_once('../controlador/piloto_controlador.php');

$pilotoId = trim($_GET["pilotoId"]) ?? "";
$copilotoId = trim($_GET["copilotoId"]) ?? "";
$lema = trim($_GET["lema"]) ?? "";

$errores = trim($_GET["errores"]) ?? "";
$errorPiloto = trim($_GET["errorPiloto"]) ?? "";
$errorCopiloto = trim($_GET["errorCopiloto"]) ?? "";
$errorLema = trim($_GET["errorLema"]) ?? "";

$pilotos = listarPilotos();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir equipo</title>
    <style>
        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <header>
        <h1>Añadir equipo</h1>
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
                    <option selected=<?= $piloto['id'] === $pilotoId ?> id='piloto_principalId' name='piloto_principalId'
                        value="<?= $piloto['id'] ?>">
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
                    <option selected=<?= $piloto['id'] === $copilotoId ?> id='copilotoId' name='copilotoId'
                        value="<?= $piloto['id'] ?>">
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
        <input type="hidden" id="accion" name="accion" value="insert">
        <button type="submit">Insertar</button>
    </form>
</body>

</html>