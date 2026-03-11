<?php

require_once "../config/database.php";

$pedidoId = (int)($_GET['id'] ?? 0);

if ($pedidoId <= 0) {
    die("Pedido no válido.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuevoEstado = $_POST['estado_pedido'] ?? '';

    $estadosValidos = ['pendiente', 'pagado', 'entregado', 'parcial', 'cancelado', 'reembolsado'];

    if (in_array($nuevoEstado, $estadosValidos, true)) {
        $update = $pdo->prepare("
            UPDATE pedidos
            SET estado_pedido = :estado
            WHERE id = :id
        ");
        $update->execute([
            ':estado' => $nuevoEstado,
            ':id' => $pedidoId
        ]);

        header("Location: pedido-detalle.php?id=" . $pedidoId);
        exit;
    }
}

$stmt = $pdo->prepare("
    SELECT *
    FROM pedidos
    WHERE id = :id
    LIMIT 1
");
$stmt->execute([':id' => $pedidoId]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    die("Pedido no encontrado.");
}

$stmtDetalle = $pdo->prepare("
    SELECT pd.*, pr.nombre AS producto_nombre
    FROM pedido_detalle pd
    LEFT JOIN productos pr ON pr.id = pd.producto_id
    WHERE pd.pedido_id = :pedido_id
");
$stmtDetalle->execute([':pedido_id' => $pedidoId]);
$detalles = $stmtDetalle->fetchAll(PDO::FETCH_ASSOC);

$stmtPago = $pdo->prepare("
    SELECT *
    FROM pagos_paypal
    WHERE pedido_id = :pedido_id
    ORDER BY id DESC
    LIMIT 1
");
$stmtPago->execute([':pedido_id' => $pedidoId]);
$pago = $stmtPago->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalle pedido | WIN-MARKET</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #0b0b14;
      color: #fff;
      padding: 24px;
    }

    .wrap {
      max-width: 1100px;
      margin: 0 auto;
    }

    h1 {
      margin: 0 0 10px;
      font-size: 2rem;
    }

    .sub {
      color: #b8b8c9;
      margin-bottom: 24px;
    }

    .actions {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      margin-bottom: 24px;
    }

    .btn {
      display: inline-block;
      text-decoration: none;
      padding: 12px 18px;
      border-radius: 12px;
      font-weight: 700;
      background: linear-gradient(135deg, #ff2a6d, #b537ff);
      color: #fff;
      border: none;
      cursor: pointer;
    }

    .btn.secondary {
      background: rgba(255,255,255,0.06);
      border: 1px solid rgba(255,255,255,0.1);
    }

    .grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .card {
      background: rgba(20,20,35,0.96);
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 18px;
      padding: 22px;
      margin-bottom: 20px;
    }

    .card h3 {
      margin: 0 0 16px;
    }

    .row {
      padding: 10px 0;
      border-bottom: 1px solid rgba(255,255,255,0.06);
      color: #cfd0df;
      line-height: 1.5;
    }

    .row:last-child {
      border-bottom: none;
      padding-bottom: 0;
    }

    .row strong {
      color: #fff;
    }

    select {
      width: 100%;
      padding: 12px 14px;
      border-radius: 12px;
      border: 1px solid rgba(255,255,255,0.1);
      background: rgba(255,255,255,0.04);
      color: #fff;
      margin-bottom: 12px;
    }

    option {
      color: #000;
    }

    .estado {
      display: inline-block;
      padding: 7px 10px;
      border-radius: 999px;
      font-size: 0.85rem;
      font-weight: 700;
    }

    .pendiente { background: rgba(255, 170, 0, 0.15); color: #ffcf66; }
    .pagado { background: rgba(0, 255, 136, 0.15); color: #8affc6; }
    .entregado { background: rgba(0, 200, 255, 0.15); color: #8be8ff; }
    .cancelado { background: rgba(255, 0, 80, 0.15); color: #ff8fb2; }
    .reembolsado { background: rgba(200, 200, 200, 0.12); color: #ddd; }
    .parcial { background: rgba(181, 55, 255, 0.15); color: #d7a1ff; }

    @media (max-width: 900px) {
      .grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="wrap">
    <h1>Detalle del pedido</h1>
    <div class="sub">Código: <?php echo htmlspecialchars($pedido['codigo_pedido']); ?></div>

    <div class="actions">
      <a class="btn secondary" href="pedidos.php">← Volver a pedidos</a>
      <a class="btn secondary" href="../index.php">Ir a la tienda</a>
    </div>

    <div class="grid">
      <div>
        <div class="card">
          <h3>Información del pedido</h3>

          <?php
            $estado = strtolower($pedido['estado_pedido']);
            $classEstado = in_array($estado, ['pendiente','pagado','entregado','cancelado','reembolsado','parcial']) ? $estado : 'pendiente';
          ?>

          <div class="row"><strong>ID:</strong> <?php echo (int)$pedido['id']; ?></div>
          <div class="row"><strong>Código:</strong> <?php echo htmlspecialchars($pedido['codigo_pedido']); ?></div>
          <div class="row">
            <strong>Estado:</strong>
            <span class="estado <?php echo $classEstado; ?>">
              <?php echo htmlspecialchars($pedido['estado_pedido']); ?>
            </span>
          </div>
          <div class="row"><strong>Total:</strong> <?php echo htmlspecialchars($pedido['total']); ?> €</div>
          <div class="row"><strong>Fecha:</strong> <?php echo htmlspecialchars($pedido['created_at']); ?></div>
          <div class="row"><strong>IP comprador:</strong> <?php echo htmlspecialchars($pedido['ip_comprador'] ?? ''); ?></div>
        </div>

        <div class="card">
          <h3>Comprador</h3>
          <div class="row"><strong>Nombre:</strong> <?php echo htmlspecialchars($pedido['comprador_nombre']); ?></div>
          <div class="row"><strong>Email:</strong> <?php echo htmlspecialchars($pedido['comprador_email']); ?></div>
          <div class="row"><strong>Discord:</strong> <?php echo htmlspecialchars($pedido['comprador_discord'] ?? ''); ?></div>
          <div class="row"><strong>Notas:</strong> <?php echo nl2br(htmlspecialchars($pedido['notas_cliente'] ?? '')); ?></div>
        </div>
      </div>

      <div>
        <div class="card">
          <h3>Producto comprado</h3>
          <?php if (!$detalles): ?>
            <div class="row">No hay detalle de pedido.</div>
          <?php else: ?>
            <?php foreach ($detalles as $detalle): ?>
              <div class="row"><strong>Producto:</strong> <?php echo htmlspecialchars($detalle['producto_nombre'] ?? ''); ?></div>
              <div class="row"><strong>Cantidad:</strong> <?php echo htmlspecialchars($detalle['cantidad']); ?></div>
              <div class="row"><strong>Precio unitario:</strong> <?php echo htmlspecialchars($detalle['precio_unitario']); ?> €</div>
              <div class="row"><strong>Subtotal:</strong> <?php echo htmlspecialchars($detalle['subtotal']); ?> €</div>
              <div class="row"><strong>Estado línea:</strong> <?php echo htmlspecialchars($detalle['estado_linea']); ?></div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <div class="card">
          <h3>Pago PayPal</h3>
          <?php if (!$pago): ?>
            <div class="row">Todavía no hay registro de pago PayPal asociado.</div>
          <?php else: ?>
            <div class="row"><strong>Order ID:</strong> <?php echo htmlspecialchars($pago['paypal_order_id'] ?? ''); ?></div>
            <div class="row"><strong>Capture ID:</strong> <?php echo htmlspecialchars($pago['paypal_capture_id'] ?? ''); ?></div>
            <div class="row"><strong>Payer email:</strong> <?php echo htmlspecialchars($pago['payer_email'] ?? ''); ?></div>
            <div class="row"><strong>Estado pago:</strong> <?php echo htmlspecialchars($pago['estado_pago'] ?? ''); ?></div>
            <div class="row"><strong>Fecha captura:</strong> <?php echo htmlspecialchars($pago['fecha_captura'] ?? ''); ?></div>
          <?php endif; ?>
        </div>

        <div class="card">
          <h3>Cambiar estado manualmente</h3>
          <form method="POST">
            <select name="estado_pedido" required>
              <option value="pendiente" <?php echo $pedido['estado_pedido'] === 'pendiente' ? 'selected' : ''; ?>>pendiente</option>
              <option value="pagado" <?php echo $pedido['estado_pedido'] === 'pagado' ? 'selected' : ''; ?>>pagado</option>
              <option value="entregado" <?php echo $pedido['estado_pedido'] === 'entregado' ? 'selected' : ''; ?>>entregado</option>
              <option value="parcial" <?php echo $pedido['estado_pedido'] === 'parcial' ? 'selected' : ''; ?>>parcial</option>
              <option value="cancelado" <?php echo $pedido['estado_pedido'] === 'cancelado' ? 'selected' : ''; ?>>cancelado</option>
              <option value="reembolsado" <?php echo $pedido['estado_pedido'] === 'reembolsado' ? 'selected' : ''; ?>>reembolsado</option>
            </select>

            <button class="btn" type="submit">Guardar estado</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>