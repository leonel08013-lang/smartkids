<?php
require_once("auth.php");
include("conexion.php");

$rol = $_SESSION['rol'] ?? 'profesor';
$seccion_prof = $_SESSION['seccion_asignada'] ?? '';

$fecha_hoy = date('Y-m-d');
$fecha_sel  = isset($_GET['fecha']) ? $_GET['fecha'] : $fecha_hoy;
$grado_sel  = isset($_GET['grado']) ? $conexion->real_escape_string($_GET['grado']) : '';


if($rol === 'profesor' && $seccion_prof){
    $grado_sel = $seccion_prof;
}


$grados_disponibles = ['Inicial 3 años', 'Inicial 4 años', 'Inicial 5 años'];


$where_grado = $grado_sel ? "AND e.grado='$grado_sel'" : "";
$sql_ausentes = "
    SELECT e.id, e.nombre, e.apellido, e.grado, e.whatsapp_padre,
           a.estado, a.fecha
    FROM estudiantes e
    INNER JOIN asistencia a ON a.id_estudiante = e.id
    WHERE a.fecha = '$fecha_sel'
      AND a.estado IN ('ausente', 'tardanza')
      AND e.whatsapp_padre IS NOT NULL
      AND e.whatsapp_padre != ''
      $where_grado
    ORDER BY e.apellido, e.nombre
";
$res_ausentes = mysqli_query($conexion, $sql_ausentes);
$ausentes = [];
while($f = mysqli_fetch_assoc($res_ausentes)) $ausentes[] = $f;


$sql_sin_wa = "
    SELECT e.id, e.nombre, e.apellido, e.grado, a.estado
    FROM estudiantes e
    INNER JOIN asistencia a ON a.id_estudiante = e.id
    WHERE a.fecha = '$fecha_sel'
      AND a.estado IN ('ausente','tardanza')
      AND (e.whatsapp_padre IS NULL OR e.whatsapp_padre = '')
      $where_grado
    ORDER BY e.apellido, e.nombre
";
$res_sin_wa = mysqli_query($conexion, $sql_sin_wa);
$sin_wa = [];
while($f = mysqli_fetch_assoc($res_sin_wa)) $sin_wa[] = $f;

$ausentes_dia = count($ausentes) + count($sin_wa);
$con_wa = count($ausentes);


$meses_es = ['','enero','febrero','marzo','abril','mayo','junio',
             'julio','agosto','septiembre','octubre','noviembre','diciembre'];
