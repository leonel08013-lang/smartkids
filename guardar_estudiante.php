<?php
require_once("auth.php");
solo_admin_o_auxiliar();
include("conexion.php");

$grados_validos = ['Inicial 3 años', 'Inicial 4 años', 'Inicial 5 años'];

function validar_texto_persona($valor){
    return preg_match("/^[\p{L}\s'-]{2,60}$/u", $valor);
}

function volver_con_error($grado, $codigo){
    $url = 'estudiantes.php?error_validacion=' . urlencode($codigo);
    if($grado){
        $url .= '&grado=' . urlencode($grado);
    }
    header("Location: $url");
    exit();
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: estudiantes.php");
    exit();
}

$nombre          = trim($_POST['nombre'] ?? '');
$apellido        = trim($_POST['apellido'] ?? '');
$edad            = intval($_POST['edad'] ?? 0);
$grado           = trim($_POST['grado'] ?? '');
$whatsapp_padre  = preg_replace('/[^0-9]/', '', $_POST['whatsapp_padre'] ?? '');
$redirect_grado  = trim($_POST['redirect_grado'] ?? $grado);

if(!validar_texto_persona($nombre)){
    volver_con_error($redirect_grado, 'nombre');
}

if(!validar_texto_persona($apellido)){
    volver_con_error($redirect_grado, 'apellido');
}

if($edad < 3 || $edad > 6){
    volver_con_error($redirect_grado, 'edad');
}

if(!in_array($grado, $grados_validos)){
    volver_con_error('', 'grado');
}

if($whatsapp_padre !== '' && !preg_match('/^9[0-9]{8}$/', $whatsapp_padre)){
    volver_con_error($redirect_grado, 'whatsapp');
}

$stmt = $conexion->prepare(
    "INSERT INTO estudiantes (nombre, apellido, edad, grado, whatsapp_padre)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param("ssiss", $nombre, $apellido, $edad, $grado, $whatsapp_padre);

if($stmt->execute()){
    header("Location: estudiantes.php?grado=" . urlencode($redirect_grado) . "&guardado=1");
} else {
    echo "Error al guardar: " . $conexion->error;
}

$stmt->close();
$conexion->close();
?>
