<?php include './header.php'; // Inclui o cabeçalho ?>
<body>
    <main class="content-wrapper">
        <!-- Breadcrumb de navegação -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Início</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contactos</li>
            </ol>
        </nav>

        <div class="dashboard-container">
            <h2>Contactos</h2>

            <!-- Linha com mapa e dados de contacto -->
            <div class="row align-items-start mb-4">
                <div class="col-md-6 mb-3">
                    <!-- Mapa incorporado -->
                    <iframe
                        src="https://www.google.com/maps?q=Rua+das+Artes,+123,+Porto&output=embed"
                        width="100%" height="300" style="border:0; border-radius:1rem;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <div class="col-md-6">
                    <!-- Lista de contactos -->
                    <ul class="list-unstyled">
                        <li><strong>Email:</strong> <a href="mailto:apoio@lana.pt">apoio@lana.pt</a></li>
                        <li><strong>Telefone:</strong> <a href="tel:+351912345678">+351 912 345 678</a></li>
                        <li><strong>Morada:</strong> Rua das Artes, 123, 4000-000 Porto</li>
                    </ul>
                </div>
            </div>

            <!-- Formulário de contacto -->
            <h4>Envie-nos uma mensagem</h4>
            <form id="contactForm" method="post" action="#">
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" class="form-control" id="nome" name="nome" required>
                </div>
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="mensagem">Mensagem</label>
                    <textarea class="form-control" id="mensagem" name="mensagem" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn hero-button">Enviar</button>
            </form>

            <!-- Validação simples do formulário -->
            <script>
                document.getElementById('contactForm').addEventListener('submit', function(e) {
                    e.preventDefault(); // Impede envio padrão
                    const nome = document.getElementById('nome').value.trim();
                    const email = document.getElementById('email').value.trim();
                    const mensagem = document.getElementById('mensagem').value.trim();
                    if (nome && email && mensagem) {
                        alert('Mensagem enviada com sucesso!');
                        this.reset(); // Limpa campos
                    } else {
                        alert('Por favor, preencha todos os campos.');
                    }
                });
            </script>
        </div>
    </main>

    <?php include './footer.php'; // Inclui o rodapé ?>
</body>
</html>