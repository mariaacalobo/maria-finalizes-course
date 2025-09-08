<?php
require_once 'db_connect.php'; // Conexão BD ($pdo)

try {
    // Seleciona artigos da categoria "tutoriais", mais recentes primeiro
    $sql = "SELECT id, titulo, resumo, imagem, data_publicacao, autor, categoria
            FROM artigos_blog
            WHERE categoria = :categoria
            ORDER BY data_publicacao DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':categoria' => 'tutoriais']);
    $artigos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $artigos = []; // Em caso de erro, array vazio
    // Opcional: registar erro num log para debugging
}
?>

<body>
    <?php include './header.php'; // Inclui o cabeçalho 
    ?>
    <main class="content-wrapper">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Início</a></li>
                <li class="breadcrumb-item"><a href="blog.php">Blog</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tutoriais</li>
            </ol>
        </nav>

        <div class="dashboard-container">
            <!-- Título -->
            <h2>Tutoriais</h2>

            <!-- Grelha de cartões do blog -->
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
                                <span class="badge badge-categoria badge-tutoriais">Tutoriais</span>
                                <div class="blog-card-title"><?= htmlspecialchars($row["titulo"]) ?></div>
                                <div class="blog-card-resumo"><?= htmlspecialchars($row["resumo"]) ?></div>
                            </div>

                            <!-- Rodapé do cartão -->
                            <div class="blog-card-footer">
                                <small class="text-muted">
                                    Por <?= htmlspecialchars($row["autor"]) ?> |
                                    <?= date('d/m/Y', strtotime($row["data_publicacao"])) ?>
                                </small>
                                <a href="artigo.php?id=<?= (int)$row["id"] ?>" class="blog-card-readmore hero-botao">
                                    Ler mais
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Caso não existam artigos -->
                    <div class="alert alert-info">Nenhum tutorial encontrado.</div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php include './footer.php'; // Inclui o rodapé 
    ?>
</body>

</html>