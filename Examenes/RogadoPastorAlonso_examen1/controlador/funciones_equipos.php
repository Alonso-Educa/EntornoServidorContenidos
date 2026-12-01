<?php

function nombre_clave($piloto_id, $copiloto_id)
{
    $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
    if (!$conexion) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $sql = "select p.nombre as nombre,p.apellidos as apellidos from equipos e join pilotos p on e.piloto_principal=p.codigo and e.copiloto=p.codigo where e.piloto_principal=? and p.copiloto=?";
    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta, "ii", $piloto_id, $copiloto_id);
    if (!$consulta) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $correcto = mysqli_execute($consulta);
    if (!$correcto) {
        echo "Error con la consulta.";
        exit;
    }
    mysqli_stmt_bind_result($consulta, $nombre, $apellidos);
    $resultado = mysqli_stmt_get_result($consulta);
    $pilotos = [];
    while ($piloto = mysqli_fetch_assoc($resultado)) {
        array_push($pilotos, $nombre . $apellidos);
    }
    $piloto = $pilotos[0];
    $copiloto = $pilotos[1];
    $nombre = [];

    for ($i = 0; $i < max(strlen($piloto), strlen($copiloto)); $i++) {
        if ($i < strlen($piloto)) {
            array_push($nombre, strtoupper($piloto[$i]));
        }
        if ($i < strlen($copiloto)) {
            array_push($nombre, strtoupper($copiloto[$i]));
        }
    }
    return implode("", $nombre);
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

}

function premio_neto($premio)
{

}
?>