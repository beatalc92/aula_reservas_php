<?php 
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
    exit;
}

//zona horaria europea/madrid
date_default_timezone_set('Europe/Madrid');

$salas = [
    'norte' => [
        'nombre' => 'Sala Norte',
        'capacidad' => 2,
        'equipamiento' => ['proyector','pizarra'],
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
        'equipamiento' => ['enchufes en mesa','pizarra','impresora','herramientas'],
    ],
    'estudio' => [
        'nombre' => 'Sala de Estudio',
        'capacidad' => 10,
        'equipamiento' => ['enchufes en mesa'],
    ],
];

$hora = $_GET['InicioSala'] ?? '08:00';
$error = "";
$fechaDesdeHoy = date('Y-m-d');
$fechaMaxima = date('Y-m-d', strtotime('+30 days'));
$horaMaxima = '21:00';
$errorHora = '';

$fecha = $_GET['fecha'] ?? date('Y-m-d');
$horaInicio = $_GET['InicioSala'] ?? '08:00';

//por aqui si entramos desde salas.php recogemos los datos de la url
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sala = isset($_GET['sala']) ? $_GET['sala'] : '';
    $fecha = isset($_GET['fecha']) ? $_GET['fecha'] : $fecha;
    $hora = isset($_GET['hora']) ? $_GET['hora'] : $hora;
    $duracion = isset($_GET['duracion']) ? $_GET['duracion'] : '1';
    $motivo = '';
}

