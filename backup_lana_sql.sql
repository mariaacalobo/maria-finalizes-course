-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Tempo de geração: 27-Ago-2025 às 16:40
-- Versão do servidor: 8.0.42
-- versão do PHP: 8.2.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de dados: `lanashop`
--
CREATE DATABASE IF NOT EXISTS `lanashop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `lanashop`;

-- ELIMINAR TABELAS NA ORDEM CORRETA PARA EVITAR ERROS DE CHAVE ESTRANGEIRA
--
DROP TABLE IF EXISTS `encomenda_produtos`;
DROP TABLE IF EXISTS `carrinho`;
DROP TABLE IF EXISTS `wishlist`;
DROP TABLE IF EXISTS `encomendas`;
DROP TABLE IF EXISTS `produtos`;
DROP TABLE IF EXISTS `utilizadores`;
DROP TABLE IF EXISTS `artigos_blog`;
DROP TABLE IF EXISTS `categorias`;

-- --------------------------------------------------------

--
-- Estrutura da tabela `artigos_blog`
--

DROP TABLE IF EXISTS `artigos_blog`;
CREATE TABLE `artigos_blog` (
  `id` int NOT NULL,
  `titulo` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `resumo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `conteudo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `imagem` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `data_publicacao` date NOT NULL,
  `autor` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `categoria` enum('dicas','tutoriais','padrões') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'dicas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `artigos_blog`
--

INSERT INTO `artigos_blog` (`id`, `titulo`, `resumo`, `conteudo`, `imagem`, `data_publicacao`, `autor`, `categoria`) VALUES
(1, 'Como escolher a lã ideal para o seu projeto', 'Descubra dicas essenciais para selecionar o tipo de lã perfeito para tricô, crochê ou macramé.', 'A escolha da lã influencia diretamente o resultado do seu trabalho. Considere a textura, espessura e composição do fio. Experimente diferentes tipos para encontrar o que melhor se adapta ao seu projeto.', '../imgs/blog/lana_ideal.jpg', '2025-08-10', 'Maria Lobo', 'dicas'),
(2, 'Tutorial: Como fazer um cachecol simples em tricô', 'Aprenda passo a passo a criar um cachecol básico, ideal para iniciantes.', 'Para começar, escolha uma lã macia e agulhas de tamanho médio. Monte 30 pontos e tricote em ponto meia até atingir o comprimento desejado. Finalize arrematando os pontos e escondendo as pontas.', '../imgs/blog/cachecol_tutorial.jpg', '2025-08-15', 'Equipa Lãna', 'tutoriais'),
(3, 'Padrão gratuito: Almofada em crochê', 'Veja aqui o padrão completo para criar uma almofada decorativa em crochê.', 'Este padrão utiliza pontos básicos de crochê e é perfeito para decorar a sua casa. Siga o gráfico e as instruções para montar e unir as partes da almofada.', '../imgs/blog/almofada_padrao.jpg', '2025-08-20', 'Maria Lobo', 'padrões'),
(4, 'Padrão gratuito: Tapete em crochê', 'Aprenda a criar um tapete decorativo para a sua casa com este padrão simples e moderno.', 'Este padrão utiliza pontos básicos de crochê e é perfeito para quem quer decorar a sala ou o quarto. Siga as instruções e personalize as cores ao seu gosto.', '../imgs/blog/tapete_croche.jpg', '2025-08-25', 'Maria Lobo', 'padrões'),
(5, 'Tutorial: Como tricotar um gorro fácil', 'Veja como tricotar um gorro confortável e estiloso, ideal para o inverno.', 'Escolha uma lã macia, monte 40 pontos e tricote em ponto meia. Siga o passo a passo para fechar o gorro e adicionar um pompom.', '../imgs/blog/gorro_tricot.jpg', '2025-08-22', 'Equipa Lãna', 'tutoriais'),
(6, 'Dicas para guardar e organizar os seus fios', 'Descubra formas práticas de manter os seus fios organizados e livres de nós.', 'Utilize caixas transparentes, etiquetas e enroladores para separar os fios por cor e tipo. Assim, o seu espaço de trabalho fica mais funcional e bonito.', '../imgs/blog/organizacao_fios.jpg', '2025-08-18', 'Maria Lobo', 'dicas'),
(7, 'Padrão gratuito: Bolsa em crochê', 'Faça uma bolsa prática e estilosa com este padrão simples.', 'Este padrão ensina a criar uma bolsa em crochê com pontos básicos e acabamento reforçado.', '../imgs/blog/bolsa_croche.jpg', '2025-08-26', 'Maria Lobo', 'padrões'),
(11, 'Tutorial: Crochê para iniciantes', 'Descubra os pontos básicos do crochê e faça o seu primeiro projeto.', 'Ideal para quem está a começar, este tutorial cobre os pontos essenciais do crochê.', '../imgs/blog/croche_iniciantes.jpg', '2025-08-23', 'Equipa Lãna', 'tutoriais'),
(13, 'Dicas para escolher agulhas', 'Saiba como escolher as agulhas certas para cada tipo de fio.', 'Veja as diferenças entre agulhas de bambu, metal e plástico e escolha a melhor para o seu projeto.', '../imgs/blog/agulhas.jpg', '2025-08-28', 'Maria Lobo', 'dicas');

-- --------------------------------------------------------

--
-- Estrutura da tabela `carrinho`
--

DROP TABLE IF EXISTS `carrinho`;
CREATE TABLE `carrinho` (
  `id` int NOT NULL,
  `id_utilizador` int NOT NULL,
  `id_produto` int NOT NULL,
  `quantidade` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `carrinho`
--

INSERT INTO `carrinho` (`id`, `id_utilizador`, `id_produto`, `quantidade`) VALUES
(14, 4, 17, 1),
(15, 4, 12, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `categorias`
--

DROP TABLE IF EXISTS `categorias`;
CREATE TABLE `categorias` (
  `id_categoria` int NOT NULL,
  `nome_categoria` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nome_categoria`) VALUES
