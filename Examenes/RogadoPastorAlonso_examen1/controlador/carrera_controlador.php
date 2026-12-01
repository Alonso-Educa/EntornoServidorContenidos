<?php

if (isset($_POST["accion"])) {
    $accion = trim($_POST["accion"]);
    switch ($accion) {
        case "create":
            insertarCarrera();
            break;
        case "update":
            modificarCarrera();
            break;
        case "delete":
            eliminarCarrera();
            break;
        default:
            $http = "Location: ../vista/vista_carreras.php";
            header($http);
            exit;
            break;
    }
}


function insertarCarrera()
{
    $correcto = true;

    if (!isset($_POST["nombre"]) || empty($_POST["nombre"])) {
        $correcto = false;
        $errorNombre = "Nombre vacío";
    } else if (strlen(trim(strip_tags($_POST["nombre"]))) > 80) {
        $correcto = false;
        $errorNombre = "Nombre con más de 80 caracteres";
    } else {
        $nombre = trim($_POST["nombre"]);
    }

    if (!isset($_POST["barrio"]) || empty($_POST["barrio"])) {
        $correcto = false;
        $errorBarrio = "Barrio vacío";
    } else if (strlen(trim($_POST["barrio"])) > 40) {
        $correcto = false;
        $errorBarrio = "Barrio con más de 40 caracteres";
    } else {
        $barrio = strip_tags(trim($_POST["barrio"]));
    }

    if (!isset($_POST["fecha"]) || empty($_POST["fecha"])) {
        $correcto = false;
        $errorFecha = "Fecha vacía";
        // validar fecha
        // } else if () {
        //     $correcto = false;
        //     $errorFecha = "Formato de fecha inválido";
    } else {
        $fecha = strip_tags(trim($_POST["fecha"]));
        if (existeCarreraFecha($fecha)) {
            $correcto = false;
            $errorFecha = "Ya existe una carrera con esa fecha";
        }
    }

    if ($correcto) {
        $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
        if (!$conexion) {
            echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
            exit;
        }
        $sql = "insert into carreras (nombre,barrio,fecha) values (?,?,?)";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($consulta, "sss", $nombre, $barrio, $fecha);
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
        $http = "Location: ../vista/vista_carreras.php";
        header($http);
        exit;
    } else {
        $http = "Location: ../vista/carrera_form_insertar.php?";
        $http .= "nombre=" . urlencode($nombre);
        $http .= "&barrio=" . urlencode($barrio);
        $http .= "&fecha=" . urlencode($fecha);
        $http .= "&errores=" . urlencode("Existen errores con los campos");
        $http .= "&errorNombre=" . urlencode($errorNombre);
        $http .= "&errorBarrio=" . urlencode($errorBarrio);
        $http .= "&errorFecha=" . urlencode($errorFecha);
        header($http);
        exit;
    }
}