//por aqui si pulsamos en confirmar reserva, comprobamos y guardamos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sala = $_POST['sala'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $duracion = $_POST['duracion'];
    $motivo = $_POST['motivo'];
    $horaActual = date('H:i');
    $esHoy = ($fecha === date('Y-m-d'));

    if($duracion == 1){
        $horaMaxima = "20:00";

    }elseif($duracion == 2){
        $horaMaxima = "19:00";

    }elseif($duracion == 3){
        $horaMaxima = "18:00";
    }

    if ($hora < "08:00" || $hora > $horaMaxima){
        $error = "La hora de inicio está fuera del horario(08:00 - $horaMaxima)";
    }elseif ($esHoy && $hora < $horaActual){
        $error = "No puedes reservar porque las $hora ya han pasado";
    }else{
        // si no existe la lista de reservas en la sesión, la creamos vacía
        if (!isset($_SESSION['reservas'])) {
            $_SESSION['reservas'] = [];
        }

        //coomrpobamos disponibilidad
        $ocupada = false;
        $inicioNuevo = strtotime($fecha . ' ' . $hora);
        $finNuevo = strtotime($fecha . ' ' . $hora . ' +' . (int)$duracion . ' hours');

        foreach ($_SESSION['reservas'] as $reserva) {
            // Si está cancelada, no ocupa la sala
            if (($reserva['estado'] ?? 'Activa') === 'Cancelada') {
                continue;
            }

            // Miramos si es la misma sala y el mismo día (sin importar qué usuario la hizo)
            if ($reserva['sala'] === $sala && $reserva['fecha'] === $fecha) {
                $inicioExistente = strtotime($reserva['fecha'] . ' ' . $reserva['hora']);
                $finExistente = strtotime($reserva['fecha'] . ' ' . $reserva['hora'] . ' +' . (int)$reserva['duracion'] . ' hours');

                // Si los tramos de horas se cruzan, la sala está ocupada
                if ($inicioNuevo < $finExistente && $finNuevo > $inicioExistente) {
                    $ocupada = true;
                    break;
                }
            }
        }

        if ($ocupada) {
            $error = "Esa sala ya está reservada en ese horario.";
        } else {
            //Hacemos id de contador para llevar la cuenta de reservas
            if(!isset($_SESSION['contador_reservas'])){
                $_SESSION['contador_reservas'] = 1;
            }else{
                $_SESSION['contador_reservas'] = $_SESSION['contador_reservas'] + 1;
            }

            $idNuevaReserva = $_SESSION['contador_reservas'];
            $inicioTs = strtotime($fecha . ' ' . $hora);
            $finTs = strtotime($fecha . ' ' . $hora . ' +' . (int)$duracion . ' hours');

            //Hacemos una variable con el nombre de la sala completo(Sala norte, Sala sur, etc..)
            $nombreSala = $salas[$sala]['nombre'] ?? $sala;


            // Si está libre, la guardamos y redirigimos a inicio.php
            $_SESSION['reservas'][] = [
                'id' => $idNuevaReserva,
                'usuario' => $_SESSION['nombre'],
                'sala' => $sala,
                'fecha' => $fecha,
                'hora' => $hora,
                'duracion' => (int)$duracion,
                'motivo' =>trim($motivo),
                'estado' => 'Activa'
            ];

            //Creamos el mensaje de reserva creada y la guardamos con session
            $_SESSION['mensaje'] = "Reserva creada: " . $nombreSala . ", " . date('d/m/Y', $inicioTs) . ", " . date('H:i', $inicioTs) . "-" . date('H:i', $finTs) . ".";

            header("Location: mis_reservas.php");
            exit;
        }
    }
}


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar</title>
</head>
<body>
    <!--Cabecera-->
    <header>
        <div style="background-color: black;color: white; height: 2em; display: flex; align-items: center;"> 
            <div style="width: 50%; padding: 10px;"><b>AulaReservas</b></div>

            <div style="width: 50%; text-align: right; padding: 10px">
                <?php echo "Sesión: " . htmlspecialchars(ucfirst($_SESSION['nombre'])) . " · "; ?>

                <!--Cerrar sesión, redirige a login -->
                <a href="cerrar_sesion.php" style="text-decoration: none; color: inherit;">Cerrar sesión</a>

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

    <h4>Nueva reserva</h4>
    <br>

    <form method="POST" action="reservar.php"> <!-- indica que se van a enviar al archivo indicado en action-->
    <!-- Los input son los datos que se tienen que cargar desde salas disponibles-->
       <label>Sala: </label>


    <select name="sala" id="sala">

        <?php foreach ($salas as $key => $nombre) { ?>
            <option value="<?= $key ?>"
                <?= ($sala == $key) ? 'selected' : '' ?>>
                <?= $nombre['nombre'] ?>
            </option>
        <?php } ?>
    </select>
        
        
        <!-- Guardamos la clave ('norte', 'sur'...) en un input oculto para enviarla por POST -->
        <input type="hidden" value="<?php echo htmlspecialchars($sala); ?>">
        <br><br>

        <label>Fecha: </label>
        <input type="date" name="fecha" max="<?php echo htmlspecialchars($fechaMaxima) ?>" min="<?php echo htmlspecialchars($fechaDesdeHoy) ?>" value="<?= htmlspecialchars($fecha) ?>">
        <br><br>


        <label>Hora de inicio: </label>
        <input type="time" min="08:00" max="20:00" step="3600" name="hora" required value="<?= htmlspecialchars($hora) ?>">
        <?php echo htmlspecialchars($errorHora) ?>
        <br><br>

        <label for="duracion">Duración: </label>
        <select id="duracion" name="duracion" required>
            <option value="1" <?= $duracion === '1' ? 'selected' : '' ?>>1 hora</option>
            <option value="2" <?= $duracion === '2' ? 'selected' : '' ?>>2 horas</option>
            <option value="3" <?= $duracion === '3' ? 'selected' : '' ?>>3 horas</option>
        </select>
        <br><br>

        <label>Motivo: </label>
        <input type="text" name="motivo" required maxlength="100">
        <br><br>

        <button type="submit">Confirmar reserva</button>
        
        <a href="salas.php">
            <input type="button" value="Cancelar">
        </a>
        <br>
        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    </form>
</body>
</html>