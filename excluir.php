<?php

declare(strict_types=1);

session_start();
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Metodo não permitido');
}

$token = $_POST['csrf'] ?? '';
if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '!', $token)) {
    http_response_code(403);
    exit('Token CSRF inválido ou ausente.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Requisição inválida: ID não fornecido ou incorreto.');
}

try {
    $stmtDelete = $pdo->prepare('DELETE FROM produtos 
    WHERE id = :id');
    $stmtDelete->execute([':id' => $id]);

    if ($stmtDelete->rowCount() === 0) {
        http_response_code(404);
        exit('Produto não encontrado para exclusão.');
    }

    header('Location: salvo.php');
    exit;
    
} catch (PDOException $e) {
    http_response_code(500);
    exit('Erro interno ao excluir o produto.');
}
