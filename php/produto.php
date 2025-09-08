<?php
// Inclui o cabeçalho da página (menu, CSS, etc.)
include './header.php';
// Inclui o ficheiro de conexão à base de dados, que disponibiliza a variável $pdo
require_once 'db_connect.php';

// --- BUSCAR DADOS DO PRODUTO ---

// Obtém o ID do produto da URL (ex: produto.php?id_produto=5).
// Converte para inteiro para segurança e define 0 como padrão se não for fornecido.
$id_produto = isset($_GET['id_produto']) ? (int) $_GET['id_produto'] : 0;

try {
    // Prepara uma consulta SQL para selecionar todos os dados do produto com o ID correspondente.
    // Usar um statement preparado (com :id) previne injeção de SQL.
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id_produto = :id LIMIT 1");
    // Executa a consulta, substituindo o placeholder :id pelo valor da variável $id_produto.
    $stmt->execute([':id' => $id_produto]);
    // Obtém os dados do produto como um array associativo. Se não encontrar, $produto será `false`.
    $produto = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Em caso de erro na base de dados, exibe uma mensagem de erro e termina o script.
    echo '<div class="container"><p>Erro na pesquisa do produto.</p></div>';
    include './footer.php';
    exit;
}

// --- EXIBIÇÃO DA PÁGINA ---

// Verifica se a variável $produto contém dados (ou seja, se o produto foi encontrado).
if ($produto):
?>
    <main class="content-wrapper">
        <section class="produto-section">
            <div class="container">
                <!-- Breadcrumb para navegação, mostrando o caminho até ao produto. -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="loja.php">Todos os produtos</a></li>
                        <?php // Bloco condicional para mostrar a categoria, se existir nos dados do produto.
                        if (!empty($produto['categoria_nome']) && !empty($produto['categoria_url'])): ?>
                            <li class="breadcrumb-item">
                                <a href="<?= htmlspecialchars($produto['categoria_url']) ?>">
                                    <?= htmlspecialchars($produto['categoria_nome']) ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?= htmlspecialchars($produto['nome']) // Exibe o nome do produto. 
                            ?>
                        </li>
                    </ol>
                </nav>

                <div class="row align-items-start">
                    <!-- Coluna da imagem do produto -->
                    <div class="col-md-6 imagem-cores">
                        <img src="<?= htmlspecialchars($produto['imagem_url']) ?>"
                            alt="<?= htmlspecialchars($produto['nome']) ?>"
                            class="img-fluid">
                    </div>
                    <!-- Coluna dos detalhes e ações de compra -->
                    <div class="col-md-6 detalhes">
                        <h1><?= htmlspecialchars($produto['nome']) ?></h1>

                        <!-- Botão para adicionar à wishlist -->
                        <div class="wishlist">
                            <a href="adicionar_wishlist.php?id_produto=<?= $produto['id_produto'] ?>"
                                class="btn btn-outline-danger btn-sm">
                                <i class="fa-regular fa-heart"></i> Adicionar à wishlist
                            </a>
                        </div>

                        <!-- Preço do produto, formatado para duas casas decimais -->
                        <div class="preco">
                            €<?= number_format((float)$produto['preco_unidade'], 2, ',', '.') ?>
                        </div>
                        <div class="iva">IVA incluído.</div>

                        <!-- Formulário para adicionar o produto ao carrinho -->
                        <form id="form-carrinho" action="adicionar_carrinho.php" method="post">
                            <input type="hidden" name="id_produto" value="<?= $produto['id_produto'] ?>">
                            <div class="quantidade">
                                <label for="quantidade">Quantidade</label><br>
                                <div class="input-group">
                                    <!-- Botão para diminuir a quantidade -->
                                    <div class="input-group-prepend">
                                        <button type="button" class="btn btn-light btn-sm"
                                            onclick="var q=document.getElementById('quantidade');if(q.value>1)q.value--;">-</button>
                                    </div>
                                    <!-- Campo numérico para a quantidade -->
                                    <input type="number" name="quantidade" id="quantidade" value="1" min="1" class="form-control form-control-sm">
                                    <!-- Botão para aumentar a quantidade -->
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-light btn-sm"
                                            onclick="var q=document.getElementById('quantidade');q.value++;">+</button>
                                    </div>
                                </div>
                            </div>
                            <!-- Link que funciona como botão para adicionar ao carrinho. -->
                            <!-- NOTA: Este link envia os dados via GET, não submete o formulário via POST. -->
                            <a href="adicionar_carrinho.php?id_produto=<?= $produto['id_produto'] ?>&quantidade="
                                class="btn btn-success btn-block"
                                onclick="this.href+=''+document.getElementById('quantidade').value;">
                                Adicionar ao Carrinho
                            </a>
                        </form>
                    </div>
                </div>

                <!-- Linha para a descrição detalhada do produto -->
                <div class="row descricao-row">
                    <div class="col-12">
                        <h3>Descrição</h3>
                        <div class="descricao">
                            <?php // nl2br() converte quebras de linha (\n) em tags <br>, preservando a formatação do texto. 
                            ?>
                            <?= nl2br(htmlspecialchars($produto['descricao'])) ?>
                        </div>

                        <?php // Os blocos seguintes verificam se os detalhes existem antes de os mostrar. 
                        ?>
                        <?php if (!empty($produto['composicao'])): ?>
                            <div><strong>Composição:</strong> <?= htmlspecialchars($produto['composicao']) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($produto['metros'])): ?>
                            <div><strong>Metros:</strong> <?= htmlspecialchars($produto['metros']) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($produto['peso'])): ?>
                            <div><strong>Peso:</strong> <?= htmlspecialchars($produto['peso']) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($produto['agulhas_tricot'])): ?>
                            <div><strong>Agulhas Tricot:</strong> <?= htmlspecialchars($produto['agulhas_tricot']) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($produto['agulhas_crochet'])): ?>
                            <div><strong>Agulhas Crochet:</strong> <?= htmlspecialchars($produto['agulhas_crochet']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php
else:
    // Se $produto for `false`, mostra uma mensagem a dizer que o produto não foi encontrado.
    echo '<div class="container"><p>Produto não encontrado.</p></div>';
endif;

// Inclui o rodapé da página.
include './footer.php';?>