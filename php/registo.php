<?php
session_start(); // Inicia a sessão do utilizador
require_once 'db_connect.php'; // Conexão com a base de dados

// Verifica se o formulário foi submetido via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitização e validação dos dados do formulário
    $nome_completo = filter_input(INPUT_POST, 'nome_completo', FILTER_SANITIZE_STRING);
    $username = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Encripta a password
    $data_nascimento = $_POST['data_nascimento'];
    $morada = filter_input(INPUT_POST, 'morada', FILTER_SANITIZE_STRING);
    $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_STRING); // Captura telefone (não usado na query)

    // Valida se todos os campos obrigatórios estão preenchidos
    if ($nome_completo && $username && $email && $password && $data_nascimento && $morada) {
        $user_type = 'normal'; // Define tipo de utilizador por defeito

        // Verifica duplicação de email ou username
        $verifica = $pdo->prepare("SELECT COUNT(*) FROM utilizadores WHERE email = :email OR username = :username");
        $verifica->bindParam(':email', $email);
        $verifica->bindParam(':username', $username);
        $verifica->execute();
        $existe = $verifica->fetchColumn();

        if ($existe > 0) {
            $mensagem = "O e-mail ou username já se encontram registados. Tente outro ou faça login.";
        } else {
            // Query SQL para inserir novo utilizador
            $sql = "INSERT INTO utilizadores 
                    (username, nome_completo, morada, data_nascimento, email, password, user_type) 
                    VALUES (:username, :nome_completo, :morada, :data_nascimento, :email, :password, :user_type)";

            $stmt = $pdo->prepare($sql);

            // Liga parâmetros à query
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':nome_completo', $nome_completo);
            $stmt->bindParam(':morada', $morada);
            $stmt->bindParam(':data_nascimento', $data_nascimento);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':user_type', $user_type);

            // Executa e define mensagem de feedback
            if ($stmt->execute()) {
                $mensagem = "Registo efetuado com sucesso!";
            } else {
                $mensagem = "Erro ao registar. Tente novamente.";
            }
        }
    } else {
        $mensagem = "Preencha todos os campos corretamente.";
    }
}

include './header.php'; // Inclui cabeçalho do site
?>

<main class="content-wrapper">
    <div class="login-container">
        <h2>Registo</h2>

        <!-- Mensagem de sucesso ou erro -->
        <?php if (isset($mensagem)): ?>
            <div class="message <?php echo strpos($mensagem, 'sucesso') ? 'success' : 'error'; ?>">
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>

        <!-- Formulário de registo -->
        <form method="post" action="">
            <div class="form-group">
                <label for="nome_completo">Nome Completo</label>
                <input type="text" class="form-control" id="nome_completo" name="nome_completo" required />
            </div>
            <div class="form-group">
                <label for="nome">Username</label>
                <input type="text" class="form-control" id="nome" name="nome" required />
            </div>
            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento</label>
                <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required />
            </div>
            <div class="form-group">
                <label for="morada">Morada</label>
                <textarea class="form-control" id="morada" name="morada" rows="2" required></textarea>
            </div>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" required />
            </div>
            <div class="form-group">
                <label for="password">Palavra-passe</label>
                <input type="password" class="form-control" id="password" name="password" required />
            </div>
            <button type="submit" class="register-btn">Registar</button>
        </form>

        <br>
        <p class="login-link-text">
            <a href="login.php">Já tem conta? Entrar</a>
        </p>
    </div>
</main>

<?php
include './footer.php'; // Inclui rodapé do site
?>