<?php
session_start();

$USER = "Carvima";
$PASS = "Carlosvima2007_07";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (
        isset($_POST["user"], $_POST["pass"]) &&
        $_POST["user"] === $USER &&
        $_POST["pass"] === $PASS
    ) {
        $_SESSION["admin"] = true;
        header("Location: pedidos.php");
        exit;
    } else {
        $error = "Credenciales incorrectas";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | WIN-MARKET</title>
  <style>
    body{
      margin:0;
      background:#0b0b14;
      color:white;
      font-family:Arial,sans-serif;
      display:flex;
      align-items:center;
      justify-content:center;
      min-height:100vh;
    }
    .box{
      width:100%;
      max-width:360px;
      background:#151525;
      border:1px solid rgba(255,255,255,0.08);
      border-radius:16px;
      padding:32px;
      box-shadow:0 20px 50px rgba(0,0,0,0.4);
    }
    h2{
      margin:0 0 20px;
    }
    input{
      width:100%;
      padding:12px 14px;
      margin-bottom:12px;
      border-radius:10px;
      border:1px solid rgba(255,255,255,0.08);
      background:#0f0f18;
      color:white;
      box-sizing:border-box;
    }
    button{
      width:100%;
      padding:12px;
      background:linear-gradient(135deg,#ff2a6d,#b537ff);
      color:white;
      border:none;
      border-radius:10px;
      font-weight:bold;
      cursor:pointer;
    }
    .error{
      color:#ff9bb8;
      margin-bottom:12px;
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>Admin Login</h2>

    <?php if (isset($error)): ?>
      <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
      <input type="text" name="user" placeholder="Usuario" required>
      <input type="password" name="pass" placeholder="Contraseña" required>
      <button type="submit">Entrar</button>
    </form>
  </div>
</body>
</html>