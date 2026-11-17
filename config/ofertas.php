<?php
/** Una sola promoción, la de mayor porcentaje. No se acumulan descuentos. */
function ofertaVigente(mysqli $conn, int $idViaje, int $cantidad): ?array {
    $sql = "SELECT idOferta, titulo, tipo, porcentaje, cantidadMinima FROM Ofertas
            WHERE activa=1 AND fechaInicio <= NOW() AND fechaFin >= NOW()
              AND (idViaje IS NULL OR idViaje = ?)
              AND (tipo='temporal' OR (tipo='cantidad' AND cantidadMinima <= ?))
            ORDER BY porcentaje DESC, idOferta ASC LIMIT 1";
    $s=$conn->prepare($sql);
    $s->bind_param('ii',$idViaje,$cantidad);
    $s->execute(); $r=$s->get_result()->fetch_assoc(); $s->close();
    return $r ?: null;
}
function cotizarViaje(mysqli $conn, int $idViaje, int $cantidad): array {
    if ($cantidad < 1 || $cantidad > 10) throw new InvalidArgumentException('Cantidad de boletos inválida');
    $s=$conn->prepare('SELECT precioBoleto, estado FROM ViajeDetalles WHERE idViaje=?');
    $s->bind_param('i',$idViaje); $s->execute();$v=$s->get_result()->fetch_assoc();$s->close();
    if (!$v || (int)$v['estado'] !== 1) throw new InvalidArgumentException('Viaje no disponible');
    $precio=(float)$v['precioBoleto']; $subtotal=round($precio*$cantidad,2);
    $oferta=ofertaVigente($conn,$idViaje,$cantidad);
    $pct=$oferta ? (float)$oferta['porcentaje'] : 0.0;
    $total=round($subtotal*(1-$pct/100),2);
    return ['precio'=>$precio,'subtotal'=>$subtotal,'porcentaje'=>$pct,'total'=>$total,'oferta'=>$oferta];
}
