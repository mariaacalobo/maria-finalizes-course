<?php
// Inclui o cabeçalho da página, que contém o menu de navegação, links CSS e o início do HTML.
include './header.php';
?>

<body>

    <!-- Secção principal (Hero Section) com um layout dividido e visualmente apelativo -->
    <section class="hero-section">
        <div class="hero-container">

            <!-- Metade esquerda: contém a imagem principal e textos sobrepostos -->
            <div class="hero-image-half">
                <div class="hero-text top-text">
                    <h1>LÃNA</h1>
                </div>
                <img src="../imgs/crochet_mao.jpg" alt="Imagem de mãos a fazer crochet. O fio é prateado." class="hero-main-image">
                <div class="image-caption">Fios de qualidade para todos</div>
            </div>

            <!-- Metade direita: contém um fundo colorido e o botão principal de "call-to-action" -->
            <div class="hero-content-half hero-bg">
                <div class="content-box">
                    <button class="hero-button-2">
                        <a href="loja.php" style="color:inherit; text-decoration:none;">Comprar Agora</a>
                    </button>
                </div>
            </div>

        </div>
    </section>

    <!-- Faixa de Endorsements: mostra logótipos de marcas parceiras ou em destaque -->
    <section class="endorsements-bar">
        <div class="endorsements-container">
            <img src="../imgs/logos/marca1.png" alt="Marca 1" class="endorsement-logo">
            <img src="../imgs/logos/marca2.png" alt="Marca 2" class="endorsement-logo">
            <img src="../imgs/logos/marca3.png" alt="Marca 3" class="endorsement-logo">
            <img src="../imgs/logos/marca4.png" alt="Marca 4" class="endorsement-logo">
            <img src="../imgs/logos/marca5.png" alt="Marca 5" class="endorsement-logo">
            <img src="../imgs/logos/marca6.png" alt="Marca 6" class="endorsement-logo">
            <img src="../imgs/logos/marca7.png" alt="Marca 7" class="endorsement-logo">
            <img src="../imgs/logos/marca8.png" alt="Marca 8" class="endorsement-logo">
        </div>
    </section>

    <!-- Secção de Novidades: exibe os produtos mais recentes adicionados à loja -->
    <section class="products-section">
        <div class="container index">
            <h2>Novidades</h2>
            <div class="products-grid">
                <?php
                // Inclui a conexão à base de dados (PDO)
                require_once 'db_connect.php';
                try {
                    // Prepara e executa uma query para buscar os 4 produtos mais recentes (ordenados por ID decrescente)
                    $stmt = $pdo->query("SELECT id_produto, nome, preco_unidade, imagem_url FROM produtos ORDER BY id_produto DESC LIMIT 4");
                    $novidades = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    // Se foram encontrados produtos
                    if ($novidades) {
                        // Itera sobre cada produto e cria um "cartão" de produto
                        foreach ($novidades as $row) {
                            $id    = (int) $row['id_produto'];
                            $nome  = htmlspecialchars($row['nome']); // Previne XSS
                            $preco = number_format((float)$row['preco_unidade'], 2, ',', '.'); // Formata o preço
                            $img   = htmlspecialchars($row['imagem_url']);
                            echo '<div class="product-card">';
                            if ($img) {
                                // Adiciona o atributo loading="lazy" para otimizar o carregamento de imagens
                                echo '<img src="' . $img . '" alt="' . $nome . '" class="product-image" loading="lazy">';
                            }
                            echo '<h3 class="product-name"><a href="produto.php?id_produto=' . $id . '">' . $nome . '</a></h3>';
                            echo '<p class="product-price">€' . $preco . '</p>';
                            echo '</div>';
                        }
                    } else {
                        echo "<p>Nenhum produto encontrado.</p>";
                    }
                } catch (PDOException $e) {
                    // Em caso de erro na conexão ou query, exibe uma mensagem de erro
                    echo "<div class='alert alert-danger'>Erro ao carregar novidades.</div>";
                }
                ?>
            </div>
        </div>
    </section>


    <!-- Secção de Galeria em Mosaico: uma secção visual para mostrar o "mood" da marca -->
    <section class="mosaic-gallery-section">
        <div class="container index">
            <h2>Lãna vibes</h2>
            <div class="mosaic-gallery gallary_container">
                <div class="mosaic-item image_container image-wide image-tall">
                    <img src="../imgs/mosaicos/camisola_verde.jpg" alt="Camisola verde de lã, com um novelo de lã em cima" loading="lazy" />
                </div>
                <div class="mosaic-item image_container">
                    <img src="../imgs/mosaicos/ovelhas.jpg" alt="Camisola de lã de ovelhas a pastar num campo verde" loading="lazy" />
                </div>
                <div class="mosaic-item image_container">
                    <img src="../imgs/mosaicos/mala_castanha.jpg" alt="Mala castanha decouro. A modelo veste uma camisola verde de lã." loading="lazy" />
                </div>
            </div>
    </section>


    <!-- Secção de Testemunhos: um slider para mostrar opiniões de clientes -->
    <section class="testemunhos-section">
        <div class="container index">
            <h2>O que dizem vocês</h2>
            <div class="testemunhos-slider">
                <!-- Cada 'testemunho-slide' é um item do slider -->
                <div class="testemunho-slide active">
                    <div class="testemunho-content">
                        <div class="testemunho-texto">
                            <span class="testemunho-quote">“</span>
                            <p>
                                Adorei a qualidade dos fios! Entrega rápida e atendimento excelente.<br>
                                <strong>Sofia Martins</strong><br>
                                <span class="testemunho-role">Cliente</span>
                            </p>
                        </div>
                        <div class="testemunho-imagem">
                            <img src="../imgs/testemunhos/testemunho1.jpg" alt="Sofia Martins">
                        </div>
                    </div>
                </div>
                <div class="testemunho-slide">
                    <div class="testemunho-content">
                        <div class="testemunho-texto">
                            <span class="testemunho-quote">“</span>
                            <p>
                                Os padrões são lindos e fáceis de seguir. Recomendo a loja a todos!<br>
                                <strong>Carla Sousa</strong><br>
                                <span class="testemunho-role">Cliente</span>
                            </p>
                        </div>
                        <div class="testemunho-imagem">
                            <img src="../imgs/testemunhos/testemunho2.jpg" alt="Carla Sousa">
                        </div>
                    </div>
                </div>
                <div class="testemunho-slide">
                    <div class="testemunho-content">
                        <div class="testemunho-texto">
                            <span class="testemunho-quote">“</span>
                            <p>
                                Comprei lã para tricô e fiquei fã! Voltarei a comprar.<br>
                                <strong>Ana Ribeiro</strong><br>
                                <span class="testemunho-role">Cliente</span>
                            </p>
                        </div>
                        <div class="testemunho-imagem">
                            <img src="../imgs/testemunhos/testemunho3.jpg" alt="Ana Ribeiro">
                        </div>
                    </div>
                </div>
                <!-- Pontos de navegação para o slider -->
                <div class="testemunhos-dots">
                    <span class="dot active"></span>
                    <span class="dot"></span>
                    <span class="dot"></span>
                </div>
            </div>
        </div>

    </section>

    <!-- Secção de Bestsellers: exibe os produtos mais vendidos -->
    <section class="bestsellers-section">
        <div class="container index">
            <h2>Bestsellers</h2>
            <div class="products-grid">
                <?php
                try {
                    // Prepara e executa uma query para buscar os 3 produtos mais vendidos (ordenados por 'vendas' decrescente)
                    $stmt = $pdo->query("SELECT id_produto, nome, preco_unidade, imagem_url FROM produtos ORDER BY vendas DESC LIMIT 3");
                    $bestsellers = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    // Se foram encontrados produtos
                    if ($bestsellers) {
                        // Itera sobre cada produto e cria o seu "cartão"
                        foreach ($bestsellers as $row) {
                            $id    = (int) $row['id_produto'];
                            $nome  = htmlspecialchars($row['nome']);
                            $preco = number_format((float)$row['preco_unidade'], 2, ',', '.');
                            $img   = htmlspecialchars($row['imagem_url']);
                            echo '<div class="product-card">';
                            if ($img) {
                                echo '<img src="' . $img . '" alt="' . $nome . '" class="product-image" loading="lazy">';
                            }
                            echo '<h3 class="product-name"><a href="produto.php?id_produto=' . $id . '">' . $nome . '</a></h3>';
                            echo '<p class="product-price">€' . $preco . '</p>';
                            echo '</div>';
                        }
                    } else {
                        echo "<p>Nenhum produto encontrado.</p>";
                    }
                } catch (PDOException $e) {
                    echo "<div class='alert alert-danger'>Erro ao carregar bestsellers.</div>";
                }
                // Fecha a conexão com a base de dados para libertar recursos
                $pdo = null;
                ?>
            </div>
        </div>
    </section>

    <?php
    // Inclui o rodapé da página, que contém informações de copyright, links úteis e scripts.
    include './footer.php';
    ?>

    <!-- JavaScript para controlar o slider de testemunhos -->
    <script>
        // Seleciona todos os elementos de slide e os pontos de navegação
        const slides = document.querySelectorAll('.testemunho-slide');
        const dots = document.querySelectorAll('.dot');
        let currentSlide = 0; // Variável para guardar o índice do slide atual

        // Função para mostrar um slide específico
        function showSlide(index) {
            // Percorre todos os slides e adiciona a classe 'active' apenas ao slide do índice desejado
            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === index);
                dots[i].classList.toggle('active', i === index); // Faz o mesmo para os pontos
            });
            currentSlide = index; // Atualiza o slide atual
        }

        // Adiciona um evento de clique a cada ponto para navegar para o slide correspondente
        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => showSlide(i));
        });

        // Opcional: Transição automática de slides a cada 7 segundos
        setInterval(() => {
            let next = (currentSlide + 1) % slides.length; // Calcula o próximo slide (volta ao início se chegar ao fim)
            showSlide(next);
        }, 7000);

        // Mostra o primeiro slide (índice 0) quando a página carrega
        showSlide(0);
    </script>

</body>

</html>