<?php
session_start(); // Inicia a sessão
require_once 'db_connect.php'; // Ligação PDO centralizada

// Verifica se recebeu o ID do produto e se o utilizador está logado
if (isset($_GET['id_produto']) && isset($_SESSION['user_id'])) {
    $produto_id = (int) $_GET['id_produto']; // Converte para inteiro
    $user_id    = (int) $_SESSION['user_id']; // ID do utilizador na sessão

    try {
        // Consulta para verificar se o produto existe
        $stmt = $pdo->prepare("
            SELECT nome, preco_unidade
            FROM produtos
            WHERE id_produto = ?
        ");
        $stmt->execute([$produto_id]);
        $produto = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($produto) {
            // Insere na wishlist, ignorando duplicados
            $stmt_insert = $pdo->prepare("
                INSERT IGNORE INTO wishlist (id_utilizador, id_produto)
                VALUES (?, ?)
            ");
            $stmt_insert->execute([$user_id, $produto_id]);

            $mensagem = "Produto adicionado à wishlist!";
        } else {
            $mensagem = "Produto não encontrado.";
        }

        // Mostra alerta e volta para a página anterior
        echo "<script>alert('$mensagem'); window.history.back();</script>";
        exit;

    } catch (PDOException $e) {
        // Erro na base de dados
        die("Erro na base de dados: " . $e->getMessage());
    }

} else {
    // Parâmetros inválidos ou utilizador não logado
    echo "<script>alert('Dados inválidos.'); window.history.back();</script>";
}