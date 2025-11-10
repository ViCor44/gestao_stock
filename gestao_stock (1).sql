-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 06-Nov-2025 às 09:41
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `gestao_stock`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `categorias`
--

INSERT INTO `categorias` (`id`, `nome`) VALUES
(1, 'Filamentos'),
(2, 'Cabos'),
(3, 'Conectores'),
(5, 'Disjuntores'),
(6, 'Eletrónica digital'),
(7, 'Diversos'),
(8, 'Equipamentos elétricos'),
(9, 'Iluminação'),
(10, 'Acessórios Calha Tecnica');

-- --------------------------------------------------------

--
-- Estrutura da tabela `itens`
--

CREATE TABLE `itens` (
  `id` int(11) NOT NULL,
  `codigo_barras` varchar(255) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `data_adicionado` timestamp NOT NULL DEFAULT current_timestamp(),
  `categoria_id` int(11) DEFAULT NULL,
  `local_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `itens`
--

INSERT INTO `itens` (`id`, `codigo_barras`, `nome`, `descricao`, `stock`, `data_adicionado`, `categoria_id`, `local_id`) VALUES
(10, '3250614531101', 'Disjuntor Hager MW 110 C10', 'Disjuntor 1P 10A 3KA', 1, '2025-08-28 08:08:52', 5, 1),
(11, '3606481324597', 'Disjuntor Schneider C6', 'Disjuntor Schneider DPN 6A 10kA', 2, '2025-08-28 08:17:45', 5, 1),
(12, '3606481324627', 'Disjuntor Schneider C16 DPN', 'Disjuntor Schneider DPN 16A 10kA', 3, '2025-08-28 08:18:58', 5, 1),
(13, '3606481324603', 'Disjuntor Schneider C10 DPN', 'Disjuntor Schneider DPN 10A 10kA', 2, '2025-08-28 08:21:32', 5, 1),
(14, '3250614325830', 'Disjuntor Hager MJT 720 C20', 'Disjuntor Hager DPN 20A 6kA', 2, '2025-08-28 08:26:19', 5, 1),
(15, '3250614325823', 'Disjuntor Hager MJT 716 C16', 'Disjuntor Hager DPN 16A 6kA', 2, '2025-08-28 08:27:18', 5, 1),
(16, '3250614325816', 'Disjuntor Hager MJT 710 C10', 'Disjuntor Hager DPN 10A 6kA', 3, '2025-08-28 08:28:29', 5, 1),
(17, '3250614325854', 'Disjuntor Hager MJT 732 C32', 'Disjuntor Hager DPN 32A 6kA', 1, '2025-08-28 08:30:08', 5, 1),
(18, 'M019.00486', 'DFR0012', 'Shield para Arduino Nano', 4, '2025-08-28 09:45:30', 6, 2),
(19, 'M027.00669', 'DFR0125', 'Ethernet Shield', 3, '2025-08-28 09:47:12', 6, 2),
(20, 'M027.00491', 'DFR0010', 'Arduino Nano', 3, '2025-08-28 09:48:07', 6, 2),
(21, 'M027.00404', 'DFR0259', 'RS485 Shield', 3, '2025-08-28 09:49:14', 6, 2),
(23, '4007841600310', 'Steinel Is-1 Pir Sensor Infrared Motion Detector 120â° 10mtr Range White | Is1w', 'Sensor de movimento', 2, '2025-08-28 11:12:46', 8, 1),
(24, 'M027.00669', 'DFR0125', 'Ethernet Shield', 2, '2025-08-28 16:01:20', 6, 1),
(25, '3250617201063', 'Interruptor Horário Hager', 'Interruptor horário Hager com reserva', 4, '2025-09-01 16:45:36', 8, 1),
(26, '3250612369539', 'Telerruptor 2NA Hager', 'Telerruptor 2NA Hager', 2, '2025-09-01 16:46:38', 8, 1),
(27, '3606486007396', 'Arrancador Suave Schneider ATS130N2D38LT', 'Arrancador Suave Schneider ATS130N2D38LT 38A - 200/400V', 1, '2025-09-01 16:50:33', 5, 1),
(28, '3389119405393', 'Disjuntor Schneider GV3P40', 'Disjuntor magneto térmico Schneider GV3P40', 2, '2025-09-01 16:56:21', 5, 1),
(29, '2300401148931252', 'Arrancador Suave Schneider ATS48D47Q', 'Arrancador Suave Schneider ATS48D47Q 47A - 200/400V', 2, '2025-09-02 12:51:33', 5, 1),
(30, '3250611653141', 'Interruptor Diferencial Hager 4P 40A 30mA', 'Interruptor Diferencial Hager 4P 40A 30mA com auto rearme', 1, '2025-09-02 12:54:11', 5, 1),
(31, '4737\'10981', 'Projetor exterior 10W', 'Projetor exterior 10W', 2, '2025-09-02 13:00:12', 9, 1),
(32, '3626\'8203', 'Projetor exterior 30W', 'Projetor exterior 30W - EfectoLED', 17, '2025-09-02 13:01:28', 9, 1),
(33, '3250613803544', 'Repartidor Modular Hager 4 x 100A', 'Repartidor Modular Hager 4 x 100A', 1, '2025-09-02 13:04:30', 8, 1),
(34, '3250613201012', 'Espaçadores Hager 4P <400A', 'Espaçadores Hager 4P <400A', 1, '2025-09-02 13:07:28', 8, 1),
(35, '3606480542091', 'Repartidor Modular Schneider 3P+N 125A', 'Repartidor Modular Schneider 3P+N 125A', 1, '2025-09-02 13:08:34', 8, 1),
(36, '3250613347772', 'Disjuntor Hager 3P 250A', 'Disjuntor Hager 3P 250A HNB250H1', 1, '2025-09-02 13:11:46', 5, 1),
(37, '3606480093425', 'Schneider Electric Ic60 n C-type 4p Circuit Breaker 20A', 'Schneider Electric Ic60 n C-type 4p Circuit Breaker 20A A9F79420', 1, '2025-09-02 13:17:08', 5, 1),
(38, '3606480477966', 'Disjuntor Schneider C32 4P', 'Disjuntor Schneider C32 4P R9F64432', 1, '2025-09-02 13:18:30', 5, 1),
(39, '3606480093449', 'Disjuntor Schneider C32 4P', 'Disjuntor Schneider C32 4P A9D9432', 1, '2025-09-02 13:23:22', 5, 1),
(40, '3606480089107', 'Interruptor Diferencial Schneider 4P 63A 30mA', 'Schneider Electric A9r41463 63a 400v Nsmp', 1, '2025-09-02 13:26:56', 5, 1),
(41, '3606480090875', 'Interruptor Diferencial Schneider 4P 40A 30mA', 'Schneider Electric A9r21440 Residual Current Circuit Breaker 4 Pole 40a 400v', 1, '2025-09-02 13:31:06', 5, 1),
(42, '3606480503344', 'Interruptor Diferencial Schneider 4P 40A 30mA', 'Interruptor Diferencial Schneider 4P 40A 30mA serie residencial', 1, '2025-09-02 13:37:39', 5, 1),
(43, '3250612369287', 'Telerruptor 1NA Hager', 'Hager – epn 410 – tranquillo Switch Electronic Remote Switch 230 v, 16 a, Na', 2, '2025-09-02 13:40:08', 8, 1),
(44, '3250615510099', 'Interruptor Modular 2P Hager 25A', 'Hager Sb Switch Modular Court Sb 2 poles 25 a', 2, '2025-09-02 13:42:15', 5, 1),
(45, '3606480088995', 'Telerruptor 2NA Schneider', 'Telerruptor 2NA Schneider A9C30812', 1, '2025-09-02 13:43:21', 5, 1),
(46, '3250615721716', 'Sinalizador triplo Hager 230V', 'Red LED Triple indicator light 230VAC\r\nSVN127', 1, '2025-09-02 13:46:39', 5, 1),
(47, '3606480702235', 'Schneider Electric Graphic Keypad Terminal,', 'Graphic Keypad Terminal, For Use with Series ATV340, ATV600, ATV900, IPRating 65 Vw3a1111', 2, '2025-09-02 13:50:37', 8, 1),
(48, '5603011044879', 'Tomadas de Embutir EFAPEL', 'Tomadas de Embutir EFAPEL 21131', 13, '2025-09-02 13:53:48', 8, 1),
(49, '5603011063146', 'Espelhos Simples EFAPEL', 'Espelhos Simples EFAPEL 90910 TBR', 12, '2025-09-02 13:54:56', 8, 1),
(50, '5603011063184', 'Espelhos Duplos EFAPEL', 'Espelhos Duplos EFAPEL 90920 TBR', 6, '2025-09-02 13:55:58', 8, 1),
(51, '5603011064310', 'Centros Tomada EFAPEL', 'Centros Tomada EFAPEL 90632 TBR', 6, '2025-09-02 13:57:05', 8, 1),
(52, '5603011199692', 'Comutador de Escada Duplo Efapel', 'Comutador de Escada Duplo Cinzento Estanque Efapel 48101 CCZ', 2, '2025-09-02 14:00:53', 8, 1),
(53, '8423220078451', 'Comutador Duplo Solera', 'Comutador Duplo Solera 3313 estanque', 3, '2025-09-02 14:03:14', 8, 1),
(54, '8423220078437', 'Comutador Lustre Simples Solera', 'Comutador Lustre Simples Solera 3303 estanque', 1, '2025-09-02 14:04:11', 8, 1),
(55, '5603011062064', 'Tomada 2P+T estanque 16A 250VAC', 'Tomada schuko 2P+T estanque 16A 250VAC cinzento com avéolos protegidos - Efapel 48132CCZ', 7, '2025-09-02 14:06:23', 8, 1),
(56, '5603011171049', 'Tomada RJ45 Cat. 6 STP', 'Tomada RJ45 Cat. 6 STP 21445', 3, '2025-09-02 14:12:38', 8, 1),
(57, '5603011039349', 'Adaptador Q45 para calhas', 'Adaptador Q45 para calhas tampa L60/L75 - Efapel 10986ABR', 12, '2025-09-02 14:15:46', 8, 1),
(58, '3606480613982', 'Central de Medida Schneider Pm5110', 'Central de Medida Schneider Power Logic Meter Pm5110', 1, '2025-09-10 08:32:37', 8, 1),
(59, '4012195386384', 'Caixa de junções OBO 114x114', 'Caixa de junções OBO T60 2007 061 114x114', 8, '2025-09-10 14:21:07', 7, 1),
(60, '5603011034443', 'Interruptor Unipolar Cinzento Efapel', 'Interruptor Unipolar Cinzento 48011CCZ Efapel', 5, '2025-09-10 14:26:54', 8, 1),
(61, '5603011036072', 'TOPO P/CALHA 60X40 BRANCO EFAPEL', 'EFAPEL - 13035ABR TOPO P/CALHA 60X40 BRANCO', 12, '2025-09-16 13:21:31', 10, 1),
(62, '5603011163457', 'ÂNGULO EXTERIOR VARIÁVEL P/CALHA 40X16 BRANCO EFAPEL', 'EFAPEL - 10066ABR ÂNGULO EXTERIOR VARIÁVEL P/CALHA 40X16 BRANCO', 3, '2025-09-16 13:41:23', 10, 1),
(63, '5603011030452', 'TOPO P/CALHA 40X16 BRANCO EFAPEL', 'EFAPEL - 10065ABR TOPO P/CALHA 40X16 BRANCO', 26, '2025-09-16 13:44:41', 10, 1),
(64, '5603011030438', 'ÂNGULO PLANO VARIÁVEL P/CALHA 40X16 BRANCO EFAPEL', 'EFAPEL - 10063ABR ÂNGULO PLANO VARIÁVEL P/CALHA 40X16 BRANCO', 27, '2025-09-16 13:48:12', 10, 1),
(65, '5603011030421', 'ÂNGULO INTERIOR VAR P/CALHA 40X16 BRANCO EFAPEL', 'EFAPEL - 10062ABR ÂNGULO INTERIOR VAR P/CALHA 40X16 BRANCO', 24, '2025-09-16 13:50:33', 10, 1),
(66, '5603011595708', 'ÂNGULO PLANO VARIÁVEL P/CALHA 110X50 BRANCO EFAPEL', 'EFAPEL - 10093RBR ÂNGULO PLANO VARIÁVEL P/CALHA 110X50 BRANCO', 13, '2025-09-16 13:53:33', 10, 1),
(67, '5603011036256', 'TOPO P/CALHA 80X60 BRANCO EFAPEL', 'EFAPEL - 13065ABR TOPO P/CALHA 80X60 BRANCO', 4, '2025-09-16 13:54:42', 10, 1),
(68, '3245066380353', 'TOPO P/ CALHA 100X50 Legrand', '638035 Legrand TOPO P/ CALHA 100X50', 11, '2025-09-16 13:58:50', 10, 1),
(69, '5603011595722', 'TOPO P/CALHA 110X50 BRANCO EFAPEL', 'EFAPEL - 10095RBR TOPO P/CALHA 110X50 BRANCO', 4, '2025-09-16 14:00:55', 10, 1),
(70, '5603011030254', 'DERIV P/ CALHA 32X16 BRANCA EFAPEL', 'EFAPEL - 10041ABR DERIV P/ CALHA 32X16 BRANCA', 9, '2025-09-16 14:04:28', 10, 1),
(71, '5603011595692', 'ÂNG INT VARIÁVEL P/CALHA 110X50 BRANCO EFAPEL', 'EFAPEL - 10092RBR ÂNG INT VARIÁVEL P/CALHA 110X50 BRANCO', 2, '2025-09-16 14:05:55', 10, 1),
(72, '5603011036041', 'ÂNGULO INT VARIÁVEL P/CALHA 60X40 BRANCO EFAPEL', 'EFAPEL - 13032ABR ÂNGULO INT VARIÁVEL P/CALHA 60X40 BRANCO', 1, '2025-09-16 14:07:26', 10, 1),
(73, '5603011036058', 'ÂNGULO PLANO P/CALHA 60X40 BRANCO EFAPEL', 'EFAPEL - 13033ABR ÂNGULO PLANO P/CALHA 60X40 BRANCO', 1, '2025-09-16 14:09:35', 10, 1),
(74, '5603011595685', 'DERIVAÇÃO P/CALHA 110X50 BRANCA EFAPEL', 'EFAPEL - 10091RBR EFAPEL - 10091RBR DERIVAÇÃO P/CALHA 110X50 BRANCA', 3, '2025-09-16 14:24:16', 10, 1),
(75, '5603011011727', 'FICHA RJ45 UTP 8 CONTACTOS EFAPEL', 'EFAPEL - 82028 FICHA RJ45 UTP 8 CONTACTOS', 20, '2025-09-18 09:27:26', 3, 2),
(76, '8011564013728', 'Caixa Gewiss Gw44007', 'Caixa Gewiss Gw44007 - Planter Ip55 190x140x70 With Cable', 3, '2025-10-14 13:08:58', 7, 1),
(77, 'M019.00478', 'DFRduino Mega 2560', 'Arduino Mega Compatível', 2, '2025-10-20 15:14:55', 6, 2),
(78, '3606480093470', 'Schneider Electric Ic60 n C-type 4p Circuit Breaker 63A', 'Schneider Electric Ic60 n C-type 4p Circuit Breaker 63A A9F79463', 0, '2025-10-21 13:18:10', 5, 1),
(79, '3606480379437', 'Schneider Electric C-type 4p Circuit Breaker 80A', 'Schneider Electric C-type 4p Circuit Breaker 80A A9N18372', 0, '2025-10-21 13:19:49', 5, 1),
(80, '3606480503337', 'Interruptor diferencial, Resi9, 4P, 25A, 300mA', 'Schneider Electric - Interruptor diferencial, Resi9, 4P, 25A, 300mA, Classe AC', 1, '2025-11-05 10:46:50', 5, 1),
(81, '3606480089077', 'Interruptor diferencial - 4P - 25A - 300mA', 'Acti9 iID - Interruptor diferencial - 4P - 25A - 300mA - Classe AC', 2, '2025-11-05 10:49:48', 5, 1),
(82, '3389110343137', 'Schneider Electric Gv2me14 Motor Circuit Breaker 6-10a', 'Schneider Electric Gv2me14 Motor Circuit Breaker 6-10a Tesys 034313', 2, '2025-11-05 10:53:19', 5, 1),
(83, '3389110343090', 'Schneider Electric Gv2me08 Motor Circuit Breaker 2.5-4a', 'Motor Circuit Breaker 2.5-4a Schneider Electric Gv2me08 Tesys 034309', 1, '2025-11-05 16:27:29', 5, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `locais`
--

CREATE TABLE `locais` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `locais`
--

INSERT INTO `locais` (`id`, `nome`) VALUES
(1, 'Arrecadação'),
(2, 'Oficina');

-- --------------------------------------------------------

--
-- Estrutura da tabela `movimentos`
--

CREATE TABLE `movimentos` (
  `id` int(11) NOT NULL,
  `item_id` int(11) DEFAULT NULL,
  `quantidade` int(11) DEFAULT NULL,
  `tipo` enum('entrada','saida') DEFAULT NULL,
  `data` timestamp NOT NULL DEFAULT current_timestamp(),
  `descricao` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `movimentos`
--

INSERT INTO `movimentos` (`id`, `item_id`, `quantidade`, `tipo`, `data`, `descricao`) VALUES
(5, 13, -1, 'saida', '2025-08-28 08:40:51', 'Quadro Restaurante'),
(6, 13, 1, 'entrada', '2025-08-28 08:42:34', 'Compra Rolear'),
(7, 19, 1, 'saida', '2025-08-28 16:01:20', NULL),
(8, 24, 1, 'entrada', '2025-08-28 16:01:20', NULL),
(9, 19, 1, 'saida', '2025-08-28 20:35:10', NULL),
(10, 24, 1, 'entrada', '2025-08-28 20:35:10', NULL),
(11, 24, 2, 'saida', '2025-08-28 20:38:22', NULL),
(12, 19, 2, 'entrada', '2025-08-28 20:38:22', NULL),
(13, 19, 2, 'saida', '2025-08-28 20:49:27', 'Transferência concluída: 2 unidades de M027.00669 transferidas de Oficina para Arrecadação'),
(14, 24, 2, 'entrada', '2025-08-28 20:49:27', 'Transferência concluída: 2 unidades de M027.00669 transferidas de Oficina para Arrecadação'),
(15, 32, -2, 'saida', '2025-09-04 11:22:41', 'Pistas Foam'),
(16, 20, 1, 'entrada', '2025-09-08 08:14:45', 'Oficina'),
(17, 21, 1, 'entrada', '2025-09-10 08:39:31', 'Oficina'),
(18, 59, -1, 'saida', '2025-09-10 14:23:06', 'Projetor de som do Kamikaze'),
(19, 25, 1, 'entrada', '2025-09-15 13:34:12', 'Arrecadação'),
(20, 61, 1, 'entrada', '2025-09-16 14:26:11', 'Arrecadação'),
(21, 67, 2, 'entrada', '2025-09-16 14:29:55', 'Arrecadação'),
(22, 32, -1, 'saida', '2025-09-17 15:01:50', 'Suporte'),
(23, 76, -1, 'saida', '2025-10-14 13:10:46', 'Automação WhiteWater'),
(24, 21, 3, 'entrada', '2025-10-20 15:09:43', 'Oficina'),
(25, 21, -1, 'saida', '2025-10-20 15:11:32', 'Quadro WhiteWater Controlo Remoto'),
(26, 21, -1, 'saida', '2025-10-20 15:12:09', 'Quadro WhiteWater Aparelho de Medida'),
(27, 76, 2, 'entrada', '2025-10-21 13:14:43', ''),
(28, 37, 4, 'entrada', '2025-10-21 13:16:28', ''),
(29, 79, 1, 'entrada', '2025-10-21 13:20:11', ''),
(30, 77, -1, 'saida', '2025-10-27 16:32:43', 'Substituição PCA WhiteWater'),
(31, 78, -1, 'saida', '2025-11-03 15:44:07', 'Piscina Funda'),
(32, 79, -1, 'saida', '2025-11-03 15:44:31', 'Pistas Foam'),
(33, 59, -1, 'saida', '2025-11-04 14:37:41', 'UPS Escritório'),
(34, 37, -3, 'saida', '2025-11-04 15:46:53', 'Casa de Máquinas 3, Filtros Ativa, Banzai, Jacuzzi'),
(35, 37, -1, 'saida', '2025-11-05 11:48:35', 'Filtro WhiteWater');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `itens`
--
ALTER TABLE `itens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_id` (`categoria_id`),
  ADD KEY `local_id` (`local_id`);

--
-- Índices para tabela `locais`
--
ALTER TABLE `locais`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices para tabela `movimentos`
--
ALTER TABLE `movimentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `itens`
--
ALTER TABLE `itens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT de tabela `locais`
--
ALTER TABLE `locais`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `movimentos`
--
ALTER TABLE `movimentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `itens`
--
ALTER TABLE `itens`
  ADD CONSTRAINT `itens_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `itens_ibfk_2` FOREIGN KEY (`local_id`) REFERENCES `locais` (`id`);

--
-- Limitadores para a tabela `movimentos`
--
ALTER TABLE `movimentos`
  ADD CONSTRAINT `movimentos_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `itens` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
