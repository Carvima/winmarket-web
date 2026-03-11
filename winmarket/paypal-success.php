<?php

require_once "config/config.php";
require_once "config/database.php";

$orderId = $_GET['token'] ?? '';

if ($orderId === '') {
    die("Falta el token de PayPal.");
}

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => PAYPAL_API . "/v2/checkout/orders/" . urlencode($orderId) . "/capture",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD => PAYPAL_CLIENT_ID . ":" . PAYPAL_SECRET,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Accept: application/json"
    ]
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    die("Error cURL: " . curl_error($ch));
}

curl_close($ch);

$data = json_decode($response, true);

if ($httpCode < 200 || $httpCode >= 300) {
    echo "<h1>Error al capturar el pago</h1>";
    echo "<pre>";
    print_r($data);
    echo "</pre>";
    exit;
}

$paypalCaptureId = $data['purchase_units'][0]['payments']['captures'][0]['id'] ?? null;
$payerEmail = $data['payer']['email_address'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM pagos_paypal WHERE paypal_order_id = :paypal_order_id LIMIT 1");
$stmt->execute([':paypal_order_id' => $orderId]);
$pago = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pago) {
    die("No se encontró el pago en base de datos.");
}

$updatePago = $pdo->prepare("
    UPDATE pagos_paypal
    SET paypal_capture_id = :paypal_capture_id,
        payer_email = :payer_email,
        estado_pago = 'capturado',
        fecha_captura = NOW(),
        payload_respuesta = :payload_respuesta
    WHERE id = :id
");

$updatePago->execute([
    ':paypal_capture_id' => $paypalCaptureId,
    ':payer_email' => $payerEmail,
    ':payload_respuesta' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    ':id' => $pago['id']
]);

$updatePedido = $pdo->prepare("
    UPDATE pedidos
    SET estado_pedido = 'pagado'
    WHERE id = :pedido_id
");

$updatePedido->execute([
    ':pedido_id' => $pago['pedido_id']
]);

$updateDetalle = $pdo->prepare("
    UPDATE pedido_detalle
    SET estado_linea = 'pagada'
    WHERE pedido_id = :pedido_id
");

$updateDetalle->execute([
    ':pedido_id' => $pago['pedido_id']
]);

header("Location: pago-completado.php?pedido=" . urlencode($pago['pedido_id']));
exit;