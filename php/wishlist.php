<?php
session_start(); // Inicia sessão
require_once 'db_connect.php'; // Conexão BD ($pdo)
include './header.php'; // Inclui o cabeçalho
?>

<body>

    <main class="content-wrapper">
        <div class="container">

            <!-- Breadcrumb de navegação -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="loja.php">Todos os produtos</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Wishlist</li>
                </ol>
            </nav>

            <!-- Título da página -->
            <h2>Wishlist</h2>

            <div class="products-grid">
                <?php
                // Verifica se o utilizador está autenticado
                if (isset($_SESSION['user_id'])) {
                    $user_id = (int) $_SESSION['user_id'];

                    try {
                        // Busca produtos da wishlist do utilizador
                        $sql = "SELECT p.id_produto, p.nome, p.preco_unidade, p.imagem_url
                            FROM produtos p
                            INNER JOIN wishlist w ON p.id_produto = w.id_produto
                            WHERE w.id_utilizador = :uid";

                        $stmt = $pdo->prepare($sql);
                        $stmt->execute([':uid' => $user_id]);
                        $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        // Mostra produtos, se existirem
                        if ($produtos) {
                            foreach ($produtos as $row) {
                                echo '<div class="product-card">';

                                // Imagem
                                if (!empty($row["imagem_url"])) {
                                    echo '<img src="' . htmlspecialchars($row["imagem_url"]) . '" alt="' . htmlspecialchars($row["nome"]) . '" class="product-image">';
                                }

                                // Nome com link para página do produto
                                $page = 'produto.php?id_produto=' . (int)$row["id_produto"];
                                echo '<h3 class="product-name"><a href="' . $page . '" style="text-decoration:none; color:inherit;">' . htmlspecialchars($row["nome"]) . '</a></h3>';

                                // Preço
                                echo '<p class="product-price">€' . number_format((float)$row["preco_unidade"], 2, ',', '.') . '</p>';

                                // Botão para remover da wishlist
                                echo '<div class="product-actions">';
                                echo '<form action="remover_wishlist.php" method="post" style="display:inline; margin-left:5px;">';
                                echo '<input type="hidden" name="id_produto" value="' . (int)$row["id_produto"] . '">';
                                echo '<button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash"></i> Remover</button>';
                                echo '</form>';
                                echo '</div>';

                                echo '</div>'; // Fim .product-card
                            }
                        } else {
                            // Wishlist vazia
                            echo "<p>A sua wishlist está vazia.</p>";
                        }
                    } catch (PDOException $e) {
                        echo "<p>Erro ao carregar a wishlist.</p>";
                        // Aqui poderias registar num log seguro o erro real: $e->getMessage()
                    }
                } else {
                    // Utilizador não autenticado
                    echo "<p>Por favor, faça login para ver a sua wishlist.</p>";
                }
                ?>
            </div>
        </div>
    </main>

    <?php include './footer.php'; // Inclui o rodapé 
    ?>
</body>

</html>