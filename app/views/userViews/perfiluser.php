<?php

if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

if (!isset($_SESSION['email'])) {
    // Si no hay usuario, ¿qué ocurre?
    require_once("perfil/nouser.php");
} else {
    // Y si, si, ¿qué ocurre?
    require_once("perfil/siuser.php");
}

?>