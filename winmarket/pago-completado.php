<?php

require_once "config/database.php";

$pedidoId = (int)($_GET['pedido'] ?? 0);

if ($pedidoId <= 0) {
    die("Pedido no válido.");
}

$stmt = $pdo->prepare("
    SELECT p.*, pd.producto_id, pr.nombre AS producto_nombre
    FROM pedidos p
    LEFT JOIN pedido_detalle pd ON pd.pedido_id = p.id
    LEFT JOIN productos pr ON pr.id = pd.producto_id
    WHERE p.id = :id
    LIMIT 1
");
$stmt->execute([':id' => $pedidoId]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    die("Pedido no encontrado.");
}

$codigoPedido = $pedido['codigo_pedido'] ?? 'Sin código';
$estadoPedido = $pedido['estado_pedido'] ?? 'Desconocido';
$totalPedido = $pedido['total'] ?? '0.00';
$emailComprador = $pedido['comprador_email'] ?? 'No disponible';
$productoNombre = $pedido['producto_nombre'] ?? 'Producto digital';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pago completado | WIN-MARKET</title>
  <style>
    * {
      box-sizing: border-box;
    }

    :root {
      --bg-primary: #030305;
      --bg-secondary: #0a0a12;
      --card: rgba(15, 15, 25, 0.92);
      --accent-1: #ff2a6d;
      --accent-2: #b537ff;
      --accent-3: #00fff0;
      --text-primary: #ffffff;
      --text-secondary: #b8b8c9;
      --border-light: rgba(255,255,255,0.08);
      --shadow-main: 0 30px 60px rgba(0,0,0,0.45);
      --glow: 0 0 30px rgba(255, 42, 109, 0.25);
    }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: Arial, sans-serif;
      color: var(--text-primary);
      background:
        radial-gradient(circle at 20% 20%, rgba(255,42,109,0.14) 0%, transparent 35%),
        radial-gradient(circle at 80% 70%, rgba(181,55,255,0.14) 0%, transparent 35%),
        linear-gradient(180deg, var(--bg-secondary), var(--bg-primary));
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }

    .wrapper {
      width: 100%;
      max-width: 860px;
    }

    .card {
      background: var(--card);
      border: 1px solid rgba(255,42,109,0.18);
      border-radius: 28px;
      padding: 34px;
      box-shadow: var(--shadow-main), var(--glow);
      backdrop-filter: blur(12px);
    }

    .badge {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 10px 16px;
      border-radius: 999px;
      background: rgba(255,42,109,0.12);
      border: 1px solid rgba(255,42,109,0.25);
      color: #ffc1d4;
      font-weight: 700;
      margin-bottom: 18px;
    }

    h1 {
      margin: 0 0 12px;
      font-size: clamp(2rem, 5vw, 3rem);
      line-height: 1.05;
      letter-spacing: -0.03em;
    }

    .subtitle {
      color: var(--text-secondary);
      line-height: 1.7;
      font-size: 1.02rem;
      margin-bottom: 28px;
    }

    .grid {
      display: grid;
      grid-template-columns: 1.05fr 0.95fr;
      gap: 22px;
      margin-bottom: 24px;
    }

    .panel {
      background: rgba(255,255,255,0.03);
      border: 1px solid var(--border-light);
      border-radius: 22px;
      padding: 22px;
    }

    .panel h3 {
      margin: 0 0 16px;
      font-size: 1.1rem;
      letter-spacing: 0.02em;
    }

    .row {
      padding: 10px 0;
      border-bottom: 1px solid rgba(255,255,255,0.06);
      color: var(--text-secondary);
      line-height: 1.5;
    }

    .row:last-child {
      border-bottom: none;
      padding-bottom: 0;
    }

    .row strong {
      color: var(--text-primary);
    }

    .notice {
      margin-top: 6px;
      background: linear-gradient(180deg, rgba(255,42,109,0.09), rgba(181,55,255,0.08));
      border: 1px solid rgba(255,42,109,0.24);
      border-radius: 22px;
      padding: 24px;
      line-height: 1.8;
      color: #f4f4ff;
    }

    .notice strong {
      color: #fff;
    }

    .product-name {
      color: #ffffff;
      font-weight: 800;
    }

    .code-box {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 16px 0 8px;
      flex-wrap: wrap;
    }

    .code {
      display: inline-block;
      padding: 12px 16px;
      border-radius: 14px;
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(255,255,255,0.12);
      font-weight: 800;
      letter-spacing: 0.05em;
      color: #fff;
    }

    .copy-btn,
    .discord-btn,
    .home-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      min-height: 50px;
      padding: 0 18px;
      border-radius: 14px;
      text-decoration: none;
      border: none;
      cursor: pointer;
      font-weight: 700;
      transition: transform 0.2s ease, opacity 0.2s ease;
    }

    .copy-btn:hover,
    .discord-btn:hover,
    .home-btn:hover {
      transform: translateY(-2px);
    }

    .copy-btn {
      background: rgba(255,255,255,0.08);
      color: #fff;
      border: 1px solid rgba(255,255,255,0.12);
    }

    .discord-btn {
      background: linear-gradient(135deg, var(--accent-1), var(--accent-2));
      color: #fff;
      box-shadow: 0 10px 30px rgba(255,42,109,0.25);
    }

    .home-btn {
      background: rgba(255,255,255,0.04);
      color: #fff;
      border: 1px solid rgba(255,255,255,0.1);
    }

    .actions {
      margin-top: 24px;
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
    }

    .tip {
      margin-top: 18px;
      color: #aeb0c7;
      font-size: 0.95rem;
      line-height: 1.7;
    }

    .success-line {
      margin-top: 12px;
      font-size: 0.95rem;
      color: #9ff7d9;
      display: none;
    }

    .success-line.show {
      display: block;
    }

    @media (max-width: 780px) {
      .card {
        padding: 24px;
      }

      .grid {
        grid-template-columns: 1fr;
      }

      .actions {
        flex-direction: column;
      }

      .discord-btn,
      .home-btn,
      .copy-btn {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="card">
      <div class="badge">✅ Pago completado correctamente</div>

      <h1>Tu compra ha sido registrada</h1>

      <div class="subtitle">
        Hemos recibido tu pago correctamente en WIN-MARKET. A continuación tienes los datos de tu pedido y cómo recibir tu producto desde nuestro Discord oficial.
      </div>

      <div class="grid">
        <div class="panel">
          <h3>Detalles del pedido</h3>

          <div class="row"><strong>Pedido:</strong> <?php echo htmlspecialchars($codigoPedido); ?></div>
          <div class="row"><strong>Producto:</strong> <?php echo htmlspecialchars($productoNombre); ?></div>
          <div class="row"><strong>Estado:</strong> <?php echo htmlspecialchars($estadoPedido); ?></div>
          <div class="row"><strong>Total:</strong> <?php echo htmlspecialchars($totalPedido); ?> €</div>
          <div class="row"><strong>Email:</strong> <?php echo htmlspecialchars($emailComprador); ?></div>
        </div>

        <div class="panel">
          <h3>Qué hacer ahora</h3>

          <div class="row">
            Entra a nuestro Discord oficial.
          </div>
          <div class="row">
            Abre un ticket de soporte/compra.
          </div>
          <div class="row">
            Indica que has comprado <strong><?php echo htmlspecialchars($productoNombre); ?></strong>.
          </div>
          <div class="row">
            Facilita tu código de pedido para localizar tu compra rápido.
          </div>
        </div>
      </div>

      <div class="notice">
        <strong>Entrega del producto:</strong><br><br>
        Has comprado: <span class="product-name"><?php echo htmlspecialchars($productoNombre); ?></span>.<br>
        Para recibirlo, abre un ticket en nuestro Discord oficial y facilita este código de pedido:

        <div class="code-box">
          <span class="code" id="pedidoCode"><?php echo htmlspecialchars($codigoPedido); ?></span>
          <button class="copy-btn" type="button" id="copyBtn">Copiar código</button>
        </div>

        <div class="success-line" id="copySuccess">Código copiado correctamente.</div>
      </div>

      <div class="actions">
        <a class="discord-btn" href="https://discord.gg/KEypENRWsb" target="_blank" rel="noopener noreferrer">
          Ir al Discord oficial
        </a>

        <a class="home-btn" href="index.php">
          Volver a la tienda
        </a>
      </div>

      <div class="tip">
        Importante: guarda tu código de pedido y úsalo al abrir el ticket para que podamos localizar tu compra mucho más rápido y entregarte el producto sin demoras.
      </div>
    </div>
  </div>

  <script>
    const copyBtn = document.getElementById('copyBtn');
    const pedidoCode = document.getElementById('pedidoCode');
    const copySuccess = document.getElementById('copySuccess');

    copyBtn.addEventListener('click', async function () {
      const text = pedidoCode.textContent.trim();

      try {
        await navigator.clipboard.writeText(text);
        copySuccess.classList.add('show');
        copyBtn.textContent = 'Código copiado';
        setTimeout(() => {
          copySuccess.classList.remove('show');
          copyBtn.textContent = 'Copiar código';
        }, 2200);
      } catch (error) {
        const range = document.createRange();
        range.selectNode(pedidoCode);
        window.getSelection().removeAllRanges();
        window.getSelection().addRange(range);
        copyBtn.textContent = 'Cópialo manualmente';
        setTimeout(() => {
          copyBtn.textContent = 'Copiar código';
        }, 2200);
      }
    });
  </script>
</body>
</html>