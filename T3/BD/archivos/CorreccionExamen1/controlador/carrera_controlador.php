<?php

require_once '../config/conexion.php';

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

// leer datos
function listarCarreras()
{
    $conexion = conexionPDO();

    $sql = "select * from carreras order by nombre,fecha";
    $consulta = $conexion->prepare($sql);
    $consulta->setFetchMode(PDO::FETCH_ASSOC);
    $correcto = $consulta->execute();
    if (!$correcto) {
        echo "Error con la consulta.";
        exit;
    }

    $carreras = $consulta->fetchAll();

    unset($consulta);
    $conexion = null;

    return $carreras;
}

function listarCarreraId($id)
{
    $conexion = conexionPDO();

    $sql = "select id,nombre,barrio,fecha from carreras where id=:id";
    $consulta = $conexion->prepare($sql);
    $consulta->bindParam(":id", $id, PDO::PARAM_INT);
    if (!$consulta) {
        echo "Error con la consulta.";
        exit;
    }

    $correcto = $consulta->execute();
    if (!$correcto) {
        echo "Error con la consulta.";
        exit;
    }

    $carreras = $consulta->fetchAll();
    $carrera = null;

    foreach ($carreras as $valor) {
        $carrera = $valor;
    }

    unset($consulta);
    $conexion = null;

    return $carrera;
}

// insertar datos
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
        $conexion = conexionPDO();

        $sql = "insert into carreras (nombre,barrio,fecha) values (:nombre,:barrio,:fecha)";
        $consulta = $conexion->prepare($sql);
        $consulta->bindParam(":nombre", $nombre, PDO::PARAM_STR);
        $consulta->bindParam(":barrio", $barrio, PDO::PARAM_STR);
        $consulta->bindParam(":fecha", $fecha, PDO::PARAM_STR);
        if (!$consulta) {
            echo "Error con la consulta.";
            exit;
        }
        $correcto = $consulta->execute();
        if (!$correcto) {
            echo "Error con la consulta.";
            exit;
        }

        unset($consulta);
        $conexion = null;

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

// modificar datos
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
        $conexion = conexionPDO();

        $sql = "update carreras set nombre=:nombre, barrio=:barrio, fecha=:fecha where id=:id";
        $consulta = $conexion->prepare($sql);

        $consulta->bindParam(":nombre", $nombre, PDO::PARAM_STR);
        $consulta->bindParam(":barrio", $barrio, PDO::PARAM_STR);
        $consulta->bindParam(":fecha", $fecha, PDO::PARAM_STR);
        $consulta->bindParam(":id", $id, PDO::PARAM_INT);
        if (!$consulta) {
            echo "Error con la consulta.";
            exit;
        }

        $correcto = $consulta->execute();
        if (!$correcto) {
            echo "Error con la consulta.";
            exit;
        }

        unset($consulta);
        $conexion = null;

        // si todo va bien vuelve al listado
        $http = "Location: ../vista/vista_carreras.php";
        header($http);
        exit;
    } else {
        $http = "Location: ../vista/carrera_form_modificar.php?";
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

// eliminar datos
function eliminarCarrera()
{
    if (!isset($_POST["id"]) || empty($_POST["id"])) {
        $http = "Location: ../vista/vista_carreras.php";
        header($http);
    } else {
        $id = strip_tags(trim($_POST["id"]));
    }

    try {
        $conexion = conexionPDO();
        $consulta = $conexion->prepare("delete from carreras where id = :id");
        $consulta->bindParam(':id', $id, PDO::PARAM_INT);
        if (!$consulta) {
            echo "Error con la consulta.";
            exit;
        }

        $correcto = $consulta->execute();
        if (!$correcto) {
            echo "Error con la consulta.";
            exit;
        }

        $conexion = null;
        unset($consulta);

        // volver al listado actualizado
        header("Location: ../vista/vista_carreras.php");
        exit;

    } catch (PDOException $e) {
        echo "Falló la conexión: " . $e->getMessage();
        exit;
    }
}

function existeCarreraFecha($fecha, $id = 0)
{
    $conexion = conexionPDO();

    $sql = "select fecha from carreras where fecha=:fecha and id<>:id";
    $consulta = $conexion->prepare($sql);
    $consulta->bindParam(':fecha', $fecha, PDO::PARAM_STR);
    $consulta->bindParam(':id', $id, PDO::PARAM_INT);

    $correcto = $consulta->execute();
    if (!$correcto) {
        echo "Error con la consulta.";
        exit;
    }

    $correcto = $consulta->execute();
    if (!$correcto) {
        echo "Error con la consulta.";
        exit;
    }

    $carreras = $consulta->fetchAll();

    $bool = false;
    foreach ($carreras as $carrera) {
        $bool = true;
    }

    unset($consulta);
    $conexion = null;

    return $bool;
}

?>