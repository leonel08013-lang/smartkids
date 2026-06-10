<?php
session_start();

if(isset($_SESSION['logueado']) && $_SESSION['logueado'] === true){
    header("Location: dashboard.php");
    exit();
}

$error = '';
if(isset($_GET['error'])){
    if($_GET['error'] === '1')      $error = 'Correo o contraseña incorrectos.';
    if($_GET['error'] === 'sesion') $error = 'Debes iniciar sesión para continuar.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartKids Assist</title>
    <link rel="stylesheet" href="Style.css">
    <style>
        .error-msg {
            background: #fee2e2;
            border: 1.5px solid #fca5a5;
            color: #991b1b;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
        }
    </style>
</head>
<body>

    <header>
        <h1>SmartKids Assist</h1>
    </header>

    <section class="hero">

        <div class="texto">
            <h2>Sistema Inteligente de Control de Asistencia Escolar</h2>
            <p>
                SmartKids Assist permite registrar asistencia en tiempo real,
                generar reportes automáticos y enviar notificaciones
                a padres de familia.
            </p>
        </div>

        <div class="login">
            <h3>Acceso al Sistema</h3>

            <?php if($error): ?>
            <div class="error-msg">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <input
                    type="email"
                    name="correo"
                    placeholder="Ingrese su correo"
                    required>

                <input
                    type="password"
                    name="password"
                    placeholder="Ingrese su contraseña"
                    required>

                <button class="loginbtn" type="submit">
                    Ingresar
                </button>
            </form>
        </div>

    </section>

    <section class="funciones">
        <h2>Funciones Principales</h2>
        <div class="cards">
            <div class="card">
                <h3>Registro de Asistencia</h3>
                <p>Permite registrar asistencia diaria de estudiantes de manera rápida y sencilla.</p>
            </div>
            <div class="card">
                <h3>Reportes Automáticos</h3>
                <p>Genera reportes diarios y mensuales para mejorar la gestión escolar.</p>
            </div>
            <div class="card">
                <h3>Notificaciones</h3>
                <p>Envía alertas automáticas a padres de familia por inasistencias.</p>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2026 SmartKids Assist - Sistema de Control de Asistencia Escolar</p>
    </footer>

</body>
</html>
