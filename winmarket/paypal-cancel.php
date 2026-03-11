<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pago cancelado | WIN-MARKET</title>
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
      --text-primary: #ffffff;
      --text-secondary: #b8b8c9;
      --border-light: rgba(255,255,255,0.08);
      --shadow-main: 0 30px 60px rgba(0,0,0,0.45);
      --glow: 0 0 30px rgba(255, 42, 109, 0.18);
    }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: Arial, sans-serif;
      color: var(--text-primary);
      background:
        radial-gradient(circle at 20% 20%, rgba(255,42,109,0.12) 0%, transparent 35%),
        radial-gradient(circle at 80% 70%, rgba(181,55,255,0.12) 0%, transparent 35%),
        linear-gradient(180deg, var(--bg-secondary), var(--bg-primary));
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }

    .wrapper {
      width: 100%;
      max-width: 760px;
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

    .notice {
      margin-top: 6px;
      background: linear-gradient(180deg, rgba(255,42,109,0.08), rgba(181,55,255,0.07));
      border: 1px solid rgba(255,42,109,0.22);
      border-radius: 22px;
      padding: 24px;
      line-height: 1.8;
      color: #f4f4ff;
    }

    .notice strong {
      color: #fff;
    }

    .actions {
      margin-top: 24px;
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
    }

    .discord-btn,
    .home-btn,
    .retry-btn {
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
      transition: transform 0.2s ease;
    }

    .discord-btn:hover,
    .home-btn:hover,
    .retry-btn:hover {
      transform: translateY(-2px);
    }

    .retry-btn {
      background: linear-gradient(135deg, var(--accent-1), var(--accent-2));
      color: #fff;
      box-shadow: 0 10px 30px rgba(255,42,109,0.25);
    }

    .discord-btn {
      background: rgba(255,255,255,0.06);
      color: #fff;
      border: 1px solid rgba(255,255,255,0.1);
    }

    .home-btn {
      background: rgba(255,255,255,0.04);
      color: #fff;
      border: 1px solid rgba(255,255,255,0.1);
    }

    .tip {
      margin-top: 18px;
      color: #aeb0c7;
      font-size: 0.95rem;
      line-height: 1.7;
    }

    @media (max-width: 780px) {
      .card {
        padding: 24px;
      }

      .actions {
        flex-direction: column;
      }

      .discord-btn,
      .home-btn,
      .retry-btn {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="card">
      <div class="badge">⚠️ Pago cancelado</div>

      <h1>No se ha completado el pago</h1>

      <div class="subtitle">
        Has cancelado el proceso de pago en PayPal o no se ha terminado correctamente.
      </div>

      <div class="notice">
        <strong>¿Qué significa esto?</strong><br><br>
        Tu pedido no se ha completado y no se ha confirmado el pago.<br>
        Si quieres seguir con la compra, vuelve a la tienda y repite el proceso.
        <br><br>
        Si has tenido algún problema durante el pago, puedes contactar con nosotros por Discord oficial.
      </div>

      <div class="actions">
        <a class="retry-btn" href="index.php">
          Volver a intentarlo
        </a>

        <a class="discord-btn" href="https://discord.gg/KEypENRWsb" target="_blank" rel="noopener noreferrer">
          Ir al Discord oficial
        </a>

        <a class="home-btn" href="index.php">
          Volver a la tienda
        </a>
      </div>

      <div class="tip">
        Si el problema persiste, abre ticket en nuestro Discord oficial y te ayudaremos con el proceso de compra.
      </div>
    </div>
  </div>
</body>
</html>