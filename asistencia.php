<?php
require_once("auth.php");
require_once __DIR__ . "/logger.php";
include("conexion.php");

$rol = $_SESSION['rol'] ?? 'profesor';

$seccion_prof = $_SESSION['seccion_asignada'] ?? '';


if($rol === 'directora' || $rol === 'auxiliar'){
    smartkids_log('WARNING', 'ASISTENCIA', 'Acceso bloqueado al registro de asistencia por rol no autorizado', [
        'rol' => $rol
    ]);
    header("Location: dashboard.php?error=permiso");
    exit();
}

$fecha_hoy = date('Y-m-d');
$mensaje   = "";


function es_dia_habil($fecha){
    $dow = date('N', strtotime($fecha));
    return $dow >= 1 && $dow <= 5;
}


if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_asistencia'])){
    $fecha      = $conexion->real_escape_string($_POST['fecha']);
    $grado_post = $conexion->real_escape_string($_POST['grado_filtro'] ?? '');


    if(!es_dia_habil($fecha)){
        smartkids_log('WARNING', 'ASISTENCIA', 'Registro bloqueado por fecha no hábil', ['fecha' => $fecha]);
        header("Location: asistencia.php?fecha=" . urlencode($fecha) . "&error=finde");
        exit();
    }


    if($rol === 'profesor' && $fecha !== $fecha_hoy){
        smartkids_log('WARNING', 'ASISTENCIA', 'Profesor intentó registrar asistencia en una fecha no permitida', [
            'fecha_solicitada' => $fecha,
            'fecha_actual' => $fecha_hoy
        ]);
        header("Location: asistencia.php?fecha=" . urlencode($fecha) . "&error=fechapasada");
        exit();
    }


    if($rol === 'profesor' && $seccion_prof){

        $chk_ya = $conexion->prepare(
            "SELECT COUNT(*) AS total FROM asistencia a
             INNER JOIN estudiantes e ON e.id = a.id_estudiante
             WHERE a.fecha = ? AND e.grado = ?"
        );
        $chk_ya->bind_param("ss", $fecha, $seccion_prof);
        $chk_ya->execute();
        $ya_existe = $chk_ya->get_result()->fetch_assoc()['total'] ?? 0;
        $chk_ya->close();
        if($ya_existe > 0){
            smartkids_log('WARNING', 'ASISTENCIA', 'Registro duplicado de asistencia bloqueado', [
                'fecha' => $fecha,
                'seccion' => $seccion_prof
            ]);
            header("Location: asistencia.php?fecha=" . urlencode($fecha) . "&error=yaregistrado&grado=" . urlencode($grado_post));
            exit();
        }
    }

    $cantidad_guardada = 0;
    $cantidad_errores = 0;
    foreach(($_POST['asistencia'] ?? []) as $id_estudiante => $estado){
        $id_estudiante = intval($id_estudiante);
        $estado = in_array($estado, ['presente','ausente','tardanza']) ? $estado : 'ausente';
        $justificacion = trim($_POST['justificacion'][$id_estudiante] ?? '');


        if($rol === 'profesor' && $seccion_prof){
            $chk = $conexion->prepare("SELECT id FROM estudiantes WHERE id=? AND grado=?");
            $chk->bind_param("is", $id_estudiante, $seccion_prof);
            $chk->execute();
            if($chk->get_result()->num_rows === 0){ $chk->close(); continue; }
            $chk->close();
        }

        $conexion->query("DELETE FROM asistencia WHERE id_estudiante=$id_estudiante AND fecha='$fecha'");
        $stmt = $conexion->prepare("INSERT INTO asistencia (id_estudiante, fecha, estado, justificacion) VALUES (?,?,?,?)");
        $stmt->bind_param("isss", $id_estudiante, $fecha, $estado, $justificacion);
        if($stmt->execute()){
            $cantidad_guardada++;
        } else {
            $cantidad_errores++;
            smartkids_log('ERROR', 'ASISTENCIA', 'Error al guardar un registro de asistencia', [
                'estudiante_id' => $id_estudiante,
                'fecha' => $fecha,
                'error_sql' => $stmt->error
            ]);
        }
        $stmt->close();
    }

    smartkids_log(
        $cantidad_errores === 0 ? 'INFO' : 'ERROR',
        'ASISTENCIA',
        $cantidad_errores === 0 ? 'Asistencia registrada correctamente' : 'Asistencia guardada con errores parciales',
        [
            'fecha' => $fecha,
            'grado' => $grado_post,
            'registros_guardados' => $cantidad_guardada,
            'errores' => $cantidad_errores
        ]
    );

    $params = 'fecha=' . urlencode($fecha) . '&guardado=1';
    if($grado_post) $params .= '&grado=' . urlencode($grado_post);
    header("Location: asistencia.php?" . $params);
    exit();
}