(2, 'Acessórios'),
(1, 'Fios'),
(3, 'Padrões');

-- --------------------------------------------------------

--
-- Estrutura da tabela `encomendas`
--

DROP TABLE IF EXISTS `encomendas`;
CREATE TABLE `encomendas` (
  `id_encomenda` int NOT NULL,
  `id_utilizador` int NOT NULL,
  `data_encomenda` datetime NOT NULL,
  `preco_total` decimal(10,2) NOT NULL,
  `estado` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'Pendente',
  `forma_pagamento` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `encomendas`
--

INSERT INTO `encomendas` (`id_encomenda`, `id_utilizador`, `data_encomenda`, `preco_total`, `estado`, `forma_pagamento`) VALUES
(2, 4, '2025-08-27 00:00:00', 25.00, 'Pendente', 'Multibanco'),
(3, 4, '2025-08-27 00:00:00', 4.50, 'Pendente', 'Multibanco');

-- --------------------------------------------------------

--
-- Estrutura da tabela `encomenda_produtos`
--

DROP TABLE IF EXISTS `encomenda_produtos`;
CREATE TABLE `encomenda_produtos` (
  `id_encomenda_produto` int NOT NULL,
  `id_produto` int NOT NULL,
  `id_encomenda` int NOT NULL,
  `quantidade` int NOT NULL,
  `preco_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `encomenda_produtos`
--

INSERT INTO `encomenda_produtos` (`id_encomenda_produto`, `id_produto`, `id_encomenda`, `quantidade`, `preco_unitario`) VALUES
(31, 11, 2, 1, 25.00),
(32, 2, 3, 1, 4.50);

-- --------------------------------------------------------

--
-- Estrutura da tabela `produtos`
--

DROP TABLE IF EXISTS `produtos`;
CREATE TABLE `produtos` (
  `id_produto` int NOT NULL,
  `nome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `descricao` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `preco_unidade` decimal(10,2) NOT NULL,
  `tipo` enum('fios','acessorios','padroes') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `quantidade_total` int DEFAULT '0',
  `imagem_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `composicao` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `metros` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `peso` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `agulhas_tricot` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `agulhas_crochet` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ficheiro_download` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `vendas` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `produtos`
--

INSERT INTO `produtos` (`id_produto`, `nome`, `descricao`, `preco_unidade`, `tipo`, `quantidade_total`, `imagem_url`, `composicao`, `metros`, `peso`, `agulhas_tricot`, `agulhas_crochet`, `ficheiro_download`, `vendas`) VALUES
(1, 'Drops Alpaca', 'O DROPS Alpaca é um magnífico fio fiado com 3 cabos de 100% alpaca superfine, com uma torção suplementar para dar uma textura durável. A alpaca não é tratada, o que significa que foi apenas lavada e que não foi submetida a um tratamento químico antes de ser tingida. Isto realça as melhores qualidades das fibras e, ao mesmo tempo, proporciona uma melhor forma e qualidade na textura.\n\nO DROPS Alpaca está disponível numa vasta gama de cores e de modelos na colecção DROPS. As peças feitas com este fio são leves e confortáveis, super suaves em contacto directo com a pele e têm um bonito brilho característico.\n\nPor favor, tenha em atenção de que as cores podem apresentar variações de um lote para outro, assim como entre monitores. ', 5.99, 'fios', 224, '../imgs/fios/drops_alpaca.jpg', '100% Alpaca', '167m', '50g', '3mm', '3,5mm', NULL, 200),
(2, 'Drops Karisma', 'O DROPS Karisma é um fio \"sport\" em lã, com 4 cabos e tratamento superwash, o que faz com que seja lavável à máquina e perfeito para usar no dia-a-dia, o DROPS Karisma proporciona uma grande estabilidade quanto á forma das peças, e, além do mais, é macio e confortável em contacto com a pele.\n\nSuave e confortável em contacto com a pele, o DROPS Karisma é um dos nossos fios mais populares da nossa gama de fios clássicos em lã, desde que foi apresentado nos anos 80 e é sustentado por uma extensa variedade de modelos gratuitos.\n\nEste fio é certificado pela Oeko-Tex® (número de certificado 25.3.0110), Standard 100, Classe I pela INNOVATEXT TEXTILE ENGINEERING AND TESTING, HUNGARY. Isso significa que foi testado e que é totalmente isento de substâncias perigosas e é considerado seguro tanto para os humanos como a nível ecológico. A Classe I é o nível de certificação mais elevado e significa que o fio é adequado para artigos de bebés (idades 0-3 anos).\n\n Por favor, tenha em atenção de que as cores apresentadas podem variar de um monitor para o outro. Do mesmo modo, os matizes podem variar ligeiramente de um lote de tingimento para outro.', 4.50, 'fios', 213, '../imgs/fios/drops_karisma.jpg', '100% Lã', '100m', '50g', '4mm', '4mm', NULL, 140),
(3, 'Drops Paris', 'O DROPS Paris é um fio fiado a partir de numerosas fibras finas em 100% algodão - uma fibra que deixa a pele respirar e tem um grande poder de absorção, o que faz com que as peças feitas por este fio sejam frescas e, no entanto quentes, consoante a temperatura ambiente.\n\nCom um toque suave e uma textura delicadamente rústica, este fio está disponível em dois tipos diferentes; o DROPS Paris uni colour, feito de algodão 100% penteado e o DROPS Paris recycled denim, feito de algodão 100% reciclado.\n\nEm ambos os casos, é um fio que se tricota fácil e rapidamente e é uma excelente escolha para principiantes e para projectos de decoração tal como pegas, panos de cozinha, toalhas e babetes para bebés. É particularmente recomendado para peles sensíveis porque o fio não arranha nem irrita a pele.\n\n\nPor favor, tenha em atenção de que as cores podem apresentar variações de um lote para outro, assim como entre monitores. ', 1.25, 'fios', 298, '../imgs/fios/drops_paris.jpg', '100% Algodão', '75m', '50g', '5mm', '5mm', NULL, 500),
(4, 'Drops Fabel', 'Resistente como só um fio para meias o pode ser, o O DROPS Fabel é um fio de 4 cabos com tratamento superwash, o que significa que é de fácil manutenção e pode ser lavado á máquina. Comparado com os fios normais para meias, o DROPS Fabel é fiado numa qualidade de lã mais macia, o que o torna um fio fantástico para o ano todo, perfeito para muitos mais projectos que simples meias – experimente usá-lo para roupa de criança !\n\nTanto as cores matizadas como as cores sólidas do DROPS Fabel são produzidas por um método chamado \"tingimento fantasia\" que difere de outros métodos em que cada lote de tingimento tem pequenas variações tanto no estampado como nas nuances. Não se trata de um erro mas, apenas, de uma das características deste fio.\n\nEste fio é certificado pela Oeko-Tex® (número de certificado 25.3.0110), Standard 100, Classe I pela INNOVATEXT TEXTILE ENGINEERING AND TESTING, HUNGARY. Isso significa que foi testado e que é totalmente isento de substâncias perigosas e é considerado seguro tanto para os humanos como a nível ecológico. A Classe I é o nível de certificação mais elevado e significa que o fio é adequado para artigos de bebés (idades 0-3 anos).\n\nPor favor, tenha em atenção de que as cores podem apresentar variações de um lote para outro, assim como entre monitores. ', 6.20, 'fios', 234, '../imgs/fios/drops_fabel.jpg', '75% Lã, 25% Poliamida', '205m', '50g', '3mm', '3mm', NULL, 101),
(10, 'Agulhas de Tricô', 'Leve o seu tricô para todo o lado com este bonito conjunto de agulhas circulares intercambiáveis em latão e metal cromado. Apresentado numa encantadora bolsa transparente com fecho de correr, este conjunto inclui 8 pares de pontas de agulhas circulares nos tamanhos 3.5, 4.0, 4.5, 5.0, 5.5, 6.0, 7.0 e 8 mm mais 4 cabos conectores com 60, 80 (x2) e 100 cm com ponteiras, chaves e instruções.', 34.00, 'acessorios', 23, '../imgs/acessorios/drops_tricot_needle_1.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 302),
(11, 'Agulhas de Crochê', 'Cada conjunto contém 9 agulhas de croché de alumínio com pegas em plástico, nos tamanho 2.0, 2.5, 3.0, 3.5, 4.0, 4.5, 5.0, 5.5 e 6.0 mm, embaladas num estojo em napa fluorescente rosa com abas frontais transparentes em vinil.', 25.00, 'acessorios', 45, '../imgs/acessorios/drops_crochet_needle_1.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 202),
(12, 'Marcadores de Ponto ', 'Conjuntos de 30 marcadores cadeado em verde e roxo', 1.70, 'acessorios', 400, '../imgs/acessorios/drops_stitch_marker.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 50),
(13, 'Contador de Carreiras ', 'Use-os com agulhas direitas, circulares ou de pontas duplas até ao tamanho 6.5 mm. Cada conjunto inclui 2 peças em tamanhos diferentes.', 3.00, 'acessorios', 100, '../imgs/acessorios/contador_carreiras.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 25),
(14, 'Agulhas de Tapeçaria', 'Agulha para tapeçaria em plástico com ponta redonda.', 0.20, 'acessorios', 600, '../imgs/acessorios/plastic_needles.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 200),
(15, 'Estojo Agulhas', ' Proteja e organize as suas agulhas de tricô circulares neste prático estojo com fecho de correr de plástico preto. Este estojo é confeccionado em lona reciclada da Katia Fabrics, um tecido macio e resistente, por costureiras de Barcelona. Guarde até 14 pares de agulhas circulares de tricô Katia, de 2 a 15 mm, dentro e use o bolso externo para carregar os cabos intercambiáveis, marcadores de pontos, travas de agulha e outras pequenas coisas para tricotar em qualquer lugar. Uma etiqueta decorativa de algodão confere ao design uma vibe 100% Katia. Tamanho: 15 fechados / 30 abertos x 22 x 1,5 cm.\n\nNão inclui agulhas de crochê/tricô.', 34.00, 'acessorios', 20, '../imgs/acessorios/katia_estojo_1.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 42),
(16, 'Camisola de Malha', 'Uma camisola confortável e versátil, feita em malha, perfeita para os dias frios. Um projeto ideal para quem procura praticidade e aconchego.', 8.00, 'padroes', 999998, '../imgs/padroes/knit_sweater.jpg', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1ns1NReL9XNQedkfoF3z7LPmtKxrhijF1/view?usp=sharing', 10),
(17, 'Cachecol de Malha', 'Cachecol simples e elegante em malha, ótimo para iniciantes no tricot. Um acessório essencial para aquecer o pescoço com estilo.', 1.50, 'padroes', 999996, '../imgs/padroes/knit_scarf.jpg', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1ns1NReL9XNQedkfoF3z7LPmtKxrhijF1/view?usp=sharing', 63),
(18, 'Manta em Crochê', 'Manta colorida em crochê com padrão aos quadrados, combinando beleza e aconchego. Um projeto encantador para decorar e aquecer a casa.', 10.00, 'padroes', 999999, '../imgs/padroes/crochet_blanket.jpg', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1ns1NReL9XNQedkfoF3z7LPmtKxrhijF1/view?usp=sharing', 30),
(19, 'Meias de Malha', 'Meias tricotadas à mão, macias e quentinhas. Um desafio criativo para quem gosta de trabalhar peças pequenas e detalhadas.', 3.25, 'padroes', 999999, '../imgs/padroes/knit_socks.jpg', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1ns1NReL9XNQedkfoF3z7LPmtKxrhijF1/view?usp=sharing', 15),
(20, 'Conjunto gorro, meias, urso e manta', 'Um conjunto completo para bebé, que inclui gorro, meias, ursinho e manta. Uma proposta carinhosa e prática para oferecer como presente.', 45.00, 'padroes', 999999, '../imgs/padroes/knit_beanie.jpg', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1ns1NReL9XNQedkfoF3z7LPmtKxrhijF1/view?usp=sharing', 5),
(21, 'Casaco em crochê', 'Casaco feito em crochê com padrão geométrico, ideal para dar um toque artesanal e único ao guarda-roupa.', 10.00, 'padroes', 999999, '../imgs/padroes/crochet_cardigan.jpg', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1ns1NReL9XNQedkfoF3z7LPmtKxrhijF1/view?usp=sharing', 100),
(22, 'Drops Lima', 'O DROPS Lima é um fio sport composto por 4 fios, feito numa combinação de 65% lã e de 35% alpaca superfine e as suas fibras não são tratadas, o que significa que a lã foi apenas lavada e que não foi submetida a qualquer processo químico antes de ser tingida. Isto realça as propriedades naturais das fibras e, ao mesmo tempo, confere uma melhor forma e qualidade na sua textura.\n\nO DROPS Lima é ideal para as peças usadas ao ar livre, tal como os clássicos pulôveres de motivos noruegueses ou os pulôveres desportivos, que, em geral, são tricotados numa tensão apertada para uma melhor estabilidade e duração da peça. Esta qualidade de fio, resistente e durável está associada às agradáveis e confortáveis propriedades da alpaca. Um fio sport com um toque de luxo!\n\nPor favor, tenha em atenção de que as cores podem apresentar variações de um lote para outro, assim como entre monitores. ', 3.20, 'fios', 219, '../imgs/fios/drops_lima.jpg', '66% Lã, 35% Alpaca', '100m', '50g', '4mm', '4mm', NULL, 650),
(23, 'Drops Kid Silk', 'Luxuoso numa combinação exclusiva de 75% mohair super kid e de 25% seda de amoreira, o DROPS Kid-Silk é um fio leve como uma pluma e irá conferir um aspecto sofisticado às peças, quer seja tricotado sozinho ou com outros fios\n\nIdeal para peças pequenos tais como xailes, capas para ombros e tops femininos, o DROPS Kid-Silk está disponível numa paleta de cores, e é vasto o nosso fio mais popular para combinações de fios!\n\nPor favor, tenha em atenção que os núcleos podem apresentar variações de um lote para outro, assim como entre monitores. ', 3.55, 'fios', 223, '../imgs/fios/drops_silk.png', '75% Mohair', '210m', '25g', '3,5mm', '3,5mm', NULL, 501),
(25, 'Drops Soft Tweed', 'O DROPS Soft Tweed é, tal como o seu nome indica, um fio tweed suave, feito a partir de uma combinação de lã merino, alpaca superfine e viscose. A torção deste fio é feita com o cardar juntamente estas fibras com pequenos \"botões de tweed\" feltrados, que adicionam pontos de cor para definir o aspecto desta qualidade.  Rústico mas elegante, este fio é fácil de se tricotar e proporciona pontos regulares. Escolha por excelência para modelos com pontos texturados ou para peças como coletes, pulôveres e casacos, o DROPS Soft Tweed é um fio que equivale na perfeição a modelos criados para o DROPS Karisma, o DROPS Lima e o DROPS Merino Extra Fine (Grupo de Fios B).  Este fio é certificado pela Oeko-Tex® (número de certificado 24CX00064), Standard 100, Classe II pela CENTRO TESSILE COTONIERO E. Isso significa que foi testado e que é totalmente isento de substâncias perigosas e é considerado seguro tanto para os humanos como a nível ecológico. A Classe II significa que o fio é adequado para estar em contacto directo com a pele em grandes extensões de tecido, tais como blusas, camisas, colchões, etc.  Por favor, tenha em atenção de que as cores podem apresentar variações de um lote para outro, assim como entre monitores.', 3.35, 'fios', 595, '../imgs/fios/drops_tweed.jpg', '50% Lã, 25% Alpaca, 25% Viscose', '130m', '50g', '4mm', '4mm', '', 0),
(26, 'Drops Alpaca Bouclé', 'O DROPS Alpaca Bouclé é um fio fantasia fabuloso fiado com 2 fios de alpace superfine e de poliamida, o que contribui para a solidez do fio, . As suas fibras naturais não são tratadas, o que significa que foram apenas lavadas e que não foram submetidas a qualquer processo químico antes de serem tingidas. Isto realça as propriedades naturais das fibras e, ao mesmo tempo, confere uma melhor forma e qualidade na sua textura.  « Bouclé » é uma palavra francesa que se refere ao número de pequenos \"caracóis\" em pura alpaca que confere à lã a sua textura tão característica e que realça a suavidade das fibras. As peças feitas com o DROPS Alpaca Bouclé são leves e muito fofas,  Este fio é certificado pela Oeko-Tex® (número de certificado 23.HPE.36896), Standard 100, Classe II pela Hohenstein Institute. Isso significa que foi testado e que é totalmente isento de substâncias perigosas e é considerado seguro tanto para os humanos como a nível ecológico. A Classe II significa que o fio é adequado para estar em contacto directo com a pele em grandes extensões de tecido, tais como blusas, camisas, colchões, etc.  Por favor, tenha em atenção de que as cores podem apresentar variações de um lote para outro, assim como entre monitores.', 3.85, 'fios', 500, '../imgs/fios/drops_boucle.jpg', '80% Alpaca, 15% Lã, 5% Poliamida', '140m', '50g', '5mm', '5mm', '', 0),
(37, 'Tesoura de bordar', 'Tesouras de bordado \"Cegonha\" da Prym banhadas a ouro para artesanato sofisticado. Têm um ponto muito fino e uma moagem de lâmina meticulosa, o que torna possível cortar com precisão milimétrica fios e ranhuras em tecidos.  Um clássico absoluto, estas tesouras são populares particularmente pelo seu design encantador em forma de cegonha.', 13.20, 'acessorios', 50, '../imgs/acessorios/tesoura.jpg', 'Aço', '', '', '', '', '', 0),
(38, 'Agulhas duas pontas', 'Um conjunto de agulhas de pontas duplas curtas (15 cm) feitas de latão oco com uma camada de níquel, que contém 5 agulhas em cada um dos seguintes tamanhos: 2.0, 2.5, 3.25 e 4.0 mm.', 20.00, 'acessorios', 60, '../imgs/acessorios/agulhas_duas_pontas.jpg', 'Latão e Níquel', '', '', '', '', '', 0),
(39, 'Peluches de Coelhos em Crochet', 'Coelhinhos em crochê cheios de charme e personalidade, perfeitos como brinquedos ou peças decorativas.', 30.00, 'padroes', 999999999, '../imgs/padroes/coelhos_crochet.jpg', '', '', '', '', '', 'https://drive.google.com/file/d/1ns1NReL9XNQedkfoF3z7LPmtKxrhijF1/view?usp=sharing', 0),
(40, 'Tapete de Elefante em Crochê', 'Tapete divertido em formato de elefante, feito em crochê, ideal para o quarto das crianças ou para dar um toque original à decoração.', 20.00, 'padroes', 999999999, '../imgs/padroes/tapete_elefante.jpg', '', '', '', '', '', 'https://drive.google.com/file/d/1ns1NReL9XNQedkfoF3z7LPmtKxrhijF1/view?usp=sharing', 0);

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizadores`
--

DROP TABLE IF EXISTS `utilizadores`;
CREATE TABLE `utilizadores` (
  `id_utilizador` int NOT NULL,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nome_completo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `morada` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `data_nascimento` date DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `telefone` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `user_type` enum('normal','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'normal',
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `utilizadores`
--

INSERT INTO `utilizadores` (`id_utilizador`, `username`, `nome_completo`, `morada`, `data_nascimento`, `email`, `telefone`, `password`, `user_type`, `is_active`) VALUES
(2, 'testemaria', 'Teste Maria', 'Rua das Couves nº2', '1995-09-12', 'sehunakgae@gmail.com', NULL, '$2y$10$rz6VTCz9yfqvmmdjb82mgeTEo8mA/sloqWWsBSXWcDY7RBZIJQwZq', 'normal', 1),
(4, 'mariaacalobo@gmail.com', 'Maria Lobo', 'Rua das Couves nº4', '1995-09-12', 'mariaacalobo@gmail.com', '910000000', '$2y$10$M2tNPjO.4gVloitdwE7Qjei/wyNOJ5c6LfPaLYzxLtL.wDwzwTYf6', 'admin', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
CREATE TABLE `wishlist` (
  `id` int NOT NULL,
  `id_utilizador` int NOT NULL,
  `id_produto` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `wishlist`
--

INSERT INTO `wishlist` (`id`, `id_utilizador`, `id_produto`) VALUES
(9, 4, 11),
(10, 4, 12);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `carrinho`
--
ALTER TABLE `carrinho`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `encomendas`
--
ALTER TABLE `encomendas`
  ADD PRIMARY KEY (`id_encomenda`);

--
-- Índices para tabela `encomenda_produtos`
--
ALTER TABLE `encomenda_produtos`
  ADD PRIMARY KEY (`id_encomenda_produto`),
  ADD KEY `id_produto` (`id_produto`),
  ADD KEY `fk_encomenda_prod` (`id_encomenda`);

--
-- Índices para tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id_produto`);

--
-- Índices para tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  ADD PRIMARY KEY (`id_utilizador`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices para tabela `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `carrinho`
--
ALTER TABLE `carrinho`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `encomendas`
--
ALTER TABLE `encomendas`
  MODIFY `id_encomenda` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `encomenda_produtos`
--
ALTER TABLE `encomenda_produtos`
  MODIFY `id_encomenda_produto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id_produto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT de tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  MODIFY `id_utilizador` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `encomenda_produtos`
--
ALTER TABLE `encomenda_produtos`
  ADD CONSTRAINT `encomenda_produtos_ibfk_1` FOREIGN KEY (`id_produto`) REFERENCES `produtos` (`id_produto`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_encomenda_prod` FOREIGN KEY (`id_encomenda`) REFERENCES `encomendas` (`id_encomenda`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
