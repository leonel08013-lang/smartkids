<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
require_once __DIR__ . '/logger.php';

if(!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true){
    smartkids_log('WARNING', 'SEGURIDAD', 'Acceso bloqueado por sesión inexistente o inválida', [
        'recurso' => basename($_SERVER['PHP_SELF'] ?? 'desconocido')
    ]);
    header("Location: index.php?error=sesion");
    exit();
}


function es_admin(){
    return ($_SESSION['rol'] ?? '') === 'admin';
}
function es_profesor(){
    return ($_SESSION['rol'] ?? '') === 'profesor';
}
function es_directora(){
    return ($_SESSION['rol'] ?? '') === 'directora';
}
function es_auxiliar(){
    return ($_SESSION['rol'] ?? '') === 'auxiliar';
}
function solo_admin(){
    if(!es_admin()){
        smartkids_log('WARNING', 'SEGURIDAD', 'Acceso bloqueado: se requiere rol administrador', [
            'recurso' => basename($_SERVER['PHP_SELF'] ?? 'desconocido')
        ]);
        header("Location: dashboard.php?error=permiso");
        exit();
    }
}
function solo_admin_o_auxiliar(){
    if(!es_admin() && !es_auxiliar()){
        smartkids_log('WARNING', 'SEGURIDAD', 'Acceso bloqueado: se requiere rol administrador o auxiliar', [
            'recurso' => basename($_SERVER['PHP_SELF'] ?? 'desconocido')
        ]);
        header("Location: dashboard.php?error=permiso");
        exit();
    }
}
function puede_gestionar_estudiantes(){
    return es_admin() || es_auxiliar();
}
function solo_lectura(){

    if(es_directora()) return true;
    return false;
}
?>
