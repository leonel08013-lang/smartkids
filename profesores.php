<?php
require_once("auth.php");
solo_admin();
include("conexion.php");


$grados = ['Inicial 3 años', 'Inicial 4 años', 'Inicial 5 años'];


function validar_texto_persona($valor){
    $valor = trim(preg_replace('/\s+/u', ' ', $valor));
    if(!preg_match("/^[\p{L}\s'-]{2,60}$/u", $valor)){
        return false;
    }
    $compacto = preg_replace("/[^\p{L}]/u", '', $valor);
    $compacto = function_exists('mb_strtolower') ? mb_strtolower($compacto, 'UTF-8') : strtolower($compacto);
    if(!preg_match('/[aeiouáéíóúü]/iu', $compacto)){
        return false;
    }
    if(preg_match('/(.)\1{2,}/u', $compacto)){
        return false;
    }
    $patrones_invalidos = ['xxx','asdf','qwer','zxcv','test','prueba','nombre','apellido','asd','aaaa','bbbb','cccc'];
    foreach($patrones_invalidos as $patron){
        if(strpos($compacto, $patron) !== false){
            return false;
        }
    }
    return true;
}

function validar_correo_smartkids($correo){

    return preg_match('/^[a-zA-Z0-9._%+\-]+@smartkids\.pe$/', $correo);
}

$errores_validacion = [];
$directora_existente = 0;
$res_directora = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM docentes WHERE rol='directora'");
if($res_directora){
    $directora_existente = intval(mysqli_fetch_assoc($res_directora)['total'] ?? 0);
}

