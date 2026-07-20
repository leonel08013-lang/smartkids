<?php
require_once("auth.php");
include("conexion.php");

$rol = $_SESSION['rol'] ?? 'profesor';
$seccion_prof = $_SESSION['seccion_asignada'] ?? '';


if(isset($_GET['eliminar'])){
    if(!es_admin()){
        header("Location: dashboard.php?error=permiso");
        exit();
    }
    $id_del = intval($_GET['eliminar']);
    $s1 = $conexion->prepare("DELETE FROM asistencia WHERE id_estudiante = ?");
    $s1->bind_param("i", $id_del);
    $s1->execute(); $s1->close();
    $s2 = $conexion->prepare("DELETE FROM estudiantes WHERE id = ?");
    $s2->bind_param("i", $id_del);
    $s2->execute(); $s2->close();

    $grado_redirect = $_SESSION['ultimo_grado_estudiantes'] ?? '';
    header("Location: estudiantes.php?eliminado=1" . ($grado_redirect ? "&grado=".urlencode($grado_redirect) : ""));
    exit();
}


$grados_disponibles = ['Inicial 3 años', 'Inicial 4 años', 'Inicial 5 años'];


if(isset($_GET['grado']) && in_array(trim($_GET['grado']), $grados_disponibles)){
    $_SESSION['ultimo_grado_estudiantes'] = trim($_GET['grado']);
}


$grado_sel = trim($_GET['grado'] ?? $_SESSION['ultimo_grado_estudiantes'] ?? '');
if($grado_sel && !in_array($grado_sel, $grados_disponibles)) $grado_sel = '';


if(isset($_GET['cambiar_grado'])){
    unset($_SESSION['ultimo_grado_estudiantes']);
    header("Location: estudiantes.php");
    exit();
}

