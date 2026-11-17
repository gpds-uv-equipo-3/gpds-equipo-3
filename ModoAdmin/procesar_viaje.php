<?php
// 1. CARGAR CONTROL DE SESIÓN Y CONEXIÓN A LA BASE DE DATOS
require_once '../config/verificar_sesion_empleado.php';
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Capturar la acción y el ID enviado desde el panel
    $form_accion = isset($_POST['form_accion']) ? trim($_POST['form_accion']) : 'crear';
    $idViaje = isset($_POST['idViaje']) ? (int)$_POST['idViaje'] : 0;

    // ========================================================
    // CASO EXTRACTO: ELIMINACIÓN DE VIAJES (PROCESAMIENTO RÁPIDO)
    // ========================================================
    if ($form_accion === 'eliminar' && $idViaje > 0) {
        // Borrar imagen física primero
        $stmt_img = $conn->prepare("SELECT imagen_url FROM ViajeDetalles WHERE idViaje = ?");
        $stmt_img->bind_param("i", $idViaje);
        $stmt_img->execute();
        $res_img = $stmt_img->get_result();
        if ($v_img = $res_img->fetch_assoc()) {
            $foto_vieja = $v_img['imagen_url'];
            if ($foto_vieja !== 'default.jpg' && !empty($foto_vieja)) {
                $ruta_borrar = '../uploads/imagenesVIAJES/' . $foto_vieja;
                if (file_exists($ruta_borrar)) {
                    unlink($ruta_borrar);
                }
            }
        }
        $stmt_img->close();

        // Limpiar puntos hijos y luego el viaje padre
        $conn->query("DELETE FROM PuntosRecoleccion WHERE idViaje = $idViaje");
        $stmt_del = $conn->prepare("DELETE FROM ViajeDetalles WHERE idViaje = ?");
        $stmt_del->bind_param("i", $idViaje);
        $stmt_del->execute();
        $stmt_del->close();

        header("Location: PanelAdmin.php?status=viaje_eliminado");
        $conn->close();
        exit();
    }

    // ========================================================
    // RECOLECCIÓN Y CONFIGURACIÓN DE DATOS COMUNES (ALTA / EDICIÓN)
    // ========================================================
    $pais = trim($_POST['pais']);
    $ruta = trim($_POST['ruta']);
    $dias = (int)$_POST['dias'];
    $noches = (int)$_POST['noches'];
    $mesSalida = (int)$_POST['mesSalida'];
    $anioSalida = (int)$_POST['anioSalida'];
    $fechaSalida = $_POST['fechaSalida'];
    $estado = (int)$_POST['estado'];
    $precioBoleto = (float)$_POST['precioBoleto'];
    
    $lugaresVisitar = !empty(trim($_POST['lugaresVisitar'])) ? trim($_POST['lugaresVisitar']) : null;
    $queIncluye = !empty(trim($_POST['queIncluye'])) ? trim($_POST['queIncluye']) : null;
    $queNoIncluye = !empty(trim($_POST['queNoIncluye'])) ? trim($_POST['queNoIncluye']) : null;
    $itinerario = !empty(trim($_POST['itinerario'])) ? trim($_POST['itinerario']) : null;
    // ========================================================
    // VALIDACIÓN DE DATOS (NUEVO)
    // ========================================================
    if (empty($pais) || empty($ruta) || $dias < 1 || $precioBoleto < 0) {
        header("Location: PanelAdmin.php?status=error_validacion");
        exit();
    }
    
    // Validar que el año no sea antiguo (opcional pero recomendado)
    if ($anioSalida < date("Y")) {
        header("Location: PanelAdmin.php?status=error_fecha");
        exit();
    }

    // Validar país y ciudades; impedir IDs ajenos al país seleccionado.
    $ciudadesIds = array_values(array_unique(array_filter(
        array_map('intval', $_POST['ciudades'] ?? []), fn($id) => $id > 0
    )));
    if (!$ciudadesIds) {
        header("Location: PanelAdmin.php?status=error_ciudades");
        exit();
    }
    $marcas = implode(',', array_fill(0, count($ciudadesIds), '?'));
    $stmtValidar = $conn->prepare("SELECT COUNT(*) AS total FROM Ciudades WHERE pais = ? AND idCiudad IN ($marcas)");
    $tipos = 's' . str_repeat('i', count($ciudadesIds));
    $stmtValidar->bind_param($tipos, $pais, ...$ciudadesIds);
    $stmtValidar->execute();
    $totalValido = (int)$stmtValidar->get_result()->fetch_assoc()['total'];
    $stmtValidar->close();
    if ($totalValido !== count($ciudadesIds)) {
        header("Location: PanelAdmin.php?status=error_ciudades");
        exit();
    }

    // ========================================================
    // VALIDACIÓN DE FORMATO DE IMAGEN ANTES DE REGISTRAR
    // ========================================================
    if (isset($_FILES['imagen_viaje']) && $_FILES['imagen_viaje']['error'] === UPLOAD_ERR_OK) {
        $fileName = $_FILES['imagen_viaje']['name'];
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (!in_array($extension, $allowedExtensions)) {
            header("Location: PanelAdmin.php?status=error_imagen");
            exit();
        }
    }

    // ========================================================
    // EVALUACIÓN DE ACCIÓN: CREAR NUEVO VS ACTUALIZAR EXISTENTE
    // ========================================================
    $conn->begin_transaction();
    try {
    if ($form_accion === 'crear') {
        
        $nombre_imagen_final = "default.jpg";
        $sql = "INSERT INTO ViajeDetalles (pais, ruta, dias, noches, lugaresVisitar, queIncluye, queNoIncluye, itinerario, precioBoleto, mesSalida, anioSalida, estado, fechaSalida, imagen_url) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssiissssdiiiss", $pais, $ruta, $dias, $noches, $lugaresVisitar, $queIncluye, $queNoIncluye, $itinerario, $precioBoleto, $mesSalida, $anioSalida, $estado, $fechaSalida, $nombre_imagen_final);
            if ($stmt->execute()) {
                $idViaje = $conn->insert_id; // Guardamos el ID recién creado
                guardarCiudades($idViaje, $ciudadesIds, $conn);
                procesarPuntos($idViaje, $conn);
                $conn->commit();
                procesarImagen($idViaje, $conn);
                header("Location: PanelAdmin.php?status=viaje_creado");
                exit();
            }
        }

    } elseif ($form_accion === 'editar' && $idViaje > 0) {
        
        // Query de actualización pura sobre el ID correspondiente
        $sql = "UPDATE ViajeDetalles SET pais=?, ruta=?, dias=?, noches=?, lugaresVisitar=?, queIncluye=?, queNoIncluye=?, itinerario=?, precioBoleto=?, mesSalida=?, anioSalida=?, estado=?, fechaSalida=? 
                WHERE idViaje=?";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssiissssdiiisi", $pais, $ruta, $dias, $noches, $lugaresVisitar, $queIncluye, $queNoIncluye, $itinerario, $precioBoleto, $mesSalida, $anioSalida, $estado, $fechaSalida, $idViaje);
            if ($stmt->execute()) {
                guardarCiudades($idViaje, $ciudadesIds, $conn);
                procesarPuntos($idViaje, $conn);
                $conn->commit();
                // Procesar imagen de reemplazo opcional
                if (isset($_FILES['imagen_viaje']) && $_FILES['imagen_viaje']['error'] === UPLOAD_ERR_OK) {
                    procesarImagen($idViaje, $conn);
                }
                header("Location: PanelAdmin.php?status=viaje_creado");
                exit();
            }
        }
    }
    
    $conn->rollback();
    header("Location: PanelAdmin.php?status=error_db");
    } catch (Throwable $e) {
        $conn->rollback();
        error_log('CatTour guardar viaje/ciudades: ' . $e->getMessage());
        header("Location: PanelAdmin.php?status=error_db");
    }
} else {
    header("Location: PanelAdmin.php");
}

