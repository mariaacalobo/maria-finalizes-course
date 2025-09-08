<?php
// Inicia a sessão para poder aceder e modificar o carrinho guardado em $_SESSION.
session_start();
// Inclui o ficheiro de conexão à base de dados para remover o item do carrinho persistente.
require_once 'db_connect.php'; // $pdo configurado

// --- LÓGICA DE REMOÇÃO ---

// Verifica se um 'id_produto' foi passado via GET e se o utilizador está autenticado (tem 'user_id' na sessão).
// A remoção só é tentada se ambas as condições forem verdadeiras.
if (isset($_GET['id_produto'], $_SESSION['user_id'])) {
    // Converte o ID do produto para um inteiro para segurança.
    $id_remover = (int) $_GET['id_produto'];
    // Obtém o ID do utilizador da sessão.
    $user_id = (int) $_SESSION['user_id'];

    // 1. Remove o produto do carrinho na SESSÃO ATUAL.
    // Verifica se o produto a remover realmente existe no array do carrinho da sessão.
    if (isset($_SESSION['carrinho'][$id_remover])) {
        // A função unset() remove o elemento do array.
        unset($_SESSION['carrinho'][$id_remover]);
    }

    // 2. Remove o produto do carrinho na BASE DE DADOS (para persistência).
    try {
        // Prepara uma consulta SQL para apagar a linha correspondente ao utilizador e ao produto.
        $stmt = $pdo->prepare(
            "DELETE FROM carrinho WHERE id_utilizador = :uid AND id_produto = :pid"
        );
        // Executa a consulta, associando os valores de forma segura para evitar injeção de SQL.
        $stmt->execute([
            ':uid' => $user_id,
            ':pid' => $id_remover
        ]);
    } catch (PDOException $e) {
        // Se ocorrer um erro na base de dados, a exceção é apanhada aqui.
        // É uma boa prática registar o erro num ficheiro de log para depuração, em vez de o mostrar ao utilizador.
       
    }
}

// --- REDIRECIONAMENTO ---

// Independentemente do que aconteceu, redireciona o utilizador de volta para a página do carrinho.
// O utilizador verá o carrinho atualizado (com o item removido ou inalterado se algo falhou).
header("Location: carrinho.php");
// Termina a execução do script para garantir que o redirecionamento ocorre imediatamente.
exit;