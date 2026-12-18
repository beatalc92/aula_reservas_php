<?php
session_start();
unset($_SESSION['nombre']);
unset($_SESSION['reservas']);
header("Location: login.php");
exit;
?>