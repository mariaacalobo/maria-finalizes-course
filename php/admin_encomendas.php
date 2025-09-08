<?php
session_start(); // Inicia sessão
require_once 'db_connect.php'; // Ligação PDO centralizada

// Verifica se utilizador está autenticado como admin
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['user_type']) ||
    $_SESSION['user_type'] !== 'admin'
) {
    header("Location: login.php"); // Redireciona se não for admin
    exit;
}

// Confirma login de admin (se necessário)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_login'])) {
    $username = trim($_POST['username'] ?? ''); // Username do formulário
    $password = $_POST['password'] ?? '';       // Password do formulário

    // Procura utilizador admin pelo username
    $sql = "SELECT id_utilizador, password
            FROM utilizadores
            WHERE username = ? AND user_type = 'admin'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifica credenciais e se coincide com a sessão
    if (
        $user &&
        password_verify($password, $user['password']) &&
        $user['id_utilizador'] == $_SESSION['user_id']
    ) {
        $_SESSION['admin_confirmed'] = true; // Marca como confirmado
        $_SESSION['username']        = $username;
    } else {
        $erro = "Nome de utilizador ou palavra-passe incorretos.";
    }
}

// Se admin ainda não confirmou login, mostra formulário
if (empty($_SESSION['admin_confirmed'])) {
    include './header.php';
?>
    <main class="content-wrapper">
        <div class="login-container">
            <h2>Confirme o seu login de administrador</h2>
            <?php if (!empty($erro)): ?>
                <div class="message error"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>
            <!-- Formulário de confirmação de credenciais -->
            <form method="post">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" class="form-control" id="username" name="username" required>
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
    exit; // Para execução antes de carregar resto da página
}

// Remover encomenda (GET)
if (isset($_GET['remover']) && is_numeric($_GET['remover'])) {
    $id  = (int) $_GET['remover'];
    $sql = "DELETE FROM encomendas WHERE id_encomenda = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    header("Location: admin_encomendas.php"); // Atualiza página
    exit;
}

// Editar encomenda (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar'])) {
    $id     = (int) $_POST['id_encomenda']; // ID da encomenda
    $estado = $_POST['estado'] ?? '';       // Novo estado

    $sql = "UPDATE encomendas SET estado = ? WHERE id_encomenda = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$estado, $id]);

    $sucesso = "Encomenda atualizada!"; // Mensagem de sucesso
}

// Buscar todas as encomendas para listar
$sql = "SELECT * FROM encomendas";
$stmt = $pdo->query($sql);
$encomendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

include './header.php';
?>
<main class="content-wrapper">
    <!-- Breadcrumb -->
     <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="admin_dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Gestão de Encomendas</li>
                    </ol>
                </nav>

    <div class="dashboard-container">
        <h2>Gestão de Encomendas</h2>

        <?php if (!empty($sucesso)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
        <?php endif; ?>

        <!-- Tabela de encomendas -->
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Utilizador</th>
                    <th>Data</th>
                    <th>Estado</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($encomendas as $enc): ?>
                    <tr>
                        <td><?= htmlspecialchars($enc['id_encomenda']) ?></td>
                        <td><?= htmlspecialchars($enc['id_utilizador']) ?></td>
                        <td><?= htmlspecialchars($enc['data_encomenda']) ?></td>
                        <td>
                            <!-- Form para alterar o estado -->
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="id_encomenda" value="<?= htmlspecialchars($enc['id_encomenda']) ?>">
                                <select name="estado">
                                    <option value="pendente" <?= $enc['estado'] === 'pendente'   ? 'selected' : '' ?>>Pendente</option>
                                    <option value="processada" <?= $enc['estado'] === 'processada' ? 'selected' : '' ?>>Processada</option>
                                    <option value="enviada" <?= $enc['estado'] === 'enviada'    ? 'selected' : '' ?>>Enviada</option>
                                    <option value="cancelada" <?= $enc['estado'] === 'cancelada'  ? 'selected' : '' ?>>Cancelada</option>
                                </select>
                                <button type="submit" name="editar" class="btn btn-sm hero-button">Alterar</button>
                            </form>
                        </td>
                        <td>
                            <!-- Link para remover encomenda -->
                            <a href="admin_encomendas.php?remover=<?= htmlspecialchars($enc['id_encomenda']) ?>"
                                class="btn btn-sm hero-botao"
                                onclick="return confirm('Remover esta encomenda?');">
                                Remover
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
<?php include './footer.php'; ?>