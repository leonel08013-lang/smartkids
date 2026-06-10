<?php
require_once("auth.php");
solo_admin_o_auxiliar();
include("conexion.php");

$grados_validos = ['Inicial 3 años', 'Inicial 4 años', 'Inicial 5 años'];

function validar_texto_persona($valor){
    return preg_match("/^[\p{L}\s'-]{2,60}$/u", $valor);
}

$volver_grado = urlencode($_GET['volver_grado'] ?? '');
$url_volver = 'estudiantes.php' . ($volver_grado ? '?grado='.$volver_grado : '');

$id = intval($_GET['id'] ?? 0);
if(!$id){ header("Location: $url_volver"); exit(); }


$msg_exito = false;
$msg_error = '';
$errores_validacion = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nombre         = trim($_POST['nombre'] ?? '');
    $apellido       = trim($_POST['apellido'] ?? '');
    $edad           = intval($_POST['edad'] ?? 0);
    $grado          = trim($_POST['grado'] ?? '');
    $whatsapp_padre = preg_replace('/[^0-9]/', '', $_POST['whatsapp_padre'] ?? '');

    if(!validar_texto_persona($nombre)){
        $errores_validacion[] = 'El nombre solo debe contener letras, espacios, tildes, ñ, guion o apóstrofe. No se permiten números.';
    }

    if(!validar_texto_persona($apellido)){
        $errores_validacion[] = 'El apellido solo debe contener letras, espacios, tildes, ñ, guion o apóstrofe. No se permiten números.';
    }

    if($edad < 3 || $edad > 6){
        $errores_validacion[] = 'La edad debe estar entre 3 y 6 años.';
    }

    if(!in_array($grado, $grados_validos)){
        $errores_validacion[] = 'Debes seleccionar un grado válido.';
    }

    if($whatsapp_padre !== '' && !preg_match('/^9[0-9]{8}$/', $whatsapp_padre)){
        $errores_validacion[] = 'El número de WhatsApp debe empezar con 9 y tener exactamente 9 dígitos (ej: 987654321).';
    }

    if(empty($errores_validacion)){
        $stmt = $conexion->prepare(
            "UPDATE estudiantes SET nombre=?, apellido=?, edad=?, grado=?, whatsapp_padre=?
             WHERE id=?"
        );
        $stmt->bind_param("ssissi", $nombre, $apellido, $edad, $grado, $whatsapp_padre, $id);

        if($stmt->execute()){
            $msg_exito = true;
        } else {
            $msg_error = "Error al guardar: " . $conexion->error;
        }
        $stmt->close();
    }
}


$stmt2 = $conexion->prepare("SELECT * FROM estudiantes WHERE id = ?");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$alumno = $stmt2->get_result()->fetch_assoc();
$stmt2->close();

if(!$alumno){ header("Location: estudiantes.php"); exit(); }