if(isset($_GET['eliminar'])){
    $del_id = intval($_GET['eliminar']);

    if($del_id !== intval($_SESSION['docente_id'])){
        $stmt = $conexion->prepare("DELETE FROM docentes WHERE id=? AND rol != 'admin'");
        $stmt->bind_param("i", $del_id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: profesores.php?eliminado=1");
    exit();
}


if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nombre   = trim(preg_replace('/\s+/u', ' ', $_POST['nombre'] ?? ''));
    $apellido = trim(preg_replace('/\s+/u', ' ', $_POST['apellido'] ?? ''));
    $correo   = strtolower(trim($_POST['correo'] ?? ''));
    $password = trim($_POST['password'] ?? '');
    $rol      = in_array($_POST['rol'] ?? '', ['profesor','auxiliar','directora']) ? $_POST['rol'] : 'profesor';
    $seccion  = $rol === 'profesor' ? trim($_POST['seccion_asignada'] ?? '') : null;

    if(!validar_texto_persona($nombre)){
        $errores_validacion[] = 'Ingresa un nombre real. No se aceptan datos de prueba como xxx, asdf, números o caracteres inválidos.';
    }

    if(!validar_texto_persona($apellido)){
        $errores_validacion[] = 'Ingresa un apellido real. No se aceptan datos de prueba como xxx, asdf, números o caracteres inválidos.';
    }

    if(!validar_correo_smartkids($correo)){
        $errores_validacion[] = 'El correo debe ser institucional y terminar exactamente en @smartkids.pe.';
    }

    if(strlen($password) < 6 || strlen($password) > 50){
        $errores_validacion[] = 'La contraseña debe tener entre 6 y 50 caracteres.';
    }

    if($rol === 'profesor' && !in_array($seccion, $grados)){
        $errores_validacion[] = 'Debes seleccionar un grado válido para el profesor.';
    }

    if($rol === 'directora'){
        $chk_dir = $conexion->prepare("SELECT COUNT(*) AS total FROM docentes WHERE rol='directora'");
        $chk_dir->execute();
        $total_dir = intval($chk_dir->get_result()->fetch_assoc()['total'] ?? 0);
        $chk_dir->close();
        if($total_dir > 0){
            $errores_validacion[] = 'Solo se puede registrar un director.';
        }
    }

    if(empty($errores_validacion)){
        $chk = $conexion->prepare("SELECT id FROM docentes WHERE correo=?");
        $chk->bind_param("s", $correo);
        $chk->execute();
        $error_dup = $chk->get_result()->num_rows > 0;
        $chk->close();

        if(!$error_dup){
            $stmt = $conexion->prepare(
                "INSERT INTO docentes (nombre, apellido, correo, password, rol, seccion_asignada)
                 VALUES (?,?,?,?,?,?)"
            );
            $stmt->bind_param("ssssss", $nombre, $apellido, $correo, $password, $rol, $seccion);
            $stmt->execute();
            $stmt->close();
            header("Location: profesores.php?guardado=1");
            exit();
        }
    }
}


$lista = mysqli_query($conexion,
    "SELECT * FROM docentes WHERE rol IN ('profesor','auxiliar','directora') ORDER BY rol, apellido, nombre"
);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Profesores - SmartKids Assist</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --azul: #2563eb; --azul-dark: #1d4ed8;
            --verde: #10b981; --verde-dark: #059669;
            --rojo: #ef4444; --rojo-dark: #dc2626;
            --morado: #8b5cf6; --morado-dark: #7c3aed;
            --naranja: #f59e0b;
            --gris-bg: #f0f4ff; --blanco: #fff;
            --texto: #1e293b; --subtexto: #64748b;
        }
        body { font-family: 'Nunito', sans-serif; background: var(--gris-bg); color: var(--texto); }

        header {
            background: var(--azul); padding: 14px 32px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 8px rgba(37,99,235,.35); flex-wrap: wrap; gap: 10px;
        }
        header h1 { color: #fff; font-size: 20px; font-weight: 800; white-space: nowrap; }
        .header-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .nav-links { display: flex; gap: 6px; flex-wrap: wrap; }
        .nav-links a { color: rgba(255,255,255,.85); text-decoration: none; font-size: 13px; font-weight: 600; padding: 6px 12px; border-radius: 6px; transition: background .2s; white-space: nowrap; }
        .nav-links a:hover { background: rgba(255,255,255,.15); }
        .nav-links a.active { background: rgba(255,255,255,.2); }
                .badge-rol-nav { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px; background: #fef08a; color: #78350f; border: 1.5px solid #fbbf24; }
        .btn-logout-nav { background: rgba(255,255,255,.15); color: #fff; border: 1px solid rgba(255,255,255,.3); padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 700; text-decoration: none; transition: background .2s; }
        .btn-logout-nav:hover { background: rgba(239,68,68,.5); border-color: transparent; }
                .badge-rol { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px; }
        .badge-admin     { background: #fef08a; color: #78350f; border: 1.5px solid #fbbf24; }
        .badge-profesor  { background: rgba(255,255,255,.15); color: #fff; border: 1.5px solid rgba(255,255,255,.3); }
        .badge-directora { background: #ede9fe; color: #5b21b6; border: 1.5px solid #c4b5fd; }
        .badge-auxiliar { background: #cffafe; color: #155e75; border: 1.5px solid #67e8f9; }
        .docente-info { color: rgba(255,255,255,.75); font-size: 12px; font-weight: 600; }

        .contenedor { max-width: 1100px; margin: 32px auto; padding: 0 24px 60px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
        .top-bar h2 { font-size: 22px; font-weight: 800; }


        .alerta { padding: 12px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
        .alerta-verde { background: #dcfce7; border: 1.5px solid #86efac; color: #15803d; }
        .alerta-rojo  { background: #fee2e2; border: 1.5px solid #fca5a5; color: #991b1b; }
        .alerta-naranja { background: #fffbeb; border: 1.5px solid #fcd34d; color: #92400e; }
        .permiso-rol { margin-top: 7px; font-size: 12px; color: var(--subtexto); font-weight: 700; line-height: 1.35; }
        .permiso-rol strong { color: var(--azul); }


        .card { background: var(--blanco); border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,.08); overflow: hidden; margin-bottom: 28px; }
        .card-header { padding: 18px 28px; border-bottom: 2px solid #f0f4ff; display: flex; align-items: center; gap: 10px; }
        .card-header h3 { font-size: 16px; font-weight: 800; color: var(--azul); }


        .form-body { padding: 24px 28px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px,1fr)); gap: 14px; align-items: end; }
        .campo label { display: block; font-size: 11px; font-weight: 800; color: var(--subtexto); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 5px; }
        .campo input, .campo select {
            width: 100%; padding: 10px 14px; border: 1.5px solid #e2e8f0; border-radius: 8px;
            font-size: 14px; font-family: 'Nunito', sans-serif; color: var(--texto); outline: none; transition: border-color .2s;
        }
        .campo input:focus, .campo select:focus { border-color: var(--azul); box-shadow: 0 0 0 3px rgba(37,99,235,.1); }


        .campo-credencial label { color: var(--azul-dark); }
        .campo-credencial input { border-color: #bfdbfe; background: #eff6ff; }
        .campo-credencial input:focus { border-color: var(--azul); background: #fff; }

        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; border: none; text-decoration: none; font-family: 'Nunito', sans-serif; transition: transform .15s, box-shadow .15s, background .2s; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,.15); }
        .btn-azul { background: var(--azul); color: #fff; }
        .btn-azul:hover { background: var(--azul-dark); }


        .tabla-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f8faff; }
        thead th { padding: 13px 18px; text-align: left; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .7px; color: var(--subtexto); border-bottom: 2px solid #e2e8f0; }
        tbody tr { border-bottom: 1px solid #f1f5f9; transition: background .15s; }
        tbody tr:hover { background: #f8faff; }
        tbody td { padding: 13px 18px; font-size: 14px; }

        .avatar { width: 36px; height: 36px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px; margin-right: 8px; vertical-align: middle; }
        .avatar-prof { background: linear-gradient(135deg, #dbeafe, #93c5fd); color: var(--azul-dark); }
        .avatar-dir  { background: linear-gradient(135deg, #ede9fe, #c4b5fd); color: var(--morado-dark); }

        .badge-rol { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px; }
        .badge-profesor  { background: #dbeafe; color: var(--azul-dark); }
        .badge-directora { background: #ede9fe; color: var(--morado-dark); }
        .badge-auxiliar { background: #cffafe; color: #155e75; }

        .badge-grado { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; background: #ede9fe; color: #6d28d9; }


        .credencial-wrap { display: inline-flex; align-items: center; gap: 6px; }
        .credencial-box {
            background: #f8faff; border: 1px solid #e2e8f0; border-radius: 6px;
            padding: 4px 10px; font-size: 12px; font-family: monospace;
            color: var(--texto); display: inline-block; letter-spacing: 2px;
        }
        .credencial-box.visible { letter-spacing: normal; }
        .btn-ojo {
            background: none; border: none; cursor: pointer; padding: 4px;
            color: var(--subtexto); border-radius: 4px; line-height: 0;
            transition: color .2s, background .2s;
        }
        .btn-ojo:hover { color: var(--azul); background: #dbeafe; }

        .btn-eliminar { display: inline-flex; align-items: center; gap: 5px; padding: 7px 13px; background: #fee2e2; color: var(--rojo-dark); border: none; border-radius: 8px; font-size: 12px; font-weight: 700; font-family: 'Nunito', sans-serif; cursor: pointer; transition: background .2s, transform .15s; }
        .btn-eliminar:hover { background: var(--rojo); color: #fff; transform: translateY(-1px); }


        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 1000; align-items: center; justify-content: center; }
        .modal-overlay.activo { display: flex; }
        .modal { background: #fff; border-radius: 16px; padding: 32px 36px; max-width: 400px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,.2); text-align: center; animation: popIn .2s ease; }
        @keyframes popIn { from { transform: scale(.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .modal-icono { font-size: 48px; margin-bottom: 12px; }
        .modal h3 { font-size: 18px; font-weight: 800; margin-bottom: 8px; }
        .modal p { font-size: 14px; color: var(--subtexto); margin-bottom: 24px; line-height: 1.5; }
        .modal-btns { display: flex; gap: 12px; justify-content: center; }
        .modal-btns button, .modal-btns a { padding: 10px 24px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; border: none; font-family: 'Nunito', sans-serif; text-decoration: none; transition: background .2s; }
        .btn-cancelar { background: #e2e8f0; color: var(--texto); }
        .btn-cancelar:hover { background: #cbd5e1; }
        .btn-confirmar-del { background: var(--rojo); color: #fff; }
        .btn-confirmar-del:hover { background: var(--rojo-dark); }

        .vacio { text-align: center; padding: 40px; color: var(--subtexto); font-size: 14px; font-weight: 600; }


        #campo-seccion { transition: opacity .2s; }
    
/* ======================================================
   SMARTKIDS ASSIST — TEMA MEJORADO (inyectado automáticamente)
   ====================================================== */
@import url('https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Nunito:wght@400;600;700;800&display=swap');

:root{
    --azul:#2f6ef2; --azul-dark:#1d4ed8; --azul-light:#eaf1ff;
    --verde:#0fb981; --verde-dark:#059669; --verde-light:#e3faf1;
    --rojo:#f0455a; --rojo-dark:#dc2626; --rojo-light:#ffe9ec;
    --amarillo:#f7b733; --amarillo-dark:#b45309; --amarillo-light:#fff6e0;
    --naranja:#fb8c3c; --morado:#8b5cf6; --morado-dark:#6d28d9;
    --gris-bg:#f3f6fd; --blanco:#ffffff;
    --texto:#1e2a3b; --subtexto:#6b7789;
    --sombra: 0 4px 18px rgba(31,58,120,.08);
    --sombra-hover: 0 10px 28px rgba(31,58,120,.16);
    --radio: 18px;
}

html{scroll-behavior:smooth;}
body{
    background:
        radial-gradient(circle at 4% 0%, rgba(47,110,242,.08), transparent 40%),
        radial-gradient(circle at 100% 0%, rgba(139,92,246,.08), transparent 40%),
        var(--gris-bg) !important;
    -webkit-font-smoothing:antialiased;
}
::-webkit-scrollbar{width:10px;height:10px;}
::-webkit-scrollbar-track{background:transparent;}
::-webkit-scrollbar-thumb{background:#c7d3ef;border-radius:10px;}
::-webkit-scrollbar-thumb:hover{background:#a9bbea;}

/* ---------- Encabezado ---------- */
header{
    background:linear-gradient(120deg, var(--azul) 0%, #4457e8 55%, var(--morado) 130%) !important;
    box-shadow:0 6px 20px rgba(37,60,180,.28) !important;
    position:sticky; top:0; z-index:50;
}
header h1{
    font-family:'Baloo 2','Nunito',sans-serif !important;
    letter-spacing:.3px;
    display:flex; align-items:center; gap:8px;
    text-shadow:0 2px 6px rgba(0,0,0,.15);
}
.nav-links a{
    position:relative; overflow:hidden;
}
.nav-links a:hover{background:rgba(255,255,255,.22) !important; transform:translateY(-1px);}
.nav-links a.active{
    background:rgba(255,255,255,.28) !important;
    box-shadow:inset 0 0 0 1.5px rgba(255,255,255,.35);
}
.badge-rol{
    box-shadow:0 2px 6px rgba(0,0,0,.08);
    transform:scale(1);
    transition:transform .15s;
}
.badge-rol:hover{transform:scale(1.05);}
.badge-profesor{background:rgba(255,255,255,.18) !important; color:#fff !important; border:1.5px solid rgba(255,255,255,.35) !important;}
.badge-directora{background:#ede9fe !important; color:#5b21b6 !important; border:1.5px solid #c4b5fd !important;}
.badge-admin{background:linear-gradient(135deg,#fef08a,#fcd34d) !important; color:#78350f !important; border:1.5px solid #f5b942 !important;}
.badge-auxiliar{background:linear-gradient(135deg,#cffafe,#a5f3fc) !important; color:#155e75 !important; border:1.5px solid #67e8f9 !important;}
.btn-logout{backdrop-filter:blur(2px); transition:all .2s;}
.btn-logout:hover{background:rgba(240,69,90,.55) !important; transform:translateY(-1px);}

/* ---------- Tarjetas / contenedores ---------- */
.card, .stat-card, .acceso-card, .riesgo-card{
    border-radius:var(--radio) !important;
    box-shadow:var(--sombra) !important;
    border:1px solid rgba(47,110,242,.06);
    animation:fadeInUp .45s ease both;
    transition:transform .18s ease, box-shadow .18s ease;
}
.stat-card:hover, .acceso-card:hover{
    transform:translateY(-4px);
    box-shadow:var(--sombra-hover) !important;
}
.acceso-card{position:relative;}
.acceso-card::after{
    content:'';position:absolute; inset:0; border-radius:var(--radio);
    background:linear-gradient(135deg, rgba(255,255,255,.5), transparent 60%);
    opacity:0; transition:opacity .2s; pointer-events:none;
}
.acceso-card:hover::after{opacity:1;}
.acceso-flecha{font-weight:800;}

@keyframes fadeInUp{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}

.section-title{
    font-family:'Baloo 2','Nunito',sans-serif !important;
    font-size:18px !important;
    display:flex; align-items:center; gap:6px;
}

/* ---------- Botones ---------- */
.btn{
    box-shadow:0 3px 10px rgba(0,0,0,.10);
    transition:transform .15s ease, box-shadow .15s ease, filter .15s ease !important;
}
.btn:hover{filter:brightness(1.05);}
.btn-azul{background:linear-gradient(135deg, var(--azul), var(--azul-dark)) !important;}
.btn-verde{background:linear-gradient(135deg, var(--verde), var(--verde-dark)) !important;}
.btn-rojo{background:linear-gradient(135deg, var(--rojo), var(--rojo-dark)) !important;}
.btn-morado{background:linear-gradient(135deg, var(--morado), var(--morado-dark)) !important;}
.btn-amarillo{background:linear-gradient(135deg, var(--amarillo), var(--amarillo-dark)) !important; color:#78350f !important;}

/* ---------- Alertas ---------- */
.alerta{box-shadow:0 2px 10px rgba(0,0,0,.05);}
.alerta-verde{background:var(--verde-light) !important;}
.alerta-rojo{background:var(--rojo-light) !important;}

/* ---------- Tablas ---------- */
table{width:100%; border-collapse:collapse;}
table tbody tr{transition:background .15s;}
table tbody tr:hover{background:var(--azul-light);}
table td, table th{padding:12px 14px;}
.avatar-sm, .perfil-avatar{
    background:linear-gradient(135deg,#dbeafe,#c7d2fe) !important;
    color:var(--azul-dark) !important;
    font-weight:800;
}

/* ---------- Formularios ---------- */
.campo input, .campo select, input[type=text], input[type=email], input[type=password], input[type=number], input[type=tel], select, textarea{
    transition:border-color .18s, box-shadow .18s !important;
}
.campo input:focus, .campo select:focus, input:focus, select:focus, textarea:focus{
    box-shadow:0 0 0 4px rgba(47,110,242,.12) !important;
}

/* ---------- Estadísticas / iconos ---------- */
.stat-icon{box-shadow:inset 0 0 0 1px rgba(0,0,0,.03);}

/* ---------- Scroll & responsive niceties ---------- */
@media (max-width:600px){
    header{padding:12px 18px !important;}
    header h1{font-size:17px !important;}
    .contenedor{padding:0 14px 50px !important;}
}

</style>
</head>
<body>


<div class="modal-overlay" id="modalEliminar">
    <div class="modal">
        <div class="modal-icono">🗑️</div>
        <h3>¿Eliminar usuario?</h3>
        <p>Estás por eliminar a <strong id="modalNombre"></strong>. Esta acción no se puede deshacer.</p>
        <div class="modal-btns">
            <button class="btn-cancelar" onclick="cerrarModal()">Cancelar</button>
            <a id="modalLink" href="#" class="btn-confirmar-del">Sí, eliminar</a>
        </div>
    </div>
</div>

<header>
    <h1>🎓 SmartKids Assist</h1>
    <div class="header-right">
        <nav class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="estudiantes.php">Estudiantes</a>
            <a href="profesores.php" class="active">Profesores</a>
            <a href="asistencia.php">Asistencia</a>
            <a href="reporters.php">Reportes</a>
            <a href="notificaciones.php">Notificaciones</a>
        </nav>
        <?php
        $rol = $_SESSION['rol'] ?? 'profesor';
        $badge_labels = ['admin'=>'👑 ADMIN','profesor'=>'👩‍🏫 PROFESOR','auxiliar'=>'🧑‍💼 AUXILIAR','directora'=>'👀 DIRECTORA'];
        $badge_clases = ['admin'=>'badge-admin','profesor'=>'badge-profesor','auxiliar'=>'badge-auxiliar','directora'=>'badge-directora'];
        ?>
        <span class="badge-rol <?= $badge_clases[$rol] ?? 'badge-profesor' ?>"><?= $badge_labels[$rol] ?? '👩‍🏫 Profesor' ?></span>
                <span class="docente-info">👤 <?= htmlspecialchars($_SESSION['docente_nombre'] ?? '') ?></span>
        <a href="cerrar_sesion.php" class="btn-logout-nav">🚪 Cerrar sesión</a>
    </div>
</header>

<div class="contenedor">

    <?php if(isset($_GET['guardado'])): ?>
    <div class="alerta alerta-verde">✅ Usuario registrado correctamente.</div>
    <?php elseif(isset($_GET['eliminado'])): ?>
    <div class="alerta alerta-rojo">🗑️ Usuario eliminado.</div>
    <?php elseif(!empty($errores_validacion)): ?>
    <div class="alerta alerta-rojo">⚠️ <?= htmlspecialchars(implode(' ', $errores_validacion)) ?></div>
    <?php elseif(isset($error_dup) && $error_dup): ?>
    <div class="alerta alerta-naranja">⚠️ Ese correo ya está registrado. Usa uno diferente.</div>
    <?php endif; ?>

    <div class="top-bar">
        <h2>👩‍🏫 Gestión de Profesores, Auxiliares y Director/a</h2>
    </div>


    <div class="card">
        <div class="card-header">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
            <h3>Registrar nuevo usuario</h3>
        </div>
        <div class="form-body">
            <form method="POST">
                <div class="form-grid">
                    <div class="campo">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="solo-letras" placeholder="Ej: María" maxlength="60" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s'\-]{2,60}" title="Ingresa un nombre o apellido real. No se aceptan datos de prueba como xxx o asdf." required>
                    </div>
                    <div class="campo">
                        <label>Apellido</label>
                        <input type="text" name="apellido" class="solo-letras" placeholder="Ej: López" maxlength="60" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s'\-]{2,60}" title="Ingresa un nombre o apellido real. No se aceptan datos de prueba como xxx o asdf." required>
                    </div>
                    <div class="campo">
                        <label>Rol</label>
                        <select name="rol" id="selectRol" onchange="toggleSeccion()" required>
                            <option value="profesor">👩‍🏫 Profesor - asistencia y reportes de su grado</option>
                            <option value="auxiliar">🧑‍💼 Auxiliar - estudiantes, reportes y notificaciones</option>
                            <option value="directora" <?= $directora_existente > 0 ? 'disabled' : '' ?>>👀 Director/a - consulta general sin registrar asistencia</option>
                        </select>
                        <div class="permiso-rol" id="permisosRol"></div>
                    </div>
                    <div class="campo" id="campo-seccion">
                        <label>🎓 Grado asignado</label>
                        <select name="seccion_asignada" id="seccion_asignada" required>
                            <option value="">-- Sin grado --</option>
                            <?php foreach($grados as $g): ?>
                            <option value="<?= htmlspecialchars($g) ?>"><?= htmlspecialchars($g) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="campo campo-credencial">
                        <label>📧 Correo (para iniciar sesión)</label>
                        <input type="email" name="correo" placeholder="Ej: maria@smartkids.pe" pattern="[a-zA-Z0-9._%+\-]+@smartkids\.pe" title="El correo debe terminar en @smartkids.pe" autocomplete="off" required>
                    </div>
                    <div class="campo campo-credencial">
                        <label>🔑 Contraseña</label>
                        <input type="text" name="password" placeholder="Ej: Profe2025" minlength="6" maxlength="50" title="La contraseña debe tener entre 6 y 50 caracteres." autocomplete="new-password" required>
                    </div>
                    <div class="campo">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-azul" style="width:100%">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                            Registrar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <div class="card">
        <div class="card-header">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
            <h3>Usuarios registrados</h3>
        </div>
        <div class="tabla-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Rol</th>
                        <th>Grado asignado</th>
                        <th>Correo</th>
                        <th>Contraseña</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($lista && mysqli_num_rows($lista) > 0):
                    $i = 1;
                    while($u = mysqli_fetch_assoc($lista)):
                        $ini = strtoupper(substr($u['nombre'],0,1).substr($u['apellido'],0,1));
                        $es_dir = $u['rol'] === 'directora';
                        $es_aux = $u['rol'] === 'auxiliar';
                        $rol_badge = $es_dir ? 'badge-directora' : ($es_aux ? 'badge-auxiliar' : 'badge-profesor');
                        $rol_texto = $es_dir ? '👀 Directora' : ($es_aux ? '🧑‍💼 Auxiliar' : '👩‍🏫 Profesor');
                ?>
                <tr>
                    <td style="color:var(--subtexto);font-size:13px"><?= $i++ ?></td>
                    <td>
                        <span class="avatar <?= $es_dir ? 'avatar-dir' : 'avatar-prof' ?>"><?= $ini ?></span>
                        <strong><?= htmlspecialchars($u['apellido'].', '.$u['nombre']) ?></strong>
                    </td>
                    <td>
                        <span class="badge-rol <?= $rol_badge ?>">
                            <?= $rol_texto ?>
                        </span>
                    </td>
                    <td>
                        <?php if($u['seccion_asignada']): ?>
                            <span class="badge-grado">🎓 <?= htmlspecialchars($u['seccion_asignada']) ?></span>
                        <?php else: ?>
                            <span style="color:var(--subtexto);font-size:12px;font-style:italic">Sin grado</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-size:13px"><?= htmlspecialchars($u['correo']) ?></td>
                    <td>
                        <div class="credencial-wrap">
                            <span class="credencial-box" id="pwd-<?= $u['id'] ?>">••••••••</span>
                            <button class="btn-ojo" onclick="togglePwd(<?= $u['id'] ?>, '<?= addslashes(htmlspecialchars($u['password'])) ?>')" title="Ver contraseña">
                                <svg id="ico-<?= $u['id'] ?>" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </td>
                    <td>
                        <button class="btn-eliminar"
                            onclick="confirmarEliminar(<?= $u['id'] ?>, '<?= addslashes(htmlspecialchars($u['nombre'].' '.$u['apellido'])) ?>')">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                            Eliminar
                        </button>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="7"><div class="vacio">Aún no hay profesores registrados.</div></td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
const pwdVisible = {};
function togglePwd(id, pwd) {
    const box = document.getElementById('pwd-' + id);
    const ico = document.getElementById('ico-' + id);
    pwdVisible[id] = !pwdVisible[id];
    if (pwdVisible[id]) {
        box.textContent = pwd;
        box.classList.add('visible');

        ico.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
    } else {
        box.textContent = '••••••••';
        box.classList.remove('visible');

        ico.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }
}

const textosPermisos = {
    profesor: 'Profesor: registra asistencia y consulta reportes solo del grado asignado.',
    auxiliar: 'Auxiliar: registra estudiantes, consulta reportes y envía notificaciones. No registra asistencia.',
    directora: <?= $directora_existente > 0 ? json_encode('Solo se puede registrar un director. Ya existe un usuario con ese rol.') : json_encode('Director/a: consulta dashboard, estudiantes, historiales y reportes. No registra asistencia.') ?>
};

function toggleSeccion(){
    const rol = document.getElementById('selectRol').value;
    const campo = document.getElementById('campo-seccion');
    const selectSeccion = document.getElementById('seccion_asignada');
    const permisosRol = document.getElementById('permisosRol');
    const requiereGrado = rol === 'profesor';
    campo.style.opacity = requiereGrado ? '1' : '.3';
    campo.style.pointerEvents = requiereGrado ? 'auto' : 'none';
    selectSeccion.required = requiereGrado;
    permisosRol.innerHTML = '<strong>Permisos:</strong> ' + (textosPermisos[rol] || '');
    if (!requiereGrado) selectSeccion.value = '';
}

function textoPareceReal(valor) {
    const limpio = valor.trim().replace(/\s+/g, ' ');
    const compacto = limpio.toLowerCase().replace(/[^a-záéíóúñü]/g, '');
    if (!/^[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s'\-]{2,60}$/.test(limpio)) return false;
    if (!/[aeiouáéíóúü]/i.test(compacto)) return false;
    if (/([a-záéíóúñü])\1{2,}/i.test(compacto)) return false;
    if (/(xxx|asdf|qwer|zxcv|test|prueba|nombre|apellido|asd|aaaa|bbbb|cccc)/i.test(compacto)) return false;
    return true;
}

document.querySelectorAll('.solo-letras').forEach(input => {
    input.addEventListener('input', () => {
        input.value = input.value.replace(/[0-9]/g, '').replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñÜü\s'\-]/g, '');
        if (input.value.trim() && !textoPareceReal(input.value)) {
            input.setCustomValidity('Ingresa un dato real. No uses texto de prueba como xxx o asdf.');
        } else {
            input.setCustomValidity('');
        }
    });
});

const correoSmartkids = document.querySelector('input[name="correo"]');
if (correoSmartkids) {
    correoSmartkids.addEventListener('input', () => {
        correoSmartkids.value = correoSmartkids.value.toLowerCase().trim();
        if (correoSmartkids.value && !/^[a-zA-Z0-9._%+\-]+@smartkids\.pe$/.test(correoSmartkids.value)) {
            correoSmartkids.setCustomValidity('Usa un correo institucional terminado en @smartkids.pe');
        } else {
            correoSmartkids.setCustomValidity('');
        }
    });
}

toggleSeccion();

function confirmarEliminar(id, nombre){
    document.getElementById('modalNombre').textContent = nombre;
    document.getElementById('modalLink').href = 'profesores.php?eliminar=' + id;
    document.getElementById('modalEliminar').classList.add('activo');
}
function cerrarModal(){
    document.getElementById('modalEliminar').classList.remove('activo');
}
document.getElementById('modalEliminar').addEventListener('click', function(e){
    if(e.target === this) cerrarModal();
});
</script>
</body>
</html>
