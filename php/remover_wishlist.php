<?php
// Inicia a sessão para aceder ao ID do utilizador autenticado.
session_start();
// Inclui o ficheiro de conexão à base de dados, que disponibiliza a variável $pdo.
require_once 'db_connect.php';

// --- LÓGICA DE REMOÇÃO ---

// Verifica se o pedido foi feito via POST e se contém o 'id_produto' a remover.
// Também verifica se o utilizador está autenticado (se 'user_id' existe na sessão).
if (isset($_POST['id_produto'], $_SESSION['user_id'])) {
    // Converte os IDs para inteiros para garantir que são números e evitar injeção de SQL.
    $id_produto = (int) $_POST['id_produto'];
    $user_id = (int) $_SESSION['user_id'];

    // Usa um bloco try-catch para lidar com possíveis erros na base de dados.
    try {
        // Prepara uma consulta SQL para apagar o item da wishlist.
        // A condição WHERE garante que apenas o item do utilizador atual é removido.
        $stmt = $pdo->prepare(
            "DELETE FROM wishlist WHERE id_utilizador = :uid AND id_produto = :pid"
        );
        // Executa a consulta, associando os valores de forma segura aos placeholders.
        $stmt->execute([
            ':uid' => $user_id,
            ':pid' => $id_produto
        ]);

        // rowCount() retorna o número de linhas afetadas pela operação DELETE.
        // Se for maior que 0, o item foi removido com sucesso.
        if ($stmt->rowCount() > 0) {
            $mensagem = "Produto removido da wishlist.";
        } else {
            // Se for 0, significa que o item não foi encontrado na wishlist para aquele utilizador.
            $mensagem = "Produto não encontrado na wishlist.";
        }
    } catch (PDOException $e) {
        // Se ocorrer um erro de PDO (ex: falha de conexão), define uma mensagem de erro genérica.
        $mensagem = "Ocorreu um erro. Tente novamente.";
        // Para depuração, é uma boa prática registar a mensagem de erro real num ficheiro de log.
        // error_log($e->getMessage());
    }

    // --- RESPOSTA E REDIRECIONAMENTO ---

    // Em vez de um redirecionamento direto com header(), este código envia JavaScript para o browser.
    // O script mostra um alerta com a mensagem de feedback e depois redireciona o utilizador para a página da wishlist.
    // addslashes() é usado para escapar aspas na mensagem, evitando que o script JavaScript quebre.
    echo "<script>alert('" . addslashes($mensagem) . "'); window.location.href='wishlist.php';</script>";
    // Termina a execução do script.
    exit;
} else {
    // Se os dados necessários (id_produto ou user_id) não foram fornecidos,
    // informa o utilizador sobre o erro e redireciona-o.
    echo "<script>alert('Dados inválidos.'); window.location.href='wishlist.php';</script>";
    exit;
}
