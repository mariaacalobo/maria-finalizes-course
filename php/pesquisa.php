<?php
// Inicia a sessão para manter a consistência com o resto do site (ex: login do utilizador)
session_start();
// Obtém o termo de pesquisa da URL (parâmetro 'q').
// Usa o operador '??' para definir $q como uma string vazia se 'q' não existir.
// trim() remove espaços em branco do início e do fim.
$q = trim($_GET['q'] ?? '');

// Inclui o cabeçalho da página (menu, CSS, etc.)
include './header.php';
// Inclui o ficheiro de conexão à base de dados, que disponibiliza a variável $pdo
require_once 'db_connect.php';

?>

<body>
    <main class="content-wrapper">
        <div class="container mt-4">
            <h2>Resultados da pesquisa</h2>
            <?php
            // Verifica se foi introduzido um termo de pesquisa
            if ($q !== '') {
                try {
                    // Prepara a consulta SQL para procurar produtos cujo nome contenha o termo de pesquisa.
                    // O uso de LIKE com '%' permite pesquisas parciais (ex: 'lã' encontra 'Lã de Alpaca').
                    $sql = "SELECT id_produto, nome, preco_unidade, imagem_url 
                        FROM produtos 
                        WHERE nome LIKE :termo 
                        OR descricao LIKE :termo 
                        OR tipo LIKE :termo";

                    $stmt = $pdo->prepare($sql);
                    // Executa a consulta, associando o termo de pesquisa ao placeholder :termo.
                    // Os símbolos '%' são adicionados aqui para indicar que o termo pode aparecer em qualquer parte do campo.
                    $stmt->execute([':termo' => "%{$q}%"]);
                    // Obtém todos os produtos encontrados como um array associativo.
                    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    // Verifica se a consulta retornou algum resultado
                    if ($produtos) {
                        echo '<p>Encontrados ' . count($produtos) . ' resultados para "<strong>' . htmlspecialchars($q) . '</strong>":</p>';
                        echo '<div class="products-grid">';
                        // Itera sobre cada produto encontrado para exibi-lo
                        foreach ($produtos as $row) {
                            echo '<div class="product-card">';
                            // Verifica se existe uma URL de imagem antes de tentar exibi-la
                            if (!empty($row['imagem_url'])) {
                                // Usa htmlspecialchars para prevenir ataques XSS
                                echo '<a href="produto.php?id_produto=' . (int)$row['id_produto'] . '">';
                                echo '<img src="' . htmlspecialchars($row['imagem_url']) . '" alt="' . htmlspecialchars($row['nome']) . '" class="product-image" loading="lazy">';
                                echo '</a>';
                            }
                            echo '<h3 class="product-name"><a href="produto.php?id_produto=' . (int)$row['id_produto'] . '">' . htmlspecialchars($row['nome']) . '</a></h3>';
                            // Formata o preço para ter duas casas decimais
                            echo '<p class="product-price">€' . number_format((float)$row['preco_unidade'], 2, ',', '.') . '</p>';
                            echo '</div>';
                        }
                        echo '</div>';
                    } else {
                        // Se nenhum produto for encontrado, exibe uma mensagem informativa
                        echo '<p>Nenhum produto encontrado para "<strong>' . htmlspecialchars($q) . '</strong>".</p>';
                    }
                } catch (PDOException $e) {
                    // Em caso de erro na base de dados, exibe uma mensagem de erro genérica
                    echo "<div class='alert alert-danger'>Ocorreu um erro ao realizar a pesquisa. Por favor, tente novamente.</div>";
                    // Opcional: para depuração, pode registar o erro real: error_log($e->getMessage());
                }
            } else {
                // Se nenhum termo de pesquisa foi fornecido, instrui o utilizador
                echo '<p>Por favor, introduza um termo para pesquisar.</p>';
            }
            ?>
        </div>
    </main>
    <?php
    // Inclui o rodapé da página
    include './footer.php';
    ?>
</body>

</html>