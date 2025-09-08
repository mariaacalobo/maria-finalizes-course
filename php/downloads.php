<?php
session_start(); // Inicia sessão para identificar o utilizador
require_once 'db_connect.php'; // Ligação PDO à base de dados
include './header.php'; // Inclui o cabeçalho
?>

<body>
    <main class="content-wrapper">
        <!-- Breadcrumb de navegação -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Início</a></li>
                <li class="breadcrumb-item active" aria-current="page">Histórico de Downloads</li>
            </ol>
        </nav>

        <div class="dashboard-container">
            <h2>Histórico de Downloads</h2>
            <?php
            // Verifica se utilizador está autenticado
            if (!isset($_SESSION['user_id'])) {
                echo "<div class='alert alert-warning'>Faça login para ver os seus downloads.</div>";
            } else {
                $user_id = intval($_SESSION['user_id']); // ID do utilizador

                try {
                    // Busca produtos comprados com ficheiro para download
                    $sql = "SELECT p.nome, p.ficheiro_download
                            FROM produtos p
                            INNER JOIN encomenda_produtos ep ON p.id_produto = ep.id_produto
                            INNER JOIN encomendas e ON ep.id_encomenda = e.id_encomenda
                            WHERE e.id_utilizador = ?
                              AND p.ficheiro_download IS NOT NULL
                              AND p.ficheiro_download != ''";

                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$user_id]);
                    $downloads = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if ($downloads) {
                        // Lista os ficheiros disponíveis
                        echo "<ul class='download-list'>";
                        foreach ($downloads as $row) {
                            // Verifica se link é absoluto ou relativo
                            $link = (strpos($row['ficheiro_download'], 'http') === 0)
                                ? $row['ficheiro_download']
                                : '../downloads/' . $row['ficheiro_download'];

                            echo "<li class='download-item'>";
                            echo "<strong>" . htmlspecialchars($row['nome']) . ":</strong> ";
                            echo "<a href='" . htmlspecialchars($link) . "' target='_blank'>Download</a>";
                            echo "</li>";
                        }
                        echo "</ul>";
                    } else {
                        // Caso não haja ficheiros para download
                        echo "<p>Não existem ficheiros disponíveis para download nas suas compras.</p>";
                    }
                } catch (PDOException $e) {
                    // Mensagem de erro na query
                    echo "<div class='alert alert-danger'>Erro ao carregar downloads.</div>";
                }
            }
            ?>
        </div>
    </main>

    <?php include './footer.php'; // Inclui rodapé 
    ?>
</body>

</html>