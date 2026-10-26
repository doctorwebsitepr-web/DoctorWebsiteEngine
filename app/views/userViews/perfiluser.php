<?php
session_start();
$_SESSION['email'] = "test@gmail.com";
if (!isset($_SESSION['email'])) {
    // Si no hay usuario, ¿qué ocurre?
    require_once("perfil/nouser.php");
} else {
    // Y si, si, ¿qué ocurre?
    require_once("perfil/siuser.php");
}
?>
