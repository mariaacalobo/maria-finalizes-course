<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);

    // Validação simples do e-mail
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    
        // Simulação do envio de e-mail (não envia realmente)
        echo "<script>alert('Subscreveste com sucesso! Confirma o teu e-mail. (Simulação)'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('E-mail inválido.'); window.location.href='index.php';</script>";
    }
} else {
    header("Location: index.php");
    exit;
}