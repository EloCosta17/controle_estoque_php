<?php
require __DIR__ . '/config/database.php';
$pageTitle = 'Produtos - Controle de Estoque';
$stmt = $pdo->query('SELECT id, nome, descricao, categoria, quantidade, preco FROM produtos ORDER BY nome');
$produtos = $stmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="cabecalho-pagina">
    <div><h1>Produtos cadastrados</h1><p>Consulte e gerencie os itens do estoque.</p></div>
    <a class="botao" href="create.php">+ Novo produto</a>
</section>

<?php if (isset($_GET['mensagem'])): ?>
    <div class="alerta sucesso"><?= h($_GET['mensagem']) ?></div>
<?php endif; ?>

<?php if (!$produtos): ?>
    <div class="vazio"><h2>Nenhum produto cadastrado</h2><p>Use “Novo produto” para adicionar o primeiro item.</p></div>
<?php else: ?>
<div class="tabela-responsiva">
<table>
    <thead><tr><th>Produto</th><th>Categoria</th><th>Quantidade</th><th>Preço</th><th>Ações</th></tr></thead>
    <tbody>
    <?php foreach ($produtos as $produto): ?>
        <tr>
            <td><strong><?= h($produto['nome']) ?></strong><small><?= h($produto['descricao']) ?></small></td>
            <td><?= h($produto['categoria'] ?: '—') ?></td>
            <td><?= (int)$produto['quantidade'] ?></td>
            <td>R$ <?= number_format((float)$produto['preco'], 2, ',', '.') ?></td>
            <td class="acoes">
                <a class="botao pequeno secundario" href="edit.php?id=<?= (int)$produto['id'] ?>">Editar</a>
                <form action="delete.php" method="post" onsubmit="return confirm('Deseja realmente excluir este produto?');">
                    <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
                    <input type="hidden" name="id" value="<?= (int)$produto['id'] ?>">
                    <button class="botao pequeno perigo" type="submit">Excluir</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
