<?php
// devuelve la conexión a la base de datos
function conexionMysqli()
{
    // mysqli_connect(servidor, usuario, contraseña, base de datos) abre la conexión
    // @ oculta el aviso de PHP si falla; el error se comprueba justo después
    $canal = @mysqli_connect("localhost", "vice_city", "carreras2027", "vice_city");
    if (!$canal) {
        echo "Ha ocurrido el error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "<br />";
        exit;
    }

    // codificación utf8 (acentos y ñ)
    mysqli_set_charset($canal, "utf8");
    return $canal;
}

function conexionPDO()
{
    try {
        // array asociativo de comandos opcionales para la conexion con pdo (solo uno, codificacion utf8)
        $opciones = array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8");
        // conexion con pdo, se crea el objeto pdo con las 3 variables definidas en seguridad y el array de opciones de configuración
        // $conexion = new PDO(PDO_MYSQL_HOST, PDO_MYSQL_USER, PDO_MYSQL_PASSWORD, $opciones);
        $conexion = new PDO('mysql:host=localhost; dbname=vice_city', 'vice_city', 'carreras2027', $opciones);
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $conexion;
    } catch (PDOException $e) {
        echo "Falló la conexión: " . $e->getMessage();
    }
}