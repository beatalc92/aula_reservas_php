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

$usuario = $_SESSION['nombre'];
//Miramos qué pone en la URL (?ver=todas). Si no pone nada, usamos 'proximas'
if (isset($_GET['ver'])) {
    $ver = $_GET['ver'];
} else {
    $ver = 'proximas';
}

//Comprobamos si hay que mostrar todas las reservas
if ($ver === 'todas') {
    $mostrarTodas = true;
} else {
    $mostrarTodas = false;
}

//Elegimos la URL a la que volveremos después de cancelar
if ($mostrarTodas) {
    $urlDestino = 'mis_reservas.php?ver=todas';
} else {
    $urlDestino = 'mis_reservas.php';
}

if (!isset($_SESSION['reservas'])) {
    $_SESSION['reservas'] = [];
}

//limpiamos la sesion de reservas 
//dejamos comentado para debugear
/*if (isset($_GET['limpiar']) && $_GET['limpiar'] === '1') {
    $_SESSION['reservas'] = [];
    unset($_SESSION['contador_reservas']);
    header("Location: mis_reservas.php");
    exit;
}*/

//Cancelar reserva por POST y redirigir con mensaje
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $idCancelar = $_POST['id'];
    $mensaje = "Error: no se encontró la reserva.";

    foreach ($_SESSION['reservas'] as $clave => $reserva) {
        $idActual = $reserva['id'] ?? $clave;

        if (($reserva['usuario'] ?? '') === $usuario && (string)$idActual === (string)$idCancelar) {
            $cadenaFin = $reserva['fecha'] . ' ' . $reserva['hora'] . ' +' . (int)$reserva['duracion'] . ' hours';
            $finTs = strtotime($cadenaFin);
            $tiempoActual = time();
            $estado = $reserva['estado'] ?? 'Activa';

            if ($estado === 'Cancelada') {
                $mensaje = "Error: la reserva ya estaba cancelada.";
            } elseif ($finTs <= $tiempoActual) {
                $mensaje = "Error: no se puede cancelar una reserva ya finalizada.";
            } else {
                $_SESSION['reservas'][$clave]['estado'] = 'Cancelada';
                $mensaje = "Reserva cancelada correctamente.";
            }
            break;
        }
    }

    //guarda el mensaje en la sesion, y redirige según el foreach
    $_SESSION['mensaje'] = $mensaje;
    header("Location: " . $urlDestino);
    exit;
}

//recuperar el mensaje tras la redirección (y limpiarlo)
$mensaje = $_SESSION['mensaje'] ?? "";
unset($_SESSION['mensaje']);

//Filtramos reservas del usuario y calcular estado
$ahora = time();
$reservas = [];



foreach ($_SESSION['reservas'] as $clave => $reserva) {
    if (($reserva['usuario'] ?? '') !== $usuario) {
        continue;
    }

    //Comprueba la fecha de la reserva y la final y el estado guardado. Si el estado está vacio, es que está activo.
    $inicioTs = strtotime($reserva['fecha'] . ' ' . $reserva['hora']);
    $finTs = strtotime($reserva['fecha'] . ' ' . $reserva['hora'] . ' +' . (int)$reserva['duracion'] . ' hours');
    $estadoGuardado = $reserva['estado'] ?? 'Activa';


    //actualiza el estado
    if ($estadoGuardado === 'Cancelada') {
        $estado = 'Cancelada';
    } elseif ($finTs <= $ahora) {
        $estado = 'Finalizada';
    } else {
        $estado = 'Activa';
    }


    // "Próximas" (por defecto): activas que aún no han terminado
    if (!$mostrarTodas && !($estado === 'Activa' && $finTs > $ahora)) {
        continue;
    }

    //Comprobamos que exista el nombre de la sala
    $claveSala = $reserva['sala'];
    if(isset($salas[$claveSala]['nombre'])){
        $nombreSala = $salas[$claveSala]['nombre'];
    }else{
        $nombreSala = $claveSala;
    }

    //Recogidos todos los datos, los guarda en el array de reservas

    $horaInicio = date('H', $inicioTs);
    $horaFin = date('H', $finTs);
    $hora = $horaInicio . "-" . $horaFin . " h";
    $reservas[] = [
        'id'       => $reserva['id'] ?? $clave,
        'inicioTs' => $inicioTs,
        'fecha'    => date('d/m/y', $inicioTs),
        'horario'  => $hora,
        'sala'     => $nombreSala,
        'motivo'   => $reserva['motivo'] ?? '',
        'estado'   => $estado,
        'activaFutura' => ($estado === 'Activa' && $finTs > $ahora),
    ];
}

