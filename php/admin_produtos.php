<?php
// Inicia a sessão para poder aceder a variáveis como $_SESSION['user_id'] e $_SESSION['user_type']
session_start();
// Inclui o ficheiro de conexão à base de dados, que disponibiliza a variável $pdo
require_once 'db_connect.php';

// --- 1. LÓGICA DE AUTENTICAÇÃO E PROCESSAMENTO DE DADOS ---

// Verifica se o utilizador está autenticado e se o seu tipo é 'admin'
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    // Se não for administrador, redireciona para a página de login e termina o script
    header("Location: login.php");
    exit;
}

// Inicializa variáveis para guardar mensagens de feedback para o utilizador
$erro = '';
$sucesso = '';

// Bloco de confirmação de login: uma segunda camada de segurança para áreas sensíveis
// Verifica se o administrador já confirmou a sua identidade nesta sessão
if (!isset($_SESSION['admin_confirmed']) || $_SESSION['admin_confirmed'] !== true) {
    // Se o formulário de confirmação foi submetido (método POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_login'])) {
        // Obtém e limpa os dados do formulário
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Prepara uma consulta para encontrar o utilizador admin na base de dados
        $sql = "SELECT id_utilizador, password FROM utilizadores WHERE username = ? AND user_type = 'admin'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verifica se o utilizador foi encontrado, se a password corresponde à hash guardada e se o ID é o mesmo da sessão
        if ($user && password_verify($password, $user['password']) && $user['id_utilizador'] == $_SESSION['user_id']) {
            // Se tudo estiver correto, marca a sessão como confirmada
            $_SESSION['admin_confirmed'] = true;
            // Redireciona para a própria página para carregar a interface de gestão
            header("Location: admin_produtos.php");
            exit;
        } else {
            // Caso contrário, define uma mensagem de erro
            $erro = "Nome de utilizador ou palavra-passe incorretos.";
        }
    }
} else {
    // --- Ações de gestão de produtos (só executam se o admin estiver confirmado) ---

    // Ação para remover um produto (recebida via método GET)
    if (isset($_GET['remover']) && is_numeric($_GET['remover'])) {
        $id = intval($_GET['remover']); // Garante que o ID é um número inteiro
        $sql = "DELETE FROM produtos WHERE id_produto = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        // Redireciona para a mesma página para remover o parâmetro GET da URL e atualizar a lista
        header("Location: admin_produtos.php");
        exit;
    }

    // Ação para editar um produto existente (recebida via método POST do formulário da tabela)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar_produto'])) {
        $id = intval($_POST['id_produto']);
        $nova_quantidade = intval($_POST['quantidade_total']);
        $novo_preco = floatval($_POST['preco_unidade']);

        $sql = "UPDATE produtos SET quantidade_total = ?, preco_unidade = ? WHERE id_produto = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nova_quantidade, $novo_preco, $id]);
        $sucesso = "Produto atualizado!"; // Define mensagem de sucesso
    }

    // Ação para inserir um novo produto (recebida via método POST do formulário de inserção)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inserir_produto'])) {
        // Recolhe e limpa todos os dados do formulário
        $nome = trim($_POST['nome']);
        $descricao = trim($_POST['descricao']);
        $preco_unidade = floatval($_POST['preco_unidade']);
        $tipo = trim($_POST['tipo']);
        $quantidade_total = intval($_POST['quantidade_total']);
        $imagem_url = trim($_POST['imagem_url']);
        $composicao = trim($_POST['composicao']);
        $metros = trim($_POST['metros']);
        $peso = trim($_POST['peso']);
        $aguhas_tricot = trim($_POST['aguhas_tricot']);
        $aguhas_crochet = trim($_POST['aguhas_crochet']);
        $ficheiro_download = trim($_POST['ficheiro_download']);

        // Prepara a query SQL para inserir os dados na tabela 'produtos'
        $sql = "INSERT INTO produtos (nome, descricao, preco_unidade, tipo, quantidade_total, imagem_url, composicao, metros, peso, agulhas_tricot, agulhas_crochet, ficheiro_download)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $descricao, $preco_unidade, $tipo, $quantidade_total, $imagem_url, $composicao, $metros, $peso, $aguhas_tricot, $aguhas_crochet, $ficheiro_download]);
        $sucesso = "Produto inserido com sucesso!"; // Define mensagem de sucesso
    }

    // Após qualquer ação, busca a lista atualizada de todos os produtos para exibir na tabela
    $sql = "SELECT * FROM produtos ORDER BY id_produto DESC";
    $stmt = $pdo->query($sql);
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// --- 2. RENDERIZAÇÃO DA PÁGINA ---
// Inclui o cabeçalho da página
include './header.php';
?>

