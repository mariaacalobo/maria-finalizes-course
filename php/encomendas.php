<?php
session_start(); // Inicia a sessão
require_once 'db_connect.php'; // Ligação à base de dados (PDO)

// Verifica se o utilizador está autenticado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redireciona para login se não estiver autenticado
    exit;
}

$id_utilizador = $_SESSION['user_id']; // Guarda ID do utilizador

// --- Processa o cancelamento de encomenda ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancelar_id'])) {
    $cancelar_id = intval($_POST['cancelar_id']); // ID da encomenda a cancelar

    // 1. Buscar produtos e quantidades dessa encomenda
    $sql_prod = "SELECT id_produto, quantidade FROM encomenda_produtos WHERE id_encomenda = ?";
    $stmt_prod = $pdo->prepare($sql_prod);
    $stmt_prod->execute([$cancelar_id]);
    $produtos = $stmt_prod->fetchAll(PDO::FETCH_ASSOC);

    // 2. Repor stock de cada produto
    foreach ($produtos as $produto) {
        $sql_update = "UPDATE produtos SET quantidade_total = quantidade_total + ? WHERE id_produto = ?";
        $stmt_update = $pdo->prepare($sql_update);
        $stmt_update->execute([$produto['quantidade'], $produto['id_produto']]);
    }

    // 3. Atualizar estado da encomenda para "Cancelada"
    $sql_cancelar = "UPDATE encomendas SET estado = 'Cancelada' WHERE id_encomenda = ? AND id_utilizador = ?";
    $stmt_cancelar = $pdo->prepare($sql_cancelar);
    $stmt_cancelar->execute([$cancelar_id, $id_utilizador]);
}

// --- Busca histórico de encomendas do utilizador ---
$sql = "SELECT id_encomenda, data_encomenda, estado, preco_total 
        FROM encomendas 
        WHERE id_utilizador = ? 
        ORDER BY data_encomenda DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_utilizador]);
$encomendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

include './header.php'; // Inclui cabeçalho
?>

<body>
    <main class="content-wrapper">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Início</a></li>
                <li class="breadcrumb-item"><a href="perfil.php">Perfil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Encomendas</li>
            </ol>
        </nav>

        <div class="dashboard-container">
            <h2>Histórico de Encomendas</h2>

            <?php if ($encomendas && count($encomendas) > 0): ?>
                <!-- Tabela com encomendas -->
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Data</th>
                            <th>Estado</th>
                            <th>Total (€)</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($encomendas as $enc): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($enc['id_encomenda']); ?></td>
                                <td><?php echo htmlspecialchars($enc['data_encomenda']); ?></td>
                                <td><?php echo htmlspecialchars($enc['estado']); ?></td>
                                <td><?php echo htmlspecialchars(number_format($enc['preco_total'], 2, ',', '.')); ?></td>
                                <td>
                                    <?php if ($enc['estado'] !== 'Cancelada'): ?>
                                        <!-- Formulário para cancelar encomenda -->
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="cancelar_id" value="<?php echo $enc['id_encomenda']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem a certeza que deseja cancelar esta encomenda?');">Cancelar</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted">Cancelada</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <!-- Mensagem quando não há encomendas -->
                <div class="alert alert-info">Não existem encomendas registadas.</div>
            <?php endif; ?>

            <!-- Botão para voltar -->
            <a href="perfil.php" class="btn btn-secondary mt-3 hero-button">Voltar ao perfil</a>
        </div>
    </main>

    <?php include './footer.php'; // Inclui rodapé 
    ?>
</body>

</html>