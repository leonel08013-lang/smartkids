<?php
require_once("auth.php");
include("conexion.php");

$rol = $_SESSION['rol'] ?? 'profesor';

$seccion_prof = $_SESSION['seccion_asignada'] ?? '';


$mes  = isset($_GET['mes'])  ? intval($_GET['mes'])  : intval(date('m'));
$anio = isset($_GET['anio']) ? intval($_GET['anio']) : intval(date('Y'));


if($rol === 'profesor' && $seccion_prof){
    $filtro_grado = $seccion_prof;
} else {
    $filtro_grado = isset($_GET['grado']) ? $conexion->real_escape_string($_GET['grado']) : '';
}


$grados_disponibles = ['Inicial 3 años', 'Inicial 4 años', 'Inicial 5 años'];


$dias_habiles = 0;
$total_dias   = cal_days_in_month(CAL_GREGORIAN, $mes, $anio);
for($d = 1; $d <= $total_dias; $d++){
    $dow = date('N', mktime(0,0,0,$mes,$d,$anio));
    if($dow < 6) $dias_habiles++;
}


$where_grado = $filtro_grado ? "AND e.grado='" . $conexion->real_escape_string($filtro_grado) . "'" : "";
$sql = "
    SELECT
        e.id, e.nombre, e.apellido, e.grado, e.edad,
        SUM(CASE WHEN a.estado='presente'  AND MONTH(a.fecha)=$mes AND YEAR(a.fecha)=$anio THEN 1 ELSE 0 END) AS presentes,
        SUM(CASE WHEN a.estado='ausente'   AND MONTH(a.fecha)=$mes AND YEAR(a.fecha)=$anio THEN 1 ELSE 0 END) AS ausentes,
        SUM(CASE WHEN a.estado='tardanza'  AND MONTH(a.fecha)=$mes AND YEAR(a.fecha)=$anio THEN 1 ELSE 0 END) AS tardanzas
    FROM estudiantes e
    LEFT JOIN asistencia a ON a.id_estudiante = e.id
    WHERE 1=1 $where_grado
    GROUP BY e.id
    ORDER BY e.apellido, e.nombre
";
$resultado = mysqli_query($conexion, $sql);
$estudiantes = [];
while($f = mysqli_fetch_assoc($resultado)) $estudiantes[] = $f;

$total_alumnos  = count($estudiantes);
$suma_presentes = array_sum(array_column($estudiantes, 'presentes'));
$suma_ausentes  = array_sum(array_column($estudiantes, 'ausentes'));
$suma_tardanzas = array_sum(array_column($estudiantes, 'tardanzas'));


$detalle_dias = [];
if($estudiantes){
    $ids_todos = array_column($estudiantes, 'id');
    if($ids_todos){
        $ids_str_det = implode(',', $ids_todos);
        $sql_det = "
            SELECT id_estudiante, fecha, estado, justificacion
            FROM asistencia
            WHERE id_estudiante IN ($ids_str_det)
              AND MONTH(fecha)=$mes AND YEAR(fecha)=$anio
            ORDER BY fecha ASC
        ";
        $res_det = mysqli_query($conexion, $sql_det);
        while($d = mysqli_fetch_assoc($res_det)){
            $detalle_dias[$d['id_estudiante']][] = $d;
        }
    }
}

