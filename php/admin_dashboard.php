<?php
session_start(); // Inicia sessão
require_once 'db_connect.php'; // Ligação à base de dados (PDO)

// Verifica se o utilizador está autenticado e é administrador
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['user_type']) ||
    $_SESSION['user_type'] !== 'admin'
) {
    header("Location: login.php?redirect=admin_dashboard.php"); // Redireciona para login
    exit;
}

// Se foi enviado o formulário de confirmação de login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_login'])) {
    $email    = trim($_POST['email'] ?? ''); // Email do formulário
    $password = $_POST['password'] ?? '';    // Password do formulário

    // Consulta dados do admin com este email
    $sql = "SELECT id_utilizador, password
            FROM utilizadores
            WHERE email = ? AND user_type = 'admin'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifica credenciais e se é o mesmo utilizador da sessão
    if (
        $user &&
        password_verify($password, $user['password']) &&
        $user['id_utilizador'] == $_SESSION['user_id']
    ) {
        $_SESSION['admin_confirmed'] = true; // Marca como confirmado
        $_SESSION['email']           = $email;
    } else {
        $erro = "E-mail ou palavra-passe incorretos."; // Mensagem de erro
    }
}

// Se ainda não confirmou login admin, mostra formulário
if (empty($_SESSION['admin_confirmed'])) {
    include './header.php';
?>
    <main class="content-wrapper">
        <div class="login-container">
            <h2>Confirme o seu login de administrador</h2>
            <?php if (!empty($erro)): ?>
                <div class="message error"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>
            <!-- Formulário de confirmação -->
            <form method="post">
                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Palavra-passe:</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" name="confirm_login" class="hero-button">Confirmar</button>
            </form>
            <a href="index.php" class="btn btn-secondary mt-3">Voltar</a>
        </div>
    </main>
<?php
    include './footer.php';
    exit; // Para execução e não carrega o dashboard
}

// Já confirmou login — carrega estatísticas do dashboard
$total_encomendas  = $pdo->query("SELECT COUNT(*) FROM encomendas")->fetchColumn();
$total_utilizadores = $pdo->query("SELECT COUNT(*) FROM utilizadores")->fetchColumn();
$total_produtos     = $pdo->query("SELECT COUNT(*) FROM produtos")->fetchColumn();

include './header.php';
?>
<main class="content-wrapper">
    <!-- Breadcrumb de navegação -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
    </nav>

    <div class="dashboard-container">
        <h2>Dashboard do Administrador</h2>

        <div class="dashboard-cards">
            <!-- Card de produtos -->
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total de Produtos</h5>
                    <p class="card-text"><?= $total_produtos ?></p>
                    <a href="admin_produtos.php" class="btn mt-2 hero-botao">Ver Produtos</a>
                </div>
            </div>
            <!-- Card de encomendas -->
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total de Encomendas</h5>
                    <p class="card-text"><?= $total_encomendas ?></p>
                    <a href="admin_encomendas.php" class="btn mt-2 hero-botao">Ver Encomendas</a>
                </div>
            </div>
            <!-- Card de utilizadores -->
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total de Utilizadores</h5>
                    <p class="card-text"><?= $total_utilizadores ?></p>
                    <a href="admin_utilizadores.php" class="btn mt-2 hero-botao">Ver Utilizadores</a>
                </div>
            </div>
            
        </div>

        <!-- Botão de logout -->
        <a href="logout.php" class="hero-button">Terminar Sessão</a>
    </div>
</main>
<?php include './footer.php'; ?>