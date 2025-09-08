<?php
require_once 'db_connect.php'; // Ligação à base de dados (PDO)

// Lê categoria do parâmetro GET (ou string vazia)
$categoria = isset($_GET['categoria']) ? trim($_GET['categoria']) : '';

try {
    // Se categoria for válida, filtra por categoria
    if (in_array($categoria, ['dicas', 'tutoriais', 'padrões'])) {
        $stmt = $pdo->prepare("
            SELECT id, titulo, resumo, imagem, data_publicacao, autor, categoria 
            FROM artigos_blog 
            WHERE categoria = ? 
            ORDER BY data_publicacao DESC
        ");
        $stmt->execute([$categoria]);
    } else {
        // Caso contrário, mostra todos os artigos
        $stmt = $pdo->query("
            SELECT id, titulo, resumo, imagem, data_publicacao, autor, categoria 
            FROM artigos_blog 
            ORDER BY data_publicacao DESC
        ");
    }
    $artigos = $stmt->fetchAll(PDO::FETCH_ASSOC); // Lista de artigos
} catch (PDOException $e) {
    // Em caso de erro
    die("Erro na base de dados: " . $e->getMessage());
}

include './header.php'; // Cabeçalho do site
?>

<body>
    <main class="content-wrapper">
        <section class="blog-section">
            <div class="container">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Início</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Blog</li>
                    </ol>
                </nav>

                <!-- Menu de filtros por categoria -->
                <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link<?php echo !$categoria ? ' active' : ''; ?>" href="blog.php">Todos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link<?php echo ($categoria == 'dicas') ? ' active' : ''; ?>" href="blog.php?categoria=dicas">Dicas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link<?php echo ($categoria == 'tutoriais') ? ' active' : ''; ?>" href="blog.php?categoria=tutoriais">Tutoriais</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link<?php echo ($categoria == 'padrões') ? ' active' : ''; ?>" href="blog.php?categoria=padrões">Padrões</a>
                        </li>
                    </ul>
                </nav>

                <h2>Blog Lãna</h2>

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
                                    <span class="badge badge-categoria badge-<?= htmlspecialchars($row["categoria"]) ?>">
                                        <?= htmlspecialchars(ucfirst($row["categoria"])) ?>
                                    </span>
                                    <div class="blog-card-title"><?= htmlspecialchars($row["titulo"]) ?></div>
                                    <div class="blog-card-resumo"><?= htmlspecialchars($row["resumo"]) ?></div>
                                </div>

                                <!-- Rodapé do cartão -->
                                <div class="blog-card-footer">
                                    <small class="text-muted">
                                        Por <?= htmlspecialchars($row["autor"]) ?> | <?= date('d/m/Y', strtotime($row["data_publicacao"])) ?>
                                    </small>
                                    <a href="artigo.php?id=<?= $row["id"] ?>" class="blog-card-readmore hero-botao">Ler mais</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Mensagem se não houver artigos -->
                        <div class="alert alert-info">Nenhum artigo encontrado nesta categoria.</div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
    <?php include './footer.php'; // Rodapé 
    ?>
</body>

</html>