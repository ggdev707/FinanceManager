<?php

// Inicia o buffer de saída para evitar erros de redirecionamento
ob_start();

require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $descricao = $conexao->real_escape_string($_POST['descricao']);
    $valor = abs($_POST['valor']); // Valor absoluto, sempre positivo
    $tipo = $_POST['tipo'];
    $categoria = $conexao->real_escape_string($_POST['categoria']);
    $data = date('Y-m-d');

    $sql = "INSERT INTO transacoes (descricao, valor, tipo, categoria, data) VALUES ('$descricao', '$valor', '$tipo', '$categoria', '$data')";

    if ($conexao->query($sql) === TRUE) {
        // Limpa o buffer de saída e redireciona para a página de sucesso
        ob_end_clean();
        header("Location: " . $_SERVER['REQUEST_SCHEME'] . "://" . $_SERVER['HTTP_HOST'] . ":" . $_SERVER['SERVER_PORT'] . "/Projeto1/php/index.php?status=sucesso");
        exit();
    } else {
        // Limpa o buffer de saída e redireciona para a página de erro
        ob_end_clean();
        header("Location: " . $_SERVER['REQUEST_SCHEME'] . "://" . $_SERVER['HTTP_HOST'] . ":" . $_SERVER['SERVER_PORT'] . "/Projeto1/php/index.php?status=erro&mensagem=" . urlencode($conexao->error));
        exit();
    }
}

// Fecha a conexão com o banco de dados
$conexao->close();