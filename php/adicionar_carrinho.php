<?php
session_start(); // Inicia sessão para usar variáveis de sessão
require_once 'db_connect.php'; // Conexão com a base de dados

// Verifica se recebeu parâmetros corretos e se o utilizador está logado
if (isset($_GET['id_produto']) && isset($_GET['quantidade']) && isset($_SESSION['user_id'])) {
    $produto_id = (int) $_GET['id_produto']; // ID do produto (inteiro)
    $quantidade = (int) $_GET['quantidade']; // Quantidade pedida (inteiro)
    $user_id    = (int) $_SESSION['user_id']; // ID do utilizador na sessão

    try {
        // Consulta para buscar informações do produto
        $stmt = $pdo->prepare("
            SELECT nome, preco_unidade, quantidade_total
            FROM produtos
            WHERE id_produto = ?
        ");
        $stmt->execute([$produto_id]); // Executa query com ID do produto
        $produto = $stmt->fetch(PDO::FETCH_ASSOC); // Obtém resultado como array associativo

        if ($produto) {
            // Verifica se o produto está sem stock
            if ($produto['quantidade_total'] == 0) {
                $mensagem = "Já não há stock do produto \"" . htmlspecialchars($produto['nome']) . "\".";
                echo "<script>alert('$mensagem'); window.history.back();</script>";
                exit;
            }
            // Verifica se a quantidade pedida é maior que o stock disponível
            if ($quantidade > $produto['quantidade_total']) {
                $mensagem = "A quantidade escolhida ($quantidade) é superior ao stock disponível (" .
                            $produto['quantidade_total'] . ") para \"" . htmlspecialchars($produto['nome']) . "\".";
                echo "<script>alert('$mensagem'); window.history.back();</script>";
                exit;
            }

            // Adiciona produto ao carrinho na sessão
            if (!isset($_SESSION['carrinho'])) {
                $_SESSION['carrinho'] = [];
            }
            if (isset($_SESSION['carrinho'][$produto_id])) {
                // Se já existe, soma a nova quantidade
                $_SESSION['carrinho'][$produto_id]['quantidade'] += $quantidade;
            } else {
                // Se não existe, cria nova entrada
                $_SESSION['carrinho'][$produto_id] = [
                    'id_produto'    => $produto_id,
                    'nome'          => $produto['nome'],
                    'preco_unidade' => $produto['preco_unidade'],
                    'quantidade'    => $quantidade
                ];
            }

            // Regista também no carrinho da base de dados
            $sql_carrinho = "
                INSERT INTO carrinho (id_utilizador, id_produto, quantidade)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE quantidade = quantidade + ?
            ";
            $stmt_carrinho = $pdo->prepare($sql_carrinho);
            $stmt_carrinho->execute([$user_id, $produto_id, $quantidade, $quantidade]);

            header("Location: carrinho.php"); // Redireciona para a página do carrinho
            exit;
        } else {
            // Caso o produto não exista
            echo "<script>alert('Produto não encontrado.'); window.history.back();</script>";
        }
    } catch (PDOException $e) {
        // Erro na base de dados
        die("Erro na base de dados: " . $e->getMessage());
    }
} else {
    // Parâmetros inválidos ou utilizador não logado
    echo "<script>alert('Dados inválidos.'); window.history.back();</script>";
}