$meses_es = ['','Enero','Febrero','Marzo','Abril','Mayo','Junio',
             'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
$mes_nombre = $meses_es[$mes];


$mes_actual  = intval(date('m'));
$anio_actual = intval(date('Y'));
$mes_cerrado = ($anio < $anio_actual) || ($anio === $anio_actual && $mes < $mes_actual);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - SmartKids Assist</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --azul: #2563eb; --azul-dark: #1d4ed8;
            --verde: #10b981; --verde-dark: #059669;
            --rojo: #ef4444; --amarillo: #f59e0b;
            --morado: #8b5cf6;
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
        .btn-logout-nav { background: rgba(255,255,255,.15); color: #fff; border: 1px solid rgba(255,255,255,.3); padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 700; text-decoration: none; transition: background .2s; }
        .btn-logout-nav:hover { background: rgba(239,68,68,.5); border-color: transparent; }
        .docente-info { color: rgba(255,255,255,.75); font-size: 12px; font-weight: 600; }

        .contenedor { max-width: 1100px; margin: 32px auto; padding: 0 24px 60px; }

        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
        .top-bar h2 { font-size: 22px; font-weight: 800; }


        .banner-grado { background: linear-gradient(135deg, #10b981, #059669); color: #fff; border-radius: 14px; padding: 14px 22px; margin-bottom: 20px; font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .banner-warn  { background: #fffbeb; border: 1.5px solid #fcd34d; color: #92400e; border-radius: 14px; padding: 14px 22px; margin-bottom: 20px; font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 10px; }

        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; border: none; text-decoration: none; transition: transform .15s, box-shadow .15s, background .2s; font-family: 'Nunito', sans-serif; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,.15); }
        .btn-azul  { background: var(--azul); color: #fff; }
        .btn-azul:hover { background: var(--azul-dark); }
        .btn-rojo  { background: #ef4444; color: #fff; }
        .btn-rojo:hover { background: #dc2626; }
        .btn-gris  { background: #e2e8f0; color: var(--texto); }
        .btn-gris:hover { background: #cbd5e1; }

        .filtros { background: var(--blanco); border-radius: 14px; padding: 20px 24px; box-shadow: 0 2px 10px rgba(0,0,0,.07); display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 24px; }
        .filtro-campo { display: flex; flex-direction: column; gap: 5px; }
        .filtro-campo label { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px; color: var(--subtexto); }
        .filtro-campo select { padding: 9px 14px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 14px; font-family: 'Nunito', sans-serif; outline: none; color: var(--texto); transition: border-color .2s; }
        .filtro-campo select:focus { border-color: var(--azul); }

        .filtro-grado-pill { display: flex; align-items: center; gap: 8px; background: #ede9fe; color: #6d28d9; border-radius: 10px; padding: 9px 18px; font-weight: 800; font-size: 14px; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 24px; }
        .stat-card { background: var(--blanco); border-radius: 14px; padding: 18px 22px; box-shadow: 0 2px 10px rgba(0,0,0,.07); display: flex; align-items: center; gap: 14px; }
        .stat-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
        .stat-icon.azul    { background: #dbeafe; }
        .stat-icon.verde   { background: #d1fae5; }
        .stat-icon.rojo    { background: #fee2e2; }
        .stat-icon.amarillo{ background: #fef3c7; }
        .stat-icon.morado  { background: #ede9fe; }
        .stat-num  { font-size: 24px; font-weight: 800; line-height: 1; }
        .stat-etq  { font-size: 12px; font-weight: 700; color: var(--subtexto); text-transform: uppercase; letter-spacing: .5px; margin-top: 3px; }
        .stat-num.azul    { color: var(--azul); }
        .stat-num.verde   { color: var(--verde); }
        .stat-num.rojo    { color: var(--rojo); }
        .stat-num.amarillo{ color: var(--amarillo); }
        .stat-num.morado  { color: var(--morado); }

        .card { background: var(--blanco); border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,.07); overflow: hidden; }
        .card-header { padding: 16px 24px; border-bottom: 1.5px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .card-header h3 { font-size: 15px; font-weight: 800; }

        .tabla-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f8faff; }
        thead th { padding: 13px 18px; text-align: left; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .7px; color: var(--subtexto); border-bottom: 2px solid #e2e8f0; }
        thead th.center { text-align: center; }
        tbody tr { border-bottom: 1px solid #f1f5f9; transition: background .15s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f8faff; }
        tbody td { padding: 13px 18px; font-size: 14px; }
        tbody td.center { text-align: center; }

        .avatar { width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, #dbeafe, #93c5fd); display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px; color: #1d4ed8; margin-right: 10px; vertical-align: middle; flex-shrink: 0; }
        .nombre-wrap { display: inline-flex; align-items: center; }
        .nombre-txt { font-weight: 700; }

        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .badge-verde   { background: #d1fae5; color: #065f46; }
        .badge-rojo    { background: #fee2e2; color: #991b1b; }
        .badge-amarillo{ background: #fef3c7; color: #92400e; }
        .badge-grado   { background: #ede9fe; color: #6d28d9; }
        .badge-encurso { background: #e0f2fe; color: #075985; }

        .prog-wrap { display: flex; align-items: center; gap: 8px; min-width: 120px; }
        .prog-bar { flex: 1; height: 8px; background: #f1f5f9; border-radius: 4px; overflow: hidden; }
        .prog-fill { height: 100%; border-radius: 4px; transition: width .4s; }
        .prog-pct { font-size: 12px; font-weight: 800; min-width: 36px; text-align: right; }

        .vacio { padding: 50px 20px; text-align: center; color: var(--subtexto); font-size: 14px; font-weight: 600; }
        .vacio p { margin-top: 10px; }

        tfoot tr { background: #f0f4ff; border-top: 2px solid #e2e8f0; }
        tfoot td { padding: 13px 18px; font-size: 14px; font-weight: 800; }
        tfoot td.center { text-align: center; }


        .fila-alumno { cursor: pointer; }
        .fila-alumno:hover { background: #eff6ff !important; }
        .fila-alumno td:first-child::before { content: '▶'; font-size: 10px; color: var(--subtexto); margin-right: 6px; display: inline-block; transition: transform .2s; }
        .fila-alumno.abierta td:first-child::before { transform: rotate(90deg); }
        .detalle-row { display: none; background: #f8faff; }
        .detalle-row.visible { display: table-row; }
        .detalle-row td { padding: 0 !important; }
        .detalle-inner { padding: 12px 24px 16px 56px; }
        .detalle-titulo { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px; color: var(--subtexto); margin-bottom: 10px; }
        .dias-semanas { display: flex; flex-direction: column; gap: 6px; }
        .dias-fila-semana { display: flex; gap: 6px; flex-wrap: nowrap; }
        .dia-chip { display: inline-flex; flex-direction: column; align-items: center; padding: 6px 10px; border-radius: 8px; font-size: 11px; font-weight: 700; gap: 2px; width: 106px; flex-shrink: 0; }
        .dia-chip .dia-fecha { font-size: 12px; font-weight: 800; }
        .dia-chip .dia-estado { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; }
        .dia-chip.presente  { background: #dcfce7; color: #15803d; }
        .dia-chip.ausente   { background: #fee2e2; color: #b91c1c; }
        .dia-chip.tardanza  { background: #fef3c7; color: #92400e; }
        .dia-chip .dia-justif { font-size: 9px; font-weight: 600; color: var(--subtexto); max-width: 80px; text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    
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
            <a href="reporters.php" class="active">Reportes</a>
            <?php if($rol !== 'directora'): ?>
                <a href="notificaciones.php">Notificaciones</a>
            <?php endif; ?>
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
        <h2>📊 Reporte de Asistencia</h2>
        <button class="btn btn-rojo" onclick="descargarPDF()">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg>
            Descargar PDF
        </button>
    </div>

    <?php if($rol === 'profesor' && $seccion_prof): ?>
    <div class="banner-grado">🏫 Viendo reporte de tu grado: <strong><?= htmlspecialchars($seccion_prof) ?></strong></div>
    <?php elseif($rol === 'profesor' && !$seccion_prof): ?>
    <div class="banner-warn">⚠️ Tu cuenta no tiene un grado asignado. Pide al administrador que te asigne un grado.</div>
    <?php endif; ?>


    <form method="GET" action="reporters.php">
        <div class="filtros">
            <div class="filtro-campo">
                <label>Mes</label>
                <select name="mes">
                    <?php foreach($meses_es as $n => $nombre):
                        if($n === 0) continue; ?>
                    <option value="<?= $n ?>" <?= $mes==$n?'selected':'' ?>><?= $nombre ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filtro-campo">
                <label>Año</label>
                <select name="anio">
                    <?php for($y = 2024; $y <= 2027; $y++): ?>
                    <option value="<?= $y ?>" <?= $anio==$y?'selected':'' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <?php if($rol !== 'profesor'): ?>

            <div class="filtro-campo">
                <label>Grado</label>
                <select name="grado">
                    <option value="">Todos los grados</option>
                    <?php foreach($grados_disponibles as $g): ?>
                    <option value="<?= htmlspecialchars($g) ?>" <?= $filtro_grado===$g?'selected':'' ?>><?= htmlspecialchars($g) ?></option>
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
                Filtrar
            </button>
        </div>
    </form>


    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon azul">👧</div>
            <div><div class="stat-num azul"><?= $total_alumnos ?></div><div class="stat-etq">Estudiantes</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon verde">✅</div>
            <div><div class="stat-num verde"><?= $suma_presentes ?></div><div class="stat-etq">Asistencias</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon rojo">❌</div>
            <div><div class="stat-num rojo"><?= $suma_ausentes ?></div><div class="stat-etq">Inasistencias</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amarillo">⏰</div>
            <div><div class="stat-num amarillo"><?= $suma_tardanzas ?></div><div class="stat-etq">Tardanzas</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon morado">📅</div>
            <div><div class="stat-num morado"><?= $dias_habiles ?></div><div class="stat-etq">Días hábiles</div></div>
        </div>
    </div>


    <div class="card" id="tabla-reporte">
        <div class="card-header">
            <h3>📋 Detalle por Estudiante — <?= $mes_nombre . ' ' . $anio ?><?= $filtro_grado ? ' · ' . htmlspecialchars($filtro_grado) : '' ?></h3>
        </div>

        <div class="tabla-wrap">
            <table id="tabla-datos">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Estudiante</th>
                        <th>Grado</th>
                        <th class="center">✅ Presentes</th>
                        <th class="center">❌ Ausentes</th>
                        <th class="center">⏰ Tardanzas</th>
                        <th>% Asistencia</th>
                        <th class="center">Estado</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($estudiantes): $i = 1; foreach($estudiantes as $e):
                    $ini = strtoupper(substr($e['nombre'],0,1).substr($e['apellido'],0,1));
                    $pct = $dias_habiles > 0 ? min(100, round(($e['presentes'] / $dias_habiles) * 100)) : 0;
                    $color_barra = $pct >= 90 ? '#10b981' : ($pct >= 75 ? '#f59e0b' : '#ef4444');
                    if(!$mes_cerrado){

                        $estado_badge = ['badge-encurso','En curso'];
                    } else {

                        $estado_badge = $pct >= 90
                            ? ['badge-verde','Buena']
                            : ($pct >= 75 ? ['badge-amarillo','Regular'] : ['badge-rojo','Crítica']);
                    }
                ?>
                <tr class="fila-alumno" onclick="toggleDetalle(<?= $e['id'] ?>)">
                    <td style="color:var(--subtexto);font-size:13px"><?= $i++ ?></td>
                    <td>
                        <div class="nombre-wrap">
                            <span class="avatar"><?= $ini ?></span>
                            <div class="nombre-txt"><?= htmlspecialchars($e['apellido'].', '.$e['nombre']) ?></div>
                        </div>
                    </td>
                    <td><span class="badge badge-grado"><?= htmlspecialchars($e['grado']) ?></span></td>
                    <td class="center" style="font-weight:800;color:var(--verde)"><?= $e['presentes'] ?></td>
                    <td class="center" style="font-weight:800;color:var(--rojo)"><?= $e['ausentes'] ?></td>
                    <td class="center" style="font-weight:800;color:var(--amarillo)"><?= $e['tardanzas'] ?></td>
                    <td>
                        <div class="prog-wrap">
                            <div class="prog-bar">
                                <div class="prog-fill" style="width:<?= $pct ?>%;background:<?= $color_barra ?>"></div>
                            </div>
                            <span class="prog-pct" style="color:<?= $color_barra ?>"><?= $pct ?>%</span>
                        </div>
                    </td>
                    <td class="center">
                        <span class="badge <?= $estado_badge[0] ?>"><?= $estado_badge[1] ?></span>
                    </td>
                </tr>

                <tr class="detalle-row" id="detalle-<?= $e['id'] ?>">
                    <td colspan="8">
                        <div class="detalle-inner">
                            <div class="detalle-titulo">📅 Días registrados en <?= $mes_nombre ?> <?= $anio ?></div>
                            <div class="dias-semanas">
                            <?php
                            $dias_alumno = $detalle_dias[$e['id']] ?? [];
                            $dias_es = ['','Lun','Mar','Mié','Jue','Vie','Sáb','Dom'];
                            if($dias_alumno):

                                $semanas = [];
                                foreach($dias_alumno as $dia){
                                    $ts  = strtotime($dia['fecha']);
                                    $num_semana = date('oW', $ts);
                                    $semanas[$num_semana][] = $dia;
                                }
                                ksort($semanas);
                                foreach($semanas as $dias_semana):
                            ?>
                            <div class="dias-fila-semana">
                            <?php foreach($dias_semana as $dia):
                                $ts       = strtotime($dia['fecha']);
                                $dia_num  = date('d', $ts);
                                $dia_sem  = $dias_es[date('N', $ts)];
                                $icono    = $dia['estado']==='presente' ? '✅' : ($dia['estado']==='tardanza' ? '⏰' : '❌');
                                $label    = $dia['estado']==='presente' ? 'Presente' : ($dia['estado']==='tardanza' ? 'Tardanza' : 'Ausente');
                            ?>
                            <div class="dia-chip <?= $dia['estado'] ?>" title="<?= htmlspecialchars($dia['justificacion'] ?? '') ?>">
                                <span class="dia-fecha"><?= $dia_sem ?> <?= $dia_num ?></span>
                                <span class="dia-estado"><?= $icono ?> <?= $label ?></span>
                                <?php if($dia['justificacion']): ?>
                                <span class="dia-justif">📋 <?= htmlspecialchars($dia['justificacion']) ?></span>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                            </div>
                            <?php endforeach; else: ?>
                            <span style="color:var(--subtexto);font-size:13px;font-style:italic">Sin registros de asistencia este mes.</span>
                            <?php endif; ?>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="8">
                    <div class="vacio">
                        <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <p>No hay estudiantes para mostrar en este período.</p>
                    </div>
                </td></tr>
                <?php endif; ?>
                </tbody>
                <?php if($estudiantes): ?>
                <tfoot>
                    <tr>
                        <td colspan="3" style="color:var(--subtexto)">TOTALES DEL MES</td>
                        <td class="center" style="color:var(--verde)"><?= $suma_presentes ?></td>
                        <td class="center" style="color:var(--rojo)"><?= $suma_ausentes ?></td>
                        <td class="center" style="color:var(--amarillo)"><?= $suma_tardanzas ?></td>
                        <td colspan="2" style="color:var(--subtexto);font-size:13px">
                            <?= $total_alumnos ?> estudiante<?= $total_alumnos!=1?'s':'' ?> · <?= $dias_habiles ?> días hábiles
                        </td>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>

</div>

<script>
function descargarPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });

    const mesAnio  = "<?= $mes_nombre . ' ' . $anio ?>";
    const grado    = "<?= $filtro_grado ? htmlspecialchars($filtro_grado) : 'Todos los grados' ?>";
    const fechaHoy = new Date().toLocaleDateString('es-PE');


    doc.setFillColor(37, 99, 235);
    doc.rect(0, 0, 297, 28, 'F');

    doc.setTextColor(255, 255, 255);
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(16);
    doc.text('SmartKids Assist', 14, 11);

    doc.setFontSize(10);
    doc.setFont('helvetica', 'normal');
    doc.text('Sistema Inteligente de Control de Asistencia Escolar', 14, 18);
    doc.text('Generado: ' + fechaHoy, 283, 11, { align: 'right' });


    doc.setTextColor(30, 41, 59);
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(13);
    doc.text('Reporte de Asistencia — ' + mesAnio, 14, 38);

    doc.setFont('helvetica', 'normal');
    doc.setFontSize(10);
    doc.setTextColor(100, 116, 139);
    doc.text('Grado: ' + grado, 14, 45);


    const stats = [
        { label: 'Estudiantes',   value: '<?= $total_alumnos ?>',  color: [37,99,235] },
        { label: 'Asistencias',   value: '<?= $suma_presentes ?>',  color: [16,185,129] },
        { label: 'Inasistencias', value: '<?= $suma_ausentes ?>',   color: [239,68,68] },
        { label: 'Tardanzas',     value: '<?= $suma_tardanzas ?>',  color: [245,158,11] },
        { label: 'Dias habiles',  value: '<?= $dias_habiles ?>',    color: [139,92,246] },
    ];
    const cardW = 50, cardH = 18, startX = 14, startY = 51, gap = 4;
    stats.forEach((s, i) => {
        const x = startX + i * (cardW + gap);
        doc.setFillColor(248, 250, 255);
        doc.setDrawColor(226, 232, 240);
        doc.roundedRect(x, startY, cardW, cardH, 3, 3, 'FD');
        doc.setFillColor(...s.color);
        doc.roundedRect(x, startY, 4, cardH, 2, 2, 'F');
        doc.setTextColor(...s.color);
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(14);
        doc.text(s.value, x + 10, startY + 11);
        doc.setTextColor(100, 116, 139);
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(7.5);
        doc.text(s.label, x + 10, startY + 16);
    });


    const filas = [];
    <?php foreach($estudiantes as $idx => $e):
        $pct2 = $dias_habiles > 0 ? min(100, round(($e['presentes'] / $dias_habiles) * 100)) : 0;
        if(!$mes_cerrado){
            $estado2 = 'En curso';
        } else {
            $estado2 = $pct2 >= 90 ? 'Buena' : ($pct2 >= 75 ? 'Regular' : 'Critica');
        }
    ?>
    filas.push([
        <?= $idx + 1 ?>,
        "<?= addslashes($e['apellido'].', '.$e['nombre']) ?>",
        "<?= addslashes($e['grado']) ?>",
        <?= $e['presentes'] ?>,
        <?= $e['ausentes'] ?>,
        <?= $e['tardanzas'] ?>,
        "<?= $pct2 ?>%",
        "<?= $estado2 ?>"
    ]);
    <?php endforeach; ?>

    doc.autoTable({
        startY: 76,
        head: [['#','Estudiante','Grado','Presentes','Ausentes','Tardanzas','% Asist.','Estado']],
        body: filas,
        foot: [['','TOTALES','','<?= $suma_presentes ?>','<?= $suma_ausentes ?>','<?= $suma_tardanzas ?>','','']],
        theme: 'grid',
        headStyles: { fillColor: [37, 99, 235], textColor: 255, fontStyle: 'bold', fontSize: 9, halign: 'center' },
        footStyles: { fillColor: [240, 244, 255], textColor: [30, 41, 59], fontStyle: 'bold', fontSize: 9 },
        columnStyles: {
            0: { halign: 'center', cellWidth: 10 },
            1: { cellWidth: 60 },
            2: { cellWidth: 35 },
            3: { halign: 'center', textColor: [16,185,129], fontStyle: 'bold' },
            4: { halign: 'center', textColor: [239,68,68],  fontStyle: 'bold' },
            5: { halign: 'center', textColor: [245,158,11], fontStyle: 'bold' },
            6: { halign: 'center', fontStyle: 'bold' },
            7: { halign: 'center' }
        },
        alternateRowStyles: { fillColor: [248, 250, 255] },
        bodyStyles: { fontSize: 9, cellPadding: 3 },
        didParseCell: function(data) {
            if(data.section === 'body' && data.column.index === 7){
                const v = data.cell.raw;
                if(v === 'Buena')    data.cell.styles.textColor = [16,185,129];
                if(v === 'Regular')  data.cell.styles.textColor = [245,158,11];
                if(v === 'Critica')  data.cell.styles.textColor = [239,68,68];
                if(v === 'En curso') data.cell.styles.textColor = [7,89,133];
                data.cell.styles.fontStyle = 'bold';
            }
        },
        margin: { left: 14, right: 14 }
    });


    const pageH = doc.internal.pageSize.height;
    doc.setDrawColor(226, 232, 240);
    doc.line(14, pageH - 12, 283, pageH - 12);
    doc.setTextColor(148, 163, 184);
    doc.setFont('helvetica', 'normal');
    doc.setFontSize(8);
    doc.text('SmartKids Assist © 2026 — Sistema de Control de Asistencia Escolar para Educacion Inicial', 14, pageH - 7);
    doc.text('Pag. 1', 283, pageH - 7, { align: 'right' });


    const filasJustif = [];
    <?php
    $num_justif = 0;
    foreach($estudiantes as $e):
        $dias = $detalle_dias[$e['id']] ?? [];
        foreach($dias as $dia):
            if(($dia['estado'] === 'ausente' || $dia['estado'] === 'tardanza') && !empty($dia['justificacion'])):
                $num_justif++;
                $fecha_fmt = date('d/m/Y', strtotime($dia['fecha']));
                $estado_txt = $dia['estado'] === 'ausente' ? 'Ausente' : 'Tardanza';
    ?>
    filasJustif.push([
        "<?= addslashes($e['apellido'].', '.$e['nombre']) ?>",
        "<?= addslashes($e['grado']) ?>",
        "<?= $fecha_fmt ?>",
        "<?= $estado_txt ?>",
        "<?= addslashes(htmlspecialchars($dia['justificacion'])) ?>"
    ]);
    <?php
            endif;
        endforeach;
    endforeach;
    ?>

    if (filasJustif.length > 0) {
        doc.addPage();


        doc.setFillColor(37, 99, 235);
        doc.rect(0, 0, 297, 28, 'F');
        doc.setTextColor(255, 255, 255);
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(16);
        doc.text('SmartKids Assist', 14, 11);
        doc.setFontSize(10);
        doc.setFont('helvetica', 'normal');
        doc.text('Sistema Inteligente de Control de Asistencia Escolar', 14, 18);
        doc.text('Generado: ' + fechaHoy, 283, 11, { align: 'right' });

        doc.setTextColor(30, 41, 59);
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(13);
        doc.text('Justificaciones de Faltas y Tardanzas — ' + mesAnio, 14, 38);
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(10);
        doc.setTextColor(100, 116, 139);
        doc.text('Grado: ' + grado + '   ·   ' + filasJustif.length + ' registro(s) con justificacion', 14, 45);

        doc.autoTable({
            startY: 52,
            head: [['Estudiante', 'Grado', 'Fecha', 'Estado', 'Justificacion']],
            body: filasJustif,
            theme: 'grid',
            headStyles: { fillColor: [239, 68, 68], textColor: 255, fontStyle: 'bold', fontSize: 9 },
            columnStyles: {
                0: { cellWidth: 65 },
                1: { cellWidth: 40 },
                2: { cellWidth: 25, halign: 'center' },
                3: { cellWidth: 22, halign: 'center', fontStyle: 'bold' },
                4: { cellWidth: 'auto' }
            },
            bodyStyles: { fontSize: 9, cellPadding: 3 },
            alternateRowStyles: { fillColor: [255, 250, 250] },
            didParseCell: function(data) {
                if (data.section === 'body' && data.column.index === 3) {
                    data.cell.styles.textColor = data.cell.raw === 'Ausente'
                        ? [239, 68, 68] : [245, 158, 11];
                }
            },
            margin: { left: 14, right: 14 }
        });


        const pageH2 = doc.internal.pageSize.height;
        doc.setDrawColor(226, 232, 240);
        doc.line(14, pageH2 - 12, 283, pageH2 - 12);
        doc.setTextColor(148, 163, 184);
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(8);
        doc.text('SmartKids Assist © 2026 — Sistema de Control de Asistencia Escolar para Educacion Inicial', 14, pageH2 - 7);
        doc.text('Pag. 2', 283, pageH2 - 7, { align: 'right' });
    }

    doc.save('Reporte_Asistencia_<?= $mes_nombre ?>_<?= $anio ?>.pdf');
}

function toggleDetalle(id){
    const fila    = document.getElementById('detalle-' + id);
    const trigger = fila.previousElementSibling;
    const abierta = fila.classList.contains('visible');
    fila.classList.toggle('visible', !abierta);
    trigger.classList.toggle('abierta', !abierta);
}
</script>

</body>
</html>
