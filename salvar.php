<?php
declare(strict_types=1);

require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$nome = trim((string) filter_input(INPUT_POST, 'nome'));
$precoRaw = str_replace(',', '.', (string) filter_input(INPUT_POST, 'preco'));
$preco = filter_var($precoRaw, FILTER_VALIDATE_FLOAT);

if ($nome === '' || mb_strlen($nome) > 100 || $preco === false || $preco < 0) {
    http_response_code(400);
    exit('Dados inválidos: verifique nome e preço.');
}

try {
    $stmt = $pdo->prepare('INSERT INTO produtos (nome, preco) VALUES (:nome, :preco)');
    $stmt->execute([
        ':nome' => $nome,
        ':preco' => $preco,
    ]);

    $id = (int) $pdo->lastInsertId();
    header('Location: salvo.php?criado=' . $id);
    exit;
} catch (PDOException $e) {
    http_response_code(500);
    exit('Erro interno ao cadastrar o produto.');
}
