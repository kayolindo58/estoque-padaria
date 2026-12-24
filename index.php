<?php
// Página inicial: abre a listagem de produtos (o código de teste original ficou abaixo, preservado).
header('Location: salvo.php');
exit;

require 'conexao.php';

function e(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

$stmt = $pdo->query('SELECT id, nome, preco FROM produtos ORDER BY id DESC');
$produtos = $stmt->fetchAll();

if (empty($produtos)) {
    echo "Nenhum produto encontrado.<br>";
}

$pdo->beginTransaction();

$sqlInsert = 'REPLACE INTO produtos (id, nome, preco) VALUES (:id, :nome, :preco)';
$stmt = $pdo->prepare($sqlInsert);

$stmt->execute([
    'id'    => 2,
    'nome'  => 'bola',
    'preco' => 201
]);

$stmt->execute([
    'id'    => 3,
    'nome'  => 'mouse',
    'preco' => 129
]);

$sqlUpdate = 'UPDATE produtos SET preco = :preco WHERE id = :id';
$stmt = $pdo->prepare($sqlUpdate);
$stmt->execute([
    'preco' => 50,
    'id'    => 2
]);

$sqlDelete = 'DELETE FROM produtos WHERE id = :id';
$stmt = $pdo->prepare($sqlDelete);
$stmt->execute([
    'id' => 3
]);

$termo = trim($_GET['q'] ?? '');

if ($termo !== '') {
    $sqlBusca = 'SELECT id, nome, preco FROM produtos WHERE nome LIKE :termo ORDER BY nome ASC';
    $stmt = $pdo->prepare($sqlBusca);
    $stmt->execute([
        'termo' => '%' . $termo . '%'
    ]);
    $resultadosBusca = $stmt->fetchAll();
}

$stmt = $pdo->prepare('SELECT nome, preco FROM produtos WHERE id = :id');
$stmt->execute(['id' => 2]);

$produto = $stmt->fetch();

$pdo->rollBack();

if ($produto) {
    $dinheiro = 'R$ ' . number_format((float) $produto['preco'], 2, ',', '.');
    echo e($produto['nome']) . ': ' . $dinheiro;
} else {
    echo 'Produto não encontrado.';
}
