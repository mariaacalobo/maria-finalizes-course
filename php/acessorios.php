<?php include './header.php'; // Inclui o cabeçalho do site ?>  

<?php
require_once 'db_connect.php'; // Liga à base de dados via PDO

try {
    // Prepara query para selecionar apenas produtos do tipo "acessórios"
    $stmt = $pdo->prepare("
        SELECT id_produto, nome, preco_unidade, imagem_url
        FROM produtos
        WHERE tipo = :tipo
    ");
    $stmt->execute(['tipo' => 'acessorios']); // Executa query com parâmetro
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC); // Guarda resultados em array associativo

} catch (PDOException $e) {
    // Em caso de erro na BD, mostra mensagem e termina
    die("Erro na base de dados: " . $e->getMessage());
}
?>

<main class="content-wrapper">
    <section class="loja-section">
        <div class="container">
            <!-- Breadcrumb de navegação -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="loja.php">Todos os produtos</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Acessórios</li>
                </ol>
            </nav>

            <h2>Acessórios</h2>

            <div class="products-grid">
                <?php if (!empty($produtos)): ?> <!-- Se houver produtos -->
                    <?php foreach ($produtos as $row): ?> <!-- Loop por cada produto -->
                        <div class="product-card">
                            <!-- Imagem do produto -->
                            <img src="<?= htmlspecialchars($row['imagem_url']) ?>"
                                 alt="<?= htmlspecialchars($row['nome']) ?>"
                                 class="product-image">

                            <!-- Nome com link para a página do produto -->
                            <h3 class="product-name">
                                <a href="produto.php?id_produto=<?= $row['id_produto'] ?>">
                                    <?= htmlspecialchars($row['nome']) ?>
                                </a>
                            </h3>

                            <!-- Preço formatado -->
                            <p class="product-price">
                                €<?= number_format($row['preco_unidade'], 2, ',', '.') ?>
                            </p>

                            <!-- Área para ações (ex.: adicionar ao carrinho) -->
                            <div class="product-actions">
                                <form action="adicionar_carrinho.php" method="post" style="display:inline;">
                                    <input type="hidden" name="id_produto" value="<?= $row['id_produto'] ?>">
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Mensagem se não houver produtos -->
                    <p>Nenhum artigo encontrado.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include './footer.php'; ?> <!-- Inclui o rodapé do site -->