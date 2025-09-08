<?php
// Inicia a sessão para aceder a variáveis como o carrinho e o ID do utilizador
session_start();
// Inclui o ficheiro de conexão à base de dados (que usa PDO)
require_once 'db_connect.php';

// --- VALIDAÇÃO INICIAL ---
// Se o carrinho não existir ou estiver vazio, não há nada para finalizar.
// Redireciona o utilizador para a página inicial e termina o script.
if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])) {
    header("Location: index.php");
    exit;
}

// --- PROCESSAMENTO DO FORMULÁRIO (QUANDO O UTILIZADOR CONFIRMA A COMPRA) ---
// Verifica se o pedido foi feito com o método POST, o que indica a submissão do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Calcula o preço total do carrinho
    $total = 0;
    foreach ($_SESSION['carrinho'] as $produto) {
        $preco = (float) $produto['preco_unidade'];
        $quantidade = (int) $produto['quantidade'];
        $total += $preco * $quantidade;
    }

    // Obtém o ID do utilizador da sessão. Se não estiver autenticado, será null.
    $id_utilizador = $_SESSION['user_id'] ?? null;

    // A compra só pode prosseguir se o utilizador estiver autenticado
    if ($id_utilizador) {
        $data_encomenda = date('Y-m-d'); // Data atual
        $preco_total = $total;
        $forma_pagamento = $_POST['pagamento'] ?? null; // Obtém a forma de pagamento do formulário

        // 1. Regista a encomenda na tabela 'encomendas' usando PDO
        $sql = "INSERT INTO encomendas (id_utilizador, data_encomenda, preco_total, forma_pagamento) VALUES (:id_utilizador, :data_encomenda, :preco_total, :forma_pagamento)";
        $stmt = $pdo->prepare($sql);
        $params = [
            ':id_utilizador' => $id_utilizador,
            ':data_encomenda' => $data_encomenda,
            ':preco_total' => $preco_total,
            ':forma_pagamento' => $forma_pagamento
        ];

        // Se a inserção da encomenda for bem-sucedida
        if ($stmt->execute($params)) {
            // 2. Obter o ID da encomenda que acabou de ser criada
            $id_encomenda = $pdo->lastInsertId();

            // 3. Registar os produtos da encomenda e atualizar stock/vendas
            // NOTA: O código abaixo usa MySQLi, misturando com o PDO usado acima.
            $conn = new mysqli("localhost", "root", "mysql", "lanashop");
            foreach ($_SESSION['carrinho'] as $produto) {
                // Regista cada produto na tabela 'encomenda_produtos'
                $sql_prod = "INSERT INTO encomenda_produtos (id_produto, id_encomenda, quantidade, preco_unitario) VALUES (?, ?, ?, ?)";
                $stmt_prod = $conn->prepare($sql_prod);
                $stmt_prod->bind_param("iiid", $produto['id_produto'], $id_encomenda, $produto['quantidade'], $produto['preco_unidade']);
                $stmt_prod->execute();
                $stmt_prod->close();

                // Atualiza (baixa) o stock do produto na tabela 'produtos'
                $sql_stock = "UPDATE produtos SET quantidade_total = IF(quantidade_total IS NULL, NULL, quantidade_total - ?) WHERE id_produto = ?";
                $stmt2 = $conn->prepare($sql_stock);
                $stmt2->bind_param("ii", $produto['quantidade'], $produto['id_produto']);
                $stmt2->execute();
                $stmt2->close();

                // Atualiza (incrementa) o número de vendas do produto
                $sql_vendas = "UPDATE produtos SET vendas = IF(vendas IS NULL, ?, vendas + ?) WHERE id_produto = ?";
                $stmt_vendas = $conn->prepare($sql_vendas);
                $stmt_vendas->bind_param("iii", $produto['quantidade'], $produto['quantidade'], $produto['id_produto']);
                $stmt_vendas->execute();
                $stmt_vendas->close();
            }
            $conn->close(); // Fecha a conexão MySQLi

            // Guarda os produtos comprados numa sessão separada para mostrar os links de download
            $_SESSION['produtos_comprados'] = $_SESSION['carrinho'];
            unset($_SESSION['carrinho']); // Esvazia o carrinho após a compra
            $mensagem_sucesso = "Obrigada pela sua compra! O seu pedido foi registado.";
        } else {
            $mensagem_sucesso = "Erro ao registar a encomenda. Tente novamente.";
        }
    } else {
        // Se o utilizador não estiver autenticado, mostra uma mensagem de erro
        $mensagem_sucesso = "Só utilizadores autenticados podem finalizar a compra.";
    }
}
// Inclui o cabeçalho da página
include './header.php';
?>