//Ordenar por fecha y hora por "defecto"
usort($reservas, function ($a, $b) {
    return $a['inicioTs'] <=> $b['inicioTs'];
});
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis reservas</title>
</head>
<body>

    <!--Cabecera-->
    <header>
        <div style="background-color: black;color: white; height: 2em; display: flex; align-items: center;"> 
            <div style="width: 50%; padding: 10px;"><b>AulaReservas</b></div>

            <div style="width: 50%; text-align: right; padding: 10px">
                <?php echo "Sesión: " . htmlspecialchars(ucfirst($_SESSION['nombre'])) . " · "; ?>
                <a href="cerrar_sesion.php" name="cerrarSesion">Cerrar Sesión</a>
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

    <h4>Mis reservas</h4>
    <!--Enlaces de los textos de las reservas-->
    <p>
        <a href="mis_reservas.php">[ Próximas ]</a>
        <a href="mis_reservas.php?ver=todas">[ Todas ]</a>
        <!--<a href="mis_reservas.php?limpiar=1">[ Limpiar reservas ]</a>Linea 67 BOTON DE LIMPIAR COMENTADO--> 
    </p>
    <!-- Mensaje de aviso (si existe) -->
<?php
    if ($mensaje !== "") {
        echo "<p>" . htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') . "</p>";
    }
?>

<!-- Si no hay reservas, mostramos un aviso; si hay, pintamos la tabla -->
<?php if (empty($reservas)) { ?>
    <p>No tienes reservas activas</p>
<?php } else { ?>
    <table>
        <tr>
            <th>Fecha</th>
            <th>Horario</th>
            <th>Sala</th>
            <th>Motivo</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>

<!-- Aqui nos extrae los datos del array de reservas-->
        <?php foreach ($reservas as $reserva) { ?>
            <?php
            $fecha = htmlspecialchars($reserva['fecha'], ENT_QUOTES, 'UTF-8');
            $horario = htmlspecialchars($reserva['horario'], ENT_QUOTES, 'UTF-8');
            $sala = htmlspecialchars($reserva['sala'], ENT_QUOTES, 'UTF-8');
            $motivo = htmlspecialchars($reserva['motivo'], ENT_QUOTES, 'UTF-8');
            $estado = htmlspecialchars($reserva['estado'], ENT_QUOTES, 'UTF-8');
            $idReserva = htmlspecialchars((string)$reserva['id'], ENT_QUOTES, 'UTF-8');
            $destino = htmlspecialchars($urlDestino, ENT_QUOTES, 'UTF-8');
            ?>
            <tr> <!-- Aqui lo muestra-->

                <td><?php echo $fecha; ?></td>
                <td><?php echo $horario; ?></td>
                <td><?php echo $sala; ?></td>
                <td><?php echo $motivo; ?></td>
                <td><?php echo $estado; ?></td>
                <td>

                <!-- Aqui muestra botón según corresponda-->

                    <?php if ($reserva['activaFutura']) { ?>
                        <form method="POST" action="<?php echo $destino; ?>">
                            <input type="hidden" name="id" value="<?php echo $idReserva; ?>">
                            <button type="submit">Cancelar</button>
                        </form>
                    <?php } else { ?>
                        —
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
<?php } ?>

</body>
</html>