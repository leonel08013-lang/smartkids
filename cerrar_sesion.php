<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
require_once __DIR__ . '/logger.php';
smartkids_log('INFO', 'AUTENTICACION', 'Cierre de sesión realizado');
session_unset();
session_destroy();
header("Location: index.php");
exit();
?>
