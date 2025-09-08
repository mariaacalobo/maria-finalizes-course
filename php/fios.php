<?php
include './header.php'; // Inclui o cabeçalho
require_once 'db_connect.php'; // Ligação à base de dados (PDO)
?>

<main class="content-wrapper">
    <section class="loja-section">
        <div class="container">
            <!-- Breadcrumb de navegação -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="loja.php">Todos os produtos</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Fios</li>
                </ol>
            </nav>

            <h2>Fios</h2>
            <div class="products-grid">
                <?php
                try {
                    // Consulta apenas produtos do tipo 'fios'
                    $sql = "SELECT id_produto, nome, preco_unidade, imagem_url 
                        FROM produtos 
                        WHERE tipo = :tipo";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([':tipo' => 'fios']);
                    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if ($produtos) {
                        // Loop para mostrar cada produto
                        foreach ($produtos as $row) {
                            $id       = (int) $row["id_produto"]; // ID
                            $nome     = htmlspecialchars($row["nome"]); // Nome
                            $preco    = number_format((float)$row["preco_unidade"], 2, ',', '.'); // Preço formatado
                            $imagem   = htmlspecialchars($row["imagem_url"]); // URL da imagem
                            $page     = 'produto.php?id_produto=' . $id; // Link para página do produto

                            // Card do produto
                            echo '<div class="product-card">';
                            echo '<img src="' . $imagem . '" alt="' . $nome . '" class="product-image">';
                            echo '<h3 class="product-name"><a href="' . $page . '">' . $nome . '</a></h3>';
                            echo '<p class="product-price">€' . $preco . '</p>';
                            echo '<div class="product-actions">';
                            // Formulário para adicionar ao carrinho
                            echo '<form action="adicionar_carrinho.php" method="post" style="display:inline;">';
                            echo '<input type="hidden" name="id_produto" value="' . $id . '">';
                            echo '</form>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        // Caso não encontre produtos
                        echo "<p>Nenhum artigo encontrado.</p>";
                    }
                } catch (PDOException $e) {
                    // Em caso de erro na base de dados
                    echo "<div class='alert alert-danger'>Erro na base de dados.</div>";
                }

                // Fecha ligação PDO
                $pdo = null;
                ?>
            </div>
        </div>
    </section>
</main>

<?php include './footer.php'; // Inclui o rodapé ?>