<body>

    <main class="content-wrapper">
        <!-- Breadcrumb para navegação -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Início</a></li>
                <li class="breadcrumb-item"><a href="carrinho.php">Carrinho</a></li>
                <li class="breadcrumb-item active" aria-current="page">Finalizar Compra</li>
            </ol>
        </nav>
        <div class="dashboard-container">

            <h2>Finalizar compra</h2>

            <!-- MOSTRAR RESUMO DA COMPRA E FORMULÁRIO (se a compra ainda não foi finalizada) -->
            <?php if (isset($_SESSION['carrinho']) && !empty($_SESSION['carrinho']) && !isset($mensagem_sucesso)): ?>
                <div class="compra-resumo mb-4">
                    <h4>Resumo da compra</h4>
                    <table class="table table-bordered table-responsive-cards">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Quantidade</th>
                                <th>Preço Unitário</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total_compra = 0;
                            foreach ($_SESSION['carrinho'] as $produto) {
                                $subtotal = $produto['preco_unidade'] * $produto['quantidade'];
                                $total_compra += $subtotal;
                                echo '<tr>';
                                echo '<td data-label="Produto">' . htmlspecialchars($produto['nome']) . '</td>';
                                echo '<td data-label="Quantidade">' . intval($produto['quantidade']) . '</td>';
                                echo '<td data-label="Preço Unitário">€' . number_format($produto['preco_unidade'], 2, ',', '.') . '</td>';
                                echo '<td data-label="Subtotal">€' . number_format($subtotal, 2, ',', '.') . '</td>';
                                echo '</tr>';
                            }
                            ?>
                            <tr>
                                <td colspan="3" class="text-right font-weight-bold">Total</td>
                                <td class="font-weight-bold">€<?php echo number_format($total_compra, 2, ',', '.'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <!-- MOSTRAR MENSAGEM DE SUCESSO E DOWNLOADS (após a compra ser finalizada) -->
            <?php if (isset($mensagem_sucesso)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($mensagem_sucesso); ?>
                </div>
                <?php
                // Verifica se o utilizador comprou algum produto do tipo 'padroes'
                $comprou_padroes = false;
                if (isset($_SESSION['produtos_comprados'])) {
                    $conn = new mysqli("localhost", "root", "mysql", "lanashop"); // Nova conexão MySQLi
                    foreach ($_SESSION['produtos_comprados'] as $produto) {
                        $sql = "SELECT tipo, ficheiro_download FROM produtos WHERE id_produto = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("i", $produto['id_produto']);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $row = $result->fetch_assoc();
                        if ($row && $row['tipo'] === 'padroes') {
                            $comprou_padroes = true;
                            break; // Se encontrou um, não precisa de continuar a verificar
                        }
                        $stmt->close();
                    }
                    $conn->close();
                }
                ?>
                <?php if ($comprou_padroes): ?>
                    <h3>Obrigado pela sua compra!</h3>
                    <p>Os seus padrões digitais estão disponíveis para download abaixo:</p>
                    <?php
                    // Se comprou padrões, mostra os links para download
                    $conn = new mysqli("localhost", "root", "mysql", "lanashop"); // Outra conexão MySQLi
                    foreach ($_SESSION['produtos_comprados'] as $produto) {
                        $sql = "SELECT tipo, ficheiro_download FROM produtos WHERE id_produto = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("i", $produto['id_produto']);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $row = $result->fetch_assoc();
                        if ($row && $row['tipo'] === 'padroes' && !empty($row['ficheiro_download'])) {
                            echo '<div class="download-link">';
                            // Constrói o link, verificando se é um URL absoluto ou um ficheiro local
                            $link = (strpos($row['ficheiro_download'], 'http') === 0)
                                ? $row['ficheiro_download']
                                : '../downloads/' . $row['ficheiro_download'];
                            echo 'Download do padrão: <a href="' . htmlspecialchars($link) . '" target="_blank">Clique aqui</a>';
                            echo '</div>';
                        }
                        $stmt->close();
                    }
                    $conn->close();
                    ?>
                <?php endif; ?>
                <?php if (!$comprou_padroes): ?>
                    <!-- Este bloco está vazio, mas pode ser usado para mostrar uma mensagem se não foram comprados padrões. -->
                <?php endif; ?>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <div class="alert alert-warning">
                        Só utilizadores autenticados podem aceder aos downloads dos padrões digitais.
                    </div>
                <?php endif; ?>
                <a href="index.php" class="btn btn-primary hero-button">Voltar ao início</a>
            <?php else: ?>
                <!-- Formulário de dados e pagamento (só aparece se a compra não foi finalizada) -->
                <form method="post" action="">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome Completo</label>
                        <input type="text" class="form-control" id="nome" name="nome" required />
                    </div>
                    <div class="mb-3">
                        <label for="data_nascimento" class="form-label">Data de Nascimento</label>
                        <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required />
                    </div>
                    <div class="mb-3">
                        <label for="morada" class="form-label">Morada</label>
                        <textarea class="form-control" id="morada" name="morada" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" required />
                    </div>
                    <div class="mb-3">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="tel" class="form-control" id="telefone" name="telefone" required />
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-block mb-2">Forma de pagamento</label>
                        <div class="d-flex gap-3">
                            <!-- Opções de pagamento com radio buttons -->
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="pagamento" id="pagamento_mbway" value="MB WAY" required>
                                <label class="form-check-label" for="pagamento_mbway">
                                    <i class="fa-solid fa-credit-card" style="color:#21a179;"></i> MB WAY
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="pagamento" id="pagamento_multibanco" value="Multibanco">
                                <label class="form-check-label" for="pagamento_multibanco">
                                    <i class="fa-brands fa-cc-mastercard fa-lg" style="color:#4F772D;"></i> Multibanco
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="pagamento" id="pagamento_paypal" value="PayPal">
                                <label class="form-check-label" for="pagamento_paypal">
                                    <i class="fa-brands fa-paypal fa-lg" style="color:#003087;"></i> PayPal
                                </label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn hero-button">Confirmar compra</button>
                </form>
                <!-- JavaScript para validação do formulário no lado do cliente -->
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const form = document.querySelector('form');
                        form.addEventListener('submit', function(e) {
                            // Verifica se todos os campos obrigatórios estão preenchidos
                            const nome = document.getElementById('nome').value.trim();
                            const dataNascimento = document.getElementById('data_nascimento').value;
                            const morada = document.getElementById('morada').value.trim();
                            const email = document.getElementById('email').value.trim();
                            const telefone = document.getElementById('telefone').value.trim();

                            if (!nome || !dataNascimento || !morada || !email || !telefone) {
                                alert('Por favor, preencha todos os campos.');
                                e.preventDefault(); // Impede a submissão do formulário
                                return;
                            }

                            // Verifica se o utilizador tem 18 anos ou mais
                            const hoje = new Date();
                            const nascimento = new Date(dataNascimento);
                            let idade = hoje.getFullYear() - nascimento.getFullYear();
                            const m = hoje.getMonth() - nascimento.getMonth();
                            if (m < 0 || (m === 0 && hoje.getDate() < nascimento.getDate())) {
                                idade--;
                            }
                            if (idade < 18) {
                                alert('A idade mínima para finalizar a compra é 18 anos.');
                                e.preventDefault(); // Impede a submissão do formulário
                                return;
                            }
                        });
                    });
                </script>
            <?php endif; ?>
        </div>
    </main>

    <?php include './footer.php'; ?>
</body>

</html>