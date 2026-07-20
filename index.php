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
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
        :root{
            --azul:#2f6ef2; --azul-dark:#1d4ed8;
            --verde:#0fb981; --verde-dark:#059669;
            --morado:#8b5cf6; --morado-dark:#6d28d9;
            --amarillo:#f7b733;
            --gris-bg:#f3f6fd; --blanco:#fff;
            --texto:#1e2a3b; --subtexto:#6b7789;
        }
        html{scroll-behavior:smooth;}
        body{
            font-family:'Nunito',sans-serif; color:var(--texto);
            background:
                radial-gradient(circle at 4% 0%, rgba(47,110,242,.10), transparent 40%),
                radial-gradient(circle at 100% 10%, rgba(139,92,246,.10), transparent 40%),
                var(--gris-bg);
        }

        header{
            background:linear-gradient(120deg, var(--azul) 0%, #4457e8 55%, var(--morado) 130%);
            padding:18px 36px; box-shadow:0 6px 20px rgba(37,60,180,.28);
        }
        header h1{
            color:#fff; font-family:'Baloo 2','Nunito',sans-serif; font-size:22px; font-weight:800;
            display:flex; align-items:center; gap:8px; text-shadow:0 2px 6px rgba(0,0,0,.15);
        }

        .hero{
            max-width:1100px; margin:0 auto; padding:64px 24px 56px;
            display:flex; align-items:center; justify-content:space-between; gap:48px; flex-wrap:wrap;
        }
        .texto{flex:1 1 420px; min-width:280px;}
        .texto h2{
            font-family:'Baloo 2','Nunito',sans-serif; font-size:32px; font-weight:800;
            line-height:1.25; margin-bottom:16px; color:var(--texto);
        }
        .texto p{font-size:15.5px; color:var(--subtexto); line-height:1.7; max-width:480px;}

        .login{
            flex:0 1 380px; min-width:300px; background:var(--blanco);
            border-radius:22px; padding:34px 32px; box-shadow:0 14px 40px rgba(31,58,120,.14);
            border:1px solid rgba(47,110,242,.08); animation:fadeInUp .5s ease both;
        }
        @keyframes fadeInUp{from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:translateY(0);}}
        .login h3{
            font-family:'Baloo 2','Nunito',sans-serif; font-size:20px; font-weight:800;
            margin-bottom:6px; color:var(--texto);
        }
        .login .sub{font-size:13px; color:var(--subtexto); margin-bottom:22px;}

        .error-msg{
            background:#ffe9ec; border:1.5px solid #f7b0ba; color:#991b1b;
            padding:10px 16px; border-radius:10px; font-size:13px; font-weight:700;
            text-align:center; margin-bottom:18px; display:flex; align-items:center; gap:8px;
        }

        form label{
            display:block; font-size:11px; font-weight:800; color:var(--subtexto);
            text-transform:uppercase; letter-spacing:.5px; margin-bottom:6px; margin-top:14px;
        }
        form label:first-of-type{margin-top:0;}
        form input{
            width:100%; padding:12px 14px; border:1.5px solid #e2e8f0; border-radius:10px;
            font-size:14px; font-family:'Nunito',sans-serif; color:var(--texto);
            outline:none; transition:border-color .18s, box-shadow .18s; background:#fbfcff;
        }
        form input:focus{border-color:var(--azul); box-shadow:0 0 0 4px rgba(47,110,242,.12); background:#fff;}
        form input::placeholder{color:#a3adbd;}

        .loginbtn{
            width:100%; margin-top:22px; padding:13px; border:none; border-radius:10px;
            background:linear-gradient(135deg, var(--azul), var(--azul-dark)); color:#fff;
            font-family:'Nunito',sans-serif; font-size:15px; font-weight:800; cursor:pointer;
            box-shadow:0 6px 16px rgba(47,110,242,.32); transition:transform .15s, box-shadow .15s, filter .15s;
        }
        .loginbtn:hover{transform:translateY(-1px); filter:brightness(1.05); box-shadow:0 10px 22px rgba(47,110,242,.4);}
        .loginbtn:active{transform:translateY(0);}

        .funciones{max-width:1100px; margin:0 auto; padding:24px 24px 70px;}
        .funciones h2{
            text-align:center; font-family:'Baloo 2','Nunito',sans-serif;
            font-size:24px; font-weight:800; margin-bottom:32px; color:var(--texto);
        }
        .cards{display:grid; grid-template-columns:repeat(auto-fit, minmax(240px,1fr)); gap:22px;}
        .card{
            background:var(--blanco); border-radius:18px; padding:28px 24px;
            box-shadow:0 4px 18px rgba(31,58,120,.08); border:1px solid rgba(47,110,242,.06);
            transition:transform .18s ease, box-shadow .18s ease; text-align:left;
        }
        .card:hover{transform:translateY(-4px); box-shadow:0 10px 28px rgba(31,58,120,.16);}
        .card h3{
            font-size:16px; font-weight:800; margin-bottom:10px; color:var(--azul-dark);
            display:flex; align-items:center; gap:8px;
        }
        .card p{font-size:13.5px; color:var(--subtexto); line-height:1.6;}

        footer{
            text-align:center; padding:22px 20px; color:var(--subtexto);
            font-size:12.5px; font-weight:600; border-top:1px solid rgba(47,110,242,.08);
        }

        @media(max-width:640px){
            header{padding:14px 20px;}
            .hero{padding:40px 18px 40px; gap:32px;}
            .texto h2{font-size:26px;}
            .login{padding:26px 22px;}
        }
    </style>
</head>
<body>

    <header>
        <h1>🎓 SmartKids Assist</h1>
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
            <p class="sub">Ingresa tus credenciales para continuar</p>

            <?php if($error): ?>
            <div class="error-msg">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST" autocomplete="on">
                <label for="correo">Correo</label>
                <input
                    id="correo"
                    type="email"
                    name="correo"
                    placeholder="Ingrese su correo"
                    required
                    autofocus>

                <label for="password">Contraseña</label>
                <input
                    id="password"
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
                <h3>📋 Registro de Asistencia</h3>
                <p>Permite registrar asistencia diaria de estudiantes de manera rápida y sencilla.</p>
            </div>
            <div class="card">
                <h3>📊 Reportes Automáticos</h3>
                <p>Genera reportes diarios y mensuales para mejorar la gestión escolar.</p>
            </div>
            <div class="card">
                <h3>🔔 Notificaciones</h3>
                <p>Envía alertas automáticas a padres de familia por inasistencias.</p>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2026 SmartKids Assist - Sistema de Control de Asistencia Escolar</p>
    </footer>

</body>
</html>
