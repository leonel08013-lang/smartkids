<?php
require_once("auth.php");
include("conexion.php");

$rol = $_SESSION['rol'] ?? 'profesor';

$seccion_prof = $_SESSION['seccion_asignada'] ?? '';


$hoy = date('Y-m-d');

if($rol === 'profesor' && $seccion_prof){

    $stmt_ids = $conexion->prepare("SELECT id FROM estudiantes WHERE grado=?");
    $stmt_ids->bind_param("s", $seccion_prof);
    $stmt_ids->execute();
    $ids_res = $stmt_ids->get_result();
    $stmt_ids->close();
    $ids = [];
    while($r = $ids_res->fetch_assoc()) $ids[] = $r['id'];
    $ids_str = $ids ? implode(',', $ids) : '0';
    $where_est   = "WHERE grado='" . $conexion->real_escape_string($seccion_prof) . "'";
    $where_asist = "WHERE id_estudiante IN ($ids_str) AND fecha='$hoy'";
} else {
    $where_est   = "";
    $where_asist = "WHERE fecha='$hoy'";
}

$total_estudiantes = mysqli_fetch_row(mysqli_query($conexion, "SELECT COUNT(*) FROM estudiantes $where_est"))[0] ?? 0;
$presentes_hoy     = mysqli_fetch_row(mysqli_query($conexion, "SELECT COUNT(*) FROM asistencia $where_asist AND estado='presente'"))[0] ?? 0;
$ausentes_hoy      = mysqli_fetch_row(mysqli_query($conexion, "SELECT COUNT(*) FROM asistencia $where_asist AND estado='ausente'"))[0] ?? 0;
$tardanzas_hoy     = mysqli_fetch_row(mysqli_query($conexion, "SELECT COUNT(*) FROM asistencia $where_asist AND estado='tardanza'"))[0] ?? 0;


$ultimos = mysqli_query($conexion, "SELECT * FROM estudiantes $where_est ORDER BY id DESC LIMIT 5");


$semana = [];
for($i = 6; $i >= 0; $i--){
    $fecha = date('Y-m-d', strtotime("-$i days"));
    $label = date('d/m', strtotime("-$i days"));
    if($rol === 'profesor' && $seccion_prof){
        $p = mysqli_fetch_row(mysqli_query($conexion, "SELECT COUNT(*) FROM asistencia WHERE fecha='$fecha' AND estado='presente' AND id_estudiante IN ($ids_str)"))[0] ?? 0;
        $a = mysqli_fetch_row(mysqli_query($conexion, "SELECT COUNT(*) FROM asistencia WHERE fecha='$fecha' AND estado='ausente'  AND id_estudiante IN ($ids_str)"))[0] ?? 0;
    } else {
        $p = mysqli_fetch_row(mysqli_query($conexion, "SELECT COUNT(*) FROM asistencia WHERE fecha='$fecha' AND estado='presente'"))[0] ?? 0;
        $a = mysqli_fetch_row(mysqli_query($conexion, "SELECT COUNT(*) FROM asistencia WHERE fecha='$fecha' AND estado='ausente'"))[0] ?? 0;
    }
    $semana[] = ['fecha' => $label, 'presentes' => (int)$p, 'ausentes' => (int)$a];
}


$mes_actual = date('m'); $anio_actual = date('Y');
$dias_habiles = 0;
$total_dias_mes = cal_days_in_month(CAL_GREGORIAN, $mes_actual, $anio_actual);
for($d=1;$d<=$total_dias_mes;$d++){
    if(date('N',mktime(0,0,0,$mes_actual,$d,$anio_actual)) < 6) $dias_habiles++;
}


$where_riesgo = ($rol === 'profesor' && $seccion_prof)
    ? "AND e.grado='" . $conexion->real_escape_string($seccion_prof) . "'"
    : "";

