<?php include './header.php'; // Inclui o cabeçalho da página 
?>

<body>

    <main class="content-wrapper">
        <!-- Breadcrumb de navegação -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Início</a></li>
                <li class="breadcrumb-item active" aria-current="page">FAQs</li>
            </ol>
        </nav>

        <div class="dashboard-container">
            <h2>Perguntas Frequentes</h2>

            <!-- Início do acordeão de perguntas -->
            <div class="accordion" id="faqsAccordion">

                <!-- FAQ 1 -->
                <div class="card">
                    <div class="card-header" id="faq1">
                        <h5 class="mb-0">
                            <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                Como posso fazer uma encomenda?
                            </button>
                        </h5>
                    </div>
                    <div id="collapse1" class="collapse show" aria-labelledby="faq1" data-parent="#faqsAccordion">
                        <div class="card-body">
                            Basta adicionar os produtos ao carrinho, preencher os dados de envio e finalizar a compra. Receberá um e-mail de confirmação.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="card">
                    <div class="card-header" id="faq2">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                Quais são os métodos de pagamento disponíveis?
                            </button>
                        </h5>
                    </div>
                    <div id="collapse2" class="collapse" aria-labelledby="faq2" data-parent="#faqsAccordion">
                        <div class="card-body">
                            Aceitamos pagamento por cartão de crédito, MB WAY e transferência bancária.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="card">
                    <div class="card-header" id="faq3">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                Quanto tempo demora a entrega?
                            </button>
                        </h5>
                    </div>
                    <div id="collapse3" class="collapse" aria-labelledby="faq3" data-parent="#faqsAccordion">
                        <div class="card-body">
                            As encomendas são enviadas em até 2 dias úteis e entregues normalmente em 1 a 3 dias úteis.
                        </div>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="card">
                    <div class="card-header" id="faq4">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                Como posso aceder aos padrões digitais?
                            </button>
                        </h5>
                    </div>
                    <div id="collapse4" class="collapse" aria-labelledby="faq4" data-parent="#faqsAccordion">
                        <div class="card-body">
                            Após a compra, os padrões digitais ficam disponíveis para download na sua área de cliente.
                        </div>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="card">
                    <div class="card-header" id="faq5">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                Posso devolver ou trocar produtos?
                            </button>
                        </h5>
                    </div>
                    <div id="collapse5" class="collapse" aria-labelledby="faq5" data-parent="#faqsAccordion">
                        <div class="card-body">
                            Sim, aceitamos devoluções e trocas até 14 dias após a receção, desde que os produtos estejam em perfeito estado.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <?php include './footer.php'; // Inclui rodapé 
    ?>

    <!-- Scripts do Bootstrap para funcionamento do acordeão -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>