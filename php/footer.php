<?php


?>
    <!-- Secção de Newsletter -->
<section class="newsletter-section">
    <div class="newsletter-container">
        <h3>Subscreva à nossa Newsletter</h3>
        <p>Recebe novidades, promoções e dicas diretamente no teu email.</p>
        <form class="newsletter-form" action="newsletter_subscribe.php" method="post">
            <input type="email" name="email" placeholder="O teu email" required>
            <button type="submit">Subscrever</button>
        </form>
    </div>
</section>

    <footer class="footer">
        <div class="footer-cols-container">
            <!-- Coluna 1: Loja -->
            <div class="footer-col">
                <h3>Loja</h3>
                <ul class="footer-links">
                    <li><a href="loja.php">Todos os produtos</a></li>
                    <li><a href="fios.php">Fios</a></li>
                    <li><a href="acessorios.php">Acessórios</a></li>
                    <li><a href="padroes.php">Padrões</a></li>
                
                </ul>
            </div>

            <!-- Coluna 2: Blog -->
            <div class="footer-col">
                <h3>Blog</h3>
                <ul class="footer-links">
                    <li><a href="blog.php">Todos os artigos</a></li>
                    <li><a href="dicas.php">Dicas</a></li>
                    <li><a href="tutoriais.php">Tutoriais</a></li>
                    <li><a href="padroes_gratis.php">Padrões Gratuitos</a></li>
                </ul>
            </div>

            <!-- Coluna 3: Ajuda -->
            <div class="footer-col">
                <h3>Ajuda</h3>
                <ul class="footer-links">
                    <li><a href="contactos.php">Contactos</a></li>
                    <li><a href="faqs.php">FAQs</a></li>
                    <li><a href="../sitemap.xml">Mapa do Site</a></li>
                
            </div>
        </div>

         <div class="footer-social">
        <a href="https://www.facebook.com" target="_blank" class="social-icon" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="https://www.instagram.com" target="_blank" class="social-icon" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="https://www.tiktok.com" target="_blank" class="social-icon" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
    </div>

        <div class="footer-legal">
            <a href="politica_privacidade.php" class="legal-link">Política de Privacidade</a>
            <a href="termos_condicoes.php" class="legal-link">Termos e Condições</a>
        </div>

        <div class="footer-container">
            <p>&copy; <?php echo date("Y"); ?> Lãna. Todos os direitos reservados.</p>
        </div>
    </footer>

    <!-- Script para o menu dropdown -->
    <script>
        $(document).ready(function(){
            // Para os dropdowns de navegação
            $('.nav-dropdown').on('click', function(e) {
                // Previne que o link de nível superior navegue para uma nova página
                e.preventDefault();
                // Alterna a visibilidade do menu dropdown
                $(this).toggleClass('open');
            });

            // Para os dropdowns de utilizador e administrador
            $('.user-dropdown, .admin-dropdown').on('click', function(e) {
                e.stopPropagation(); // Evita que o evento de clique se propague para o documento
                // Fecha outros menus abertos
                $('.user-dropdown.open, .admin-dropdown.open').not(this).removeClass('open');
                $(this).toggleClass('open');
            });

            // Para o menu hamburguer
            $('.hamburger-menu').on('click', function() {
                $('.nav-menu').toggleClass('open');
            });

            // Fecha os menus dropdown quando se clica fora deles
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.user-dropdown, .admin-dropdown, .nav-dropdown').length) {
                    $('.user-dropdown.open, .admin-dropdown.open').removeClass('open');
                    $('.nav-dropdown.open').removeClass('open');
                }
            });
        });
    </script>
</body>
</html>


