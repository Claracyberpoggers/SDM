<?php
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $telefone = trim($_POST["telefone"]);
    $endereco = trim($_POST["endereco"]);
    $senha = $_POST["senha"];
    $confirma_senha = $_POST["confirma_senha"];

    if (empty($nome) || empty($email) || empty($telefone) || empty($senha) || empty($confirma_senha)) {
        $mensagem = "<span class='red-text'>Preencha todos os campos obrigatórios!</span>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = "<span class='red-text'>E-mail inválido!</span>";
    } elseif ($senha !== $confirma_senha) {
        $mensagem = "<span class='red-text'>As senhas não coincidem!</span>";
    } else {
        $mensagem = "<span class='green-text'>Cadastro realizado com sucesso!</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro - Marmitas </title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: 
      background-size: 400% 400%;
      animation: gradientMove 8s ease infinite;
      font-family: 'Poppins', sans-serif;
    }

    @keyframes gradientMove {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }

    .card {
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    .card-content {
      padding: 40px 30px 30px 30px;
    }

    h5 {
      font-weight: 600;
      color: #444;
      text-align: center;
      margin-bottom: 30px;
    }


    .input-field label {
      color: #1e1b1bff !important;
    }


    .mensagem {
      text-align: center;
      margin-top: 10px;
    }

    .links {
      text-align: center;
      margin-top: 15px;
    }

    .links a {
      color: #e39013ff;
      text-decoration: none;
      font-size: 0.9em;
    }

    .logo {
      display: block;
      margin: 0 auto 20px auto;
      width: 70px;
      height: 70px;
      border-radius: 50%;
    }
  </style>
</head>
<body>

  <div class="card white" style="width: 600px;">
    <div class="card-content">
    
      <h5>Crie sua conta</h5>
      <form method="POST" action="">

        <div class="input-field">
          <input id="nome" name="nome" type="text" required>
          <label for="nome">Nome completo</label>
        </div>

        <div class="input-field">
          <input id="email" name="email" type="email" required>
          <label for="email">E-mail</label>
        </div>

        <div class="input-field">
          <input id="telefone" name="telefone" type="tel" required>
          <label for="telefone">Telefone</label>
        </div>

        <div class="input-field">
          <input id="endereco" name="endereco" type="text">
          <label for="endereco">Endereço (opcional)</label>
        </div>

        <div class="input-field">
          <input id="senha" name="senha" type="password" required>
          <label for="senha">Senha</label>
        </div>

        <div class="input-field">
          <input id="confirma_senha" name="confirma_senha" type="password" required>
          <label for="confirma_senha">Confirme sua senha</label>
        </div>

        <div class="center">
                <button type="submit" class="btn waves-effect waves-light orange darken-2">
                  Cadastrar
                </button>

        <div class="mensagem">
          <?= $mensagem ?>
        </div>

        <div class="links">
          Já tem conta? <a href="login.php">ENTRAR</a>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>
