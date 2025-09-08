<?php
include './header.php'; // Inclui o cabeçalho
require_once 'db_connect.php'; // Ligação PDO à base de dados já criada

// Lê parâmetro 'tipo' da query string
$tipo = $_GET['tipo'] ?? '';
$tipos_permitidos = ['fios', 'acessorios', 'padroes']; // Tipos aceites

try {
    if (in_array($tipo, $tipos_permitidos, true)) {
        // Busca produtos filtrados pelo tipo
        $stmt = $pdo->prepare("
            SELECT id_produto, nome, preco_unidade, imagem_url
            FROM produtos
            WHERE tipo = :tipo
        ");
        $stmt->execute([':tipo' => $tipo]);
    } else {
        // Busca todos os produtos se tipo inválido ou não definido
        $stmt = $pdo->query("
            SELECT id_produto, nome, preco_unidade, imagem_url
            FROM produtos
        ");
    }
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC); // Lista final
} catch (PDOException $e) {
    // Mensagem de erro na ligação/consulta
    echo "<div class='alert alert-danger'>Erro na base de dados.</div>";
    $produtos = [];
}
?>

<main class="content-wrapper">
    <section class="loja-section">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active" aria-current="page">Todos os produtos</li>
                </ol>
            </nav>

            <!-- Menu de filtro por tipo -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link<?= !$tipo ? ' active' : '' ?>" href="loja.php">Todos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?= $tipo === 'fios' ? ' active' : '' ?>" href="loja.php?tipo=fios">Fios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?= $tipo === 'acessorios' ? ' active' : '' ?>" href="loja.php?tipo=acessorios">Acessórios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?= $tipo === 'padroes' ? ' active' : '' ?>" href="loja.php?tipo=padroes">Padrões</a>
                    </li>
                </ul>
            </nav>

            <h2>Todos os produtos</h2>

            <!-- Lista de produtos -->
            <div class="products-grid">
                <?php if ($produtos): ?>
                    <?php foreach ($produtos as $row): ?>
                        <div class="product-card">
                            <!-- Imagem do produto -->
                            <?php if (!empty($row['imagem_url'])): ?>
                                <img src="<?= htmlspecialchars($row['imagem_url']) ?>" alt="<?= htmlspecialchars($row['nome']) ?>" class="product-image" loading="lazy">
                            <?php endif; ?>

                            <!-- Nome com link -->
                            <h3 class="product-name">
                                <a href="produto.php?id_produto=<?= (int)$row['id_produto'] ?>">
                                    <?= htmlspecialchars($row['nome']) ?>
                                </a>
                            </h3>

                            <!-- Preço formatado -->
                            <p class="product-price">€<?= number_format((float)$row['preco_unidade'], 2, ',', '.') ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Caso não encontre artigos -->
                    <p>Nenhum artigo encontrado.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include './footer.php'; // Inclui o rodapé ?>