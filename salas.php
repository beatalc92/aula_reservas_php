<?php
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
    exit;
}

//zona horaria europea/madrid
date_default_timezone_set('Europe/Madrid');

//creamos el array de salas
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


//guardamos la fecha de hoy
$fechaDesdeHoy = date('Y-m-d');
//guardamos una fecha maxima desde hoy sumando 30 días
$fechaMaxima = date('Y-m-d', strtotime('+30 days'));

//todas las variables del GET si accedemos desde otra página
$fecha = $_GET['fecha'] ?? date('Y-m-d');
$horaInicio = $_GET['InicioSala'] ?? '08:00';
$duracion = $_GET['opciones'] ?? '1';
$capacidadMin = $_GET['capacidadMinima'] ?? '';
$mensaje = "";
$salasFiltradas = [];

//filtramos las salas con la capacidad mínima que pide el usuario
foreach ($salas as $sala => $datos) {
    if ($capacidadMin === '' || $datos['capacidad'] >= (int) $capacidadMin) {
        $salasFiltradas[$sala] = $datos;
    }
}

//funcion para comprobar la disponibilidad, si existe en el array de reservas o no
function comprobarDisponibilidad($fecha, $hora, $duracion, $sala){
    if (!isset($_SESSION['reservas']) || !is_array($_SESSION['reservas'])) {
        return true;
    }

    $ocupada = false;
    $inicioNuevo = strtotime($fecha . ' ' . $hora);
    $finNuevo = strtotime($fecha . ' ' . $hora . ' +' . (int) $duracion . ' hours');

    foreach ($_SESSION['reservas'] as $reserva) {
        // Si está cancelada, no ocupa la sala
        if (($reserva['estado'] ?? 'Activa') === 'Cancelada') {
            continue;
        }

        // Miramos si es la misma sala y el mismo día (sin importar qué usuario la hizo)
        if ($reserva['sala'] === $sala && $reserva['fecha'] === $fecha) {
            $inicioExistente = strtotime($reserva['fecha'] . ' ' . $reserva['hora']);
            $finExistente = strtotime($reserva['fecha'] . ' ' . $reserva['hora'] . ' +' . (int) $reserva['duracion'] . ' hours');

            // Si los tramos de horas se cruzan, la sala está ocupada
            if ($inicioNuevo < $finExistente && $finNuevo > $inicioExistente) {
                $ocupada = true;
                break;
            }
        }
    }
    return !$ocupada; // Devuelve true si está disponible, false si está ocupada
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salas disponibles</title>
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

        <div
            style=" padding-left: 10px; background-color: rgba(48, 216, 205, 0.685); color: blue; font-family: 'Lucida Sans'; width: auto; height: 2em;text-align: left; display: flex; align-items: center;">

            <a href=inicio.php style="padding: 10px"> Inicio </a>
            |
            <a href=salas.php style="padding: 10px"> Salas disponibles </a>
            |
            <a href=mis_reservas.php style="padding: 10px"> Mis reservas </a>

        </div>
    </header>
    <!--Contenido página-->

    <h4>Salas disponibles</h4>

    <form method="GET" action="salas.php">
        <label>Fecha: </label>
<!-- calendario con topes (min y max)-->
        <input type="date" name="fecha" max="<?php echo htmlspecialchars($fechaMaxima) ?>" min="<?php echo htmlspecialchars($fechaDesdeHoy) ?>" value="<?= htmlspecialchars($fecha) ?>">

        <label>Inicio: </label>
        <input type="time" min="08:00" max="20:00" step="3600" name="InicioSala" required
            value="<?= htmlspecialchars($horaInicio) ?>">

        <label for="opciones">Duración: </label>
        <select id="opciones" name="opciones" required>
            <option value="1" <?= $duracion === '1' ? 'selected' : '' ?>>1 hora</option>
            <option value="2" <?= $duracion === '2' ? 'selected' : '' ?>>2 horas</option>
            <option value="3" <?= $duracion === '3' ? 'selected' : '' ?>>3 horas</option>
        </select>

        <br>
        <label>Capacidad mínima: </label>
        <input type="number" name="capacidadMinima" value="<?= htmlspecialchars($capacidadMin) ?>" required>

        <button type="submit" name="buscar">Buscar</button>

    </form>
    <br>


    <?php
    if (!isset($_GET['buscar'])) {
        echo "Elige fecha y hora para consultar la disponibilidad";

    } else {
        echo "Resultados para la franja consultada";
    }
    ?>
    <br><br>



    <?php
    if (empty($salasFiltradas)):
        echo "<p>No hay salas disponibles para los valores seleccionados</p>";
    else: ?>
        <table>
            <?php
            if ($capacidadMin > 0 && $capacidadMin <= 30 || $capacidadMin == '') {
                foreach ($salasFiltradas as $clave => $datos): ?>
                    <tr>
                        <td><?= htmlspecialchars($datos['nombre']) ?></td>
                        <td> | <?= htmlspecialchars((int) $datos['capacidad']) ?> plazas</td>
                        <td>
                            | <?= htmlspecialchars(implode(', ', $datos['equipamiento'])) ?> |

                            <?php if (!comprobarDisponibilidad($fecha, $horaInicio, $duracion, $clave)) {
                                echo "No disponible";
                            } else { ?>
                                <a
                                    href="reservar.php?sala=<?= urlencode($clave) ?>&fecha=<?= urlencode($fecha) ?>&hora=<?= urlencode($horaInicio) ?>&duracion=<?= urlencode($duracion) ?>">
                                    <input type="button" value="Reservar">
                                </a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php endforeach;
            } else {
                echo "Esa capacidad no es válida";
            } ?>

        </table>
    <?php endif; ?>

    <br>
    <a href="inicio.php">
        <input type="button" value="Volver al inicio">
    </a>

</body>

</html>