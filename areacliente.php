<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Área do Cliente</title>
</head>
<body>
  <h2>Bem-vindo, <?php echo $_SESSION['usuario']; ?>!</h2>
  <p>Aqui vai o conteúdo exclusivo do cliente de marmitas </p>

  <a href="logout.php">Sair</a>
</body>
</html>
