<?php
include './header.php'; // Inclui o cabeçalho
require_once 'db_connect.php'; // Ligação PDO já configurada

try {
    // Consulta para buscar produtos do tipo "padrões"
    $stmt = $pdo->prepare("
        SELECT id_produto, nome, preco_unidade, imagem_url
        FROM produtos
        WHERE tipo = :tipo
    ");
    $stmt->execute([':tipo' => 'padroes']); // Define parâmetro
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC); // Obtém resultados
} catch (PDOException $e) {
    // Mensagem em caso de erro
    echo "<div class='alert alert-danger'>Erro ao carregar produtos.</div>";
    $produtos = [];
}
?>

<main class="content-wrapper">
    <section class="loja-section">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="loja.php">Todos os produtos</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Padrões</li>
                </ol>
            </nav>

            <h2>Padrões</h2>

            <div class="products-grid">
                <?php if ($produtos): ?>
                    <?php foreach ($produtos as $row): ?>
                        <div class="product-card">
                            <!-- Imagem do produto -->
                            <?php if (!empty($row['imagem_url'])): ?>
                                <img src="<?= htmlspecialchars($row['imagem_url']) ?>"
                                    alt="<?= htmlspecialchars($row['nome']) ?>"
                                    class="product-image" loading="lazy">
                            <?php endif; ?>

                            <!-- Nome do produto com link -->
                            <h3 class="product-name">
                                <a href="produto.php?id_produto=<?= (int)$row['id_produto'] ?>">
                                    <?= htmlspecialchars($row['nome']) ?>
                                </a>
                            </h3>

                            <!-- Preço formatado -->
                            <p class="product-price">
                                €<?= number_format((float)$row['preco_unidade'], 2, ',', '.') ?>
                            </p>

                            <!-- Ações do produto -->
                            <div class="product-actions">
                                <form action="adicionar_carrinho.php" method="post" style="display:inline;">
                                    <input type="hidden" name="id_produto" value="<?= (int)$row['id_produto'] ?>">
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Caso não hajam produtos -->
                    <p>Nenhum artigo encontrado.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include './footer.php'; // Inclui o rodapé 
?>