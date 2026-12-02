<?php

// devuelve la conexión a la base de datos
function conexion()
{
    // mysqli_connect(servidor, usuario, contraseña, base de datos) abre la conexión
    // @ oculta el aviso de PHP si falla; el error se comprueba justo después
    $conexion = @mysqli_connect("localhost", "agenda", "agenda", "agenda");
    if (!$conexion) {
        echo "Ha ocurrido el error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "<br />";
        exit;
    }

    // codificación utf8 (acentos y ñ)
    mysqli_set_charset($conexion, "utf8");
    return $conexion;
}

// devuelve todos los contactos de la tabla agenda
function leerAgenda()
{
    $conexion = conexion();
    $consulta = mysqli_prepare($conexion, "select * from agenda");
    if (!$consulta) {
        echo "Ha ocurrido el error: " . mysqli_errno($conexion) . " " . mysqli_error($conexion) . "<br />";
        exit;
    }
    mysqli_stmt_execute($consulta);
    mysqli_stmt_bind_result($consulta, $nombre, $telefono);

    // se guarda un array asociativo de cada contacto de la agenda
    $agenda = [];
    while (mysqli_stmt_fetch($consulta)) {
        array_push($agenda, array("nombre" => $nombre, "telefono" => $telefono));
    }

    mysqli_stmt_close($consulta);
    mysqli_close($conexion);
    return $agenda;
}

// comprueba si existe un contacto de la agenda por el nombre (pk)
function existeAgenda($nombre)
{
    $conexion = conexion();
    $consulta = mysqli_prepare($conexion, "select * from agenda where nombre=?");
    if (!$consulta) {
        echo "Ha ocurrido el error: " . mysqli_errno($conexion) . " " . mysqli_error($conexion) . "<br />";
        exit;
    }
    mysqli_stmt_bind_param($consulta, "s", $nombre);
    mysqli_stmt_execute($consulta);
    mysqli_stmt_bind_result($consulta, $nombre, $telefono);

    $encontrado = false;
    // si devuelve datos es que el nombre ya existe
    if (mysqli_stmt_fetch($consulta)) {
        $encontrado = true;
    }

    mysqli_stmt_close($consulta);
    mysqli_close($conexion);
    return $encontrado;
}

// inserta un contacto en la base de datos
function insertarAgenda($nombre, $telefono)
{
    $conexion = conexion();
    $consulta = mysqli_prepare($conexion, "insert into agenda(nombre, telefono) values(?, ?)");
    if (!$consulta) {
        echo "Ha ocurrido el error: " . mysqli_errno($conexion) . " " . mysqli_error($conexion) . "<br />";
        exit;
    }
    mysqli_stmt_bind_param($consulta, "si", $nombre, $telefono);
    $correcto = mysqli_stmt_execute($consulta);
    mysqli_stmt_close($consulta);
    mysqli_close($conexion);

    if ($correcto) {
        // vuelve al listado, que se muestra actualizado
        header("Location: formularioAgenda.php");
        exit;
    } else {
        echo "Error al insertar el contacto";
    }
}

// modifica un contacto en la base de datos
function modificarAgenda($nombre, $telefono)
{
    $conexion = conexion();
    $consulta = mysqli_prepare($conexion, "update agenda set telefono = ? where nombre = ?");
    if (!$consulta) {
        echo "Ha ocurrido el error: " . mysqli_errno($conexion) . " " . mysqli_error($conexion) . "<br />";
        exit;
    }
    mysqli_stmt_bind_param($consulta, "is", $telefono, $nombre);
    $correcto = mysqli_stmt_execute($consulta);
    mysqli_stmt_close($consulta);
    mysqli_close($conexion);

    if ($correcto) {
        header("Location: formularioAgenda.php");
        exit;
    } else {
        echo "Error al modificar el contacto";
    }
}

// elimina un contacto de la base de datos
function eliminarAgenda($nombre)
{
    $conexion = conexion();
    $consulta = mysqli_prepare($conexion, "delete from agenda where nombre = ?");
    if (!$consulta) {
        echo "Ha ocurrido el error: " . mysqli_errno($conexion) . " " . mysqli_error($conexion) . "<br />";
        exit;
    }
    mysqli_stmt_bind_param($consulta, "s", $nombre);
    $correcto = mysqli_stmt_execute($consulta);
    mysqli_stmt_close($consulta);
    mysqli_close($conexion);

    if ($correcto) {
        header("Location: formularioAgenda.php");
        exit;
    } else {
        echo "Error al eliminar el contacto";
    }
}
?>