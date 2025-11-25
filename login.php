<?php
// Arquivo: login.php
// Propósito: Formulário de autenticação do usuário.
// Autenticação: verifica credenciais contra a tabela `usuarios`.
// Controle de sessão: inicia a sessão com `session_start()` e define `$_SESSION['usuario']` quando o login é bem-sucedido.
// Observações de segurança: atualmente NÃO chama `session_regenerate_id(true)` — recomendável adicionar para evitar session fixation.
session_start();
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE ususario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($senha, $row['senha'])) {
            $_SESSION['usuario'] = $usuario;
            header("Location: cadastro_filial.php");
            exit;
        } else {
            $erro = "errou a senha!";
        }
    } else {
        $erro = "Usuário não encontrado!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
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
        .erro {
            color: #dc143c;
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .link-cadastro {
            text-align: center;
            margin-top: 15px;
        }
        .link-cadastro a {
            color: #ff4500;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }
        .link-cadastro a:hover {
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
        <h2>Login</h2>
        <?php if (!empty($erro)) echo "<p class='erro'>$erro</p>"; ?>
        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuário" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit">Vai</button>
        </form>
        <div class="link-cadastro">
            <a href="cadastro.php">cadaste se agora , aproveite!</a>
        </div>
    </div>
    <footer>
        <p>&copy; 2025 Sistema de Filiais. Todos os direitos reservados.</p>
    </footer>
</body>
</html>