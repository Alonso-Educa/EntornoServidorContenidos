<?php

if (isset($_POST["accion"])) {
    $accion = trim($_POST["accion"]);
    switch ($accion) {
        case "create":
            insertarPiloto();
            break;
        // case "update":
        //     modificarPiloto();
        //     break;
        // case "delete":
        //     eliminarPiloto();
        //     break;
        default:
            $http = "Location: ../vista/vista_pilotos.php";
            header($http);
            exit;
            break;
    }
}

function insertarPiloto()
{
    $correcto = true;

    if (!isset($_POST["nombre"]) || empty($_POST["nombre"])) {
        $correcto = false;
        $errorNombre = "Nombre vacío";
    } else {
        $nombre = trim($_POST["nombre"]);
    }

    if (!isset($_POST["apellidos"]) || empty($_POST["apellidos"])) {
        $correcto = false;
        $errorApellidos = "Apellidos vacíos";
    } else {
        $apellidos = trim($_POST["apellidos"]);
    }

    if (!isset($_POST["especialidad"]) || empty($_POST["v"])) {
        $correcto = false;
        $errorEspecialidad = "Especialidad vacía";
    } else {
        $especialidad = trim($_POST["especialidad"]);
    }

    $especialidades = ["velocidad", "derrape", "mecánica"];
    if (in_array($especialidad, $especialidades)) {
        $correcto = false;
        $errorFecha = "La especialidad no coincide con las definidas";
    }

    if ($correcto) {
        $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
        if (!$conexion) {
            echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
            exit;
        }
        $sql = "insert into pilotos (nombre,apellidos,especialidad) values (?,?,?)";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($consulta, "sss", $nombre, $apellidos, $especialidad);
        if (!$consulta) {
            echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
            exit;
        }
        $correcto = mysqli_execute($consulta);
        if (!$correcto) {
            echo "Error con la consulta.";
            exit;
        }

        mysqli_stmt_close($consulta);
        mysqli_close($conexion);

        // si todo va bien vuelve al listado
        $http = "Location: ../vista/vista_pilotos.php";
        header($http);
        exit;
    } else {
        $http = "Location: ../vista/piloto_form_insertar.php?";
        $http .= "nombre=" . urlencode($nombre);
        $http .= "&apellidos=" . urlencode($apellidos);
        $http .= "&especialidad=" . urlencode($especialidad);
        $http .= "&errores=" . urlencode("Existen errores con los campos");
        $http .= "&errorNombre=" . urlencode($errorNombre);
        $http .= "&errorApellidos=" . urlencode($errorApellidos);
        $http .= "&errorEspecialidad=" . urlencode($errorEspecialidad);
        header($http);
        exit;
    }
}


function listarPilotos()
{
    $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
    if (!$conexion) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $sql = "select codigo,nombre,apellidos from pilotos";
    $consulta = mysqli_prepare($conexion, $sql);
    if (!$consulta) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $correcto = mysqli_execute($consulta);
    if (!$correcto) {
        echo "Error con la consulta.";
        exit;
    }
    mysqli_stmt_bind_result($consulta, $codigo, $nombre, $apellidos);

    $resultado = mysqli_stmt_get_result($consulta);

    $pilotos = [];
    while (mysqli_fetch_assoc($resultado)) {
        array_push($pilotos, array("codigo" => $codigo, "nombre" => $nombre, "apellidos" => $apellidos));
    }

    mysqli_stmt_close($consulta);
    mysqli_close($conexion);

    return $pilotos;
}

function listarPilotoId($codigoId)
{
    $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
    if (!$conexion) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $sql = "select * from pilotos where codigo=?";
    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta, "i", $codigoId);
    if (!$consulta) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $correcto = mysqli_execute($consulta);
    if (!$correcto) {
        echo "Error con la consulta.";
        exit;
    }
    mysqli_stmt_bind_result($consulta, $codigo, $nombre, $apellidos, $especialidad);
    $resultado = mysqli_stmt_get_result($consulta);
    $pilotos = [];
    if ($piloto = mysqli_fetch_assoc($resultado)) {
        array_push($pilotos, array("codigo" => $codigo, "nombre" => $nombre, "apellidos" => $apellidos, "especialidad" => $especialidad));
    }

    mysqli_stmt_close($consulta);
    mysqli_close($conexion);

    return $pilotos;
}
?>