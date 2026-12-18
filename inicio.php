<?php
session_start();

if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
    exit;
}

//zona horaria europea/madrid
date_default_timezone_set('Europe/Madrid');


//creamos un array con las salas preexistentes
$salas = [
    'norte' => [
        'nombre' => 'Sala Norte',
        'capacidad' => 2,
        'equipamiento' => ['proyector', 'pizarra'],
    ],
    'sur' => [
        'nombre' => 'Sala Sur',
        'capacidad' => 5,
        'equipamiento' => ['pizarra'],
    ],
    'cine' => [
        'nombre' => 'Sala de Cine',
        'capacidad' => 20,
        'equipamiento' => ['proyector'],
    ],
    'taller' => [
        'nombre' => 'Sala Taller',
        'capacidad' => 30,
        'equipamiento' => ['enchufes en mesa', 'pizarra', 'impresora', 'herramientas'],
    ],
    'estudio' => [
        'nombre' => 'Sala de Estudio',
        'capacidad' => 10,
        'equipamiento' => ['enchufes en mesa'],
    ],
];

//para debugear
/*echo "<pre>";
var_dump($_SESSION['reservas']);
echo "</pre>";*/
$_SESSION['mensaje'] = "No tienes próximas reservas activas.";

// comprobamos si es distinto de vacio la sesion del array de reservas
if (!empty($_SESSION['reservas'])) {

    //ordenamos de forma ascendente por fecha y hora el array de $_SESION['reservas'] con la funcion usort 
    usort($_SESSION['reservas'], function ($a, $b) {

        //metemos la fecha y hora y la convertimios a segundos para poder compararlas y ordenarlas
        $tiempoA = strtotime($a['fecha'] . ' ' . $a['hora']);
        $tiempoB = strtotime($b['fecha'] . ' ' . $b['hora']);

        //comparamos los segundos de forma ASC numero peq = fecha mas cercana
        return $tiempoA <=> $tiempoB;
    });

    //cogemos el tiempo de AHORA en segundos
    $ahoraTs = time();

    //guardaremos aqui la reserva mas cercana
    $proxima = null;
    $inicioTs = 0;


    //recorremos las reservas ordenadas de proximas a lejanas
    foreach ($_SESSION['reservas'] as $reserva) {

        //print_r($_SESSION['reservas']);

        //hacemos lo mismo que antes, convertimos la fecha y hora de la reserva a segundos
        $tiempoSegundos = strtotime($reserva['fecha'] . ' ' . $reserva['hora']);

        //comprobamos que la fecha sea valida y que sea igual o posterior a AHORA y que la reserva esté activa
        if ($tiempoSegundos !== false && $tiempoSegundos >= $ahoraTs && isset($reserva['estado']) && $reserva['estado'] === 'Activa') {
            $proxima = $reserva;
            $inicioTimeSeg = $tiempoSegundos;
            break;
        }
    }

    // aqui lo preparamos para mostrar en la pagina de inicio.php
    if ($proxima !== null) { //si la reserva existe, buscamos el nombre de la sala

        $nombreSala = $proxima['sala']; // valor por defecto si no se encuentra la sala

        //buscamos la sala por el nombre, para mostrar al usuario
        foreach ($salas as $clave => $datos) {
            if ($clave === $proxima['sala']) {
                $nombreSala = $datos['nombre'];
                break;
            }
        }
        // ponemos 3600 segundos por hora para calcular el fin de la reserva ya que duracion vienen en enteros (1,2 y 3)
        $finTs = $inicioTimeSeg + ((int)$proxima['duracion'] * 3600);

        $_SESSION['mensaje'] = "Próxima reserva: " . $nombreSala . ", " . date('d/m/Y', $inicioTimeSeg) . ", " . date('H:i', $inicioTimeSeg) . "-" . date('H:i', $finTs) . ".";
    } else {
        $_SESSION['mensaje'] = "No tienes reservas próximas activas.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
</head>

<body>

    <!--Cabecera-->
    <header>
        <div style="background-color: black;color: white; height: 2em; display: flex; align-items: center;">
            <div style="width: 50%; padding: 10px;"><b>AulaReservas</b></div>
            <div style="width: 50%; text-align: right; padding: 10px">
                <?php echo "Sesión: " . htmlspecialchars(ucfirst($_SESSION['nombre'])) . " · "; ?>
                <a href="cerrar_sesion.php">Cerrar Sesión</a>
            </div>
        </div>

        <div style=" padding-left: 10px; background-color: rgba(48, 216, 205, 0.685); color: blue; font-family: 'Lucida Sans'; width: auto; height: 2em;text-align: left; display: flex; align-items: center;">

            <a href=inicio.php style="padding: 10px"> Inicio </a>
            |
            <a href=salas.php style="padding: 10px"> Salas disponibles </a>
            |
            <a href=mis_reservas.php style="padding: 10px"> Mis reservas </a>

        </div>
    </header>
    <!--Contenido página-->

    <p>Hola, <?php echo ucfirst($_SESSION['nombre']); ?></p>

    <p>¿Qué quieres hacer?</p>
    <br>

    <a href="salas.php">
        <input type="button" value="Consultar salas disponibles">
    </a>
    <br>
    <a href="mis_reservas.php">
        <input type="button" value="Ver mis reservas">
    </a>

    <!-- PHP aqui para mostrar la proxima reserva-->
    <br>
    <p><?php echo $_SESSION['mensaje']; ?></p>
    <br>
    <p>Aviso: las reservas de esta demo se conservan solo mientras dura la sesión.</p>

</body>

</html>