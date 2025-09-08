<?php
require_once 'db_connect.php'; // Conexão à base de dados ($pdo configurado)

// Obtém ID do artigo da query string ou define como 0
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    // Procura o artigo pelo ID
    $stmt = $pdo->prepare("SELECT * FROM artigos_blog WHERE id = ?");
    $stmt->execute([$id]);
    $artigo = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Em caso de erro na base de dados
    die("Erro na base de dados: " . $e->getMessage());
}

include './header.php'; // Inclui cabeçalho
?>

<body>
    <main class="content-wrapper">
        <!-- Breadcrumb de navegação -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Início</a></li>
                <li class="breadcrumb-item"><a href="blog.php">Blog</a></li>
                <?php if ($artigo): ?>
                    <!-- Último item: título do artigo -->
                    <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($artigo['titulo']); ?></li>
                <?php else: ?>
                    <li class="breadcrumb-item active" aria-current="page">Artigo não encontrado</li>
                <?php endif; ?>
            </ol>
        </nav>

        <div class="dashboard-container">
            <?php if ($artigo): ?>
                <!-- Conteúdo do artigo -->
                <h2><?php echo htmlspecialchars($artigo['titulo']); ?></h2>
                <article class="blog-artigo">
                    <div class="mb-2">
                        <!-- Categoria como badge -->
                        <span class="badge badge-categoria badge-<?php echo htmlspecialchars($artigo['categoria']); ?>">
                            <?php echo htmlspecialchars(ucfirst($artigo['categoria'])); ?>
                        </span>
                        <!-- Autor e data -->
                        <small class="text-muted ml-2">
                            Por <?php echo htmlspecialchars($artigo['autor']); ?> |
                            <?php echo date('d/m/Y', strtotime($artigo['data_publicacao'])); ?>
                        </small>
                    </div>

                    <!-- Imagem do artigo (se existir) -->
                    <?php if (!empty($artigo['imagem'])): ?>
                        <img src="<?php echo htmlspecialchars($artigo['imagem']); ?>" class="artigo-img mb-3" alt="<?php echo htmlspecialchars($artigo['titulo']); ?>">
                    <?php endif; ?>

                    <!-- Resumo -->
                    <p class="lead"><?php echo htmlspecialchars($artigo['resumo']); ?></p>

                    <!-- Conteúdo principal -->
                    <div class="blog-conteudo">
                        <?php echo nl2br(htmlspecialchars($artigo['conteudo'])); ?>
                    </div>

                    <!-- Botão para voltar ao blog -->
                    <a href="blog.php" class="btn mt-4 hero-botao">Voltar ao blog</a>
                </article>
            <?php else: ?>
                <!-- Mensagem se não encontrou o artigo -->
                <div class="alert alert-danger">Artigo não encontrado.</div>
                <a href="blog.php" class="btn mt-4 hero-botao">Voltar ao blog</a>
            <?php endif; ?>
        </div>
    </main>

    <?php include './footer.php'; // Inclui rodapé 
    ?>
</body>

</html>