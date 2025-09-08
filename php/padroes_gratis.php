<?php
require_once 'db_connect.php'; // Ligação à base de dados (PDO)

try {
    // Consulta artigos da categoria "padrões" ordenados por data (mais recentes primeiro)
    $stmt = $pdo->prepare("
        SELECT id, titulo, resumo, imagem, data_publicacao, autor, categoria
        FROM artigos_blog
        WHERE categoria = :cat
        ORDER BY data_publicacao DESC
    ");
    $stmt->execute([':cat' => 'padrões']);
    $artigos = $stmt->fetchAll(PDO::FETCH_ASSOC); // Lista de artigos
} catch (PDOException $e) {
    // Em caso de erro na query
    $artigos = [];
    echo "<div class='alert alert-danger'>Erro ao carregar artigos.</div>";
}

include './header.php'; // Inclui cabeçalho
?>

<main class="content-wrapper">
    <!-- Breadcrumb de navegação -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Início</a></li>
            <li class="breadcrumb-item"><a href="blog.php">Blog</a></li>
            <li class="breadcrumb-item active" aria-current="page">Padrões Gratuitos</li>
        </ol>
    </nav>

    <div class="dashboard-container">
        <h2>Padrões Gratuitos</h2>

        <!-- Lista de artigos -->
        <div class="blog-card-grid">
            <?php if (!empty($artigos)): ?>
                <?php foreach ($artigos as $row): ?>
                    <div class="blog-card">
                        <!-- Imagem do artigo -->
                        <?php if (!empty($row["imagem"])): ?>
                            <img src="<?= htmlspecialchars($row["imagem"]) ?>" alt="<?= htmlspecialchars($row["titulo"]) ?>">
                        <?php endif; ?>

                        <!-- Corpo do cartão -->
                        <div class="blog-card-body">
                            <span class="badge badge-categoria badge-padrões">Padrões</span>
                            <div class="blog-card-title"><?= htmlspecialchars($row["titulo"]) ?></div>
                            <div class="blog-card-resumo"><?= htmlspecialchars($row["resumo"]) ?></div>
                        </div>

                        <!-- Rodapé com autor e data -->
                        <div class="blog-card-footer">
                            <small class="text-muted">
                                Por <?= htmlspecialchars($row["autor"]) ?> |
                                <?= date('d/m/Y', strtotime($row["data_publicacao"])) ?>
                            </small>
                            <!-- Link para ler o artigo completo -->
                            <a href="artigo.php?id=<?= (int)$row["id"] ?>" class="blog-card-readmore hero-botao">Ler mais</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Mensagem se não houver artigos -->
                <div class="alert alert-info">Nenhum padrão gratuito encontrado.</div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include './footer.php'; // Inclui rodapé 
?>