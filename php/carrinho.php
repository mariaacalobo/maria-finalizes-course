<?php
session_start(); // Inicia sessão para aceder ao carrinho

// Verifica se existe carrinho na sessão e se está vazio
if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])) {
    $mensagem = "O seu carrinho está vazio."; // Mensagem para carrinho vazio
} else {
    $produtos = $_SESSION['carrinho']; // Lista de produtos no carrinho
}

include './header.php'; // Inclui cabeçalho da página
?>

<body>
<main class="content-wrapper">
    <!-- Breadcrumb de navegação -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="../index.php">Início</a></li>
            <li class="breadcrumb-item"><a href="loja.php">Loja</a></li>
            <li class="breadcrumb-item active" aria-current="page">Carrinho</li>
        </ol>
    </nav>

    <div class="container mt-5 dashboard-container">
        <h1>Carrinho de Compras</h1>

        <?php if (!empty($mensagem)): ?>
            <!-- Mostra mensagem se carrinho estiver vazio -->
            <div class="alert alert-info"><?= htmlspecialchars($mensagem) ?></div>
        <?php else: ?>
            <!-- Tabela com produtos -->
            <table class="table table-bordered table-responsive-cards">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Quantidade</th>
                        <th>Preço Unidade</th>
                        <th>Total</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $total = 0; // Total geral do carrinho
                foreach ($produtos as $produto):
                    $preco = isset($produto['preco_unidade']) ? (float)$produto['preco_unidade'] : 0; // Preço
                    $quantidade = isset($produto['quantidade']) ? (int)$produto['quantidade'] : 0;   // Quantidade
                    $subtotal = $preco * $quantidade; // Subtotal do produto
                    $total += $subtotal; // Soma ao total geral
                ?>
                    <tr>
                        <td data-label="Produto"><?= htmlspecialchars($produto['nome']) ?></td>
                        <td data-label="Quantidade"><?= htmlspecialchars($quantidade) ?></td>
                        <td data-label="Preço Unidade">€&nbsp;<?= number_format($preco, 2, ',', '.') ?></td>
                        <td data-label="Total">€&nbsp;<?= number_format($subtotal, 2, ',', '.') ?></td>
                        <td data-label="Ação">
                            <!-- Link para remover produto -->
                            <a href="remover_carrinho.php?id_produto=<?= htmlspecialchars($produto['id_produto']) ?>" class="btn btn-sm hero-botao">Remover</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Total geral -->
            <h3>Total: €&nbsp;<?= number_format($total, 2, ',', '.') ?></h3>

            <!-- Botões de ação -->
            <div class="mt-4 carrinho-actions">
                <a href="loja.php" class="btn hero-botao">Continuar a comprar</a>
                <a href="finalizar_compra.php" class="btn hero-button">Finalizar a compra</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include './footer.php'; // Inclui rodapé ?>
</body>
</html>