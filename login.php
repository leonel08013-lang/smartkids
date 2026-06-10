<?php
session_start();
include("conexion.php");

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: index.php");
    exit();
}

$correo   = trim($_POST['correo']);
$password = trim($_POST['password']);

$stmt = $conexion->prepare("SELECT * FROM docentes WHERE correo = ? LIMIT 1");
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if($resultado->num_rows > 0){
    $docente = $resultado->fetch_assoc();

    if($password === $docente['password']){

        $_SESSION['docente_id']     = $docente['id'];
        $_SESSION['docente_nombre'] = $docente['nombre'];
        $_SESSION['docente_correo'] = $docente['correo'];
        $_SESSION['rol']            = $docente['rol'];
        $_SESSION['seccion_asignada'] = $docente['seccion_asignada'] ?? '';
        $_SESSION['logueado']       = true;

        header("Location: dashboard.php");
        exit();
    }
}

header("Location: index.php?error=1");
exit();
?>
