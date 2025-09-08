<?php
// Inicia a sessão para aceder aos dados do utilizador autenticado, como o seu ID.
session_start();
// Inclui o ficheiro de conexão à base de dados (PDO).
require_once 'db_connect.php';

// --- VERIFICAÇÃO DE AUTENTICAÇÃO ---
// Se não existir um 'user_id' na sessão, significa que o utilizador não está autenticado.
if (!isset($_SESSION['user_id'])) {
    // Redireciona o utilizador para a página de login.
    header("Location: login.php");
    // Termina a execução do script para garantir que o resto da página não é processado.
    exit;
}

// Obtém o ID do utilizador a partir da variável de sessão.
$id_utilizador = $_SESSION['user_id'];

// --- BUSCAR DADOS DO UTILIZADOR ---
// Prepara uma consulta SQL para selecionar os dados do perfil do utilizador com base no seu ID.
$sql = "SELECT nome_completo, username, email, data_nascimento, morada, telefone FROM utilizadores WHERE id_utilizador = ?";
$stmt = $pdo->prepare($sql);
// Executa a consulta, passando o ID do utilizador como parâmetro para evitar injeção de SQL.
$stmt->execute([$id_utilizador]);
// Obtém os resultados como um array associativo. Se o utilizador não for encontrado, $utilizador será `false`.
$utilizador = $stmt->fetch(PDO::FETCH_ASSOC);

// Inclui o cabeçalho da página (menu, CSS, etc.).
include './header.php';
?>


<body>

    <main class="content-wrapper">
        <!-- Breadcrumb para facilitar a navegação do utilizador -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Início</a></li>
                <li class="breadcrumb-item active" aria-current="page">Perfil</li>
            </ol>
        </nav>
        <div class="dashboard-container">
            <h2>Perfil do Utilizador</h2>
            <?php if ($utilizador): // Verifica se os dados do utilizador foram encontrados na base de dados 
            ?>
                <div class="card mb-4">
                    <div class="card-body">
                        <!-- Lista para exibir os dados do perfil -->
                        <ul class="list-group list-group-flush">
                            <!-- Usa htmlspecialchars() para proteger contra ataques XSS ao exibir dados do utilizador -->
                            <li class="list-group-item"><strong>Nome completo:</strong> <?php echo htmlspecialchars($utilizador['nome_completo']); ?></li>
                            <li class="list-group-item"><strong>Username:</strong> <?php echo htmlspecialchars($utilizador['username']); ?></li>
                            <li class="list-group-item"><strong>Email:</strong> <?php echo htmlspecialchars($utilizador['email']); ?></li>
                            <li class="list-group-item"><strong>Data de Nascimento:</strong> <?php echo htmlspecialchars($utilizador['data_nascimento']); ?></li>
                            <li class="list-group-item"><strong>Morada:</strong> <?php echo htmlspecialchars($utilizador['morada']); ?></li>
                            <!-- Usa o operador '??' para o caso de o campo telefone ser nulo na base de dados -->
                            <li class="list-group-item"><strong>Telefone:</strong> <?php echo htmlspecialchars($utilizador['telefone'] ?? ''); ?></li>
                        </ul>
                        <!-- Botões de ação para o utilizador -->
                        <div class="mt-4 profile-actions">
                            <a href="editar_perfil.php" class="btn hero-botao">Editar Perfil</a>
                            <a href="index.php" class="btn hero-button">Voltar ao início</a>
                        </div>
                    </div>
                </div>
            <?php else: // Se o utilizador não foi encontrado na base de dados (caso raro se estiver autenticado) 
            ?>
                <div class="alert alert-danger">Utilizador não encontrado.</div>
            <?php endif; ?>
        </div>
    </main>

    <?php include './footer.php'; // Inclui o rodapé da página 
    ?>

</body>

</html>