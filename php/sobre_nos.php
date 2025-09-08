<?php include './header.php'; // Inclui o cabeçalho 
?>

<body>

    <main class="content-wrapper">
        <!-- Breadcrumb de navegação -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Início</a></li>
                <li class="breadcrumb-item active" aria-current="page">Sobre Nós</li>
            </ol>
        </nav>

        <div class="dashboard-container">

            <!-- Título da página -->
            <h2>Sobre Nós</h2>

            <div class="sobre-nos-text mb-4">
                <!-- Apresentação -->
                <p>
                    Bem-vindo à <strong>Lãna</strong>, a sua loja online dedicada ao mundo do tricô, crochê e macramé!
                </p>
                <p>
                    Somos apaixonados por fios, padrões e acessórios que inspiram criatividade e momentos de relaxamento.
                    A nossa missão é oferecer produtos de qualidade, ideias inovadoras e apoio à comunidade de artesãos,
                    desde iniciantes até profissionais.
                </p>
                <p>
                    Na Lãna, acreditamos que cada peça feita à mão conta uma história.
                    Por isso, selecionamos cuidadosamente os nossos produtos e criamos conteúdos
                    para ajudar todos a aprender e evoluir nas suas técnicas.
                </p>

                <!-- Equipa -->
                <p>
                    <strong>Equipa:</strong><br>
                    Maria Lobo &mdash; Fundadora e designer<br>
                    Equipa Lãna &mdash; Apoio ao cliente e criação de conteúdos
                </p>
                <p>
                    Obrigada por fazer parte da nossa comunidade!
                </p>

                <!-- Carrossel de imagens -->
                <div class="container index">
                    <h2>O que a equipa anda a fazer</h2>
                    <div id="sobreNosCarousel" class="carousel slide mb-4" data-ride="carousel">

                        <!-- Indicadores -->
                        <ol class="carousel-indicators">
                            <li data-target="#sobreNosCarousel" data-slide-to="0" class="active"></li>
                            <li data-target="#sobreNosCarousel" data-slide-to="1"></li>
                            <li data-target="#sobreNosCarousel" data-slide-to="2"></li>
                        </ol>

                        <!-- Imagens -->
                        <div class="carousel-inner rounded shadow">
                            <div class="carousel-item active">
                                <img src="../imgs/carrossel/camisola_cinzenta.png" class="d-block w-100" alt="Pessoa com camisola cinzenta e com as mãos ao peito.">
                            </div>
                            <div class="carousel-item">
                                <img src="../imgs/carrossel/gato_laranja.jpg" class="d-block w-100" alt="Gato laranja ao lado de lã laranja e rosa">
                            </div>
                            <div class="carousel-item">
                                <img src="../imgs/carrossel/morangos_limoes.jpeg" class="d-block w-100" alt="Casacos de lã com padrão de limões e de morangos">
                            </div>
                        </div>

                        <!-- Controlo anterior/próximo -->
                        <a class="carousel-control-prev" href="#sobreNosCarousel" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Anterior</span>
                        </a>
                        <a class="carousel-control-next" href="#sobreNosCarousel" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Seguinte</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Botões de navegação -->
            <a href="blog.php" class="btn hero-button">Visitar o Blog</a>
            <a href="loja.php" class="btn ml-2 hero-botao">Ver Produtos</a>
        </div>
    </main>

    <?php include './footer.php'; // Inclui o rodapé 
    ?>
</body>

</html>