<body>
    <main class="content-wrapper">
        <?php if (!isset($_SESSION['admin_confirmed']) || $_SESSION['admin_confirmed'] !== true): ?>
            <!-- SE O ADMIN NÃO ESTIVER CONFIRMADO, MOSTRA O FORMULÁRIO DE CONFIRMAÇÃO -->
            <div class="login-container">
                <h2>Confirme o seu login de administrador</h2>
                <?php if ($erro): // Mostra a mensagem de erro, se existir 
                ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="form-group">
                        <label for="username">Nome de Utilizador:</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Palavra-passe:</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" name="confirm_login" class="btn hero-button">Confirmar</button>
                </form>
                <a href="index.php" class="btn hero-botao mt-3">Voltar</a>
            </div>
        <?php else: ?>
            <!-- SE O ADMIN ESTIVER CONFIRMADO, MOSTRA A PÁGINA DE GESTÃO DE PRODUTOS -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Gestão de Produtos</li>
                </ol>
            </nav>
            <div class="dashboard-container">
                <h2>Gestão de Produtos</h2>
                <?php if ($sucesso): // Mostra a mensagem de sucesso, se existir 
                ?>
                    <div class="alert alert-success"><?php echo $sucesso; ?></div>
                <?php endif; ?>

                <!-- Navegação por abas (tabs) para alternar entre Inserir e Listar -->
                <ul class="nav nav-tabs mb-3" id="produtosTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="inserir-tab" data-toggle="tab" href="#inserir" role="tab" aria-controls="inserir" aria-selected="true">Inserir Produto</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="listar-tab" data-toggle="tab" href="#listar" role="tab" aria-controls="listar" aria-selected="false">Produtos Existentes</a>
                    </li>
                </ul>

                <!-- Conteúdo das abas -->
                <div class="tab-content" id="produtosTabContent">
                    <!-- Aba para Inserir Novo Produto -->
                    <div class="tab-pane fade show active" id="inserir" role="tabpanel" aria-labelledby="inserir-tab">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Inserir Novo Produto</h5>
                                <form method="post">
                                    <!-- Campos do formulário organizados em linhas para melhor layout -->
                                    <div class="form-row">
                                        <div class="form-group col-md-6"><label>Nome:</label><input type="text" name="nome" class="form-control" required></div>
                                        <div class="form-group col-md-3"><label>Preço Unidade (€):</label><input type="number" step="0.01" name="preco_unidade" class="form-control" required></div>
                                        <div class="form-group col-md-3"><label>Quantidade Total:</label><input type="number" name="quantidade_total" class="form-control" required></div>
                                    </div>
                                    <div class="form-group"><label>Descrição:</label><textarea name="descricao" class="form-control" rows="3"></textarea></div>
                                    <div class="form-group"><label>Imagem URL:</label><input type="text" name="imagem_url" class="form-control"></div>
                                    <div class="form-row">
                                        <div class="form-group col-md-4"><label>Tipo:</label><input type="text" name="tipo" class="form-control"></div>
                                        <div class="form-group col-md-4"><label>Composição:</label><input type="text" name="composicao" class="form-control"></div>
                                        <div class="form-group col-md-4"><label>Peso:</label><input type="text" name="peso" class="form-control"></div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-4"><label>Metros:</label><input type="text" name="metros" class="form-control"></div>
                                        <div class="form-group col-md-4"><label>Agulhas Tricot:</label><input type="text" name="aguhas_tricot" class="form-control"></div>
                                        <div class="form-group col-md-4"><label>Agulhas Crochet:</label><input type="text" name="aguhas_crochet" class="form-control"></div>
                                    </div>
                                    <div class="form-group"><label>Ficheiro Download (para padrões):</label><input type="text" name="ficheiro_download" class="form-control"></div>
                                    <button type="submit" name="inserir_produto" class="btn hero-button mt-2">Inserir Produto</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Aba para Listar e Editar Produtos Existentes -->
                    <div class="tab-pane fade" id="listar" role="tabpanel" aria-labelledby="listar-tab">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-responsive-cards">
                                <thead class="thead-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nome</th>
                                        <th>Preço Unidade/€</th>
                                        <th>Stock</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($produtos as $prod): ?>
                                        <tr>
                                            <!-- Cada linha da tabela é um formulário independente para permitir a edição individual -->
                                            <form method="post">
                                                <td data-label="ID"><?php echo $prod['id_produto']; ?><input type="hidden" name="id_produto" value="<?php echo $prod['id_produto']; ?>"></td>
                                                <td data-label="Nome"><?php echo htmlspecialchars($prod['nome']); ?></td>
                                                <td data-label="Preço Unidade/€"><input type="number" step="0.01" name="preco_unidade" class="form-control form-control-sm" value="<?php echo $prod['preco_unidade']; ?>" required></td>
                                                <td data-label="Stock"><input type="number" name="quantidade_total" class="form-control form-control-sm" value="<?php echo $prod['quantidade_total']; ?>" min="0" required></td>
                                                <td data-label="Ações">
                                                    <button type="submit" name="editar_produto" class="btn btn-sm hero-button">Atualizar</button>
                                                    <a href="admin_produtos.php?remover=<?php echo $prod['id_produto']; ?>" class="btn btn-sm hero-botao" onclick="return confirm('Tem a certeza que quer remover este produto?');">Remover</a>
                                                </td>
                                            </form>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>
    <?php include './footer.php'; // Inclui o rodapé da página 
    ?>
</body>

</html>