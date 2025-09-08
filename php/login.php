<?php
session_start(); // Inicia a sessão

// Se já está autenticado, redireciona para a página inicial
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require 'db_connect.php'; // Ligação à base de dados (PDO)
$message = ''; // Mensagem de erro/sucesso

// Se o formulário foi enviado por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');    // Email do formulário
    $password = trim($_POST['password'] ?? ''); // Password do formulário

    if ($email && $password) {
        // Procura utilizador pelo email
        $stmt = $pdo->prepare("
            SELECT id_utilizador, username, email, user_type, is_active, password
            FROM utilizadores
            WHERE email = :email
        ");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verifica se existe e se a password está correta
        if ($user && password_verify($password, $user['password'])) {
            if (!$user['is_active']) {
                // Conta inativa
                $message = 'A sua conta está desativada. Por favor, contacte o administrador.';
            } else {
                // Guarda dados do utilizador na sessão
                $_SESSION['user_id']   = $user['id_utilizador'];
                $_SESSION['username']  = $user['username'];
                $_SESSION['user_type'] = $user['user_type'];

                // Carrega carrinho do utilizador
                $stmt_carrinho = $pdo->prepare("
                    SELECT c.id_produto, p.nome, p.preco_unidade, c.quantidade
                    FROM carrinho c
                    JOIN produtos p ON c.id_produto = p.id_produto
                    WHERE c.id_utilizador = :uid
                ");
                $stmt_carrinho->execute([':uid' => $_SESSION['user_id']]);
                $_SESSION['carrinho'] = [];
                while ($row = $stmt_carrinho->fetch(PDO::FETCH_ASSOC)) {
                    $_SESSION['carrinho'][$row['id_produto']] = [
                        'id_produto'     => $row['id_produto'],
                        'nome'           => $row['nome'],
                        'preco_unidade'  => $row['preco_unidade'],
                        'quantidade'     => $row['quantidade']
                    ];
                }

                // Redireciona para a página inicial
                header("Location: index.php");
                exit();
            }
        } else {
            // Credenciais inválidas
            $message = 'E-mail ou palavra-passe incorretos. Por favor, tente novamente.';
        }
    } else {
        // Campos obrigatórios não preenchidos
        $message = 'Por favor, preencha todos os campos obrigatórios.';
    }
}

include './header.php'; // Inclui cabeçalho
?>

<main class="content-wrapper">
    <div class="login-container">
        <h2>Entrar</h2>

        <!-- Mensagem de erro/sucesso -->
        <?php if (!empty($message)): ?>
            <div class="message error"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <!-- Formulário de login -->
        <form action="" method="POST" id="loginForm">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Palavra-passe</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="register-btn">Entrar</button>
        </form>

        <br>
        <!-- Link para criar conta -->
        <p class="login-link-text">
            <a href="registo.php">Não tem conta? Crie uma aqui.</a>
        </p>
    </div>
</main>

<?php include './footer.php'; // Inclui rodapé 
?>