// Reemplazar relaciones al editar. La operación se ejecuta en la transacción del viaje.
function guardarCiudades($idViaje, $ciudadesIds, $conn) {
    $stmtBorrar = $conn->prepare("DELETE FROM ViajeCiudades WHERE idViaje = ?");
    $stmtBorrar->bind_param("i", $idViaje);
    $stmtBorrar->execute();
    $stmtBorrar->close();
    $stmtInsertar = $conn->prepare("INSERT INTO ViajeCiudades (idViaje, idCiudad) VALUES (?, ?)");
    foreach ($ciudadesIds as $idCiudad) {
        $stmtInsertar->bind_param("ii", $idViaje, $idCiudad);
        $stmtInsertar->execute();
    }
    $stmtInsertar->close();
}

// ========================================================
// REFACTORIZACIÓN EN FUNCIONES LIMPIAS (VUELVE TU CÓDIGO SCANNEABLE)
// ========================================================
function procesarImagen($id, $conn) {
    if (isset($_FILES['imagen_viaje']) && $_FILES['imagen_viaje']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['imagen_viaje']['tmp_name'];
        $fileName = $_FILES['imagen_viaje']['name'];
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        $allowedExtensions = array('jpg', 'jpeg', 'png', 'webp');
        if (in_array($extension, $allowedExtensions)) {
            $nombre_imagen_final = "imagenViaje_" . $id . "." . $extension;
            $dest_path = '../uploads/imagenesVIAJES/' . $nombre_imagen_final;
            
            // Si ya existía una imagen previa con diferente extensión, la removemos del FileSystem
            $stmt_old = $conn->prepare("SELECT imagen_url FROM ViajeDetalles WHERE idViaje = ?");
            $stmt_old->bind_param("i", $id);
            $stmt_old->execute();
            $res_old = $stmt_old->get_result()->fetch_assoc();
            if ($res_old && $res_old['imagen_url'] !== 'default.jpg' && $res_old['imagen_url'] !== $nombre_imagen_final) {
                @unlink('../uploads/imagenesVIAJES/' . $res_old['imagen_url']);
            }
            $stmt_old->close();

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $stmt_update = $conn->prepare("UPDATE ViajeDetalles SET imagen_url = ? WHERE idViaje = ?");
                $stmt_update->bind_param("si", $nombre_imagen_final, $id);
                $stmt_update->execute();
                $stmt_update->close();
            }
        }
    }
}