if($grado_sel){
    $stmt_e = $conexion->prepare("SELECT * FROM estudiantes WHERE grado = ? ORDER BY apellido, nombre");
    $stmt_e->bind_param("s", $grado_sel);
    $stmt_e->execute();
    $resultado = $stmt_e->get_result();
    $stmt_e->close();
} else {
    $resultado = null;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Estudiantes - SmartKids Assist</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --azul: #2563eb; --azul-dark: #1d4ed8;
            --verde: #10b981; --verde-dark: #059669;
            --rojo: #ef4444; --rojo-dark: #dc2626;
            --gris-bg: #f0f4ff;
            --blanco: #ffffff; --texto: #1e293b; --subtexto: #64748b;
        }
        body { font-family: 'Nunito', sans-serif; background: var(--gris-bg); color: var(--texto); }

        header { background: var(--azul); padding: 14px 32px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(37,99,235,.35); flex-wrap: wrap; gap: 10px; }
        header h1 { color: #fff; font-size: 20px; font-weight: 800; letter-spacing: .5px; white-space: nowrap; }
        .header-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .nav-links { display: flex; gap: 6px; flex-wrap: wrap; }
        .nav-links a { color: rgba(255,255,255,.85); text-decoration: none; font-size: 13px; font-weight: 600; padding: 6px 12px; border-radius: 6px; transition: background .2s; white-space: nowrap; }
        .nav-links a:hover { background: rgba(255,255,255,.15); color: #fff; }
        .nav-links a.active { background: rgba(255,255,255,.2); color: #fff; }
        .btn-logout-nav { background: rgba(255,255,255,.15); color: #fff; border: 1px solid rgba(255,255,255,.3); padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 700; text-decoration: none; white-space: nowrap; transition: background .2s; }
        .btn-logout-nav:hover { background: rgba(239,68,68,.5); border-color: transparent; }
        .badge-rol { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px; }
        .badge-admin     { background: #fef08a; color: #78350f; border: 1.5px solid #fbbf24; }
        .badge-profesor  { background: rgba(255,255,255,.15); color: #fff; border: 1.5px solid rgba(255,255,255,.3); }
        .badge-directora { background: #ede9fe; color: #5b21b6; border: 1.5px solid #c4b5fd; }
        .badge-auxiliar { background: #cffafe; color: #155e75; border: 1.5px solid #67e8f9; }
        .docente-info { color: rgba(255,255,255,.75); font-size: 12px; font-weight: 600; white-space: nowrap; }

        .contenedor { max-width: 1100px; margin: 32px auto; padding: 0 24px 60px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
        .top-bar h2 { font-size: 22px; font-weight: 800; }

        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; border: none; text-decoration: none; transition: transform .15s, box-shadow .15s, background .2s; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,.15); }
        .btn-azul  { background: var(--azul); color: #fff; }
        .btn-azul:hover { background: var(--azul-dark); }
        .btn-verde { background: var(--verde); color: #fff; }
        .btn-verde:hover { background: var(--verde-dark); }

        .card { background: var(--blanco); border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,.08); overflow: hidden; }

        .form-registro { padding: 28px 32px; border-bottom: 2px solid #f0f4ff; }
        .form-registro h3 { font-size: 16px; font-weight: 800; color: var(--azul); margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; align-items: end; }
        .campo label { display: block; font-size: 12px; font-weight: 700; color: var(--subtexto); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px; }
        .campo input, .campo select { width: 100%; padding: 10px 14px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 14px; font-family: 'Nunito', sans-serif; color: var(--texto); transition: border-color .2s; outline: none; }
        .campo input:focus, .campo select:focus { border-color: var(--azul); }
        .campo-whatsapp label { color: #15803d; }
        .campo-whatsapp input { border-color: #86efac; }
        .campo-whatsapp input:focus { border-color: var(--verde); box-shadow: 0 0 0 3px rgba(16,185,129,.1); }
        .wa-hint { font-size: 11px; color: var(--subtexto); margin-top: 4px; }

        .tabla-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f8faff; }
        thead th { padding: 14px 18px; text-align: left; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .7px; color: var(--subtexto); border-bottom: 2px solid #e2e8f0; }
        tbody tr { border-bottom: 1px solid #f1f5f9; transition: background .15s; }
        tbody tr:hover { background: #f8faff; }
        tbody td { padding: 13px 18px; font-size: 14px; }

        .avatar { width: 36px; height: 36px; background: linear-gradient(135deg, #dbeafe, #93c5fd); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px; color: #1d4ed8; margin-right: 8px; vertical-align: middle; }
        .nombre-completo { font-weight: 700; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .badge-grado { background: #ede9fe; color: #6d28d9; }

        .btn-wa { display: inline-flex; align-items: center; gap: 5px; padding: 5px 11px; background: #dcfce7; color: #15803d; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none; transition: background .2s; }
        .btn-wa:hover { background: #bbf7d0; }
        .btn-wa-none { font-size: 12px; color: #cbd5e1; font-style: italic; }

        .acciones-td { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }

        .btn-asistencia { display: inline-flex; align-items: center; gap: 6px; padding: 7px 13px; background: linear-gradient(135deg, var(--verde), var(--verde-dark)); color: #fff; border: none; border-radius: 8px; font-size: 12px; font-weight: 700; font-family: 'Nunito', sans-serif; cursor: pointer; text-decoration: none; transition: transform .15s, box-shadow .15s; }
        .btn-asistencia:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(16,185,129,.4); }

        .btn-editar { display: inline-flex; align-items: center; gap: 5px; padding: 7px 13px; background: #dbeafe; color: #1d4ed8; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none; transition: background .2s, transform .15s; }
        .btn-editar:hover { background: #bfdbfe; transform: translateY(-1px); }

        .btn-historial { display: inline-flex; align-items: center; gap: 5px; padding: 7px 13px; background: #f3e8ff; color: #7c3aed; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none; transition: background .2s, transform .15s; }
        .btn-historial:hover { background: #e9d5ff; transform: translateY(-1px); }

        .btn-eliminar { display: inline-flex; align-items: center; gap: 5px; padding: 7px 13px; background: #fee2e2; color: var(--rojo-dark); border: none; border-radius: 8px; font-size: 12px; font-weight: 700; font-family: 'Nunito', sans-serif; cursor: pointer; text-decoration: none; transition: background .2s, transform .15s, box-shadow .15s; }
        .btn-eliminar:hover { background: var(--rojo); color: #fff; transform: translateY(-1px); box-shadow: 0 4px 10px rgba(239,68,68,.35); }

        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 1000; align-items: center; justify-content: center; }
        .modal-overlay.activo { display: flex; }
        .modal { background: #fff; border-radius: 16px; padding: 32px 36px; max-width: 420px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,.2); text-align: center; animation: popIn .2s ease; }
        @keyframes popIn { from { transform: scale(.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .modal-icono { font-size: 48px; margin-bottom: 12px; }
        .modal h3 { font-size: 18px; font-weight: 800; margin-bottom: 8px; }
        .modal p { font-size: 14px; color: var(--subtexto); line-height: 1.5; margin-bottom: 24px; }
        .modal p strong { color: var(--texto); }
        .modal-btns { display: flex; gap: 12px; justify-content: center; }
        .modal-btns a, .modal-btns button { padding: 10px 24px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; text-decoration: none; border: none; font-family: 'Nunito', sans-serif; transition: background .2s, transform .15s; }
        .modal-btns a:hover, .modal-btns button:hover { transform: translateY(-1px); }
        .btn-cancelar { background: #e2e8f0; color: var(--texto); }
        .btn-cancelar:hover { background: #cbd5e1; }
        .btn-confirmar-del { background: var(--rojo); color: #fff; }
        .btn-confirmar-del:hover { background: var(--rojo-dark); }

        .vacio { text-align: center; padding: 60px 20px; color: var(--subtexto); }
        .vacio p { font-size: 15px; font-weight: 600; margin-top: 12px; }

        .alerta { background: #dcfce7; border: 1.5px solid #86efac; color: #15803d; padding: 12px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
        .alerta-rojo { background: #fee2e2; border-color: #fca5a5; color: #991b1b; }

        .selector-grado-wrap { background: var(--blanco); border-radius: 20px; box-shadow: 0 4px 24px rgba(37,99,235,.10); padding: 52px 40px; text-align: center; margin-bottom: 28px; }
        .selector-grado-wrap .icono-gran { font-size: 56px; margin-bottom: 16px; }
        .selector-grado-wrap h2 { font-size: 22px; font-weight: 800; margin-bottom: 8px; }
        .selector-grado-wrap p { font-size: 14px; color: var(--subtexto); margin-bottom: 36px; }
        .grados-grid { display: flex; gap: 18px; justify-content: center; flex-wrap: wrap; }
        .grado-card { display: flex; flex-direction: column; align-items: center; gap: 10px; padding: 28px 36px; border-radius: 16px; cursor: pointer; border: 2.5px solid #e2e8f0; background: #f8faff; text-decoration: none; color: var(--texto); font-weight: 800; font-size: 15px; transition: border-color .2s, background .2s, transform .2s, box-shadow .2s; min-width: 160px; }
        .grado-card:hover { border-color: var(--azul); background: #eff6ff; transform: translateY(-3px); box-shadow: 0 8px 24px rgba(37,99,235,.15); }
        .grado-card .emoji { font-size: 36px; }
        .grado-card .count { font-size: 11px; font-weight: 700; color: var(--subtexto); background: #e2e8f0; padding: 2px 10px; border-radius: 20px; margin-top: 4px; }

        .grado-activo-bar { display: flex; align-items: center; justify-content: space-between; background: #dbeafe; border: 1.5px solid #93c5fd; border-radius: 12px; padding: 12px 20px; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
        .grado-activo-bar span { font-weight: 800; color: var(--azul-dark); font-size: 15px; }
        .grado-activo-bar a { font-size: 13px; font-weight: 700; color: var(--subtexto); text-decoration: none; padding: 5px 12px; background: rgba(255,255,255,.7); border-radius: 6px; border: 1px solid #cbd5e1; transition: background .2s; }
        .grado-activo-bar a:hover { background: #fff; }
    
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
        <h3>¿Eliminar estudiante?</h3>
        <p>Estás por eliminar a <strong id="modalNombre"></strong>. Esta acción también borrará sus registros de asistencia y <strong>no se puede deshacer</strong>.</p>
        <div class="modal-btns">
            <button class="btn-cancelar" onclick="cerrarModal()">Cancelar</button>
            <a id="modalConfirmarLink" href="#" class="btn-confirmar-del">Sí, eliminar</a>
        </div>
    </div>
</div>

<header>
    <h1>🎓 SmartKids Assist</h1>
    <div class="header-right">
        <nav class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="estudiantes.php" class="active">Estudiantes</a>
            <?php if($rol === 'admin'): ?>
            <a href="profesores.php">Profesores</a>
            <?php endif; ?>
            <?php if($rol !== 'auxiliar' && $rol !== 'directora'): ?>
            <a href="asistencia.php">Asistencia</a>
            <?php endif; ?>
            <a href="reporters.php">Reportes</a>
            <?php if($rol !== 'directora'): ?>
            <a href="notificaciones.php">Notificaciones</a>
            <?php endif; ?>
        </nav>
        <?php
        $badge_labels = ['admin'=>'👑 ADMIN','profesor'=>'👩‍🏫 PROFESOR','auxiliar'=>'🧑‍💼 AUXILIAR','directora'=>'👀 DIRECTORA'];
        $badge_clases = ['admin'=>'badge-admin','profesor'=>'badge-profesor','auxiliar'=>'badge-auxiliar','directora'=>'badge-directora'];
        ?>
        <span class="badge-rol <?= $badge_clases[$rol] ?? 'badge-profesor' ?>"><?= $badge_labels[$rol] ?? '' ?></span>
        <span class="docente-info">👤 <?= htmlspecialchars($_SESSION['docente_nombre'] ?? '') ?></span>
        <a href="cerrar_sesion.php" class="btn-logout-nav">🚪 Cerrar sesión</a>
    </div>
</header>

<div class="contenedor">

    <?php
    $errores_estudiante = [
        'nombre'   => 'El nombre solo debe contener letras, espacios, tildes, ñ, guion o apóstrofe. No se permiten números.',
        'apellido' => 'El apellido solo debe contener letras, espacios, tildes, ñ, guion o apóstrofe. No se permiten números.',
        'edad'     => 'La edad debe estar entre 3 y 6 años.',
        'grado'    => 'Debes seleccionar un grado válido.',
        'whatsapp' => 'El WhatsApp debe empezar con 9 y tener exactamente 9 dígitos (ej: 987654321).'
    ];
    $error_codigo = $_GET['error_validacion'] ?? '';
    ?>
    <?php if(isset($_GET['guardado'])): ?>
    <div class="alerta">✅ Estudiante registrado correctamente.</div>
    <?php elseif(isset($_GET['eliminado'])): ?>
    <div class="alerta alerta-rojo">🗑️ Estudiante eliminado correctamente.</div>
    <?php elseif($error_codigo && isset($errores_estudiante[$error_codigo])): ?>
    <div class="alerta alerta-rojo">⚠️ <?= htmlspecialchars($errores_estudiante[$error_codigo]) ?></div>
    <?php endif; ?>

    <div class="top-bar">
        <h2>👧 Gestión de Estudiantes</h2>
    </div>

    <?php
    $conteos = [];
    foreach($grados_disponibles as $g){
        $sq = $conexion->prepare("SELECT COUNT(*) as total FROM estudiantes WHERE grado = ?");
        $sq->bind_param("s", $g);
        $sq->execute();
        $conteos[$g] = $sq->get_result()->fetch_assoc()['total'];
        $sq->close();
    }
    $emojis_grado = ['Inicial 3 años' => '🐣', 'Inicial 4 años' => '🌱', 'Inicial 5 años' => '⭐'];
    ?>

    <?php if(!$grado_sel): ?>

    <div class="selector-grado-wrap">
        <div class="icono-gran">🏫</div>
        <h2>Selecciona el Grado</h2>
        <p>Elige el grado con el que quieres trabajar para ver y registrar estudiantes.</p>
        <div class="grados-grid">
            <?php foreach($grados_disponibles as $g): ?>
            <a href="estudiantes.php?grado=<?= urlencode($g) ?>" class="grado-card">
                <span class="emoji"><?= $emojis_grado[$g] ?></span>
                <?= htmlspecialchars($g) ?>
                <span class="count"><?= $conteos[$g] ?> alumno<?= $conteos[$g] !== 1 ? 's' : '' ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php else: ?>


    <div class="grado-activo-bar">
        <span><?= $emojis_grado[$grado_sel] ?> <?= htmlspecialchars($grado_sel) ?> &nbsp;·&nbsp; <?= $conteos[$grado_sel] ?> alumno<?= $conteos[$grado_sel] !== 1 ? 's' : '' ?></span>
        <a href="estudiantes.php?cambiar_grado=1">← Cambiar grado</a>
    </div>

    <div class="card">

        <?php if($rol === 'admin' || $rol === 'auxiliar'): ?>
        <div class="form-registro" id="form-registro">
            <h3>
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                Registrar Nuevo Estudiante — <?= htmlspecialchars($grado_sel) ?>
            </h3>
            <form action="guardar_estudiante.php" method="POST">
                <input type="hidden" name="grado" value="<?= htmlspecialchars($grado_sel) ?>">
                <input type="hidden" name="redirect_grado" value="<?= htmlspecialchars($grado_sel) ?>">
                <div class="form-grid">
                    <div class="campo">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="solo-letras" placeholder="Ej: María" maxlength="60" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s'\-]{2,60}" title="Solo letras, espacios, tildes, ñ, guion o apóstrofe. No números." required>
                    </div>
                    <div class="campo">
                        <label>Apellido</label>
                        <input type="text" name="apellido" class="solo-letras" placeholder="Ej: García" maxlength="60" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s'\-]{2,60}" title="Solo letras, espacios, tildes, ñ, guion o apóstrofe. No números." required>
                    </div>
                    <div class="campo">
                        <label>Edad</label>
                        <input type="number" name="edad" min="3" max="6" step="1" placeholder="3-6" required>
                    </div>
                    <div class="campo">
                        <label>Grado</label>
                        <input type="text" value="<?= htmlspecialchars($grado_sel) ?>" disabled style="background:#f1f5f9;color:var(--subtexto);cursor:not-allowed;">
                    </div>
                    <div class="campo campo-whatsapp" style="min-width:180px">
                        <label>📱 WhatsApp del Padre/Madre</label>
                        <input type="tel" name="whatsapp_padre" inputmode="numeric" placeholder="Ej: 987654321" pattern="9[0-9]{8}" maxlength="9" title="Debe empezar con 9 y tener exactamente 9 dígitos.">
                        <p class="wa-hint">9 dígitos, debe empezar con 9. Ej: 987654321</p>
                    </div>
                    <div class="campo">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-azul" style="width:100%">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                            Guardar
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <div class="tabla-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Estudiante</th>
                        <th>Edad</th>
                        <th>Grado</th>
                        <th>WhatsApp Padre</th>
                        <?php if($rol === 'admin' || $rol === 'auxiliar'): ?><th>Acciones</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php if($resultado && mysqli_num_rows($resultado) > 0):
                    $i = 1;
                    while($fila = mysqli_fetch_assoc($resultado)):
                        $iniciales = strtoupper(substr($fila['nombre'],0,1) . substr($fila['apellido'],0,1));
                        $wa = $fila['whatsapp_padre'] ?? '';
                        $nombre_completo = htmlspecialchars($fila['nombre'] . ' ' . $fila['apellido']);

                        $wa_num = $wa ? (str_starts_with($wa,'51') ? $wa : '51'.$wa) : '';
                ?>
                <tr>
                    <td style="color:var(--subtexto);font-size:13px"><?= $i++ ?></td>
                    <td>
                        <span class="avatar"><?= $iniciales ?></span>
                        <span class="nombre-completo"><?= htmlspecialchars($fila['apellido'] . ', ' . $fila['nombre']) ?></span>
                    </td>
                    <td><?= $fila['edad'] ?> años</td>
                    <td><span class="badge badge-grado"><?= htmlspecialchars($fila['grado']) ?></span></td>
                    <td>
                        <?php if($wa): ?>
                            <a href="https://wa.me/<?= $wa_num ?>" target="_blank" class="btn-wa">
                                💬 <?= htmlspecialchars($wa) ?>
                            </a>
                        <?php else: ?>
                            <span class="btn-wa-none">Sin número</span>
                        <?php endif; ?>
                    </td>
                    <?php if($rol === 'admin' || $rol === 'auxiliar'): ?>
                    <td>
                        <div class="acciones-td">
                            <a href="historial_alumno.php?id=<?= $fila['id'] ?>&volver_grado=<?= urlencode($grado_sel) ?>" class="btn-historial">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                Historial
                            </a>
                            <a href="editar_estudiante.php?id=<?= $fila['id'] ?>&volver_grado=<?= urlencode($grado_sel) ?>" class="btn-editar">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                Editar
                            </a>
                            <?php if($rol !== 'auxiliar'): ?>
                            <a href="asistencia.php?grado=<?= urlencode($grado_sel) ?>" class="btn-asistencia">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
                                Asistencia
                            </a>
                            <?php endif; ?>
                            <?php if($rol === 'admin'): ?>
                            <button class="btn-eliminar"
                                onclick="confirmarEliminar(<?= $fila['id'] ?>, '<?= addslashes($nombre_completo) ?>')">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                                Eliminar
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="<?= ($rol === 'admin' || $rol === 'auxiliar') ? '6' : '5' ?>">
                    <div class="vacio">
                        <svg width="60" height="60" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                        <p>Aún no hay estudiantes registrados en este grado.</p>
                    </div>
                </td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
    <?php endif; ?>

</div>

<script>
document.querySelectorAll('.solo-letras').forEach(input => {
    input.addEventListener('input', () => {
        input.value = input.value.replace(/[0-9]/g, '').replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñÜü\s'\-]/g, '');
    });
});

const whatsappInput = document.querySelector('input[name="whatsapp_padre"]');
if (whatsappInput) {
    whatsappInput.addEventListener('input', () => {
        let val = whatsappInput.value.replace(/[^0-9]/g, '').slice(0, 9);
        if (val.length > 0 && val[0] !== '9') val = '9' + val.slice(1);
        whatsappInput.value = val;
    });
}

function confirmarEliminar(id, nombre) {
    document.getElementById('modalNombre').textContent = nombre;
    document.getElementById('modalConfirmarLink').href = 'estudiantes.php?eliminar=' + id;
    document.getElementById('modalEliminar').classList.add('activo');
}
function cerrarModal() {
    document.getElementById('modalEliminar').classList.remove('activo');
}
document.getElementById('modalEliminar').addEventListener('click', function(e) {
    if(e.target === this) cerrarModal();
});
</script>

</body>
</html>
