<?php
session_start(); // Inicia sessão
require_once 'db_connect.php'; // Conexão à base de dados (PDO)

// Verifica se utilizador está autenticado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redireciona para login
    exit;
}

$id_utilizador = $_SESSION['user_id']; // Guarda ID do utilizador da sessão
$erro = '';
$sucesso = '';

// Se formulário foi submetido (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recebe e limpa dados do formulário
    $nome_completo   = trim($_POST['nome_completo']);
    $username        = trim($_POST['username']);
    $email           = trim($_POST['email']);
    $data_nascimento = trim($_POST['data_nascimento']);
    $morada          = trim($_POST['morada']);
    $telefone        = trim($_POST['telefone']);

    // Valida campos obrigatórios
    if ($nome_completo && $username && $email) {
        // Atualiza dados na base de dados
        $sql = "UPDATE utilizadores 
                SET nome_completo = ?, username = ?, email = ?, data_nascimento = ?, morada = ?, telefone = ? 
                WHERE id_utilizador = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome_completo, $username, $email, $data_nascimento, $morada, $telefone, $id_utilizador]);

        $sucesso = "Perfil atualizado com sucesso!";
    } else {
        $erro = "Preencha todos os campos obrigatórios.";
    }
}

// Busca dados atuais do utilizador
$sql = "SELECT nome_completo, username, email, data_nascimento, morada, telefone 
        FROM utilizadores 
        WHERE id_utilizador = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_utilizador]);
$utilizador = $stmt->fetch(PDO::FETCH_ASSOC);

include './header.php'; // Inclui cabeçalho
?>

<body>
    <main class="content-wrapper">
        <!-- Breadcrumb de navegação -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Início</a></li>
                <li class="breadcrumb-item"><a href="perfil.php">Perfil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Editar Perfil</li>
            </ol>
        </nav>

        <div class="dashboard-container">
            <h2>Editar Perfil</h2>

            <!-- Mensagens de erro ou sucesso -->
            <?php if ($erro): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>
            <?php if ($sucesso): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($sucesso); ?></div>
            <?php endif; ?>

            <!-- Formulário de edição -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="post">
                        <div class="form-group">
                            <label>Nome completo:</label>
                            <input type="text" name="nome_completo" class="form-control" value="<?php echo htmlspecialchars($utilizador['nome_completo'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Username:</label>
                            <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($utilizador['username'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email:</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($utilizador['email'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Data de Nascimento:</label>
                            <input type="date" name="data_nascimento" class="form-control" value="<?php echo htmlspecialchars($utilizador['data_nascimento'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Morada:</label>
                            <input type="text" name="morada" class="form-control" value="<?php echo htmlspecialchars($utilizador['morada'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Telefone:</label>
                            <input type="text" name="telefone" class="form-control" value="<?php echo htmlspecialchars($utilizador['telefone'] ?? ''); ?>">
                        </div>

                        <!-- Botões -->
                        <div class="mt-4 form-actions">
                            <button type="submit" class="btn hero-button">Guardar Alterações</button>
                            <a href="perfil.php" class="btn hero-botao">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
    </main>

    <?php include './footer.php'; // Inclui rodapé 
    ?>
</body>

</html>