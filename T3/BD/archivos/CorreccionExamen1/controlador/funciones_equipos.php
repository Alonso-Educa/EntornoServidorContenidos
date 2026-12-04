<?php

require_once '../config/conexion.php';

function nombre_clave($piloto_cod, $copiloto_cod)
{
    $conexion = conexionMysqli();
    if (!$conexion) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $sql = "select nombre, apellidos from pilotos where codigo=?";


    // consulta 1: obtener los datos del piloto, se aprovecha la conexion y $sql
    $consulta1 = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta1, "s", $piloto_cod);
    if (!$consulta1) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $correcto = mysqli_execute($consulta1);
    if (!$correcto) {
        echo "Error con la consulta.";
        exit;
    }
    mysqli_stmt_bind_result($consulta1, $nombrePiloto, $apellidosPiloto);
    $piloto = null;
    if (mysqli_stmt_fetch($consulta1)) {
        $piloto = array("nombre" => $nombrePiloto, "apellidos" => $apellidosPiloto);
    }
    mysqli_stmt_close($consulta1);


    // consulta 2: se piden los datos del copiloto
    $consulta2 = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta2, "s", $copiloto_cod);
    if (!$consulta2) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $correcto = mysqli_execute($consulta2);
    if (!$correcto) {
        echo "Error con la consulta.";
        exit;
    }
    mysqli_stmt_bind_result($consulta2, $nombreCopiloto, $apellidosCopiloto);
    $copiloto = null;
    if (mysqli_stmt_fetch($consulta2)) {
        $copiloto = array("nombre" => $nombreCopiloto, "apellidos" => $apellidosCopiloto);
    }
    mysqli_stmt_close($consulta2);
    mysqli_close($conexion);

    if($piloto == null || $copiloto == null){
        return;
    }

    $piloto = $piloto["nombre"].$piloto["apellidos"];
    $copiloto = $copiloto["nombre"].$copiloto["apellidos"];
    $nombreEnClave = [];

    for ($i = 0; $i < max(strlen($piloto), strlen($copiloto)); $i++) {
        if ($i < strlen($piloto)) {
            array_push($nombreEnClave, strtoupper($piloto[$i]));
        }
        if ($i < strlen($copiloto)) {
            array_push($nombreEnClave, strtoupper($copiloto[$i]));
        }
    }
    return implode("", $nombreEnClave);
}

function matricula($lema)
{
    $palabras = explode(" ", $lema);
    $matricula = [];

    if (count($palabras) > 1) {
        $penultima = $palabras[count($palabras) - 2];
        $ultima = $palabras[count($palabras) - 1];

        // primero penultuima palabra luego ultima
        // dos ultimass
        if (strlen($penultima) > 1) {
            array_push($matricula, strtoupper($penultima[strlen($penultima) - 1]));
            array_push($matricula, strtoupper($penultima[strlen($penultima) - 2]));
        } else {
            array_push($matricula, strtoupper($penultima[strlen($penultima) - 1]));
        }
        // dos primeras
        if (strlen($ultima) > 1) {
            array_push($matricula, strtoupper($ultima[1]));
            array_push($matricula, strtoupper($ultima[0]));
        } else {
            array_push($matricula, strtoupper($ultima[0]));
        }

        // vocales
        $vocales = 0;
        for ($i = 0; $i < max(strlen($ultima), strlen($penultima)); $i++) {
            if ($i < strlen($ultima)) {
                if (preg_match('/aeiouAEIOUáéíóúÁÉÍÓÚ/', $ultima[$i])) {
                    $vocales++;
                }
            }
            if ($i < strlen($penultima)) {
                if (preg_match('/aeiouAEIOUáéíóúÁÉÍÓÚ/', $penultima[$i])) {
                    $vocales++;
                }
            }
        }
        array_push($matricula, "-", $vocales);
    } else {
        $ultima = $palabras[0];
        if (strlen($ultima) > 1) {
            array_push($matricula, strtoupper($ultima[1]));
            array_push($matricula, strtoupper($ultima[0]));
        } else {
            array_push($matricula, strtoupper($ultima[0]));
        }

        // vocales
        $vocales = 0;
        for ($i = 0; $i < strlen($ultima); $i++) {
            if (preg_match('/aeiouAEIOUáéíóúÁÉÍÓÚ/', $ultima[$i])) {
                $vocales++;
            }
        }
        array_push($matricula, "-", $vocales);
    }

    return implode("", $matricula);
}


// no hay atributos de infracciones o premio en la tabla de equipos
function nivel_busqueda($infracciones)
{
    $listaInfracciones = array(
        "exceso de velocidad" => 1,
        "saltarse un semáforo" => 1,
        "conducción temeraria" => 2,
        "huir de la policía" => 3
    );

    $estrellas = 0;
    foreach ($infracciones as $infraccion) {
        $estrellas += isset($listaInfracciones[$infraccion]) ?? 0;
    }

    return min($estrellas, 5);
}

function premio_neto($premio)
{
    return $premio > 5000 ? $premio * 0.8 : $premio;
}

?>