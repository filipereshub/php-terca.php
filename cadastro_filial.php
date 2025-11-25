<?php
// Arquivo: cadastro_filial.php
// Propósito: painel de cadastro e listagem de filiais/lojas.
// Autenticação / Proteção: exige sessão — verifica `$_SESSION['usuario']` no topo e redireciona para `login.php` se não autenticado.
// Controle de sessão: `session_start()` é chamado aqui; esta página protege as ações de CRUD exibindo o formulário apenas para usuários logados.
// Observações de segurança:
// - Usa prepared statements (bom) para consultas SQL.
// - Atualmente a exclusão é acionada via GET (`?deletar=id`) — isto é vulnerável a CSRF. Recomenda-se usar um formulário POST com token CSRF para excluir.
// - Recomenda-se também adicionar validação CSRF aos formulários de criar/editar.
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
include("conexao.php");

// Excluir filial
if (isset($_GET['deletar'])) {
    $id = intval($_GET['deletar']);
    $sql_delete = "DELETE FROM filiais WHERE id_filial = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("i", $id);
    
    if ($stmt_delete->execute()) {
        $msg = "Filial excluída com sucesso!";
    } else {
        $msg = "Erro ao excluir filial.";
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_filial'])) {
    $id = intval($_POST['id_filial']);
    $numero = $_POST['numero_filial'];
    $endereco = $_POST['endereco'];
    $dono = $_POST['dono'];
    $telefone = $_POST['telefone'];

    $sql_update = "UPDATE filiais SET numero_filial = ?, endereco = ?, dono = ?, telefone = ? WHERE id_filial = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("ssssi", $numero, $endereco, $dono, $telefone, $id);

    if ($stmt_update->execute()) {
        $msg = "Filial alterada com sucesso!";
    } else {
        $msg = "Erro ao alterar filial.";
    }
}

// Cadastro de filial
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['id_filial'])) {
    $numero = $_POST['numero_filial'];
    $endereco = $_POST['endereco'];
    $dono = $_POST['dono'];
    $telefone = $_POST['telefone'];

    $sql = "INSERT INTO filiais (numero_filial, endereco, dono, telefone) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $numero, $endereco, $dono, $telefone);

    if ($stmt->execute()) {
        $msg = "Filial cadastrada com sucesso!";
    } else {
        $msg = "Erro ao cadastrar filial.";
    }
}


$sql_listar = "SELECT * FROM filiais ORDER BY id_filial DESC";
$result = $conn->query($sql_listar);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastre aqui </title>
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
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        h2 {
            color: #dc143c;
            margin-bottom: 25px;
            font-size: 24px;
            border-bottom: 3px solid #ff4500;
            padding-bottom: 10px;
        }
        form {
            display: flex;
            flex-direction: column;
            margin-bottom: 30px;
        }
        input {
            padding: 15px;
            margin-bottom: 12px;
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
            padding: 15px 30px;
            background: linear-gradient(135deg, #ff4500 0%, #dc143c 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 10px;
        }
        button:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(220, 20, 60, 0.4);
        }
        button[type="button"] {
            background: #6c757d;
            margin-left: 10px;
        }
        button[type="button"]:hover {
            background: #5a6268;
        }
        button[style*="background:red"] {
            background: #dc143c !important;
        }
        .form-buttons {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .mensagem {
            color: #28a745;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 2px solid #ff4500;
            padding: 12px;
            text-align: left;
        }
        th {
            background: linear-gradient(135deg, #ff4500 0%, #dc143c 100%);
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        tr:hover {
            background: #ffe0cc;
        }
        .table-actions {
            display: flex;
            gap: 10px;
        }
        .table-actions button {
            padding: 10px 15px;
            font-size: 14px;
            margin: 0;
        }
        .sair-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
        }
        .sair-link button {
            background: #dc143c;
            padding: 12px 30px;
            font-size: 16px;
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
        <h2><?php echo isset($_GET['editar']) ? 'Editar Filial' : 'Cadastrar Loja '; ?></h2>
        <form method="POST">
            <?php
            $numero_filial = '';
            $endereco = '';
            $dono = '';
            $telefone = '';
            $id_filial = '';

            if (isset($_GET['editar'])) {
                $id_editar = intval($_GET['editar']);
                $sql_editar = "SELECT * FROM filiais WHERE id_filial = ?";
                $stmt_editar = $conn->prepare($sql_editar);
                $stmt_editar->bind_param("i", $id_editar);
                $stmt_editar->execute();
                $resultado = $stmt_editar->get_result();
                
                if ($resultado->num_rows > 0) {
                    $row_editar = $resultado->fetch_assoc();
                    $numero_filial = $row_editar['numero_filial'];
                    $endereco = $row_editar['endereco'];
                    $dono = $row_editar['dono'];
                    $telefone = $row_editar['telefone'];
                    $id_filial = $row_editar['id_filial'];
                }
            }
            ?>
            <?php if (isset($_GET['editar'])) echo "<input type='hidden' name='id_filial' value='$id_filial'>"; ?>
            <input type="text" name="numero_filial" placeholder="Número da Loja" value="<?php echo htmlspecialchars($numero_filial); ?>" required>
            <input type="text" name="endereco" placeholder="Endereço" value="<?php echo htmlspecialchars($endereco); ?>" required>
            <input type="text" name="dono" placeholder="Dono da Loja ou Filial" value="<?php echo htmlspecialchars($dono); ?>" required>
            <input type="text" name="telefone" placeholder="Telefone" value="<?php echo htmlspecialchars($telefone); ?>">
            <div class="form-buttons">
                <button type="submit"><?php echo isset($_GET['editar']) ? 'Alterar' : 'Cadastrar'; ?></button>
                <?php if (isset($_GET['editar'])) echo "<a href='cadastro_filial.php'><button type='button'>Cancelar</button></a>"; ?>
            </div>
        </form>
        <?php if (!empty($msg)) echo "<p class='mensagem'>$msg</p>"; ?>

        <h2>Lista de lojas</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Número</th>
                <th>Endereço</th>
                <th>Dono</th>
                <th>Telefone</th>
                <th>Ações</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['id_filial']}</td>
                            <td>{$row['numero_filial']}</td>
                            <td>{$row['endereco']}</td>
                            <td>{$row['dono']}</td>
                            <td>{$row['telefone']}</td>
                            <td>
                                <div class='table-actions'>
                                    <a href='cadastro_filial.php?editar={$row['id_filial']}'><button type='button'>Editar</button></a>
                                    <a href='cadastro_filial.php?deletar={$row['id_filial']}' onclick='return confirm(\"Tem certeza que deseja excluir esta filial?\")'><button type='button' style='background:#dc143c;'>Excluir</button></a>
                                </div>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Nenhuma filial cadastrada.</td></tr>";
            }
            ?>
        </table>
        <a href="logout.php" class="sair-link"><button type="button">Saia aqui</button></a>
    </div>
    <footer>
        <p>&copy; 2025 Sistema de lojas Filiais. Todos os direitos reservados para filipe gatão.</p>
    </footer>
</body>
</html>