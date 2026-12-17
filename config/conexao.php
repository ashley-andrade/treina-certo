<?php
// Dados do MySQL que vem com o XAMPP
$host    = 'localhost';
$banco   = 'gestao_treinamentos';
$usuario = 'root';
$senha   = '';

try {
    // Cria a conexao PDO com o banco
    $conexao = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    // Faz o PDO "avisar" com excecao quando der erro
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $erro) {
    // Para a pagina e mostra uma mensagem clara
    die('Erro ao conectar no banco: ' . $erro->getMessage());
}
