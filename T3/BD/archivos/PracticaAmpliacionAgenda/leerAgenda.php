<?php

require_once 'agenda_controlador.php';

// funcion de filtrado de datos desde el formulario
function filtrado($datos)
{
    $datos = trim($datos); // Elimina espacios antes y después de los datos
    $datos = stripslashes($datos); // Elimina backslashes \
    $datos = htmlspecialchars($datos); // Traduce caracteres especiales en entidades HTML
    return $datos;
}

$correcto = "v";

$errorNom = "";
$nombre = "";
// valida si nombre existe y no esta vacio
if (!isset($_POST["nombre"]) || empty($_POST["nombre"])) {
    $correcto = "f";
    $errorNom = "El nombre no puede estar vacío";
} else {
    // recibe el nombre
    $nombre = filtrado($_POST["nombre"]);
    // valida que empiece por mayuscula
    if (!preg_match('/^[A-ZÁÉÍÓÚ]/', $nombre)) {
        $correcto = "f";
        $errorNom = "El nombre debe empezar por una mayúscula";
    }
}

$errorTel = "";
$telefono = "";
if (isset($_POST["telefono"]) && !empty($_POST["telefono"])) {
    // recibe el telefono
    $telefono = filtrado($_POST["telefono"]);
    // valida el formato del teléfono
    if (!preg_match('/^[679]\d{8}$/', $telefono)) {
        $correcto = "f";
        $errorTel = "El teléfono no tiene el formato correcto";
    }
}

// valida que no haya errores con los datos
// si no hay errores hace la operación que corresponda
if ($errorNom === "" && $errorTel === "") {
    // si el telefono existe
    if ($telefono === "") {
        // si esta vacio borra el contacto o avisa de que no se puede borrar un contacto inexistente
        if (existeAgenda($nombre)) {
            eliminarAgenda($nombre);
        } else {
            $http = "Location: formularioAgenda.php?";
            $http .= "&mensaje=" . urlencode("Error: No se puede borrar un contacto que no existe");

            header($http);
            exit;
        }

    } else {
        // comprueba si existe el nombre desde la base de datos
        // si no existe el telefono añade el contacto nuevo o sobrescribe el telefono anterior
        if (existeAgenda($nombre)) {
            modificarAgenda($nombre, $telefono);
        } else {
            insertarAgenda($nombre, $telefono);
        }
    }
} else {
    // si hay errores vuelve al formulario
    $http = "Location: formularioAgenda.php?";
    $http .= "nombre=" . urlencode($nombre);
    $http .= "&errorNom=" . urlencode($errorNom);
    $http .= "&telefono=" . urlencode($telefono);
    $http .= "&errorTel=" . urlencode($errorTel);
    $http .= "&mensaje=" . urlencode("Hay errores con los campos introducidos");

    header($http);
    exit;
}



?>