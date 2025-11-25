<?php
// Arquivo: cadastro.php
// Propósito: página pública de registro de novos usuários.
// Autenticação: NÃO requer sessão — qualquer visitante pode criar conta.
// Controle de sessão: não há controle de sessão aqui (página pública).
// Observações de segurança: usa `password_hash` para armazenar senhas; seria recomendável adicionar validação de CSRF e checagens de entrada adicionais.
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ususario = $_POST['ususario'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (ususario, senha, email) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $ususario, $senha, $email);

    if ($stmt->execute()) {
        $msg = "Cadastro realizado com sucesso! Agora você pode fazer login.";
    } else {
        $msg = "Erro ao cadastrar usuário.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff4500 0%, #dc143c 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            color: #dc143c;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        input {
            padding: 15px;
            margin-bottom: 15px;
            border: 2px solid #ff4500;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #dc143c;
            box-shadow: 0 0 5px #ff4500;
        }
        button {
            padding: 15px;
            background: linear-gradient(135deg, #ff4500 0%, #dc143c 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-bottom: 15px;
        }
        button:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(220, 20, 60, 0.4);
        }
        .mensagem {
            color: #28a745;
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .link-login {
            text-align: center;
            margin-top: 15px;
        }
        .link-login a {
            color: #ff4500;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }
        .link-login a:hover {
            color: #dc143c;
        }
        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            background: linear-gradient(135deg, #dc143c 0%, #ff4500 100%);
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 14px;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.2);
        }
        body {
            padding-bottom: 60px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Cadastro de Usuário</h2>
        <?php if (!empty($msg)) echo "<p class='mensagem'>$msg</p>"; ?>
        <form method="POST">
            <input type="text" name="ususario" placeholder="Usuário" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit">Cadastrar</button>
        </form>
        <div class="link-login">
            <a href="login.php">Já tem conta? não perca tempo a aproveite a chance</a>
        </div>
    </div>
    <footer>
        <p>&copy; 2025 Sistema de Filiais. Todos os direitos reservados.</p>
    </footer>
</body>
</html>