<?php
// Testar a conexão com a base de dados

require_once 'db_connect.php'; // Inclui configuração e cria $pdo

// Verifica se a variável $pdo foi criada com sucesso
if (isset($pdo)) {
    echo "<h1>Conexão com a base de dados 'lanashop' realizada com sucesso!</h1>";
} else {
    echo "<h1>Falha na conexão com a base de dados.</h1>";
    echo "<p>Por favor, verifique se as suas credenciais no ficheiro db_connect.php estão corretas.</p>";
}
?>