$mensaje = isset($_GET['guardado']) ? "✅ Asistencia guardada correctamente." : "";

$filtro_fecha = isset($_GET['fecha']) ? $_GET['fecha'] : $fecha_hoy;


if($rol === 'profesor' && $seccion_prof){
    $filtro_grado = $seccion_prof;
} else {
    $filtro_grado = isset($_GET['grado']) ? $conexion->real_escape_string($_GET['grado']) : '';
}

$es_finde = !es_dia_habil($filtro_fecha);


$es_hoy = ($filtro_fecha === $fecha_hoy);


$es_pasado = ($filtro_fecha < $fecha_hoy);


$ya_registrado_fecha = false;
if($rol === 'profesor' && $seccion_prof){
    $chk2 = $conexion->prepare(
        "SELECT COUNT(*) AS total FROM asistencia a
         INNER JOIN estudiantes e ON e.id = a.id_estudiante
         WHERE a.fecha = ? AND e.grado = ?"
    );
    $chk2->bind_param("ss", $filtro_fecha, $seccion_prof);
    $chk2->execute();
    $ya_registrado_fecha = ($chk2->get_result()->fetch_assoc()['total'] ?? 0) > 0;
    $chk2->close();
}


$razon_bloqueo = '';
if($rol === 'profesor'){
    if($es_finde)                $razon_bloqueo = 'finde';
    elseif($es_pasado)           $razon_bloqueo = 'pasado';
    elseif($ya_registrado_fecha) $razon_bloqueo = 'yaregistrado';
}

$puede_guardar = !$es_finde && (
    $rol === 'admin' ||
    ($rol === 'profesor' && $es_hoy && !$ya_registrado_fecha)
);


if($filtro_grado){
    $stmt_est = $conexion->prepare("SELECT * FROM estudiantes WHERE grado=? ORDER BY apellido, nombre");
    $stmt_est->bind_param("s", $filtro_grado);
    $stmt_est->execute();
    $estudiantes = $stmt_est->get_result();
    $stmt_est->close();
} else {
    $estudiantes = mysqli_query($conexion, "SELECT * FROM estudiantes ORDER BY apellido, nombre");
}


