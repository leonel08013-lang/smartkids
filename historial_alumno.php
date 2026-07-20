<?php
require_once("auth.php");
include("conexion.php");

$rol = $_SESSION['rol'] ?? 'profesor';

$id = intval($_GET['id'] ?? 0);
if(!$id){ header("Location: estudiantes.php"); exit(); }


$stmt = $conexion->prepare("SELECT * FROM estudiantes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$alumno = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$alumno){ header("Location: estudiantes.php"); exit(); }


$mes  = isset($_GET['mes'])  ? intval($_GET['mes'])  : intval(date('m'));
$anio = isset($_GET['anio']) ? intval($_GET['anio']) : intval(date('Y'));


$stmt2 = $conexion->prepare(
    "SELECT fecha, estado, justificacion FROM asistencia
     WHERE id_estudiante = ? AND MONTH(fecha) = ? AND YEAR(fecha) = ?
     ORDER BY fecha ASC"
);
$stmt2->bind_param("iii", $id, $mes, $anio);
$stmt2->execute();
$res = $stmt2->get_result();
$registros = [];
while($r = $res->fetch_assoc()) $registros[$r['fecha']] = $r;
$stmt2->close();


$stmt3 = $conexion->prepare(
    "SELECT
        SUM(estado='presente') AS total_p,
        SUM(estado='ausente')  AS total_a,
        SUM(estado='tardanza') AS total_t,
        COUNT(*) AS total
     FROM asistencia WHERE id_estudiante = ?"
);
$stmt3->bind_param("i", $id);
$stmt3->execute();
$resumen = $stmt3->get_result()->fetch_assoc();
$stmt3->close();


$total_dias = cal_days_in_month(CAL_GREGORIAN, $mes, $anio);
$dias_habiles = 0;
$dias_mes = [];
for($d = 1; $d <= $total_dias; $d++){
    $dow = date('N', mktime(0,0,0,$mes,$d,$anio));
    if($dow < 6){
        $dias_habiles++;
        $dias_mes[] = date('Y-m-d', mktime(0,0,0,$mes,$d,$anio));
    }
}

$meses_es = ['','Enero','Febrero','Marzo','Abril','Mayo','Junio',
             'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
$dias_semana = ['','Lun','Mar','Mié','Jue','Vie'];


$p_mes = 0; $a_mes = 0; $t_mes = 0; $sin_registro = 0;
foreach($dias_mes as $fecha){
    if(isset($registros[$fecha])){
        $e = $registros[$fecha]['estado'];
        if($e==='presente') $p_mes++;
        elseif($e==='ausente') $a_mes++;
        elseif($e==='tardanza') $t_mes++;
    } else {
        $sin_registro++;
    }
}
$pct_asist = $dias_habiles > 0 ? round(($p_mes / $dias_habiles) * 100) : 0;

$iniciales = strtoupper(substr($alumno['nombre'],0,1).substr($alumno['apellido'],0,1));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial - <?= htmlspecialchars($alumno['nombre'].' '.$alumno['apellido']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{
            --azul:#2563eb;--azul-dark:#1d4ed8;
            --verde:#10b981;--verde-dark:#059669;
            --rojo:#ef4444;--amarillo:#f59e0b;--morado:#8b5cf6;
            --gris-bg:#f0f4ff;--blanco:#fff;
            --texto:#1e293b;--subtexto:#64748b;
        }
        body{font-family:'Nunito',sans-serif;background:var(--gris-bg);color:var(--texto);}

        header{background:var(--azul);padding:14px 32px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 8px rgba(37,99,235,.35);flex-wrap:wrap;gap:10px;}
        header h1{color:#fff;font-size:20px;font-weight:800;}
        .header-right{display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
        .nav-links{display:flex;gap:6px;flex-wrap:wrap;}
        .nav-links a{color:rgba(255,255,255,.85);text-decoration:none;font-size:13px;font-weight:600;padding:6px 12px;border-radius:6px;transition:background .2s;}
        .nav-links a:hover{background:rgba(255,255,255,.15);}
        .nav-links a.active{background:rgba(255,255,255,.2);}
        .badge-rol{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.5px;}
        .badge-admin{background:#fef08a;color:#78350f;border:1.5px solid #fbbf24;}
        .badge-profesor{background:rgba(255,255,255,.15);color:#fff;border:1.5px solid rgba(255,255,255,.3);}
        .badge-directora{background:#ede9fe;color:#5b21b6;border:1.5px solid #c4b5fd;}
        .badge-auxiliar{background:#cffafe;color:#155e75;border:1.5px solid #67e8f9;}
        .docente-info{color:rgba(255,255,255,.75);font-size:12px;font-weight:600;}
        .btn-logout{background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.3);padding:6px 12px;border-radius:6px;font-size:13px;font-weight:700;text-decoration:none;transition:background .2s;}
        .btn-logout:hover{background:rgba(239,68,68,.5);border-color:transparent;}

        .contenedor{max-width:1000px;margin:32px auto;padding:0 24px 60px;}


        .breadcrumb{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--subtexto);margin-bottom:24px;font-weight:600;}
        .breadcrumb a{color:var(--azul);text-decoration:none;}
        .breadcrumb a:hover{text-decoration:underline;}
        .breadcrumb span{color:var(--subtexto);}


        .perfil-card{background:var(--blanco);border-radius:18px;box-shadow:0 2px 12px rgba(0,0,0,.08);padding:28px 32px;margin-bottom:24px;display:flex;align-items:center;gap:28px;flex-wrap:wrap;}
        .perfil-avatar{width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#dbeafe,#93c5fd);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:26px;color:#1d4ed8;flex-shrink:0;}
        .perfil-info{flex:1;min-width:180px;}
        .perfil-nombre{font-size:22px;font-weight:800;margin-bottom:6px;}
        .perfil-meta{display:flex;flex-wrap:wrap;gap:10px;margin-top:8px;}
        .meta-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;}
        .meta-grado{background:#ede9fe;color:#6d28d9;}
        .meta-seccion{background:#dcfce7;color:#15803d;}
        .meta-edad{background:#dbeafe;color:#1d4ed8;}
        .perfil-wa{margin-top:8px;}
        .btn-wa{display:inline-flex;align-items:center;gap:5px;padding:5px 12px;background:#dcfce7;color:#15803d;border-radius:6px;font-size:12px;font-weight:700;text-decoration:none;}
        .btn-wa:hover{background:#bbf7d0;}
        .perfil-actions{display:flex;gap:10px;flex-wrap:wrap;margin-left:auto;}
        .btn{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;border:none;text-decoration:none;font-family:'Nunito',sans-serif;transition:transform .15s,box-shadow .15s,background .2s;}
        .btn:hover{transform:translateY(-1px);box-shadow:0 4px 12px rgba(0,0,0,.15);}
        .btn-azul{background:var(--azul);color:#fff;}
        .btn-azul:hover{background:var(--azul-dark);}
        .btn-gris{background:#e2e8f0;color:var(--texto);}
        .btn-gris:hover{background:#cbd5e1;}
        .btn-rojo{background:#fee2e2;color:#dc2626;border:none;}
        .btn-rojo:hover{background:var(--rojo);color:#fff;}


        .modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;align-items:center;justify-content:center;}
        .modal-overlay.activo{display:flex;}
        .modal{background:#fff;border-radius:16px;padding:32px 36px;max-width:400px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,.2);text-align:center;animation:popIn .2s ease;}
        @keyframes popIn{from{transform:scale(.9);opacity:0}to{transform:scale(1);opacity:1}}
        .modal-icono{font-size:46px;margin-bottom:12px;}
        .modal h3{font-size:18px;font-weight:800;margin-bottom:8px;}
        .modal p{font-size:14px;color:var(--subtexto);line-height:1.5;margin-bottom:24px;}
        .modal p strong{color:var(--texto);}
        .modal-btns{display:flex;gap:12px;justify-content:center;}
        .modal-btns a,.modal-btns button{padding:10px 24px;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none;border:none;font-family:'Nunito',sans-serif;transition:background .2s,transform .15s;}
        .btn-cancelar{background:#e2e8f0;color:var(--texto);}
        .btn-cancelar:hover{background:#cbd5e1;}
        .btn-confirmar-del{background:var(--rojo);color:#fff;}
        .btn-confirmar-del:hover{background:#dc2626;}


        .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin-bottom:24px;}
        .stat-card{background:var(--blanco);border-radius:14px;padding:18px 20px;box-shadow:0 2px 10px rgba(0,0,0,.07);display:flex;align-items:center;gap:14px;}
        .stat-icon{width:42px;height:42px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
        .stat-icon.verde{background:#d1fae5;} .stat-icon.rojo{background:#fee2e2;}
        .stat-icon.amarillo{background:#fef3c7;} .stat-icon.azul{background:#dbeafe;}
        .stat-icon.gris{background:#f1f5f9;}
        .stat-num{font-size:22px;font-weight:800;line-height:1;}
        .stat-etq{font-size:11px;font-weight:700;color:var(--subtexto);text-transform:uppercase;letter-spacing:.5px;margin-top:3px;}
        .stat-num.verde{color:var(--verde);} .stat-num.rojo{color:var(--rojo);}
        .stat-num.amarillo{color:var(--amarillo);} .stat-num.azul{color:var(--azul);}
        .stat-num.gris{color:var(--subtexto);}


        .progreso-card{background:var(--blanco);border-radius:14px;padding:18px 24px;box-shadow:0 2px 10px rgba(0,0,0,.07);margin-bottom:24px;display:flex;align-items:center;gap:20px;flex-wrap:wrap;}
        .prog-label{font-size:13px;font-weight:700;color:var(--subtexto);white-space:nowrap;}
        .prog-bar-wrap{flex:1;min-width:200px;background:#f1f5f9;border-radius:8px;height:14px;overflow:hidden;}
        .prog-bar{height:100%;border-radius:8px;transition:width .5s ease;}
        .prog-pct{font-size:18px;font-weight:800;white-space:nowrap;}


        .filtros{background:var(--blanco);border-radius:14px;padding:16px 20px;box-shadow:0 2px 10px rgba(0,0,0,.07);display:flex;gap:14px;flex-wrap:wrap;align-items:flex-end;margin-bottom:20px;}
        .filtro-campo{display:flex;flex-direction:column;gap:4px;}
        .filtro-campo label{font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.5px;color:var(--subtexto);}
        .filtro-campo select{padding:8px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:13px;font-family:'Nunito',sans-serif;outline:none;color:var(--texto);}
        .filtro-campo select:focus{border-color:var(--azul);}


        .card{background:var(--blanco);border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,.07);overflow:hidden;}
        .card-header{padding:16px 22px;border-bottom:1.5px solid #f1f5f9;font-size:15px;font-weight:800;display:flex;justify-content:space-between;align-items:center;}
        .tabla-wrap{overflow-x:auto;}
        table{width:100%;border-collapse:collapse;}
        thead{background:#f8faff;}
        thead th{padding:12px 18px;text-align:left;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.7px;color:var(--subtexto);border-bottom:2px solid #e2e8f0;}
        tbody tr{border-bottom:1px solid #f1f5f9;transition:background .15s;}
        tbody tr:hover{background:#fafbff;}
        tbody td{padding:12px 18px;font-size:13px;}

        .estado-pill{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;}
        .pill-presente{background:#dcfce7;color:#15803d;}
        .pill-ausente{background:#fee2e2;color:#dc2626;}
        .pill-tardanza{background:#fef3c7;color:#92400e;}
        .pill-sinregistro{background:#f1f5f9;color:#94a3b8;}

        .justif-text{font-size:12px;color:var(--subtexto);font-style:italic;}
        .vacio{padding:40px;text-align:center;color:var(--subtexto);font-size:13px;font-weight:600;}
    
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
        <p>Estás por eliminar a <strong><?= htmlspecialchars($alumno['nombre'].' '.$alumno['apellido']) ?></strong>. Esto borrará también todos sus registros de asistencia y <strong>no se puede deshacer</strong>.</p>
        <div class="modal-btns">
            <button class="btn-cancelar" onclick="document.getElementById('modalEliminar').classList.remove('activo')">Cancelar</button>
            <a href="estudiantes.php?eliminar=<?= $alumno['id'] ?>" class="btn-confirmar-del">Sí, eliminar</a>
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
        <span class="badge-rol <?= $badge_clases[$rol] ?? '' ?>"><?= $badge_labels[$rol] ?? '' ?></span>
        <span class="docente-info">👤 <?= htmlspecialchars($_SESSION['docente_nombre'] ?? '') ?></span>
        <a href="cerrar_sesion.php" class="btn-logout">🚪 Cerrar sesión</a>
    </div>
</header>

<div class="contenedor">


    <div class="breadcrumb">
        <a href="estudiantes.php">← Estudiantes</a>
        <span>/</span>
        <span>Historial de <?= htmlspecialchars($alumno['nombre'].' '.$alumno['apellido']) ?></span>
    </div>


    <div class="perfil-card">
        <div class="perfil-avatar"><?= $iniciales ?></div>
        <div class="perfil-info">
            <div class="perfil-nombre"><?= htmlspecialchars($alumno['apellido'].', '.$alumno['nombre']) ?></div>
            <div class="perfil-meta">
                <span class="meta-badge meta-edad">👶 <?= $alumno['edad'] ?> años</span>
                <span class="meta-badge meta-grado">🎓 <?= htmlspecialchars($alumno['grado']) ?></span>
                <span class="meta-badge meta-seccion">🏫 <?= htmlspecialchars($alumno['grado']) ?></span>
            </div>
            <?php if($alumno['whatsapp_padre']): ?>
            <div class="perfil-wa" style="margin-top:10px;">
                <a href="https://wa.me/<?= htmlspecialchars($alumno['whatsapp_padre']) ?>" target="_blank" class="btn-wa">
                    💬 <?= htmlspecialchars($alumno['whatsapp_padre']) ?>
                </a>
            </div>
            <?php endif; ?>
        </div>
        <?php if($rol === 'admin'): ?>
        <div class="perfil-actions">
            <button class="btn btn-rojo" onclick="document.getElementById('modalEliminar').classList.add('activo')">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                Eliminar
            </button>
            <a href="estudiantes.php" class="btn btn-gris">← Volver</a>
        </div>
        <?php else: ?>
        <div class="perfil-actions">
            <a href="estudiantes.php" class="btn btn-gris">← Volver</a>
        </div>
        <?php endif; ?>
    </div>


    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon verde">✅</div>
            <div><div class="stat-num verde"><?= intval($resumen['total_p']) ?></div><div class="stat-etq">Total asistencias</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon rojo">❌</div>
            <div><div class="stat-num rojo"><?= intval($resumen['total_a']) ?></div><div class="stat-etq">Total ausencias</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amarillo">⏰</div>
            <div><div class="stat-num amarillo"><?= intval($resumen['total_t']) ?></div><div class="stat-etq">Total tardanzas</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon azul">📋</div>
            <div><div class="stat-num azul"><?= intval($resumen['total']) ?></div><div class="stat-etq">Días registrados</div></div>
        </div>
    </div>


    <form method="GET">
        <input type="hidden" name="id" value="<?= $alumno['id'] ?>">
        <div class="filtros">
            <div class="filtro-campo">
                <label>Mes</label>
                <select name="mes">
                    <?php foreach($meses_es as $num => $nombre):
                        if($num === 0) continue; ?>
                    <option value="<?= $num ?>" <?= $mes == $num ? 'selected' : '' ?>><?= $nombre ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filtro-campo">
                <label>Año</label>
                <select name="anio">
                    <?php for($y = date('Y'); $y >= date('Y')-2; $y--): ?>
                    <option value="<?= $y ?>" <?= $anio == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-azul" style="padding:8px 18px;font-size:13px;">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                Filtrar
            </button>
        </div>
    </form>


    <?php
    $color_barra = $pct_asist >= 90 ? '#10b981' : ($pct_asist >= 75 ? '#f59e0b' : '#ef4444');
    ?>
    <div class="progreso-card" style="border-left: 4px solid <?= $color_barra ?>;">
        <div class="prog-label">Asistencia en <?= $meses_es[$mes] ?> <?= $anio ?></div>
        <div class="prog-bar-wrap">
            <div class="prog-bar" style="width:<?= $pct_asist ?>%;background:<?= $color_barra ?>;"></div>
        </div>
        <div class="prog-pct" style="color:<?= $color_barra ?>;"><?= $pct_asist ?>%</div>
        <div style="font-size:12px;color:var(--subtexto);font-weight:600;white-space:nowrap;">
            <?= $p_mes ?>P &nbsp;·&nbsp; <?= $a_mes ?>A &nbsp;·&nbsp; <?= $t_mes ?>T &nbsp;·&nbsp; <?= $dias_habiles ?> días hábiles
        </div>
    </div>


    <div class="card">
        <div class="card-header">
            📅 Historial — <?= $meses_es[$mes] ?> <?= $anio ?>
            <span style="font-size:12px;color:var(--subtexto);font-weight:600;"><?= count($registros) ?> de <?= $dias_habiles ?> días registrados</span>
        </div>
        <div class="tabla-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Fecha</th>
                        <th>Día</th>
                        <th>Estado</th>
                        <th>Justificación</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(empty($dias_mes)): ?>
                    <tr><td colspan="5"><div class="vacio">No hay días hábiles en este período.</div></td></tr>
                <?php else:
                    $fila_num = 1;
                    foreach($dias_mes as $fecha):
                        $reg = $registros[$fecha] ?? null;
                        $estado = $reg ? $reg['estado'] : null;
                        $justif = $reg ? $reg['justificacion'] : '';
                        $dow_num = date('N', strtotime($fecha));
                        $fecha_fmt = date('d/m/Y', strtotime($fecha));
                        $es_hoy = ($fecha === date('Y-m-d'));
                ?>
                    <tr <?= $es_hoy ? 'style="background:#eff6ff;"' : '' ?>>
                        <td style="color:var(--subtexto);font-size:12px;"><?= $fila_num++ ?></td>
                        <td style="font-weight:700;"><?= $fecha_fmt ?> <?= $es_hoy ? '<span style="font-size:10px;background:#dbeafe;color:#1d4ed8;padding:1px 6px;border-radius:10px;font-weight:700;">HOY</span>' : '' ?></td>
                        <td style="color:var(--subtexto);"><?= $dias_semana[$dow_num] ?? '' ?></td>
                        <td>
                            <?php if($estado === 'presente'): ?>
                                <span class="estado-pill pill-presente">✅ Presente</span>
                            <?php elseif($estado === 'ausente'): ?>
                                <span class="estado-pill pill-ausente">❌ Ausente</span>
                            <?php elseif($estado === 'tardanza'): ?>
                                <span class="estado-pill pill-tardanza">⏰ Tardanza</span>
                            <?php else: ?>
                                <span class="estado-pill pill-sinregistro">— Sin registro</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($justif): ?>
                                <span class="justif-text">📋 <?= htmlspecialchars($justif) ?></span>
                            <?php else: ?>
                                <span style="color:#cbd5e1;font-size:12px;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