function procesarPuntos($id, $conn) {
    // Administrar puntos del viaje: actualizar, ocultar o eliminar sin perder reservas históricas.
    foreach (($_POST['puntoExistenteId'] ?? []) as $i => $idPuntoRaw) {
        $punto = (int)$idPuntoRaw;
        $accion = (string)($_POST['existenteAccion'][$i] ?? 'mantener');
        if (!in_array($accion, ['mantener', 'desactivar', 'eliminar'], true)) {
            throw new RuntimeException('Acción de punto no válida.');
        }
        $stmtActual = $conn->prepare('SELECT nombrePunto FROM PuntosRecoleccion WHERE idPunto=? AND idViaje=?');
        $stmtActual->bind_param('ii', $punto, $id);
        $stmtActual->execute();
        $anterior = $stmtActual->get_result()->fetch_assoc();
        $stmtActual->close();
        if (!$anterior) throw new RuntimeException('Punto de encuentro inexistente.');
        if ($accion === 'eliminar') {
            // El modelo actual guarda el nombre del punto en la reserva, no su ID.
            // No eliminar cuando alguna reserva del viaje conserva este nombre.
            $stmtRef = $conn->prepare('SELECT COUNT(*) AS total FROM ReservaBoleto WHERE idViaje=? AND puntoRecoleccion=?');
            $stmtRef->bind_param('is', $id, $anterior['nombrePunto']);
            $stmtRef->execute();
            $total = (int)$stmtRef->get_result()->fetch_assoc()['total'];
            $stmtRef->close();
            if ($total > 0) throw new RuntimeException('No se puede eliminar un punto con reservas; desactívalo.');
            $stmtDelete = $conn->prepare('DELETE FROM PuntosRecoleccion WHERE idPunto=? AND idViaje=?');
            $stmtDelete->bind_param('ii', $punto, $id);
            $stmtDelete->execute(); $stmtDelete->close();
            continue;
        }
        $nombre = trim((string)($_POST['existenteNombre'][$i] ?? ''));
        $fecha = trim((string)($_POST['existenteFecha'][$i] ?? ''));
        $hora = trim((string)($_POST['existenteHora'][$i] ?? ''));
        $latRaw = trim((string)($_POST['existenteLat'][$i] ?? ''));
        $lngRaw = trim((string)($_POST['existenteLng'][$i] ?? ''));
        if ($nombre === '' || $fecha === '' || $hora === '') throw new RuntimeException('Faltan datos de un punto existente.');
        if (($latRaw === '') !== ($lngRaw === '')) throw new RuntimeException('Completa las dos coordenadas o deja ambas vacías.');
        if ($latRaw !== '' && (!is_numeric($latRaw) || !is_numeric($lngRaw) || (float)$latRaw < -90 || (float)$latRaw > 90 || (float)$lngRaw < -180 || (float)$lngRaw > 180)) {
            throw new RuntimeException('Coordenadas inválidas. Latitud -90 a 90; longitud -180 a 180.');
        }
        $lat = $latRaw === '' ? null : (float)$latRaw;
        $lng = $lngRaw === '' ? null : (float)$lngRaw;
        $activo = $accion === 'mantener' ? 1 : 0;
        // Conservar nombre original cuando ya existe una reserva que lo referencia.
        if ($nombre !== $anterior['nombrePunto']) {
            $stmtRef = $conn->prepare('SELECT COUNT(*) AS total FROM ReservaBoleto WHERE idViaje=? AND puntoRecoleccion=?');
            $stmtRef->bind_param('is', $id, $anterior['nombrePunto']);
            $stmtRef->execute();
            $referencias = (int)$stmtRef->get_result()->fetch_assoc()['total'];
            $stmtRef->close();
            if ($referencias > 0) throw new RuntimeException('No renombres un punto ya usado por reservas; puedes desactivarlo.');
        }
        $stmt = $conn->prepare('UPDATE PuntosRecoleccion SET nombrePunto=?,fechaCita=?,horaCita=?,latitud=?,longitud=?,activo=? WHERE idPunto=? AND idViaje=?');
        $stmt->bind_param('sssddiii', $nombre,$fecha,$hora,$lat,$lng,$activo,$punto,$id);
        $stmt->execute(); $stmt->close();
    }
    if (!isset($_POST['nombrePunto']) || !is_array($_POST['nombrePunto'])) return;
    $stmt = $conn->prepare('INSERT INTO PuntosRecoleccion (idViaje,nombrePunto,fechaCita,horaCita,latitud,longitud) VALUES (?,?,?,?,?,?)');
    foreach ($_POST['nombrePunto'] as $i => $nombre) {
        $nombre = trim((string)$nombre);
        if ($nombre === '') continue;
        $fecha = (string)($_POST['fechaCita'][$i] ?? '');
        $hora = (string)($_POST['horaCita'][$i] ?? '');
        $latRaw = trim((string)($_POST['latitud'][$i] ?? ''));
        $lngRaw = trim((string)($_POST['longitud'][$i] ?? ''));
        if ($fecha === '' || $hora === '' || !is_numeric($latRaw) || !is_numeric($lngRaw) || (float)$latRaw < -90 || (float)$latRaw > 90 || (float)$lngRaw < -180 || (float)$lngRaw > 180) {
            throw new RuntimeException('Completa la fecha, hora y coordenadas válidas del punto: ' . $nombre);
        }
        $lat=(float)$latRaw; $lng=(float)$lngRaw;
        $stmt->bind_param('isssdd', $id, $nombre, $fecha, $hora, $lat, $lng);
        $stmt->execute();
    }
    $stmt->close();
}

$conn->close();
?>
