<?php
//CONTENIDO PHP

//zona horaria europea/madrid
date_default_timezone_set('Europe/Madrid');

$usuarios = [
   'noelia' => ['nombre' => 'noelia', 'password' => '1234'],
   'sheila' => ['nombre' => 'sheila', 'password' => '4321'],
   'bea' => ['nombre' => 'bea', 'password' => 'abcd'],
];

$acceso = false;
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $nombre = strtolower($_POST['usuario']);
    $password = $_POST['password'];


    if (isset($_POST['recordar'])) {
        $recordadoNombre = "recordado_" . $nombre;
        setcookie($recordadoNombre,$nombre,time() + 86400);
    }

    //Comparamos el nombre y la contraseña  con los del array, guardamos la session si se ha iniciado sesion.
    foreach ($usuarios as $persona => $pass) {
        if($nombre === $pass['nombre'] && $pass['password'] === $password){
            session_start();
            $_SESSION['nombre'] = $nombre;
            $acceso = true;
            break;
        }
    }

    //Si está correcto el usuario y contraseña, nos dirige a la página de inicio.php, si no muestra un mensaje de error.
    if($acceso == true){
        header("Location: inicio.php");
        exit;
    }else{
       $mensaje = "Usuario o contraseña incorrectos"; 
    }

}


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <!--Cabecera-->
    <header>
        <div style="background-color: black;color: white; height: 2em; display: flex; align-items: center;"> 
            <div style="width: 50%; padding: 10px;"><b>AulaReservas</b></div>
        </div>
    </header>
    <!--Contenido página-->

    <h4>Acceso a la gestión de salas</h4>
    <form method="POST"> <!-- base para el post: usuario, password, recordar, entrar -->
        <label>Usuario: </label>
        <input type="text" name="usuario" required value="<?php if(isset($nombre)){echo htmlspecialchars($nombre);}?>">

        <br>
        <label>Contraseña: </label>
        <input type="password" name="password" required>

        <br>
        <input type="checkbox" name="recordar">
        <label>Recordar mi usuario</label>

        <br>
        <br>
        <button type="submit" name="entrar">Entrar</button>
    </form>
    
<!--Mostramos el mensaje de error-->
    <p>
        <?php 
            if($acceso === false){
            echo $mensaje;
            } 
        ?>
    </p>

</body>
</html>