$sql_riesgo = "
    SELECT e.nombre, e.apellido, e.grado,
           SUM(CASE WHEN a.estado='ausente' AND MONTH(a.fecha)=$mes_actual AND YEAR(a.fecha)=$anio_actual THEN 1 ELSE 0 END) AS ausencias
    FROM estudiantes e
    LEFT JOIN asistencia a ON a.id_estudiante = e.id
    WHERE 1=1 $where_riesgo
    GROUP BY e.id
    HAVING ausencias >= " . max(1, ceil($dias_habiles * 0.25)) . "
    ORDER BY ausencias DESC
    LIMIT 10
";
$res_riesgo = mysqli_query($conexion, $sql_riesgo);
$en_riesgo = [];
while($r = mysqli_fetch_assoc($res_riesgo)) $en_riesgo[] = $r;

$meses_es = ['','enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SmartKids Assist</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --azul: #2563eb; --azul-dark: #1d4ed8;
            --verde: #10b981; --verde-dark: #059669;
            --rojo: #ef4444; --amarillo: #f59e0b;
            --naranja: #f97316; --morado: #8b5cf6;
            --gris-bg: #f0f4ff; --blanco: #ffffff;
            --texto: #1e293b; --subtexto: #64748b;
        }
        body { font-family: 'Nunito', sans-serif; background: var(--gris-bg); color: var(--texto); }

        header { background: var(--azul); padding: 14px 32px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(37,99,235,.35); flex-wrap: wrap; gap: 10px; }
        header h1 { color: #fff; font-size: 20px; font-weight: 800; }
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
        .docente-info { color: rgba(255,255,255,.75); font-size: 12px; font-weight: 600; }
        .btn-logout { background: rgba(255,255,255,.15); color: #fff; border: 1px solid rgba(255,255,255,.3); padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 700; text-decoration: none; transition: background .2s; }
        .btn-logout:hover { background: rgba(239,68,68,.5); border-color: transparent; }

        .contenedor { max-width: 1100px; margin: 32px auto; padding: 0 24px 60px; }
        .bienvenida { margin-bottom: 28px; }
        .bienvenida h2 { font-size: 22px; font-weight: 800; }
        .bienvenida p  { font-size: 14px; color: var(--subtexto); margin-top: 4px; }

        .banner-seccion {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff; border-radius: 14px; padding: 16px 24px;
            margin-bottom: 24px; display: flex; align-items: center; gap: 14px;
            font-weight: 700; font-size: 15px;
        }
        .banner-seccion span { font-size: 28px; }

        .banner-warn {
            background: #fffbeb; border: 1.5px solid #fcd34d; color: #92400e;
            border-radius: 14px; padding: 16px 24px; margin-bottom: 24px;
            font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 12px;
        }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px,1fr)); gap: 16px; margin-bottom: 28px; }
        .stat-card { background: var(--blanco); border-radius: 14px; padding: 20px 24px; box-shadow: 0 2px 10px rgba(0,0,0,.07); display: flex; align-items: center; gap: 16px; }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; }
        .stat-icon.azul    { background: #dbeafe; }
        .stat-icon.verde   { background: #d1fae5; }
        .stat-icon.rojo    { background: #fee2e2; }
        .stat-icon.amarillo{ background: #fef3c7; }
        .stat-info .num { font-size: 26px; font-weight: 800; line-height: 1; }
        .stat-info .etq { font-size: 12px; font-weight: 700; color: var(--subtexto); text-transform: uppercase; letter-spacing: .5px; margin-top: 4px; }
        .stat-info .num.azul    { color: var(--azul); }
        .stat-info .num.verde   { color: var(--verde); }
        .stat-info .num.rojo    { color: var(--rojo); }
        .stat-info .num.amarillo{ color: var(--amarillo); }

        .section-title { font-size: 16px; font-weight: 800; margin-bottom: 14px; }
        .accesos-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap: 14px; margin-bottom: 28px; }
        .acceso-card { background: var(--blanco); border-radius: 14px; padding: 22px 20px; box-shadow: 0 2px 10px rgba(0,0,0,.07); text-decoration: none; color: var(--texto); display: flex; flex-direction: column; gap: 10px; transition: transform .15s, box-shadow .15s; border-top: 4px solid transparent; }
        .acceso-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,.12); }
        .acceso-card.c-azul    { border-color: var(--azul); }
        .acceso-card.c-verde   { border-color: var(--verde); }
        .acceso-card.c-amarillo{ border-color: var(--amarillo); }
        .acceso-card.c-morado  { border-color: var(--morado); }
        .acceso-card.c-naranja { border-color: var(--naranja); }
        .acceso-icono { font-size: 28px; }
        .acceso-card h3 { font-size: 15px; font-weight: 800; }
        .acceso-card p  { font-size: 13px; color: var(--subtexto); line-height: 1.4; }
        .acceso-flecha { font-size: 13px; font-weight: 700; color: var(--subtexto); margin-top: 4px; }
        .acceso-card.c-azul .acceso-flecha    { color: var(--azul); }
        .acceso-card.c-verde .acceso-flecha   { color: var(--verde); }
        .acceso-card.c-amarillo .acceso-flecha{ color: var(--amarillo); }
        .acceso-card.c-morado .acceso-flecha  { color: var(--morado); }
        .acceso-card.c-naranja .acceso-flecha { color: var(--naranja); }

        .fila-inferior { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px; }
        @media(max-width:700px){ .fila-inferior { grid-template-columns: 1fr; } }

        .card { background: var(--blanco); border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,.07); overflow: hidden; }
        .card-header { padding: 16px 20px; border-bottom: 1.5px solid #f1f5f9; font-size: 14px; font-weight: 800; display: flex; justify-content: space-between; align-items: center; }
        .card-header a { font-size: 12px; font-weight: 700; color: var(--azul); text-decoration: none; }

        table { width: 100%; border-collapse: collapse; }
        tbody tr { border-bottom: 1px solid #f1f5f9; }
        tbody tr:last-child { border-bottom: none; }
        tbody td { padding: 12px 20px; font-size: 13px; }
        .avatar-sm { width: 30px; height: 30px; border-radius: 50%; background: linear-gradient(135deg,#dbeafe,#93c5fd); display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 11px; color: #1d4ed8; margin-right: 8px; vertical-align: middle; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .badge-grado   { background: #ede9fe; color: #6d28d9; }

        .grafico-wrap { padding: 16px 20px; }
        .barra-grupo { margin-bottom: 10px; }
        .barra-label { font-size: 12px; color: var(--subtexto); font-weight: 700; margin-bottom: 5px; display: flex; justify-content: space-between; }
        .barra-track { background: #f1f5f9; border-radius: 6px; height: 10px; overflow: hidden; display: flex; gap: 2px; }
        .barra-p { background: var(--verde); border-radius: 6px 0 0 6px; height: 100%; }
        .barra-a { background: var(--rojo); height: 100%; }

        .riesgo-card { background: var(--blanco); border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,.07); overflow: hidden; border-left: 5px solid var(--rojo); }
        .riesgo-header { padding: 16px 20px; border-bottom: 1.5px solid #fee2e2; display: flex; align-items: center; gap: 8px; }
        .riesgo-header h3 { font-size: 14px; font-weight: 800; color: var(--rojo); }
        .riesgo-item { display: flex; align-items: center; justify-content: space-between; padding: 11px 20px; border-bottom: 1px solid #fef2f2; }
        .riesgo-item:last-child { border-bottom: none; }
        .riesgo-nombre { font-size: 13px; font-weight: 700; }
        .riesgo-grado { font-size: 11px; color: var(--subtexto); margin-top: 2px; }
        .riesgo-badge { background: #fee2e2; color: var(--rojo); padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 800; }
        .riesgo-vacio { padding: 20px; text-align: center; font-size: 13px; color: var(--verde); font-weight: 700; }

        .vacio { padding: 30px; text-align: center; color: var(--subtexto); font-size: 13px; font-weight: 600; }
        .alerta-permiso { background: #fee2e2; border: 1.5px solid #fca5a5; color: #991b1b; padding: 12px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; margin-bottom: 20px; }
    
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
            <a href="dashboard.php" class="active">Dashboard</a>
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
            <?php if($rol !== 'directora'): ?>
                <a href="notificaciones.php">Notificaciones</a>
            <?php endif; ?>
        </nav>
        <?php
        $badge_labels = ['admin'=>'👑 ADMIN','profesor'=>'👩‍🏫 PROFESOR','auxiliar'=>'🧑‍💼 AUXILIAR','directora'=>'👀 DIRECTORA'];
        $badge_clases = ['admin'=>'badge-admin','profesor'=>'badge-profesor','auxiliar'=>'badge-auxiliar','directora'=>'badge-directora'];
        ?>
        <span class="badge-rol <?= $badge_clases[$rol] ?? '' ?>"><?= $badge_labels[$rol] ?? '' ?></span>
        <span class="docente-info">👤 <?= htmlspecialchars($_SESSION['docente_nombre'] ?? '') ?></span>
        <a href="cerrar_sesion.php" class="btn-logout">🚪 Cerrar sesión</a>
    </div>
</header>

<div class="contenedor">

    <?php if(isset($_GET['error']) && $_GET['error'] === 'permiso'): ?>
    <div class="alerta-permiso">⛔ No tienes permiso para acceder a esa sección.</div>
    <?php endif; ?>

    <div class="bienvenida">
        <h2>👋 Bienvenid@ al Panel Principal</h2>
        <p>Hoy es <?= date('d') ?> de <?= $meses_es[intval(date('m'))] ?> de <?= date('Y') ?>
        <?php if($rol==='profesor' && $seccion_prof): ?>
            — Grado: <strong><?= htmlspecialchars($seccion_prof) ?></strong>
        <?php endif; ?>
        </p>
    </div>

    <?php if($rol === 'profesor' && $seccion_prof): ?>
    <div class="banner-seccion">
        <span>🏫</span>
        Tu grado asignado: <strong><?= htmlspecialchars($seccion_prof) ?></strong>
        &nbsp;·&nbsp; <?= $total_estudiantes ?> estudiante<?= $total_estudiantes !== 1 ? 's' : '' ?> registrado<?= $total_estudiantes !== 1 ? 's' : '' ?>
    </div>
    <?php elseif($rol === 'profesor' && !$seccion_prof): ?>
    <div class="banner-warn">
        ⚠️ Tu cuenta no tiene un grado asignado. Pide al administrador que te asigne un grado en la sección de Profesores.
    </div>
    <?php endif; ?>


    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon azul">👧</div>
            <div class="stat-info"><div class="num azul"><?= $total_estudiantes ?></div><div class="etq">Estudiantes<?= $rol==='profesor' ? ' en mi grado' : '' ?></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon verde">✅</div>
            <div class="stat-info"><div class="num verde"><?= $presentes_hoy ?></div><div class="etq">Presentes hoy</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon rojo">❌</div>
            <div class="stat-info"><div class="num rojo"><?= $ausentes_hoy ?></div><div class="etq">Ausentes hoy</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amarillo">⏰</div>
            <div class="stat-info"><div class="num amarillo"><?= $tardanzas_hoy ?></div><div class="etq">Tardanzas hoy</div></div>
        </div>
    </div>


    <p class="section-title">⚡ Accesos Rápidos</p>
    <div class="accesos-grid">
        <?php if($rol === 'admin' || $rol === 'auxiliar'): ?>
        <a href="estudiantes.php" class="acceso-card c-azul">
            <div class="acceso-icono">👧</div><h3>Gestión de Estudiantes</h3>
            <p>Registra, edita y administra todos los alumnos.</p>
            <div class="acceso-flecha">Ver estudiantes →</div>
        </a>
        <?php endif; ?>
        <?php if($rol === 'admin'): ?>
        <a href="profesores.php" class="acceso-card c-naranja">
            <div class="acceso-icono">👩‍🏫</div><h3>Gestión de Usuarios</h3>
            <p>Crea cuentas para profesores, auxiliares y la directora.</p>
            <div class="acceso-flecha">Ver usuarios →</div>
        </a>
        <?php endif; ?>
        <?php if($rol !== 'auxiliar' && $rol !== 'directora'): ?>
        <a href="asistencia.php" class="acceso-card c-verde">
            <div class="acceso-icono">📋</div>
            <h3><?= $rol==='profesor' ? 'Registrar mi Asistencia' : 'Registrar Asistencia' ?></h3>
            <p><?= $rol==='profesor' ? 'Marca la asistencia de tu grado '.htmlspecialchars($seccion_prof).'.' : 'Marca la asistencia del día.' ?></p>
            <div class="acceso-flecha">Ir a asistencia →</div>
        </a>
        <?php endif; ?>
        <a href="reporters.php" class="acceso-card c-amarillo">
            <div class="acceso-icono">📊</div><h3>Reportes</h3>
            <p>Reportes de asistencia mensuales.</p>
            <div class="acceso-flecha">Ver reportes →</div>
        </a>
        <?php if($rol !== 'directora'): ?>
        <a href="notificaciones.php" class="acceso-card c-morado">
            <div class="acceso-icono">🔔</div><h3>Notificaciones</h3>
            <p>Envía alertas a padres por inasistencias.</p>
            <div class="acceso-flecha">Ver notificaciones →</div>
        </a>
        <?php endif; ?>
    </div>


    <div class="fila-inferior">

        <div class="card">
            <div class="card-header">
                👧 Últimos estudiantes
                <?php if($rol !== 'directora'): ?>
                <a href="<?= ($rol==='admin' || $rol==='auxiliar') ? 'estudiantes.php' : 'asistencia.php' ?>">Ver todos</a>
                <?php endif; ?>
            </div>
            <?php if($ultimos && mysqli_num_rows($ultimos) > 0): ?>
            <table><tbody>
                <?php while($e = mysqli_fetch_assoc($ultimos)):
                    $ini = strtoupper(substr($e['nombre'],0,1).substr($e['apellido'],0,1)); ?>
                <tr>
                    <td><span class="avatar-sm"><?= $ini ?></span><strong><?= htmlspecialchars($e['apellido'].', '.$e['nombre']) ?></strong></td>
                    <td><span class="badge badge-grado"><?= htmlspecialchars($e['grado']) ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody></table>
            <?php else: ?>
            <div class="vacio">Sin estudiantes registrados.</div>
            <?php endif; ?>
        </div>


        <div class="card">
            <div class="card-header">📊 Asistencia — últimos 7 días <a href="reporters.php">Ver reportes</a></div>
            <?php $max = 1; foreach($semana as $d) $max = max($max, $d['presentes']+$d['ausentes']); ?>
            <div class="grafico-wrap">
                <?php foreach($semana as $d):
                    $pct_p = $max > 0 ? round(($d['presentes']/$max)*100) : 0;
                    $pct_a = $max > 0 ? round(($d['ausentes'] /$max)*100) : 0;
                ?>
                <div class="barra-grupo">
                    <div class="barra-label"><span><?= $d['fecha'] ?></span><span style="color:var(--verde)"><?= $d['presentes'] ?>P</span></div>
                    <div class="barra-track">
                        <div class="barra-p" style="width:<?= $pct_p ?>%"></div>
                        <div class="barra-a" style="width:<?= $pct_a ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
                <div style="display:flex;gap:16px;margin-top:12px;font-size:12px;font-weight:700">
                    <span style="color:var(--verde)">● Presentes</span>
                    <span style="color:var(--rojo)">● Ausentes</span>
                </div>
            </div>
        </div>
    </div>


    <div class="riesgo-card">
        <div class="riesgo-header">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            <h3>⚠️ Alumnos en riesgo — más del 25% de faltas en <?= ucfirst($meses_es[intval(date('m'))]) ?></h3>
        </div>
        <?php if(count($en_riesgo) > 0): ?>
            <?php foreach($en_riesgo as $r): ?>
            <div class="riesgo-item">
                <div>
                    <div class="riesgo-nombre"><?= htmlspecialchars($r['apellido'].', '.$r['nombre']) ?></div>
                    <div class="riesgo-grado">Grado: <?= htmlspecialchars($r['grado']) ?></div>
                </div>
                <span class="riesgo-badge">❌ <?= $r['ausencias'] ?> faltas</span>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="riesgo-vacio">✅ ¡Ningún alumno supera el 25% de faltas este mes!</div>
        <?php endif; ?>
    </div>

</div>
</body>
</html>