$ya_registrada = []; $justificaciones_prev = [];
if($estudiantes && $estudiantes->num_rows > 0){
    $ids = [];
    while($e = $estudiantes->fetch_assoc()) $ids[] = $e['id'];
    $estudiantes->data_seek(0);
    if($ids){
        $ids_str = implode(',', $ids);
        $res_prev = mysqli_query($conexion,
            "SELECT id_estudiante, estado, justificacion FROM asistencia
             WHERE fecha='$filtro_fecha' AND id_estudiante IN ($ids_str)");
        while($r = mysqli_fetch_assoc($res_prev)){
            $ya_registrada[$r['id_estudiante']] = $r['estado'];
            $justificaciones_prev[$r['id_estudiante']] = $r['justificacion'];
        }
    }
}


$grados_disponibles = ['Inicial 3 años', 'Inicial 4 años', 'Inicial 5 años'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Asistencia - SmartKids Assist</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --azul:#2563eb; --azul-dark:#1d4ed8;
            --verde:#10b981; --verde-dark:#059669;
            --rojo:#ef4444; --amarillo:#f59e0b;
            --morado:#8b5cf6;
            --gris-bg:#f0f4ff; --blanco:#fff;
            --texto:#1e293b; --subtexto:#64748b;
        }
        body { font-family: 'Nunito', sans-serif; background: var(--gris-bg); color: var(--texto); }

        header { background: var(--azul); padding: 14px 32px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(37,99,235,.35); flex-wrap: wrap; gap: 10px; }
        header h1 { color: #fff; font-size: 20px; font-weight: 800; }
        .header-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .nav-links { display: flex; gap: 6px; flex-wrap: wrap; }
        .nav-links a { color: rgba(255,255,255,.85); text-decoration: none; font-size: 13px; font-weight: 600; padding: 6px 12px; border-radius: 6px; transition: background .2s; }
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
        .cab { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
        .cab h2 { font-size: 22px; font-weight: 800; }

        .banner-seccion { background: linear-gradient(135deg, #10b981, #059669); color: #fff; border-radius: 12px; padding: 14px 20px; margin-bottom: 20px; font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 10px; }

        .filtros { background: var(--blanco); border-radius: 14px; padding: 20px 24px; box-shadow: 0 2px 10px rgba(0,0,0,.07); display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 24px; }
        .filtro-campo { display: flex; flex-direction: column; gap: 5px; }
        .filtro-campo label { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px; color: var(--subtexto); }
        .filtro-campo select, .filtro-campo input[type=date] { padding: 9px 14px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 14px; font-family: 'Nunito', sans-serif; outline: none; color: var(--texto); transition: border-color .2s; }
        .filtro-campo select:focus, .filtro-campo input:focus { border-color: var(--azul); }

        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; border: none; text-decoration: none; font-family: 'Nunito', sans-serif; transition: transform .15s, box-shadow .15s, background .2s; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,.15); }
        .btn-azul { background: var(--azul); color: #fff; }
        .btn-azul:hover { background: var(--azul-dark); }
        .btn-gris { background: #e2e8f0; color: var(--texto); }
        .btn-gris:hover { background: #cbd5e1; }

        .alerta { background: #dcfce7; border: 1.5px solid #86efac; color: #15803d; padding: 12px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; margin-bottom: 20px; }
        .alerta-warn { background: #fffbeb; border: 1.5px solid #fcd34d; color: #92400e; padding: 16px 24px; border-radius: 12px; font-weight: 700; font-size: 14px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alerta-error { background: #fee2e2; border: 1.5px solid #fca5a5; color: #991b1b; padding: 16px 24px; border-radius: 12px; font-weight: 700; font-size: 14px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alerta-info  { background: #eff6ff; border: 1.5px solid #bfdbfe; color: #1e40af; padding: 16px 24px; border-radius: 12px; font-weight: 700; font-size: 14px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .form-bloqueado { opacity: 0.5; pointer-events: none; user-select: none; }

        .contadores { display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
        .contador { background: var(--blanco); border-radius: 12px; padding: 14px 20px; flex: 1; min-width: 130px; box-shadow: 0 2px 8px rgba(0,0,0,.06); display: flex; flex-direction: column; gap: 4px; }
        .contador .num { font-size: 26px; font-weight: 800; }
        .contador .etq { font-size: 12px; font-weight: 700; color: var(--subtexto); text-transform: uppercase; }
        .contador.total .num { color: var(--azul); }
        .contador.presentes .num { color: var(--verde); }
        .contador.ausentes .num { color: var(--rojo); }
        .contador.tardanza .num { color: var(--amarillo); }

        .card { background: var(--blanco); border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,.08); overflow: hidden; }
        .toolbar { background: #f8faff; padding: 14px 24px; border-bottom: 1.5px solid #e2e8f0; display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .toolbar span { font-size: 13px; font-weight: 700; color: var(--subtexto); }
        .qbtn { padding: 6px 14px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; border: none; font-family: 'Nunito', sans-serif; transition: .15s; }
        .qbtn-verde { background: #dcfce7; color: #15803d; }
        .qbtn-verde:hover { background: #bbf7d0; }
        .qbtn-rojo  { background: #fee2e2; color: #b91c1c; }
        .qbtn-rojo:hover  { background: #fecaca; }

        table { width: 100%; border-collapse: collapse; }
        thead { background: #f8faff; }
        thead th { padding: 14px 20px; text-align: left; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .7px; color: var(--subtexto); border-bottom: 2px solid #e2e8f0; }
        tbody tr { border-bottom: 1px solid #f1f5f9; transition: background .15s; }
        tbody tr:hover { background: #f8faff; }
        tbody td { padding: 12px 20px; font-size: 14px; vertical-align: top; }

        .avatar { width: 36px; height: 36px; background: linear-gradient(135deg,#dbeafe,#93c5fd); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px; color: #1d4ed8; margin-right: 8px; vertical-align: middle; }

        .opciones-asistencia { display: flex; gap: 6px; flex-wrap: wrap; }
        .op-label { display: flex; align-items: center; gap: 5px; padding: 6px 13px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: .15s; border: 2px solid transparent; }
        .op-label input[type=radio] { display: none; }
        .op-label.presente { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }
        .op-label.presente:has(input:checked) { background: #dcfce7; border-color: var(--verde); box-shadow: 0 0 0 3px rgba(16,185,129,.15); }
        .op-label.tardanza { background: #fffbeb; color: #92400e; border-color: #fde68a; }
        .op-label.tardanza:has(input:checked) { background: #fef3c7; border-color: var(--amarillo); box-shadow: 0 0 0 3px rgba(245,158,11,.15); }
        .op-label.ausente  { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        .op-label.ausente:has(input:checked)  { background: #fee2e2; border-color: var(--rojo); box-shadow: 0 0 0 3px rgba(239,68,68,.15); }

        .justif-wrap { margin-top: 6px; display: none; }
        .justif-wrap.visible { display: block; }
        .justif-input { width: 100%; padding: 7px 12px; border: 1.5px solid #c4b5fd; border-radius: 7px; font-size: 12px; font-family: 'Nunito', sans-serif; background: #faf5ff; color: var(--texto); outline: none; }
        .justif-input:focus { border-color: var(--morado); }
        .justif-label { font-size: 11px; color: var(--morado); font-weight: 700; margin-bottom: 3px; display: block; }

        .form-footer { padding: 20px 24px; border-top: 2px solid #f0f4ff; display: flex; justify-content: flex-end; gap: 12px; align-items: center; }
        .form-footer span { font-size: 13px; color: var(--subtexto); font-weight: 600; }
        .vacio { text-align: center; padding: 60px 20px; color: var(--subtexto); }
        .vacio p { font-size: 15px; font-weight: 600; margin-top: 12px; }
    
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
            <?php if($rol === 'admin'): ?>
                <a href="estudiantes.php">Estudiantes</a>
                <a href="profesores.php">Profesores</a>
            <?php endif; ?>
            <a href="asistencia.php" class="active">Asistencia</a>
            <a href="reporters.php">Reportes</a>
            <?php if($rol !== 'directora'): ?>
            <a href="notificaciones.php">Notificaciones</a>
            <?php endif; ?>
        </nav>
        <?php
        $badge_labels = ['admin'=>'👑 ADMIN','profesor'=>'👩‍🏫 PROFESOR','auxiliar'=>'🧑‍💼 AUXILIAR','directora'=>'👀 DIRECTORA'];
        $badge_clases = ['admin'=>'badge-admin','profesor'=>'badge-profesor','auxiliar'=>'badge-auxiliar','directora'=>'badge-directora'];
        ?>
        <span class="badge-rol <?= $badge_clases[$rol] ?? 'badge-profesor' ?>"><?= $badge_labels[$rol] ?? '👩‍🏫 Profesor' ?></span>
        <span class="docente-info">👤 <?= htmlspecialchars($_SESSION['docente_nombre'] ?? '') ?></span>
        <a href="cerrar_sesion.php" class="btn-logout">🚪 Cerrar sesión</a>
    </div>
</header>

<div class="contenedor">

    <?php if($mensaje): ?><div class="alerta"><?= $mensaje ?></div><?php endif; ?>

    <div class="cab">
        <h2>📋 Registro de Asistencia</h2>

    </div>

    <?php if($rol === 'profesor' && $seccion_prof): ?>
    <div class="banner-seccion">🏫 Registrando asistencia para tu grado: <strong><?= htmlspecialchars($seccion_prof) ?></strong></div>
    <?php elseif($rol === 'profesor' && !$seccion_prof): ?>
    <div class="alerta-warn">⚠️ Tu cuenta no tiene un grado asignado. Pide al administrador que te asigne un grado en la sección de Profesores.</div>
    <?php endif; ?>


    <form method="GET" action="asistencia.php">
        <div class="filtros">
            <div class="filtro-campo">
                <label>Fecha</label>
                <input type="date" name="fecha" value="<?= htmlspecialchars($filtro_fecha) ?>" max="<?= $fecha_hoy ?>">
            </div>
            <?php if($rol === 'admin'): ?>
            <div class="filtro-campo">
                <label>Grado</label>
                <select name="grado">
                    <option value="">Todos los grados</option>
                    <?php foreach($grados_disponibles as $g): ?>
                    <option value="<?= htmlspecialchars($g) ?>" <?= $filtro_grado===$g ? 'selected':'' ?>><?= htmlspecialchars($g) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            <button type="submit" class="btn btn-azul">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                Filtrar
            </button>
        </div>
    </form>


    <?php if($es_finde): ?>
    <div class="alerta-warn">⚠️ <?= $es_hoy ? 'Hoy es' : 'El' ?> <?= $es_hoy ? 'fin de semana' : date('d/m/Y', strtotime($filtro_fecha)).' es fin de semana' ?> — no se registra asistencia los sábados ni domingos.</div>
    <?php elseif($rol === 'profesor' && $es_pasado && $ya_registrado_fecha): ?>
    <div class="alerta-info">👁️ Estás viendo la asistencia del <?= date('d/m/Y', strtotime($filtro_fecha)) ?>. Solo lectura — no se puede modificar.</div>
    <?php elseif($rol === 'profesor' && $es_pasado && !$ya_registrado_fecha): ?>
    <div class="alerta-warn">⚠️ No hay asistencia registrada para el <?= date('d/m/Y', strtotime($filtro_fecha)) ?>.</div>
    <?php elseif($rol === 'profesor' && $es_hoy && $ya_registrado_fecha): ?>
    <div class="alerta-info">🔒 Ya registraste la asistencia de hoy. No se puede modificar una vez guardada.</div>
    <?php endif; ?>

    <?php
    $total = $estudiantes ? $estudiantes->num_rows : 0;
    $presentes = 0; $ausentes = 0; $tardanzas = 0;
    foreach($ya_registrada as $est){
        if($est=='presente') $presentes++;
        elseif($est=='ausente') $ausentes++;
        elseif($est=='tardanza') $tardanzas++;
    }
    ?>

    <div class="contadores">
        <div class="contador total"><span class="num"><?= $total ?></span><span class="etq">Total</span></div>
        <div class="contador presentes"><span class="num" id="cnt-presente"><?= $presentes ?></span><span class="etq">✅ Presentes</span></div>
        <div class="contador tardanza"><span class="num" id="cnt-tardanza"><?= $tardanzas ?></span><span class="etq">⏰ Tardanzas</span></div>
        <div class="contador ausentes"><span class="num" id="cnt-ausente"><?= $ausentes ?></span><span class="etq">❌ Ausentes</span></div>
    </div>

    <form method="POST" action="asistencia.php<?= $filtro_grado ? '?grado='.urlencode($filtro_grado) : '' ?>">
        <input type="hidden" name="fecha" value="<?= htmlspecialchars($filtro_fecha) ?>">
        <input type="hidden" name="grado_filtro" value="<?= htmlspecialchars($filtro_grado) ?>">
        <input type="hidden" name="guardar_asistencia" value="1">

        <div class="card <?= !$puede_guardar ? 'form-bloqueado' : '' ?>">
            <div class="toolbar">
                <span>Marcar todos:</span>
                <button type="button" class="qbtn qbtn-verde" onclick="marcarTodos('presente')">✅ Todos Presentes</button>
                <button type="button" class="qbtn qbtn-rojo" onclick="marcarTodos('ausente')">❌ Todos Ausentes</button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Estudiante</th>
                        <th>Grado</th>
                        <th>Estado de Asistencia</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($estudiantes && $estudiantes->num_rows > 0):
                    $i = 1; $estudiantes->data_seek(0);
                    while($fila = $estudiantes->fetch_assoc()):
                        $id = $fila['id'];
                        $iniciales = strtoupper(substr($fila['nombre'],0,1).substr($fila['apellido'],0,1));
                        $estado_actual = $ya_registrada[$id] ?? 'presente';
                        $justif_actual = $justificaciones_prev[$id] ?? '';
                ?>
                <tr>
                    <td style="color:var(--subtexto);font-size:13px"><?= $i++ ?></td>
                    <td>
                        <span class="avatar"><?= $iniciales ?></span>
                        <strong><?= htmlspecialchars($fila['apellido'].', '.$fila['nombre']) ?></strong>
                    </td>
                    <td style="font-size:13px;color:var(--subtexto)"><?= htmlspecialchars($fila['grado']) ?></td>
                    <td>
                        <div class="opciones-asistencia" data-id="<?= $id ?>">
                            <label class="op-label presente">
                                <input type="radio" name="asistencia[<?= $id ?>]" value="presente" <?= $estado_actual=='presente'?'checked':'' ?> onchange="toggleJustif(<?= $id ?>, 'presente')">
                                ✅ Presente
                            </label>
                            <label class="op-label tardanza">
                                <input type="radio" name="asistencia[<?= $id ?>]" value="tardanza" <?= $estado_actual=='tardanza'?'checked':'' ?> onchange="toggleJustif(<?= $id ?>, 'tardanza')">
                                ⏰ Tardanza
                            </label>
                            <label class="op-label ausente">
                                <input type="radio" name="asistencia[<?= $id ?>]" value="ausente" <?= $estado_actual=='ausente'?'checked':'' ?> onchange="toggleJustif(<?= $id ?>, 'ausente')">
                                ❌ Ausente
                            </label>
                        </div>
                        <div class="justif-wrap <?= $estado_actual=='ausente' ? 'visible' : '' ?>" id="justif-<?= $id ?>">
                            <span class="justif-label">📋 Justificación (opcional):</span>
                            <input type="text" name="justificacion[<?= $id ?>]"
                                   class="justif-input"
                                   placeholder="Ej: Certificado médico, viaje familiar..."
                                   value="<?= htmlspecialchars($justif_actual) ?>">
                        </div>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="4">
                    <div class="vacio">
                        <svg width="56" height="56" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>
                        <p>
                        <?php if($rol === 'profesor' && !$seccion_prof): ?>
                            Tu cuenta no tiene un grado asignado. Contacta al administrador.
                        <?php else: ?>
                            No hay estudiantes registrados en este grado.
                        <?php endif; ?>
                        </p>
                    </div>
                </td></tr>
                <?php endif; ?>
                </tbody>
            </table>

            <?php if($total > 0): ?>
            <div class="form-footer">
                <span>Fecha: <strong><?= date('d/m/Y', strtotime($filtro_fecha)) ?></strong></span>
                <?php if($puede_guardar): ?>
                <button type="submit" class="btn btn-azul" style="font-size:15px;padding:12px 28px">
                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Guardar Asistencia
                </button>
                <?php else: ?>
                <span style="color:var(--subtexto);font-weight:800;font-size:13px;">
                    <?php
                    if($es_finde)                        echo '🚫 No disponible en fin de semana';
                    elseif($razon_bloqueo==='pasado')    echo '👁️ Solo lectura — fecha anterior';
                    elseif($razon_bloqueo==='yaregistrado') echo '🔒 Asistencia ya registrada';
                    else                                 echo '🔒 No disponible';
                    ?>
                </span>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </form>
</div>

<script>
function marcarTodos(estado){
    document.querySelectorAll(`input[type=radio][value="${estado}"]`).forEach(r => r.checked = true);
    document.querySelectorAll('.opciones-asistencia').forEach(g => {
        const id = g.dataset.id;
        toggleJustif(id, estado);
    });
    actualizarContadores();
}

function toggleJustif(id, estado){
    const wrap = document.getElementById('justif-' + id);
    if(wrap) wrap.classList.toggle('visible', estado === 'ausente');
    actualizarContadores();
}

function actualizarContadores(){
    let p=0,t=0,a=0;
    document.querySelectorAll('.opciones-asistencia').forEach(g => {
        const c = g.querySelector('input:checked');
        if(!c) return;
        if(c.value==='presente') p++;
        else if(c.value==='tardanza') t++;
        else if(c.value==='ausente') a++;
    });
    document.getElementById('cnt-presente').textContent = p;
    document.getElementById('cnt-tardanza').textContent = t;
    document.getElementById('cnt-ausente').textContent  = a;
}

document.addEventListener('change', e => {
    if(e.target.type === 'radio') actualizarContadores();
});
</script>
</body>
</html>