$iniciales = strtoupper(substr($alumno['nombre'],0,1).substr($alumno['apellido'],0,1));
$rol = $_SESSION['rol'] ?? 'admin';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Estudiante - <?= htmlspecialchars($alumno['nombre'].' '.$alumno['apellido']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
        :root{
            --azul:#2563eb;--azul-dark:#1d4ed8;
            --verde:#10b981;--verde-dark:#059669;
            --rojo:#ef4444;--rojo-dark:#dc2626;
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
        .badge-auxiliar{background:#cffafe;color:#155e75;border:1.5px solid #67e8f9;}
        .docente-info{color:rgba(255,255,255,.75);font-size:12px;font-weight:600;}
        .btn-logout{background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.3);padding:6px 12px;border-radius:6px;font-size:13px;font-weight:700;text-decoration:none;transition:background .2s;}
        .btn-logout:hover{background:rgba(239,68,68,.5);border-color:transparent;}

        .contenedor{max-width:700px;margin:32px auto;padding:0 24px 60px;}


        .breadcrumb{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--subtexto);margin-bottom:24px;font-weight:600;}
        .breadcrumb a{color:var(--azul);text-decoration:none;}
        .breadcrumb a:hover{text-decoration:underline;}


        .perfil-mini{display:flex;align-items:center;gap:16px;margin-bottom:28px;}
        .perfil-avatar{width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,#dbeafe,#93c5fd);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:20px;color:#1d4ed8;flex-shrink:0;}
        .perfil-mini-info h2{font-size:18px;font-weight:800;}
        .perfil-mini-info p{font-size:13px;color:var(--subtexto);margin-top:3px;}


        .alerta{padding:12px 18px;border-radius:10px;font-weight:700;font-size:14px;margin-bottom:20px;display:flex;align-items:center;gap:8px;}
        .alerta-verde{background:#dcfce7;border:1.5px solid #86efac;color:#15803d;}
        .alerta-rojo{background:#fee2e2;border:1.5px solid #fca5a5;color:#991b1b;}


        .card{background:var(--blanco);border-radius:18px;box-shadow:0 2px 12px rgba(0,0,0,.08);overflow:hidden;}
        .card-header{padding:20px 28px;border-bottom:2px solid #f0f4ff;display:flex;align-items:center;gap:10px;}
        .card-header h3{font-size:16px;font-weight:800;color:var(--azul);}
        .card-body{padding:28px;}


        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;}
        @media(max-width:540px){.form-grid{grid-template-columns:1fr;}}
        .campo{display:flex;flex-direction:column;gap:5px;}
        .campo.full{grid-column:1/-1;}
        .campo label{font-size:11px;font-weight:800;color:var(--subtexto);text-transform:uppercase;letter-spacing:.5px;}
        .campo input,.campo select{
            width:100%;padding:11px 14px;border:1.5px solid #e2e8f0;
            border-radius:8px;font-size:14px;font-family:'Nunito',sans-serif;
            color:var(--texto);outline:none;transition:border-color .2s,box-shadow .2s;
            background:#fff;
        }
        .campo input:focus,.campo select:focus{border-color:var(--azul);box-shadow:0 0 0 3px rgba(37,99,235,.1);}
        .campo-wa label{color:#15803d;}
        .campo-wa input{border-color:#86efac;}
        .campo-wa input:focus{border-color:var(--verde);box-shadow:0 0 0 3px rgba(16,185,129,.1);}
        .wa-hint{font-size:11px;color:var(--subtexto);margin-top:2px;}


        .form-footer{display:flex;gap:12px;justify-content:flex-end;margin-top:24px;flex-wrap:wrap;}
        .btn{display:inline-flex;align-items:center;gap:7px;padding:11px 22px;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer;border:none;text-decoration:none;font-family:'Nunito',sans-serif;transition:transform .15s,box-shadow .15s,background .2s;}
        .btn:hover{transform:translateY(-1px);box-shadow:0 4px 12px rgba(0,0,0,.15);}
        .btn-azul{background:var(--azul);color:#fff;}
        .btn-azul:hover{background:var(--azul-dark);}
        .btn-gris{background:#e2e8f0;color:var(--texto);}
        .btn-gris:hover{background:#cbd5e1;}
        .btn-morado{background:#8b5cf6;color:#fff;}
        .btn-morado:hover{background:#7c3aed;}


        .divider{border:none;border-top:1.5px solid #f1f5f9;margin:20px 0;}
    </style>
</head>
<body>

<header>
    <h1>🎓 SmartKids Assist</h1>
    <div class="header-right">
        <nav class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="<?= $url_volver ?>" class="active">Estudiantes</a>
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
        <span class="badge-rol <?= $badge_clases[$rol] ?? 'badge-admin' ?>"><?= $badge_labels[$rol] ?? '👑 ADMIN' ?></span>
        <span class="docente-info">👤 <?= htmlspecialchars($_SESSION['docente_nombre'] ?? '') ?></span>
        <a href="cerrar_sesion.php" class="btn-logout">🚪 Cerrar sesión</a>
    </div>
</header>

<div class="contenedor">


    <div class="breadcrumb">
        <a href="<?= $url_volver ?>">← Estudiantes</a>
        <span>/</span>
        <a href="historial_alumno.php?id=<?= $alumno['id'] ?>">Historial</a>
        <span>/</span>
        <span>Editar</span>
    </div>


    <div class="perfil-mini">
        <div class="perfil-avatar"><?= $iniciales ?></div>
        <div class="perfil-mini-info">
            <h2><?= htmlspecialchars($alumno['apellido'].', '.$alumno['nombre']) ?></h2>
            <p>ID #<?= $alumno['id'] ?> &nbsp;·&nbsp; <?= htmlspecialchars($alumno['grado']) ?></p>
        </div>
    </div>

    <?php if($msg_exito): ?>
    <div class="alerta alerta-verde">✅ Datos actualizados correctamente.</div>
    <?php elseif(!empty($errores_validacion)): ?>
    <div class="alerta alerta-rojo">⚠️ <?= htmlspecialchars(implode(' ', $errores_validacion)) ?></div>
    <?php elseif($msg_error): ?>
    <div class="alerta alerta-rojo">❌ <?= htmlspecialchars($msg_error) ?></div>
    <?php endif; ?>


    <div class="card">
        <div class="card-header">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            <h3>Editar datos del estudiante</h3>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="form-grid">
                    <div class="campo">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="solo-letras" value="<?= htmlspecialchars($alumno['nombre']) ?>" maxlength="60" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s'\-]{2,60}" title="Solo letras, espacios, tildes, ñ, guion o apóstrofe. No números." required placeholder="Ej: María">
                    </div>
                    <div class="campo">
                        <label>Apellido</label>
                        <input type="text" name="apellido" class="solo-letras" value="<?= htmlspecialchars($alumno['apellido']) ?>" maxlength="60" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s'\-]{2,60}" title="Solo letras, espacios, tildes, ñ, guion o apóstrofe. No números." required placeholder="Ej: García">
                    </div>
                    <div class="campo">
                        <label>Edad</label>
                        <input type="number" name="edad" min="3" max="6" step="1" value="<?= intval($alumno['edad']) ?>" required>
                    </div>
                    <div class="campo">
                        <label>Grado</label>
                        <select name="grado" required>
                            <option value="">-- Seleccionar --</option>
                            <?php foreach(['Inicial 3 años','Inicial 4 años','Inicial 5 años'] as $g): ?>
                            <option value="<?= $g ?>" <?= $alumno['grado']===$g ? 'selected':'' ?>><?= $g ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="campo campo-wa">
                        <label>📱 WhatsApp del Padre/Madre</label>
                        <input type="tel" name="whatsapp_padre"
                               value="<?= htmlspecialchars($alumno['whatsapp_padre'] ?? '') ?>"
                               inputmode="numeric"
                               placeholder="Ej: 987654321"
                               pattern="9[0-9]{8}" maxlength="9" title="Debe empezar con 9 y tener exactamente 9 dígitos.">
                        <p class="wa-hint">Solo 9 dígitos, debe empezar con 9. Ej: 987654321</p>
                    </div>
                </div>

                <hr class="divider">

                <div class="form-footer">
                    <a href="historial_alumno.php?id=<?= $alumno['id'] ?>" class="btn btn-morado">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Ver historial
                    </a>
                    <a href="<?= $url_volver ?>" class="btn btn-gris">Cancelar</a>
                    <button type="submit" class="btn btn-azul">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        Guardar cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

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
</script>
</body>
</html>