$partes = explode('-', $fecha_sel);
$fecha_legible = intval($partes[2]) . ' de ' . $meses_es[intval($partes[1])] . ' de ' . $partes[0];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificaciones - SmartKids Assist</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --azul: #2563eb; --azul-dark: #1d4ed8;
            --verde: #10b981; --verde-dark: #059669;
            --rojo: #ef4444; --amarillo: #f59e0b;
            --morado: #8b5cf6;
            --wa: #25d366; --wa-dark: #128c4a;
            --gris-bg: #f0f4ff; --blanco: #ffffff;
            --texto: #1e293b; --subtexto: #64748b;
        }
        body { font-family: 'Nunito', sans-serif; background: var(--gris-bg); color: var(--texto); }

        header { background: var(--azul); padding: 14px 32px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(37,99,235,.35); flex-wrap: wrap; gap: 10px; }
        header h1 { color: #fff; font-size: 20px; font-weight: 800; white-space: nowrap; }
        .header-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .nav-links { display: flex; gap: 6px; flex-wrap: wrap; }
        .nav-links a { color: rgba(255,255,255,.85); text-decoration: none; font-size: 13px; font-weight: 600; padding: 6px 12px; border-radius: 6px; transition: background .2s; white-space: nowrap; }
        .nav-links a:hover { background: rgba(255,255,255,.15); }
        .nav-links a.active { background: rgba(255,255,255,.2); }
        .badge-rol { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px; }
        .badge-admin     { background: #fef08a; color: #78350f; border: 1.5px solid #fbbf24; }
        .badge-profesor  { background: rgba(255,255,255,.15); color: #fff; border: 1.5px solid rgba(255,255,255,.3); }
        .badge-directora { background: #ede9fe; color: #5b21b6; border: 1.5px solid #c4b5fd; }
        .badge-auxiliar { background: #cffafe; color: #155e75; border: 1.5px solid #67e8f9; }
        .docente-info { color: rgba(255,255,255,.75); font-size: 12px; font-weight: 600; white-space: nowrap; }
        .btn-logout-nav { background: rgba(255,255,255,.15); color: #fff; border: 1px solid rgba(255,255,255,.3); padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 700; text-decoration: none; transition: background .2s; }
        .btn-logout-nav:hover { background: rgba(239,68,68,.5); border-color: transparent; }

        .contenedor { max-width: 1100px; margin: 32px auto; padding: 0 24px 60px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
        .top-bar h2 { font-size: 22px; font-weight: 800; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; margin-bottom: 24px; }
        .stat-card { background: var(--blanco); border-radius: 14px; padding: 18px 20px; box-shadow: 0 2px 10px rgba(0,0,0,.07); display: flex; align-items: center; gap: 14px; }
        .stat-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
        .stat-icon.rojo    { background: #fee2e2; }
        .stat-icon.amarillo{ background: #fef3c7; }
        .stat-icon.wa      { background: #dcfce7; }
        .stat-num { font-size: 24px; font-weight: 800; line-height: 1; }
        .stat-etq { font-size: 12px; font-weight: 700; color: var(--subtexto); text-transform: uppercase; letter-spacing: .5px; margin-top: 3px; }
        .stat-num.rojo { color: var(--rojo); }
        .stat-num.wa   { color: var(--wa-dark); }
        .stat-num.amarillo { color: var(--amarillo); }

        .filtros { background: var(--blanco); border-radius: 14px; padding: 18px 24px; box-shadow: 0 2px 10px rgba(0,0,0,.07); display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 24px; }
        .filtro-campo { display: flex; flex-direction: column; gap: 5px; }
        .filtro-campo label { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px; color: var(--subtexto); }
        .filtro-campo select,
        .filtro-campo input[type=date] { padding: 9px 14px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 14px; font-family: 'Nunito', sans-serif; outline: none; color: var(--texto); transition: border-color .2s; }
        .filtro-campo select:focus,
        .filtro-campo input:focus { border-color: var(--azul); }
        .filtro-grado-pill { display: flex; align-items: center; gap: 8px; background: #ede9fe; color: #6d28d9; border-radius: 10px; padding: 9px 18px; font-weight: 800; font-size: 14px; }

        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; border: none; text-decoration: none; transition: transform .15s, box-shadow .15s, background .2s; font-family: 'Nunito', sans-serif; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,.15); }
        .btn-azul { background: var(--azul); color: #fff; }
        .btn-azul:hover { background: var(--azul-dark); }

        .info-box { background: #eff6ff; border: 1.5px solid #bfdbfe; border-radius: 12px; padding: 14px 20px; font-size: 14px; color: #1e40af; font-weight: 600; margin-bottom: 24px; display: flex; align-items: flex-start; gap: 10px; line-height: 1.5; }

        .card { background: var(--blanco); border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,.08); overflow: hidden; margin-bottom: 24px; }
        .card-header { padding: 16px 24px; border-bottom: 1.5px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; }
        .card-header h3 { font-size: 15px; font-weight: 800; }
        .badge-count { background: var(--rojo); color: #fff; padding: 2px 9px; border-radius: 20px; font-size: 12px; font-weight: 800; margin-left: 8px; }
        .badge-count-warn { background: var(--amarillo); }

        .tabla-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f8faff; }
        thead th { padding: 12px 18px; text-align: left; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .7px; color: var(--subtexto); border-bottom: 2px solid #e2e8f0; }
        tbody tr { border-bottom: 1px solid #f1f5f9; transition: background .15s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f8faff; }
        tbody td { padding: 13px 18px; font-size: 14px; }

        .avatar { width: 34px; height: 34px; background: linear-gradient(135deg, #fee2e2, #fca5a5); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px; color: #b91c1c; margin-right: 8px; vertical-align: middle; }

        .estado-ausente  { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; background: #fee2e2; color: #b91c1c; }
        .estado-tardanza { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; background: #fef3c7; color: #92400e; }
        .badge-grado { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; background: #ede9fe; color: #6d28d9; }

        .btn-wa-notif { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; background: var(--wa); color: #fff; border: none; border-radius: 8px; font-size: 13px; font-weight: 800; text-decoration: none; font-family: 'Nunito', sans-serif; cursor: pointer; transition: background .2s, transform .15s, box-shadow .15s; white-space: nowrap; }
        .btn-wa-notif:hover { background: var(--wa-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,211,102,.4); }

        .vacio { text-align: center; padding: 50px 20px; color: var(--subtexto); }
        .vacio .emoji { font-size: 48px; margin-bottom: 12px; }
        .vacio p { font-size: 15px; font-weight: 700; }
        .vacio small { font-size: 13px; font-weight: 400; }

        .alerta-warn { background: #fffbeb; border: 1.5px solid #fcd34d; color: #92400e; padding: 12px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; margin: 16px 24px 0; display: flex; align-items: center; gap: 8px; }
        .sin-wa-list { padding: 0 24px 20px; }
        .sin-wa-item { display: flex; align-items: center; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .sin-wa-item:last-child { border-bottom: none; }
        .sin-wa-nombre { font-weight: 700; }
        .btn-agregar-wa { background: #f1f5f9; color: var(--azul); border: none; padding: 6px 14px; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none; font-family: 'Nunito', sans-serif; transition: background .2s; }
        .btn-agregar-wa:hover { background: #dbeafe; }


        .aviso-sin-asistencia { background: #f0f9ff; border: 1.5px solid #bae6fd; color: #0c4a6e; border-radius: 12px; padding: 16px 22px; margin-bottom: 24px; font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 10px; }
    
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

<header>
    <h1>🎓 SmartKids Assist</h1>
    <div class="header-right">
        <nav class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <?php if($rol === 'admin' || $rol === 'auxiliar' || $rol === 'directora'): ?>
                <a href="estudiantes.php">Estudiantes</a>
            <?php endif; ?>
            <?php if($rol === 'admin'): ?>
                <a href="profesores.php">Profesores</a>
            <?php endif; ?>
            <?php if($rol !== 'auxiliar' && $rol !== 'directora'): ?>
                <a href="asistencia.php">Asistencia</a>
            <?php endif; ?>
            <a href="reporters.php">Reportes</a>
            <a href="notificaciones.php" class="active">Notificaciones</a>
        </nav>
        <?php
        $badge_labels = ['admin'=>'👑 ADMIN','profesor'=>'👩‍🏫 PROFESOR','auxiliar'=>'🧑‍💼 AUXILIAR','directora'=>'👀 DIRECTORA'];
        $badge_clases = ['admin'=>'badge-admin','profesor'=>'badge-profesor','auxiliar'=>'badge-auxiliar','directora'=>'badge-directora'];
        ?>
        <span class="badge-rol <?= $badge_clases[$rol] ?? 'badge-profesor' ?>"><?= $badge_labels[$rol] ?? '👩‍🏫 Profesor' ?></span>
        <span class="docente-info">👤 <?= htmlspecialchars($_SESSION['docente_nombre'] ?? 'Docente') ?></span>
        <a href="cerrar_sesion.php" class="btn-logout-nav">🚪 Cerrar sesión</a>
    </div>
</header>

<div class="contenedor">

    <div class="top-bar">
        <h2>🔔 Notificaciones a Padres</h2>
    </div>

    <div class="info-box">
        ℹ️ Aquí puedes enviar mensajes de WhatsApp a los padres de los alumnos que estuvieron <strong>ausentes o con tardanza</strong> en la fecha seleccionada. Al hacer clic en el botón verde, se abre WhatsApp con el mensaje ya redactado — solo debes enviarlo.
    </div>


    <form method="GET" action="notificaciones.php">
        <div class="filtros">
            <div class="filtro-campo">
                <label>Fecha</label>
                <input type="date" name="fecha" value="<?= htmlspecialchars($fecha_sel) ?>" max="<?= $fecha_hoy ?>">
            </div>

            <?php if($rol !== 'profesor'): ?>
            <div class="filtro-campo">
                <label>Grado</label>
                <select name="grado">
                    <option value="">Todos los grados</option>
                    <?php foreach($grados_disponibles as $g): ?>
                    <option value="<?= htmlspecialchars($g) ?>" <?= $grado_sel===$g ? 'selected':'' ?>><?= htmlspecialchars($g) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php else: ?>
            <div class="filtro-campo">
                <label>Grado</label>
                <div class="filtro-grado-pill">🎓 <?= htmlspecialchars($seccion_prof ?: 'Sin grado') ?></div>
                <input type="hidden" name="grado" value="<?= htmlspecialchars($seccion_prof) ?>">
            </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-azul">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                Buscar
            </button>
        </div>
    </form>


    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon rojo">❌</div>
            <div>
                <div class="stat-num rojo"><?= $ausentes_dia ?></div>
                <div class="stat-etq">Ausentes / Tardanzas</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon wa">💬</div>
            <div>
                <div class="stat-num wa"><?= $con_wa ?></div>
                <div class="stat-etq">Con WhatsApp</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amarillo">⚠️</div>
            <div>
                <div class="stat-num amarillo"><?= count($sin_wa) ?></div>
                <div class="stat-etq">Sin número registrado</div>
            </div>
        </div>
    </div>

    <?php if($ausentes_dia === 0): ?>
    <div class="aviso-sin-asistencia">
        📋 No hay asistencia registrada para <strong><?= $fecha_legible ?></strong><?= $grado_sel ? ' en el grado <strong>'.htmlspecialchars($grado_sel).'</strong>' : '' ?>.
        <?php if($rol === 'auxiliar'): ?>
            Espera a que el docente o el administrador registre la asistencia para poder enviar notificaciones.
        <?php else: ?>
            Primero registra la asistencia del día en la sección <a href="asistencia.php" style="color:var(--azul);font-weight:800">Asistencia</a>.
        <?php endif; ?>
    </div>
    <?php endif; ?>


    <div class="card">
        <div class="card-header">
            <h3>
                💬 Ausentes / Tardanzas — <?= $fecha_legible ?>
                <?php if($grado_sel): ?><span style="font-weight:600;color:var(--subtexto);font-size:13px"> · <?= htmlspecialchars($grado_sel) ?></span><?php endif; ?>
                <?php if($con_wa > 0): ?>
                    <span class="badge-count"><?= $con_wa ?></span>
                <?php endif; ?>
            </h3>

        </div>

        <?php if(count($ausentes) > 0): ?>
        <div class="tabla-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Estudiante</th>
                        <th>Grado</th>
                        <th>Estado</th>
                        <th>WhatsApp Padre</th>
                        <th>Notificar</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($ausentes as $i => $a):
                    $iniciales = strtoupper(substr($a['nombre'],0,1) . substr($a['apellido'],0,1));
                    $nombre_completo = $a['nombre'] . ' ' . $a['apellido'];

                    if($a['estado'] === 'ausente'){
                        $msg = "Estimado padre/madre de familia, le informamos que su hijo/a *{$nombre_completo}* NO asistió a clases el día *{$fecha_legible}*. Si existe alguna justificación o requiere brindar información adicional sobre la inasistencia, le agradeceremos comunicarse con la institución educativa a la brevedad.. — SmartKids Assist";
                    } else {
                        $msg = "Estimado padre/madre de familia, le informamos que su hijo/a *{$nombre_completo}* llegó con *tardanza* el día *{$fecha_legible}*. Le pedimos puntualidad. — SmartKids Assist";
                    }
                    $msg_encoded = urlencode($msg);
                    $numero_wa = $a['whatsapp_padre'];
                    if(!str_starts_with($numero_wa, '51')) $numero_wa = '51' . $numero_wa;
                    $wa_link = "https://wa.me/{$numero_wa}?text={$msg_encoded}";
                ?>
                <tr>
                    <td style="color:var(--subtexto);font-size:13px"><?= $i + 1 ?></td>
                    <td>
                        <span class="avatar"><?= $iniciales ?></span>
                        <strong><?= htmlspecialchars($a['apellido'] . ', ' . $a['nombre']) ?></strong>
                    </td>
                    <td><span class="badge-grado"><?= htmlspecialchars($a['grado']) ?></span></td>
                    <td>
                        <?php if($a['estado'] === 'ausente'): ?>
                            <span class="estado-ausente">❌ Ausente</span>
                        <?php else: ?>
                            <span class="estado-tardanza">⏰ Tardanza</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-size:13px;color:var(--subtexto)"><?= htmlspecialchars($a['whatsapp_padre']) ?></td>
                    <td>
                        <a href="<?= $wa_link ?>" target="_blank" class="btn-wa-notif">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.127.558 4.126 1.535 5.858L.057 23.994l6.306-1.654A11.954 11.954 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.818 9.818 0 01-5.028-1.384l-.36-.214-3.742.981.999-3.648-.235-.374A9.818 9.818 0 012.182 12C2.182 6.578 6.578 2.182 12 2.182S21.818 6.578 21.818 12 17.422 21.818 12 21.818z"/></svg>
                            Enviar WhatsApp
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="vacio">
            <div class="emoji">✅</div>
            <p>¡Sin ausencias con WhatsApp registrado!</p>
            <small>Para el <?= $fecha_legible ?><?= $grado_sel ? ' · '.htmlspecialchars($grado_sel) : '' ?></small>
        </div>
        <?php endif; ?>
    </div>


    <?php if(count($sin_wa) > 0): ?>
    <div class="card">
        <div class="card-header">
            <h3>⚠️ Ausentes sin número de WhatsApp <span class="badge-count badge-count-warn"><?= count($sin_wa) ?></span></h3>
        </div>
        <div class="alerta-warn">
            ⚠️ Estos alumnos están ausentes o con tardanza pero sin número registrado. Ve a <a href="estudiantes.php" style="color:var(--azul)">Gestión de Estudiantes</a> para agregarlos.
        </div>
        <div class="sin-wa-list">
            <?php foreach($sin_wa as $sw): ?>
            <div class="sin-wa-item">
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                    <span class="sin-wa-nombre"><?= htmlspecialchars($sw['apellido'] . ', ' . $sw['nombre']) ?></span>
                    <span class="badge-grado" style="font-size:11px"><?= htmlspecialchars($sw['grado']) ?></span>
                    <?php if($sw['estado'] === 'ausente'): ?>
                        <span class="estado-ausente">❌ Ausente</span>
                    <?php else: ?>
                        <span class="estado-tardanza">⏰ Tardanza</span>
                    <?php endif; ?>
                </div>
                <a href="editar_estudiante.php?id=<?= $sw['id'] ?>" class="btn-agregar-wa">+ Agregar número</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>

</body>
</html>
