<?php
require_once 'db_connect.php'; // Inclui ficheiro de ligação (aqui será substituído pelo PDO criado abaixo)

try {
    // Configuração da ligação PDO
    $dsn = "mysql:host=localhost;dbname=lanashop;charset=utf8mb4";
    $username = "root";
    $password = "mysql";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Erros lançam exceções
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retorna resultados como arrays associativos
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Desativa emulação de prepares
    ];

    // Cria ligação à base de dados
    $pdo = new PDO($dsn, $username, $password, $options);

    // Query para buscar artigos da categoria "dicas"
    $sql = "SELECT id, titulo, resumo, imagem, data_publicacao, autor, categoria
            FROM artigos_blog
            WHERE categoria = :categoria
            ORDER BY data_publicacao DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['categoria' => 'dicas']); // Passa parâmetro da categoria
    $artigos = $stmt->fetchAll(); // Obtém todos os resultados

} catch (PDOException $e) {
    // Caso ocorra erro na ligação ou query
    die("Erro de conexão: " . $e->getMessage());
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
                <li class="breadcrumb-item active" aria-current="page">Dicas</li>
            </ol>
        </nav>

        <div class="dashboard-container">
            <h2>Dicas</h2>
            <div class="blog-card-grid">
                <?php if (!empty($artigos)): ?>
                    <?php foreach ($artigos as $row): ?>
                        <div class="blog-card">
                            <!-- Mostra imagem do artigo, se existir -->
                            <?php if (!empty($row["imagem"])): ?>
                                <img src="<?= htmlspecialchars($row["imagem"]) ?>" alt="<?= htmlspecialchars($row["titulo"]) ?>">
                            <?php endif; ?>

                            <!-- Corpo do cartão com título e resumo -->
                            <div class="blog-card-body">
                                <span class="badge badge-categoria badge-dicas">Dicas</span>
                                <div class="blog-card-title"><?= htmlspecialchars($row["titulo"]) ?></div>
                                <div class="blog-card-resumo"><?= htmlspecialchars($row["resumo"]) ?></div>
                            </div>

                            <!-- Rodapé com autor, data e link para ler mais -->
                            <div class="blog-card-footer">
                                <small class="text-muted">
                                    Por <?= htmlspecialchars($row["autor"]) ?> |
                                    <?= date('d/m/Y', strtotime($row["data_publicacao"])) ?>
                                </small>
                                <a href="artigo.php?id=<?= $row["id"] ?>" class="blog-card-readmore hero-botao">Ler mais</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Mensagem quando não há artigos -->
                    <div class="alert alert-info">Nenhuma dica encontrada.</div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php include './footer.php'; // Inclui rodapé ?>
</body>
</html>