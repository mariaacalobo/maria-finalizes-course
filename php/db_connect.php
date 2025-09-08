<?php

// Conexão com a base de dados MySQL usando PDO.

// Credenciais de acesso à base de dados
$host = 'localhost';
$dbname = 'lanashop'; // Nome da base de dados atualizado
$username = 'root';
$password = 'mysql';

try {
    // Cria a conexão utilizando PDO
    // O PDO é uma classe do PHP que permite a conexão com bases de dados de forma mais robusta e segura
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // Configura o PDO para lançar exceções em caso de erro
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // echo "Conexão realizada com sucesso!";

} catch (PDOException $e) {
    // Em caso de erro, mostra a mensagem
    die("Erro na conexão: " . $e->getMessage());
}

?>