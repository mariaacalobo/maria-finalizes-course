<?php
// Garante que uma sessão é iniciada, mas apenas se não houver já uma ativa.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Obtém o nome do ficheiro atual (ex: 'index.php') para saber qual página está ativa.
$current = basename($_SERVER['PHP_SELF']);
// Verifica se o utilizador está autenticado, procurando pelo 'user_id' na sessão.
$is_logged_in = isset($_SESSION['user_id']);
// Verifica se o utilizador é um administrador.
$is_admin = isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
// Obtém o nome de utilizador da sessão, se existir.
$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Lãna - Loja online de fios, lãs, acessórios e padrões para tricô, crochê e macramé. Tutoriais, dicas e artigos para apaixonados por artes manuais.">
    <meta name="keywords" content="lã, fios, crochê, tricô, padrões, acessórios, loja, artesanato, tutoriais, dicas">
    <meta name="author" content="Maria Lobo">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Lana - Loja de Fios e Lãs</title>


    <!-- GOOGLE FONTS: Importa as famílias de fontes usadas no site -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">

    <!-- Folhas de estilo (CSS) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> <!-- Para os ícones (Font Awesome) -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> <!-- Framework de CSS (Bootstrap) -->
    <link rel="stylesheet" href="../style.css"> <!-- A folha de estilos personalizada -->
</head>

