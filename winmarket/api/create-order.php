<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

require_once "../config/database.php";
require_once "../includes/functions.php";

try {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $discord = trim($_POST['discord'] ?? '');
    $notas = trim($_POST['notas'] ?? '');
    $producto_id = (int)($_POST['producto_id'] ?? 0);

    if ($nombre === '' || $email === '' || $producto_id <= 0) {
        echo json_encode([
            "success" => false,
            "message" => "Faltan campos obligatorios."
        ]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            "success" => false,
            "message" => "El email no es válido."
        ]);
        exit;
    }

    $producto = getProductById($producto_id);

    if (!$producto) {
        echo json_encode([
            "success" => false,
            "message" => "Producto no encontrado."
        ]);
        exit;
    }

    $codigoPedido = generateCode('WM');
    $total = number_format((float)$producto['precio'], 2, '.', '');

    $stmt = $pdo->prepare("
        INSERT INTO pedidos (
            codigo_pedido,
            usuario_id,
            comprador_nombre,
            comprador_email,
            comprador_discord,
            total,
            moneda,
            estado_pedido,
            notas_cliente,
            ip_comprador,
            user_agent
        ) VALUES (
            :codigo_pedido,
            NULL,
            :comprador_nombre,
            :comprador_email,
            :comprador_discord,
            :total,
            'EUR',
            'pendiente',
            :notas_cliente,
            :ip_comprador,
            :user_agent
        )
    ");

    $stmt->execute([
        ':codigo_pedido' => $codigoPedido,
        ':comprador_nombre' => $nombre,
        ':comprador_email' => $email,
        ':comprador_discord' => $discord !== '' ? $discord : null,
        ':total' => $total,
        ':notas_cliente' => $notas !== '' ? $notas : null,
        ':ip_comprador' => $_SERVER['REMOTE_ADDR'] ?? null,
        ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
    ]);

    $pedidoId = (int)$pdo->lastInsertId();

    $detalleStmt = $pdo->prepare("
        INSERT INTO pedido_detalle (
            pedido_id,
            producto_id,
            cantidad,
            precio_unitario,
            subtotal,
            estado_linea
        ) VALUES (
            :pedido_id,
            :producto_id,
            1,
            :precio_unitario,
            :subtotal,
            'pendiente'
        )
    ");

    $detalleStmt->execute([
        ':pedido_id' => $pedidoId,
        ':producto_id' => $producto_id,
        ':precio_unitario' => $total,
        ':subtotal' => $total
    ]);

    echo json_encode([
        "success" => true,
        "pedido" => [
            "id" => $pedidoId,
            "codigo" => $codigoPedido
        ]
    ]);
} catch (Throwable $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error en create-order.php",
        "error" => $e->getMessage()
    ]);
}