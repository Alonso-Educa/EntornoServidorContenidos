<?php

$tiempo = time() + 60;

if (!isset($_COOKIE['visitas'])) {
    setcookie('visitas', 0, $tiempo);
} else {
    $visitas = trim($_COOKIE['visitas']);
    setcookie("visitas", ++$visitas, $tiempo);
}

?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <title>Panadería</title>
    <style type="text/css">
        body {
            font-family: verdana;
        }

        header {
            padding: 20px;
            font-size: 2em;
            font-weight: bold;
            background-color: red;
            color: white;
            margin-bottom: 15px;
        }

        article {
            width: 70%;
            margin: 0 auto;
            text-align: justify;
            padding-top: 15px;
        }

        table {
            border-collapse: collapse;
        }

        .enlaceboton {
            text-decoration: none;
            color: white;
            border: 1px solid black;
            padding: 5px;
            background-color: black;
        }

        span {
            font-size: 2em;
            font-weight: bold;
            border-top: 4px solid yellow;
            border-bottom: 4px solid yellow;
            padding-top: 10px;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        #footer {
            position: fixed;
            left: 0px;
            bottom: 0px;
            height: 30px;
            width: 100%;
            background: #999;
            font-size: .8em;
            font-weight: bold;
            color: white;
        }

        .dcha {
            float: right;
        }

        .nada {
            font-size: .5em;
        }
    </style>
</head>

<body>
    <header>
        Panadería
    </header>
    <section>
        <article>
            <?php
            $visitas = $_COOKIE['visitas'];
            echo "Numero de visitas: " . $visitas;
            ?>
        </article>
        <section>
            <footer id="footer">
                Esta web utiliza cookies propias con fin didáctico, sin otro uso. Si continúa navegando se entiende que
                se aceptan. <a class="enlaceboton nada" href="politica.html" target="_blank">Política de cookies</a><a
                    href="panaderia.php" class="dcha enlaceboton">Volver</a>
            </footer>
</body>

</html>