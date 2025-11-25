<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Senha</title>
    <!-- Arquivo: recuperar_senha.php
         Propósito: formulário público para iniciar fluxo de recuperação de senha.
         Observações: o `action` aponta para `processa_recuperar.php` — verifique se o arquivo existe e implemente validações e envio seguro por e-mail.
    -->
</head>
<body>
    <h2>Recuperar Senha</h2>
    <form method="POST" action="processa_recuperar.php">
        <input type="email" name="email" placeholder="Digite seu email" required><br>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>