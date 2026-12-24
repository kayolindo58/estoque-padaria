<?php
declare(strict_types=1);

require 'conexao.php';


if (isset($_SESSION['usuario_id']) && empty($_SESSION['usuario_id'])) {
    http_response_code(403);
    exit('Acesso negado.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$nome = trim((string) filter_input(INPUT_POST, 'nome'));
$precoRaw = str_replace(',', '.', (String) filter_input(INPUT_POST, 'preco'));
$preco = filter_var($precoRaw, FILTER_VALIDATE_FLOAT);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if(!$id || $id < 1){
    http_response_code(400);
    exit('Requisição inválida: ID não fornecido ou incorreto.');
}

if ($nome === '' || mb_strlen($nome) > 100 || $preco === false || $preco < 0){
    http_response_code(400);
    exit('Dados inválidos: verifique nome e preço.');
}
try {
    $stmtcheck = $pdo->prepare('SELECT id FROM produtos WHERE id = :id');
    $stmtcheck->execute([':id' => $id]);

    if ($stmtcheck->fetch() === false){
        http_response_code(404);
        exit('Produto não encontrado.');
    }

 $sqlupdate = "UPDATE produtos 
    SET nome = :nome, preco = :preco WHERE id = :id";

 $stmt = $pdo->prepare($sqlupdate);
    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':preco', $preco);
    $stmt->bindValue(':id', $id);
 $stmt->execute();

 header('Location: salvo.php');
 exit;

}
catch (PDOException $e){
    http_response_code(500);
    exit('Erro interno ao atualizar o produto.');
}

