<?php

if (isset($_POST["accion"])) {
    $accion = trim($_POST["accion"]);
    switch ($accion) {
        case "create":
            insertarEquipo();
            break;
        case "update":
            modificarEquipo();
            break;
        case "delete":
            eliminarEquipo();
            break;
        default:
            $http = "Location: ../vista/vista_equipos.php";
            header($http);
            exit;
            break;
    }
}

function insertarEquipo()
{
    $correcto = true;

    if (!isset($_POST["piloto_principal"]) || empty($_POST["piloto_principal"])) {
        $correcto = false;
        $errorPiloto = "Piloto vacío";
    } else {
        $piloto_principal = trim($_POST["piloto_principal"]);
    }

    if (!isset($_POST["copiloto"]) || empty($_POST["copiloto"])) {
        $correcto = false;
        $errorCopiloto = "Copiloto vacío";
    } else {
        $copiloto = strip_tags(trim($_POST["copiloto"]));
    }

    if (!isset($_POST["lema"]) || empty($_POST["lema"])) {
        $correcto = false;
        $errorLema = "Lema vacío";
    } else {
        $lema = strip_tags(trim($_POST["lema"]));
    }

    if ($piloto_principal === $copiloto) {
        $correcto = false;
        $errorPilotos = "El piloto y copiloto son los mismos";
    }

    if ($correcto) {
        $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
        if (!$conexion) {
            echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
            exit;
        }
        $sql = "insert into equipos (piloto_principal,copiloto,lema) values (?,?,?)";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($consulta, "iis", $piloto_principal, $copiloto, $lema);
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
        $http = "Location: ../vista/vista_equipos.php";
        header($http);
        exit;
    } else {
        $http = "Location: ../vista/equipo_form_insertar.php?";
        $http .= "piloto_principalId=" . urlencode($piloto_principal);
        $http .= "&copilotoId=" . urlencode($copiloto);
        $http .= "&lema=" . urlencode($lema);
        $http .= "&errores=" . urlencode("Existen errores con los campos");
        $http .= "&errorPiloto=" . urlencode($errorPiloto);
        $http .= "&errorCopiloto=" . urlencode($errorCopiloto);
        $http .= "&errorLema=" . urlencode($errorLema);
        $http .= "&errorPilotos=" . urlencode($errorPilotos);
        header($http);
        exit;
    }
}

function modificarEquipo()
{
    $correcto = true;

    if (!isset($_POST["codigo"]) || empty($_POST["codigo"])) {
        $http = "Location: ../vista/vista_equipos.php";
        header($http);
    } else {
        $codigo = strip_tags(trim($_POST["codigo"]));
    }

    if (!isset($_POST["piloto_principal"]) || empty($_POST["piloto_principal"])) {
        $correcto = false;
        $errorPiloto = "Piloto vacío";
    } else {
        $piloto_principal = trim($_POST["piloto_principal"]);
    }

    if (!isset($_POST["copiloto"]) || empty($_POST["copiloto"])) {
        $correcto = false;
        $errorCopiloto = "Copiloto vacío";
    } else {
        $copiloto = strip_tags(trim($_POST["copiloto"]));
    }

    if (!isset($_POST["lema"]) || empty($_POST["lema"])) {
        $correcto = false;
        $errorLema = "Lema vacío";
    } else {
        $lema = strip_tags(trim($_POST["lema"]));
    }

    if ($piloto_principal === $copiloto) {
        $correcto = false;
        $errorPilotos = "El piloto y copiloto son los mismos";
    }

    if ($correcto) {
        $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
        if (!$conexion) {
            echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
            exit;
        }
        $sql = "update equipos set piloto=?,copiloto=?,lema=? where codigo=?";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($consulta, "iisi", $piloto_principal, $copiloto, $lema, $codigo);
        if (!$consulta) {
            echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
            exit;
        }
        $correcto = mysqli_execute($consulta);

        mysqli_stmt_close($consulta);
        mysqli_close($conexion);

        if (!$correcto) {
            echo "Error con la consulta.";
            exit;
        }
        // si todo va bien vuelve al listado
        $http = "Location: ../vista/vista_equipos.php";
        header($http);
        exit;
    } else {
        $http = "Location: ../vista/equipo_form_modificar.php?";
        $http .= "codigo=" . urlencode($codigo);
        $http .= "&piloto_principalId=" . urlencode($piloto_principal);
        $http .= "&copilotoId=" . urlencode($copiloto);
        $http .= "&lema=" . urlencode($lema);
        $http .= "&errores=" . urlencode("Existen errores con los campos");
        $http .= "&errorPiloto=" . urlencode($errorPiloto);
        $http .= "&errorCopiloto=" . urlencode($errorCopiloto);
        $http .= "&errorLema=" . urlencode($errorLema);
        $http .= "&errorPilotos=" . urlencode($errorPilotos);
        header($http);
        exit;
    }
}

function eliminarEquipo()
{
    if (!isset($_POST["codigo"]) || empty($_POST["codigo"])) {
        $http = "Location: ../vista/vista_equipos.php";
        header($http);
    } else {
        $codigo = strip_tags(trim($_POST["codigo"]));
    }

    $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
    if (!$conexion) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $sql = "delete from equipos where codigo=?";
    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta, "i", $codigo);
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
    $http = "Location: ../vista/vista_equipos.php";
    header($http);
    exit;

}

function listarEquipos()
{
    $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
    if (!$conexion) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $sql = "select * from equipos";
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
    mysqli_stmt_bind_result($consulta, $codigo, $piloto_principal, $copiloto, $lema);
    $resultado = mysqli_stmt_get_result($consulta);
    $equipos = [];

    while (mysqli_fetch_assoc($resultado)) {
        array_push($equipos, array("codigo" => $codigo, "piloto_principal" => $piloto_principal, "copiloto" => $copiloto, "lema" => $lema));
    }

    mysqli_stmt_close($consulta);
    mysqli_close($conexion);

    return $equipos;
}

function listarEquipoId($codigo)
{
    $conexion = @mysqli_connect("127.0.0.1", "vice_city", "carreras2027", "vice_city");
    if (!$conexion) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $sql = "select codigo,piloto_principal,copiloto,fecha from equipos where codigo=?";
    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta, "i", $codigo);
    if (!$consulta) {
        echo "Error: " . mysqli_connect_errno() . " " . mysqli_connect_error() . "</br>";
        exit;
    }
    $correcto = mysqli_execute($consulta);
    if (!$correcto) {
        echo "Error con la consulta.";
        exit;
    }
    mysqli_stmt_bind_result($consulta, $codigo, $piloto_principal, $copiloto, $lema);
    $resultado = mysqli_stmt_get_result($consulta);
    $equipos = [];
    if (mysqli_fetch_assoc($resultado)) {
        array_push($equipos, array("codigo" => $codigo, "piloto_principal" => $piloto_principal, "copiloto" => $copiloto, "lema" => $lema));
    }

    mysqli_stmt_close($consulta);
    mysqli_close($conexion);

    return $equipos;
}

?>