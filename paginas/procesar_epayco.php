<?php
require_once("../models/models_admin.php");

// ePayco enviará los datos mediante POST (JSON o FORM)
$data = $_POST;

// Si no hay datos, no continuar
if (empty($data)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Sin datos recibidos."]);
    exit;
}

// Extraer los datos principales
$ref_payco      = $data['x_ref_payco'] ?? null;
$id_invoice     = $data['x_id_invoice'] ?? null;
$id_cliente     = $data['x_customer_doctype'] ?? null; // opcional, depende cómo configures ePayco
$descripcion    = $data['x_description'] ?? '';
$moneda         = $data['x_currency_code'] ?? '';
$total          = floatval($data['x_amount'] ?? 0);
$respuesta      = $data['x_response'] ?? '';
$estado_pol     = intval($data['x_cod_response'] ?? 0); // 1=Aprobada, 2=Rechazada, 3=Pendiente

// Determinar el estado
switch ($estado_pol) {
    case 1:
        $estado = "completado";
        break;
    case 2:
        $estado = "rechazado";
        break;
    case 3:
        $estado = "pendiente";
        break;
    default:
        $estado = "desconocido";
}

// Si no hay referencia, no procesar
if (!$ref_payco) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Referencia de pago no válida."]);
    exit;
}

// Evitar registrar el mismo pago dos veces
$verificar = $conn->prepare("SELECT id_ventas FROM ventas WHERE metodo_pago = 'epayco' AND total = ? AND fecha >= NOW() - INTERVAL 1 DAY");
$verificar->bind_param("d", $total);
$verificar->execute();
$verificar->store_result();
if ($verificar->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Pago ya registrado."]);
    exit;
}
$verificar->close();

$conn->begin_transaction();
try {
    // Crear registro en tabla ventas
    $fecha = date("Y-m-d H:i:s");
    $metodo_pago = "epayco";

    $stmtVenta = $conn->prepare("INSERT INTO ventas (fecha, estado, total, id_cliente, metodo_pago) VALUES (?, ?, ?, ?, ?)");
    $stmtVenta->bind_param("ssdss", $fecha, $estado, $total, $id_cliente, $metodo_pago);
    if (!$stmtVenta->execute()) {
        throw new Exception("Error al registrar venta: " . $stmtVenta->error);
    }
    $id_venta = $conn->insert_id;
    $stmtVenta->close();

    // ⚠️ Este script normalmente no tiene la sesión del cliente ni su carrito.
    // Por lo tanto, deberías crear aquí un registro genérico, o reconstruirlo
    // si guardas la info temporalmente en la BD antes de enviar a ePayco.
    //
    // Aquí simplemente se registra la venta, sin detalles del carrito.

    $conn->commit();

    http_response_code(200);
    echo json_encode([
        "success" => true,
        "message" => "Pago ePayco registrado exitosamente",
        "estado"  => $estado,
        "ref_payco" => $ref_payco
    ]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error al procesar pago: " . $e->getMessage()
    ]);
}
