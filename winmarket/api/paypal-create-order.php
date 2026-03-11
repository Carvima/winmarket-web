<?php

header('Content-Type: application/json');

require_once "../config/config.php";
require_once "../config/database.php";

$rawInput = file_get_contents("php://input");
$data = json_decode($rawInput, true);

if (!$data || !isset($data['total']) || !isset($data['pedido_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Faltan datos del pedido."
    ]);
    exit;
}

$total = number_format((float)$data['total'], 2, '.', '');
$pedidoId = (int)$data['pedido_id'];

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => PAYPAL_API . "/v2/checkout/orders",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD => PAYPAL_CLIENT_ID . ":" . PAYPAL_SECRET,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Accept: application/json"
    ],
    CURLOPT_POSTFIELDS => json_encode([
        "intent" => "CAPTURE",
        "purchase_units" => [
            [
                "reference_id" => "PEDIDO-" . $pedidoId,
                "amount" => [
                    "currency_code" => "EUR",
                    "value" => $total
                ]
            ]
        ],
        "application_context" => [
            "return_url" => APP_URL . "/paypal-success.php",
            "cancel_url" => APP_URL . "/paypal-cancel.php"
        ]
    ])
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo json_encode([
        "success" => false,
        "message" => "Error cURL: " . curl_error($ch)
    ]);
    curl_close($ch);
    exit;
}

curl_close($ch);

$responseData = json_decode($response, true);

if ($httpCode < 200 || $httpCode >= 300) {
    echo json_encode([
        "success" => false,
        "message" => "PayPal devolvió un error.",
        "paypal_error" => $responseData
    ]);
    exit;
}

$paypalOrderId = $responseData['id'] ?? null;

if (!$paypalOrderId) {
    echo json_encode([
        "success" => false,
        "message" => "PayPal no devolvió order id."
    ]);
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO pagos_paypal (
        pedido_id,
        paypal_order_id,
        importe,
        moneda,
        estado_pago,
        payload_respuesta
    ) VALUES (
        :pedido_id,
        :paypal_order_id,
        :importe,
        'EUR',
        'creado',
        :payload_respuesta
    )
");

$stmt->execute([
    ':pedido_id' => $pedidoId,
    ':paypal_order_id' => $paypalOrderId,
    ':importe' => $total,
    ':payload_respuesta' => json_encode($responseData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
]);

echo json_encode($responseData);