<body>
    <header>
        <!-- Barra de navegação principal, expansível em ecrãs grandes (lg) -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light px-3">
            <!-- Marca/Logo do site -->
            <h2><a class="navbar-brand" href="index.php">LÃNA</a></h2>
            <!-- Botão "hambúrguer" para mostrar/esconder o menu em dispositivos móveis -->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#lanaNavbar" aria-controls="lanaNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Conteúdo da barra de navegação que será escondido em ecrãs pequenos -->
            <div class="collapse navbar-collapse" id="lanaNavbar">
                <!-- Lista de links de navegação principal (alinhados à esquerda) -->
                <ul class="navbar-nav mr-auto">
                    <!-- Menu dropdown "Loja" -->
                    <li class="nav-item dropdown <?php echo ($current == 'loja.php' || $current == 'fios.php' || $current == 'acessorios.php' || $current == 'padroes.php') ? 'active' : ''; ?>">
                        <a class="nav-link dropdown-toggle" href="#" id="lojaDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Loja</a>
                        <div class="dropdown-menu" aria-labelledby="lojaDropdown">
                            <a class="dropdown-item <?php echo ($current == 'fios.php') ? 'active' : ''; ?>" href="fios.php">Fios</a>
                            <a class="dropdown-item <?php echo ($current == 'acessorios.php') ? 'active' : ''; ?>" href="acessorios.php">Acessórios</a>
                            <a class="dropdown-item <?php echo ($current == 'padroes.php') ? 'active' : ''; ?>" href="padroes.php">Padrões</a>
                            <a class="dropdown-item <?php echo ($current == 'loja.php') ? 'active' : ''; ?>" href="loja.php">Todos os produtos</a>
                        </div>
                    </li>
                    <!-- Menu dropdown "Blog" -->
                    <li class="nav-item dropdown <?php echo ($current == 'blog.php' || $current == 'dicas.php' || $current == 'tutoriais.php' || $current == 'padroes_gratis.php') ? 'active' : ''; ?>">
                        <a class="nav-link dropdown-toggle" href="#" id="blogDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Blog</a>
                        <div class="dropdown-menu" aria-labelledby="blogDropdown">
                            <a class="dropdown-item <?php echo ($current == 'dicas.php') ? 'active' : ''; ?>" href="dicas.php">Dicas</a>
                            <a class="dropdown-item <?php echo ($current == 'tutoriais.php') ? 'active' : ''; ?>" href="tutoriais.php">Tutoriais</a>
                            <a class="dropdown-item <?php echo ($current == 'padroes_gratis.php') ? 'active' : ''; ?>" href="padroes_gratis.php">Padrões</a>
                            <a class="dropdown-item <?php echo ($current == 'blog.php') ? 'active' : ''; ?>" href="blog.php">Todos os artigos</a>
                        </div>
                    </li>
                    <!-- Links diretos -->
                    <li class="nav-item <?php echo ($current == 'sobre_nos.php') ? 'active' : ''; ?>"><a class="nav-link" href="sobre_nos.php">Sobre Nós</a></li>
                    <li class="nav-item <?php echo ($current == 'contactos.php') ? 'active' : ''; ?>"><a class="nav-link" href="contactos.php">Contactos</a></li>
                </ul>

                <!-- Lista de ícones e ações do utilizador (alinhados à direita) -->
                <ul class="navbar-nav ml-auto user-actions-nav">
                    <!-- Formulário de Pesquisa (visível apenas em ecrãs grandes - d-lg-block) -->
                    <li class="nav-item d-none d-lg-block">
                        <form class="form-inline" action="pesquisa.php" method="get">
                            <input class="form-control" type="text" name="q" placeholder="Pesquisar...">
                            <button class="btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </form>
                    </li>

                    <!-- Ícone do Carrinho -->
                    <li class="nav-item">
                        <a href="carrinho.php" class="nav-link">
                            <span class="position-relative">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <!-- Badge para contar o número de itens no carrinho -->
                                <span id="cart-count" class="badge badge-pill">
                                    <?php
                                    $cart_count = 0;
                                    // Se o carrinho existir na sessão, soma as quantidades de todos os itens
                                    if (!empty($_SESSION['carrinho'])) {
                                        foreach ($_SESSION['carrinho'] as $item) {
                                            $cart_count += intval($item['quantidade']);
                                        }
                                    }
                                    echo $cart_count;
                                    ?>
                                </span>
                            </span>
                            <span class="ml-1">Carrinho</span>
                        </a>
                    </li>

                    <!-- Ícone da Wishlist (usando PDO para a contagem) -->
                    <li class="nav-item">
                        <a href="wishlist.php" class="nav-link">
                            <span class="position-relative">
                                <i class="fa-solid fa-heart"></i>
                                <!-- Badge para contar o número de itens na wishlist -->
                                <span id="wishlist-count" class="badge badge-pill">
                                    <?php
                                    $wishlist_count = 0;
                                    // A contagem só é feita se o utilizador estiver autenticado
                                    if ($is_logged_in) {
                                        require_once 'db_connect.php'; // Inclui a conexão PDO
                                        $user_id = intval($_SESSION['user_id']);
                                        $sql = "SELECT COUNT(*) FROM wishlist WHERE id_utilizador = ?";
                                        $stmt = $pdo->prepare($sql);
                                        $stmt->execute([$user_id]);
                                        $wishlist_count = $stmt->fetchColumn(); // Obtém apenas o valor da contagem
                                    }
                                    echo $wishlist_count;
                                    ?>
                                </span>
                            </span>
                            <span class="ml-1">Wishlist</span>
                        </a>
                    </li>

                    <!-- Lógica condicional para mostrar Perfil ou Login/Registo -->
                    <?php if ($is_logged_in): // Se o utilizador ESTÁ autenticado 
                    ?>
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" id="userDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa-solid fa-user"></i><span class="ml-1">Perfil</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                                <div class="dropdown-item disabled" style="color: #bfbba3 !important; background: none !important;">Olá, <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></div>
                                <a class="dropdown-item <?php echo ($current == 'perfil.php') ? 'active' : ''; ?>" href="perfil.php">Perfil</a>
                                <a class="dropdown-item <?php echo ($current == 'encomendas.php') ? 'active' : ''; ?>" href="encomendas.php">Encomendas</a>
                                <a class="dropdown-item <?php echo ($current == 'downloads.php') ? 'active' : ''; ?>" href="downloads.php">Downloads</a>
                                <a class="dropdown-item" href="logout.php">Sair</a>
                            </div>
                        </li>
                    <?php else: // Se o utilizador NÃO ESTÁ autenticado 
                    ?>
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" id="guestDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa-solid fa-user"></i><span class="ml-1">Login / Registo</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="guestDropdown">
                                <a class="dropdown-item <?php echo ($current == 'login.php') ? 'active' : ''; ?>" href="login.php">Login</a>
                                <a class="dropdown-item <?php echo ($current == 'registo.php') ? 'active' : ''; ?>" href="registo.php">Registo</a>
                            </div>
                        </li>
                    <?php endif; ?>

                    <!-- Lógica condicional para mostrar o menu de Administração -->
                    <?php if ($is_admin): // Se o utilizador é um administrador 
                    ?>
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" id="adminDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa-solid fa-gear"></i><span class="ml-1">Administração</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="adminDropdown">
                                <a class="dropdown-item <?php echo ($current == 'admin_dashboard.php') ? 'active' : ''; ?>" href="admin_dashboard.php">Dashboard</a>
                                <a class="dropdown-item <?php echo ($current == 'admin_produtos.php') ? 'active' : ''; ?>" href="admin_produtos.php">Produtos</a>
                                <a class="dropdown-item <?php echo ($current == 'admin_encomendas.php') ? 'active' : ''; ?>" href="admin_encomendas.php">Encomendas</a>
                                <a class="dropdown-item <?php echo ($current == 'admin_utilizadores.php') ? 'active' : ''; ?>" href="admin_utilizadores.php">Utilizadores</a>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </header>

    <!-- SCRIPTS MOVIDOS PARA O FINAL DO BODY para melhor performance de carregamento -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        // Executa o script quando o documento estiver totalmente carregado
        $(function() {
            // Lógica para uma funcionalidade de pesquisa em mobile (o botão #searchMobileBtn não está no HTML)
            $('#searchMobileBtn').on('click', function(e) {
                e.stopPropagation(); // Impede que o clique se propague para outros elementos
                $('#searchMobileForm').toggleClass('d-none'); // Mostra/esconde o formulário
                $('#searchMobileForm input').focus(); // Foca no campo de input
            });
            // Fecha o formulário de pesquisa mobile se o utilizador clicar fora dele
            $(document).on('click', function(e) {
                if (!$(e.target).closest('#searchMobileBtn, #searchMobileForm').length) {
                    $('#searchMobileForm').addClass('d-none');
                }
            });
            // Fecha o formulário de pesquisa mobile se o utilizador pressionar a tecla 'Escape'
            $(document).on('keydown', function(e) {
                if (e.key === "Escape") {
                    $('#searchMobileForm').addClass('d-none');
                }
            });
        });
    </script>
</body>