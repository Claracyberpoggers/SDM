<?php
// Simulação de credenciais (tenho que conectar ao banco de dados)
$usuario_correto = "cliente@marmita.com";
$senha_correta   = "12345678";

$email = $_POST['email'];
$senha = $_POST['senha'];

if ($email === $usuario_correto && $senha === $senha_correta) {
    // Login válido
    session_start();
    $_SESSION['usuario'] = $email;
    header("Location: area_cliente.php"); // leva para área protegida
    exit();
} else {
    // Login inválido
    echo "<script>alert('E-mail ou senha incorretos!'); window.location.href='login.php';</script>";
} //tem algo aqui que não esta levando a area do cliente
?>
