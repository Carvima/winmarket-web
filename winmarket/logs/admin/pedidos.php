<?php
session_start();

if(!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

require_once "../config/database.php";

$stmt = $pdo->query("
    SELECT
        p.id,
        p.codigo_pedido,
        p.comprador_nombre,
        p.comprador_email,
        p.total,
        p.estado_pedido,
        p.created_at,
        pr.nombre AS producto_nombre
    FROM pedidos p
    LEFT JOIN pedido_detalle pd ON pd.pedido_id = p.id
    LEFT JOIN productos pr ON pr.id = pd.producto_id
    ORDER BY p.id DESC
");

$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Pedidos | WIN-MARKET</title>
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
      max-width: 1300px;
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

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      margin-bottom: 24px;
      flex-wrap: wrap;
    }

    .btn {
      display: inline-block;
      text-decoration: none;
      padding: 12px 18px;
      border-radius: 12px;
      font-weight: 700;
      background: linear-gradient(135deg, #ff2a6d, #b537ff);
      color: #fff;
    }

    .table-box {
      background: rgba(20,20,35,0.96);
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 18px;
      overflow: hidden;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 16px 14px;
      text-align: left;
      border-bottom: 1px solid rgba(255,255,255,0.06);
      vertical-align: top;
    }

    th {
      background: rgba(255,255,255,0.04);
      font-size: 0.95rem;
    }

    tr:hover td {
      background: rgba(255,255,255,0.02);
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

    .action-link {
      color: #fff;
      text-decoration: none;
      font-weight: 700;
    }

    .action-link:hover {
      text-decoration: underline;
    }

    .empty {
      padding: 30px;
      color: #b8b8c9;
    }

    @media (max-width: 900px) {
      .table-box {
        overflow-x: auto;
      }

      table {
        min-width: 1000px;
      }
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <div>
        <h1>Panel admin - Pedidos</h1>
        <div class="sub">Aquí puedes ver todas las compras registradas en la tienda.</div>
      </div>

      <a class="btn" href="../index.php">Volver a la tienda</a>
    </div>

    <div class="table-box">
      <?php if (!$pedidos): ?>
        <div class="empty">Todavía no hay pedidos registrados.</div>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Código</th>
              <th>Producto</th>
              <th>Comprador</th>
              <th>Email</th>
              <th>Total</th>
              <th>Estado</th>
              <th>Fecha</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($pedidos as $pedido): ?>
              <?php
                $estado = strtolower($pedido['estado_pedido']);
                $classEstado = in_array($estado, ['pendiente','pagado','entregado','cancelado','reembolsado','parcial']) ? $estado : 'pendiente';
              ?>
              <tr>
                <td><?php echo (int)$pedido['id']; ?></td>
                <td><?php echo htmlspecialchars($pedido['codigo_pedido']); ?></td>
                <td><?php echo htmlspecialchars($pedido['producto_nombre'] ?? 'Sin producto'); ?></td>
                <td><?php echo htmlspecialchars($pedido['comprador_nombre']); ?></td>
                <td><?php echo htmlspecialchars($pedido['comprador_email']); ?></td>
                <td><?php echo htmlspecialchars($pedido['total']); ?> €</td>
                <td>
                  <span class="estado <?php echo $classEstado; ?>">
                    <?php echo htmlspecialchars($pedido['estado_pedido']); ?>
                  </span>
                </td>
                <td><?php echo htmlspecialchars($pedido['created_at']); ?></td>
                <td>
                  <a class="action-link" href="pedido-detalle.php?id=<?php echo (int)$pedido['id']; ?>">
                    Ver detalle
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>