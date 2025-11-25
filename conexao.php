<?php
// Arquivo: conexao.php
// Propósito: cria a conexão com o banco de dados MySQL usando mysqli.
// Observações de segurança: as credenciais estão em texto claro neste arquivo. Em produção, mova-as para uma variável de ambiente ou arquivo de configuração fora do diretório público.
$servername = "localhost";
$serverport = 3307;        // número inteiro, sem aspas
$username   = "root";      
$password   = "peres";     // senha definida
$dbname     = "sistema_filiais";

$conn = new mysqli($servername, $username, $password, $dbname, $serverport);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>