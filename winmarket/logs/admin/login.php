<?php
session_start();

$USER = "admin";
$PASS = "admin123";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if ($_POST["user"] === $USER && $_POST["pass"] === $PASS) {

        $_SESSION["admin"] = true;

        header("Location: pedidos.php");
        exit;

    } else {
        $error = "Credenciales incorrectas";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>

body{
background:#0b0b14;
color:white;
font-family:Arial;
display:flex;
align-items:center;
justify-content:center;
height:100vh;
}

.box{
background:#151525;
padding:40px;
border-radius:12px;
width:300px;
}

input{
width:100%;
padding:10px;
margin-bottom:10px;
border-radius:6px;
border:none;
}

button{
width:100%;
padding:12px;
background:#ff2a6d;
color:white;
border:none;
border-radius:6px;
font-weight:bold;
}

</style>
</head>
<body>

<div class="box">

<h2>Admin Login</h2>

<?php if(isset($error)) echo "<p>$error</p>"; ?>

<form method="POST">

<input type="text" name="user" placeholder="Usuario">

<input type="password" name="pass" placeholder="Contraseña">

<button>Entrar</button>

</form>

</div>

</body>
</html>