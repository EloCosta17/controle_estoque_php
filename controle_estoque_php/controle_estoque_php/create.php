<?php
require __DIR__ . '/config/database.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = 'Cadastrar produto';
$erros = [];
$nome = $descricao = $categoria = '';
$quantidade = '0';
$preco = '0.00';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $quantidade = trim($_POST['quantidade'] ?? '');
    $preco = trim($_POST['preco'] ?? '');
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
        $erros[] = 'Solicitação inválida. Atualize a página e tente novamente.';
    }
    if ($nome === '') $erros[] = 'Informe o nome do produto.';
    if (filter_var($quantidade, FILTER_VALIDATE_INT) === false || (int)$quantidade < 0) $erros[] = 'A quantidade deve ser um número inteiro igual ou maior que zero.';
    if (!is_numeric($preco) || (float)$preco < 0) $erros[] = 'Informe um preço válido, igual ou maior que zero.';

    if (!$erros) {
        $sql = 'INSERT INTO produtos (nome, descricao, categoria, quantidade, preco) VALUES (:nome, :descricao, :categoria, :quantidade, :preco)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $nome,
            ':descricao' => $descricao,
            ':categoria' => $categoria,
            ':quantidade' => (int)$quantidade,
            ':preco' => (float)$preco
        ]);
        header('Location: index.php?mensagem=' . urlencode('Produto cadastrado com sucesso.'));
        exit;
    }
}
require __DIR__ . '/includes/header.php';
?>
<h1>Cadastrar produto</h1>
<p class="subtitulo">Preencha os dados para inserir um item no estoque.</p>
<?php if ($erros): ?><div class="alerta erro"><ul><?php foreach ($erros as $erro): ?><li><?= h($erro) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form class="formulario" method="post">
    <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
    <label>Nome do produto<input type="text" name="nome" maxlength="120" required value="<?= h($nome) ?>"></label>
    <label>Descrição<textarea name="descricao" rows="3"><?= h($descricao) ?></textarea></label>
    <label>Categoria<input type="text" name="categoria" maxlength="80" value="<?= h($categoria) ?>"></label>
    <div class="duas-colunas">
        <label>Quantidade<input type="number" name="quantidade" min="0" step="1" required value="<?= h($quantidade) ?>"></label>
        <label>Preço (R$)<input type="number" name="preco" min="0" step="0.01" required value="<?= h($preco) ?>"></label>
    </div>
    <div class="botoes"><button class="botao" type="submit">Salvar produto</button><a class="botao secundario" href="index.php">Cancelar</a></div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
