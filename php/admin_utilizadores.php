<?php
session_start(); // Inicia sessão
require_once 'db_connect.php'; // Ligação à base de dados (PDO)

// --- AUTENTICAÇÃO E PROCESSAMENTO ---
// Verifica se o utilizador está autenticado como admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php"); // Redireciona se não for admin
    exit;
}

$erro = '';
$sucesso = '';

// Confirmação de login admin
if (!isset($_SESSION['admin_confirmed']) || $_SESSION['admin_confirmed'] !== true) {
    // Se enviou o formulário de confirmação
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_login'])) {
        $username = trim($_POST['username'] ?? ''); // Nome de utilizador do formulário
        $password = $_POST['password'] ?? '';       // Palavra-passe do formulário

        // Procura admin na base de dados
        $sql = "SELECT id_utilizador, password FROM utilizadores WHERE username = ? AND user_type = 'admin'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verifica credenciais e correspondência de ID
        if ($user && password_verify($password, $user['password']) && $user['id_utilizador'] == $_SESSION['user_id']) {
            $_SESSION['admin_confirmed'] = true; // Marca confirmação
            header("Location: admin_utilizadores.php"); // Recarrega página
            exit;
        } else {
            $erro = "Nome de utilizador ou palavra-passe incorretos.";
        }
    }
} else {
    // --- GESTÃO DE UTILIZADORES ---
    // Remover utilizador
    if (isset($_GET['remover']) && is_numeric($_GET['remover'])) {
        $id = intval($_GET['remover']);
        if ($id != $_SESSION['user_id']) { // Evita remoção do próprio admin
            $sql = "DELETE FROM utilizadores WHERE id_utilizador = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id]);
        }
        header("Location: admin_utilizadores.php");
        exit;
    }

    // Editar utilizador
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar'])) {
        $id = intval($_POST['id_utilizador']);
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $user_type = $_POST['user_type'];

        $sql = "UPDATE utilizadores SET username = ?, email = ?, user_type = ? WHERE id_utilizador = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $email, $user_type, $id]);
        $sucesso = "Utilizador atualizado!";
    }

    // Lista de utilizadores
    $sql = "SELECT * FROM utilizadores ORDER BY id_utilizador ASC";
    $stmt = $pdo->query($sql);
    $utilizadores = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// --- INTERFACE ---
include './header.php';
?>

<body>
    <main class="content-wrapper">
        <?php if (!isset($_SESSION['admin_confirmed']) || $_SESSION['admin_confirmed'] !== true): ?>
            <!-- Formulário de confirmação de login -->
            <div class="login-container">
                <h2>Confirme o seu login de administrador</h2>
                <?php if ($erro): ?>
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
            <!-- Página de gestão de utilizadores -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Gestão de Utilizadores</li>
                </ol>
            </nav>
            <div class="dashboard-container">
                <h2>Gestão de Utilizadores</h2>
                <?php if ($sucesso): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
                <?php endif; ?>

                <!-- Tabela de utilizadores -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-responsive-cards">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Tipo</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($utilizadores as $user): ?>
                                <tr>
                                    <form method="post" style="display:contents;">
                                        <td data-label="ID">
                                            <?= htmlspecialchars($user['id_utilizador']) ?>
                                            <input type="hidden" name="id_utilizador" value="<?= htmlspecialchars($user['id_utilizador']) ?>">
                                        </td>
                                        <td data-label="Username">
                                            <input type="text" name="username" class="form-control form-control-sm" value="<?= htmlspecialchars($user['username']) ?>" required>
                                        </td>
                                        <td data-label="Email">
                                            <input type="email" name="email" class="form-control form-control-sm" value="<?= htmlspecialchars($user['email']) ?>" required>
                                        </td>
                                        <td data-label="Tipo">
                                            <select name="user_type" class="form-control form-control-sm">
                                                <option value="user" <?= $user['user_type'] == 'user' ? 'selected' : '' ?>>User</option>
                                                <option value="admin" <?= $user['user_type'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                            </select>
                                        </td>
                                        <td data-label="Ações">
                                            <button type="submit" name="editar" class="btn btn-sm hero-button">Alterar</button>
                                            <?php if ($user['id_utilizador'] != $_SESSION['user_id']): ?>
                                                <a href="admin_utilizadores.php?remover=<?= htmlspecialchars($user['id_utilizador']) ?>" class="btn btn-sm hero-botao" onclick="return confirm('Remover este utilizador?');">Remover</a>
                                            <?php endif; ?>
                                        </td>
                                    </form>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </main>
    <?php include './footer.php'; ?>
</body>
</html>