function modificarCarrera()
{
    $correcto = true;

    if (!isset($_POST["id"]) || empty($_POST["id"])) {
        $http = "Location: ../vista/vista_carreras.php";
        header($http);
    } else {
        $id = strip_tags(trim($_POST["id"]));
    }
    if (!isset($_POST["nombre"]) || empty($_POST["nombre"])) {
        $correcto = false;
        $errorNombre = "Nombre vacío";
    } else if (strlen(trim(strip_tags($_POST["nombre"]))) > 80) {
        $correcto = false;
        $errorNombre = "Nombre con más de 80 caracteres";
    } else {
        $nombre = strip_tags(trim($_POST["nombre"]));
    }

    if (!isset($_POST["barrio"]) || empty($_POST["barrio"])) {
        $correcto = false;
        $errorBarrio = "Barrio vacío";
    } else if (strlen(trim($_POST["barrio"])) > 40) {
        $correcto = false;
        $errorBarrio = "Barrio con más de 40 caracteres";
    } else {
        $barrio = strip_tags(trim($_POST["barrio"]));
    }

    if (!isset($_POST["fecha"]) || empty($_POST["fecha"])) {
        $correcto = false;
        $errorFecha = "Fecha vacía";
        // validar fecha
        // } else if () {
        //     $correcto = false;
        //     $errorFecha = "Formato de fecha inválido";
    } else {
        $fecha = strip_tags(trim($_POST["fecha"]));
        if (existeCarreraFecha($fecha, $id)) {
            $correcto = false;
            $errorFecha = "Ya existe una carrera con esa fecha";
        }
    }

    if ($correcto) {
        $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
        if (!$conexion) {
            echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
            exit;
        }
        $sql = "update carreras set nombre=?,barrio=?,fecha=? where id=?";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($consulta, "sssi", $nombre, $barrio, $fecha, $id);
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
        $http = "Location: ../vista/vista_carreras.php";
        header($http);
        exit;
    } else {
        $http = "Location: ../vista/carrera_form_insertar.php?";
        $http .= "&id=" . urlencode($id);
        $http .= "&nombre=" . urlencode($nombre);
        $http .= "&barrio=" . urlencode($barrio);
        $http .= "&fecha=" . urlencode($fecha);
        $http .= "&errores=" . urlencode("Existen errores con los campos");
        $http .= "&errorNombre=" . urlencode($errorNombre);
        $http .= "&errorBarrio=" . urlencode($errorBarrio);
        $http .= "&errorFecha=" . urlencode($errorFecha);
        header($http);
        exit;
    }
}

function eliminarCarrera()
{
    if (!isset($_POST["id"]) || empty($_POST["id"])) {
        $http = "Location: ../vista/vista_carreras.php";
        header($http);
    } else {
        $id = strip_tags(trim($_POST["id"]));
    }

    $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
    if (!$conexion) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $sql = "delete from carreras where id=?";
    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta, "i", $id);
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
    $http = "Location: ../vista/vista_carreras.php";
    header($http);
    exit;
}

function existeCarreraFecha($fecha, $id = 0)
{
    $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
    if (!$conexion) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $sql = "select fecha from carreras where fecha=? and id<>?";
    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta, "si", $fecha, $id);
    if (!$consulta) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $correcto = mysqli_execute($consulta);
    if (!$correcto) {
        echo "Error con la consulta.";
        exit;
    }
    mysqli_stmt_bind_result($consulta, $fecha_encontrada);
    $resultado = mysqli_stmt_get_result($consulta);
    $bool = false;
    if (mysqli_fetch_assoc($resultado)) {
        $bool = true;
    }

    mysqli_stmt_close($consulta);
    mysqli_close($conexion);

    return $bool;
}

function listarCarreras()
{
    $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
    if (!$conexion) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $sql = "select * from carreras group by nombre,fecha";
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
    mysqli_stmt_bind_result($consulta, $id, $nombre, $barrio, $fecha);

    $resultado = mysqli_stmt_get_result($consulta);

    $carreras = [];
    while (mysqli_fetch_assoc($resultado)) {
        array_push($carreras, array("id" => $id, "nombre" => $nombre, "barrio" => $barrio, "fecha" => $fecha));
    }

    mysqli_stmt_close($consulta);
    mysqli_close($conexion);

    return $carreras;
}

function listarCarreraId($id)
{
    $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
    if (!$conexion) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $sql = "select id,nombre,barrio,fecha from carreras where id=?";
    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta, "i", $id);
    if (!$consulta) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $correcto = mysqli_execute($consulta);
    if (!$correcto) {
        echo "Error con la consulta.";
        exit;
    }
    mysqli_stmt_bind_result($consulta, $id, $nombre, $barrio, $fecha);
    $resultado = mysqli_stmt_get_result($consulta);
    $carreras = [];
    if ($carrera = mysqli_fetch_assoc($resultado)) {
        array_push($carreras, array("id" => $id, "nombre" => $nombre, "barrio" => $barrio, "fecha" => $fecha));
    }

    mysqli_stmt_close($consulta);
    mysqli_close($conexion);

    return $carreras;
}

?>