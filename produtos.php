<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function responder(int $codigo, array $dados): void
{
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    require __DIR__ . '/conexao.php';

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $consulta = $pdo->query('SELECT id, nome, categoria, preco, estoque FROM produtos ORDER BY nome');
        responder(200, $consulta->fetchAll());
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        responder(405, ['mensagem' => 'Método não permitido.']);
    }

    $acao = $_POST['acao'] ?? '';
    if (!in_array($acao, ['cadastrar', 'editar', 'excluir'], true)) {
        responder(400, ['mensagem' => 'Ação inválida.']);
    }

    if ($acao !== 'cadastrar') {
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) responder(400, ['mensagem' => 'Produto inválido.']);
    }

    if ($acao === 'excluir') {
        $comando = $pdo->prepare('DELETE FROM produtos WHERE id = ?');
        $comando->execute([$id]);
        if ($comando->rowCount() === 0) responder(404, ['mensagem' => 'Produto não encontrado.']);
        responder(200, ['mensagem' => 'Produto excluído.']);
    }

    $nome = is_string($_POST['nome'] ?? null) ? trim($_POST['nome']) : '';
    $categoria = $_POST['categoria'] ?? '';
    $preco = $_POST['preco'] ?? '';
    $estoque = filter_var($_POST['estoque'] ?? '', FILTER_VALIDATE_INT);

    if (!preg_match('/^.{2,80}$/uD', $nome)) {
        responder(422, ['mensagem' => 'O nome deve ter de 2 a 80 caracteres.']);
    }
    if (!in_array($categoria, ['Cadernos', 'Escrita', 'Papéis', 'Acessórios'], true)) {
        responder(422, ['mensagem' => 'Selecione uma categoria.']);
    }
    if (!is_string($preco) || !preg_match('/^[0-9]{1,6}(\.[0-9]{1,2})?$/D', $preco)) {
        responder(422, ['mensagem' => 'Informe um preço válido com até duas casas decimais.']);
    }
    if ($estoque === false || $estoque < 0 || $estoque > 999999) {
        responder(422, ['mensagem' => 'Informe um estoque de 0 a 999.999 unidades.']);
    }

    if ($acao === 'cadastrar') {
        $comando = $pdo->prepare('INSERT INTO produtos (nome, categoria, preco, estoque) VALUES (?, ?, ?, ?)');
        $comando->execute([$nome, $categoria, $preco, $estoque]);
        responder(201, ['mensagem' => 'Produto cadastrado.']);
    }

    $comando = $pdo->prepare('UPDATE produtos SET nome = ?, categoria = ?, preco = ?, estoque = ? WHERE id = ?');
    $comando->execute([$nome, $categoria, $preco, $estoque, $id]);
    if ($comando->rowCount() === 0) responder(404, ['mensagem' => 'Produto não encontrado.']);
    responder(200, ['mensagem' => 'Produto atualizado.']);
} catch (PDOException $erro) {
    error_log($erro->getMessage());
    responder(500, ['mensagem' => 'Verifique o MySQL e os dados de conexão.']);
}
