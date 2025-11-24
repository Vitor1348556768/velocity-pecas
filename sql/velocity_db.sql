-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 24/11/2025 às 02:56
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `velocity_db`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `pecas`
--

CREATE TABLE `pecas` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `imagem` varchar(255) DEFAULT '',
  `categoria` varchar(100) DEFAULT NULL,
  `estoque` int(11) DEFAULT 0,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pecas`
--

INSERT INTO `pecas` (`id`, `nome`, `descricao`, `preco`, `imagem`, `categoria`, `estoque`, `criado_em`) VALUES
(1, 'Bico Injetor Fiat Fire 1.0/1.4', 'Compatível com motores Fire 1.0 e 1.4. Alta durabilidade.', 229.90, 'uploads/img_1763921137_75d6b3e0.jpg', 'Motor', 30, '2025-11-23 17:39:47'),
(2, 'Bobina de Ignição Fiat Fire', 'Bobina de ignição original para motores Fiat Fire.', 189.90, '', 'Motor', 40, '2025-11-23 17:39:47'),
(3, 'Filtro de Ar Fiat Uno 2010+', 'Filtro de ar para motores 1.0 e 1.4 EVO/Fire.', 39.90, '', 'Motor', 60, '2025-11-23 17:39:47'),
(4, 'Kit Junta Cabecote Fiat Palio 1.0', 'Jogo completo de juntas para manutenção do cabeçote.', 164.00, '', 'Motor', 25, '2025-11-23 17:39:47'),
(5, 'Correia Dentada Fiat Punto 1.4', 'Correia dentada para motores 1.4 EVO.', 79.90, '', 'Motor', 50, '2025-11-23 17:39:47'),
(6, 'Kit Embreagem Fiat Siena 1.0/1.4', 'Conjunto completo de embreagem com platô e disco.', 499.00, '', 'Motor', 20, '2025-11-23 17:39:47'),
(7, 'Sensor MAP Fiat Argo 1.3', 'Sensor MAP para controle da mistura de combustível.', 159.90, '', 'Motor', 45, '2025-11-23 17:39:47'),
(8, 'Radiador Fiat Cronos 1.3', 'Radiador em alumínio de alta eficiência.', 699.00, '', 'Motor', 18, '2025-11-23 17:39:47'),
(9, 'Vela de Ignição Fiat Mobi 1.0', 'Vela de irídio para longa durabilidade.', 39.90, '', 'Motor', 70, '2025-11-23 17:39:47'),
(10, 'Corpo de Borboleta Fiat Toro Flex', 'TBI eletrônico para motores flex da linha Toro.', 899.00, '', 'Motor', 12, '2025-11-23 17:39:47'),
(11, 'Amortecedor Dianteiro Fiat Palio', 'Amortecedor a gás dianteiro, lado direito ou esquerdo.', 289.90, '', 'Suspensão', 28, '2025-11-23 17:39:47'),
(12, 'Amortecedor Traseiro Fiat Palio', 'Amortecedor traseiro de alta resistência.', 249.90, '', 'Suspensão', 32, '2025-11-23 17:39:47'),
(13, 'Coxim do Motor Fiat Uno 1.0', 'Coxim resistente com controle de vibração.', 119.90, '', 'Suspensão', 40, '2025-11-23 17:39:47'),
(14, 'Coxim do Câmbio Fiat Strada 1.4', 'Coxim do câmbio reforçado.', 129.00, '', 'Suspensão', 34, '2025-11-23 17:39:47'),
(15, 'Bieleta Dianteira Fiat Siena', 'Bieleta completa para barra estabilizadora.', 59.90, '', 'Suspensão', 75, '2025-11-23 17:39:47'),
(16, 'Bucha da Bandeja Fiat Palio', 'Jogo com duas buchas dianteiras.', 45.00, '', 'Suspensão', 70, '2025-11-23 17:39:47'),
(17, 'Terminal Axial Fiat Punto', 'Terminal axial para direção hidráulica.', 79.90, '', 'Suspensão', 40, '2025-11-23 17:39:47'),
(18, 'Pivô de Suspensão Fiat Mobi', 'Pivô de bandeja dianteira.', 69.90, '', 'Suspensão', 44, '2025-11-23 17:39:47'),
(19, 'Barra Estabilizadora Fiat Cronos', 'Barra estabilizadora dianteira completa.', 399.90, '', 'Suspensão', 15, '2025-11-23 17:39:47'),
(20, 'Rolamento de Roda Fiat Strada 1.6', 'Rolamento dianteiro com ABS.', 149.90, '', 'Suspensão', 46, '2025-11-23 17:39:47'),
(21, 'Pastilha de Freio Fiat Argo', 'Jogo dianteiro de alta durabilidade.', 129.90, '', 'Freio', 60, '2025-11-23 17:39:47'),
(22, 'Disco de Freio Fiat Toro Flex', 'Par de discos ventilados.', 389.90, '', 'Freio', 26, '2025-11-23 17:39:47'),
(23, 'Tambor de Freio Traseiro Fiat Siena', 'Tambor de aço fundido reforçado.', 199.90, '', 'Freio', 22, '2025-11-23 17:39:47'),
(24, 'Cilindro Mestre Fiat Uno 1.0', 'Cilindro mestre para sistema hidráulico de freio.', 244.90, '', 'Freio', 21, '2025-11-23 17:39:47'),
(25, 'Servo Freio Fiat Punto', 'Hidrovácuo do sistema de frenagem.', 429.90, '', 'Freio', 11, '2025-11-23 17:39:47'),
(26, 'Kit Sapata Fiat Palio', 'Jogo completo de sapatas traseiras.', 149.00, '', 'Freio', 35, '2025-11-23 17:39:47'),
(27, 'Sensor ABS Fiat Strada', 'Sensor ABS dianteiro com conector original.', 119.90, '', 'Freio', 30, '2025-11-23 17:39:47'),
(28, 'Fluido de Freio DOT4 Fiat', 'Fluido extrassintético DOT 4 – 500ML.', 36.90, '', 'Freio', 80, '2025-11-23 17:39:47'),
(29, 'Flexível de Freio Fiat Mobi', 'Mangueira flexível dianteira ou traseira.', 69.90, '', 'Freio', 50, '2025-11-23 17:39:47'),
(30, 'Pinça de Freio Fiat Cronos', 'Pinça dianteira completa com pistão.', 499.90, '', 'Freio', 14, '2025-11-23 17:39:47'),
(31, 'Alternador Fiat Palio 1.4', 'Alternador 12V – 120A.', 999.00, '', 'Elétrica', 13, '2025-11-23 17:39:47'),
(32, 'Motor de Partida Fiat Mobi', 'Motor de partida elétrico reforçado.', 899.00, '', 'Elétrica', 16, '2025-11-23 17:39:47'),
(33, 'Sensor de Temperatura Fiat Uno', 'Sensor de temperatura do líquido de arrefecimento.', 49.90, '', 'Elétrica', 55, '2025-11-23 17:39:47'),
(34, 'Chicote do Motor Fiat Strada', 'Chicote completo do motor versão Flex.', 799.90, '', 'Elétrica', 8, '2025-11-23 17:39:47'),
(35, 'Módulo ECU Fiat Fire', 'Central de injeção eletrônica (ECU).', 1249.00, '', 'Elétrica', 6, '2025-11-23 17:39:47'),
(36, 'Bateria 60Ah Fiat Argo', 'Bateria automotiva 60Ah – 12V.', 619.00, '', 'Elétrica', 19, '2025-11-23 17:39:47'),
(37, 'Sensor de Marcha Ré Fiat Toro', 'Sensor com conector original.', 69.00, '', 'Elétrica', 44, '2025-11-23 17:39:47'),
(38, 'Chave de Seta Fiat Siena', 'Com controle de farol e limpador.', 189.90, '', 'Elétrica', 33, '2025-11-23 17:39:47'),
(39, 'Kit Vidro Elétrico Fiat Palio', 'Kit dianteiro elétrico completo.', 299.90, '', 'Elétrica', 17, '2025-11-23 17:39:47'),
(40, 'Relé Auxiliar Fiat Punto', 'Relé original 12V.', 29.90, '', 'Elétrica', 80, '2025-11-23 17:39:47'),
(41, 'Para-Choque Dianteiro Fiat Palio', 'Para-choque dianteiro pronto para pintura.', 449.00, '', 'Lataria', 9, '2025-11-23 17:39:47'),
(42, 'Para-Choque Traseiro Fiat Siena', 'Para-choque traseiro pronto para instalar.', 469.00, '', 'Lataria', 10, '2025-11-23 17:39:47'),
(43, 'Paralama Direito Fiat Uno', 'Paralama dianteiro direito – lata prensada.', 389.00, '', 'Lataria', 12, '2025-11-23 17:39:47'),
(44, 'Capô Fiat Punto', 'Capô dianteiro com chapa reforçada.', 799.00, '', 'Lataria', 7, '2025-11-23 17:39:47'),
(45, 'Porta Dianteira Fiat Strada', 'Porta dianteira completa modelo cabine simples.', 1329.00, '', 'Lataria', 4, '2025-11-23 17:39:47'),
(46, 'Retrovisor Elétrico Fiat Mobi', 'Retrovisor elétrico com pisca integrado.', 299.00, '', 'Lataria', 19, '2025-11-23 17:39:47'),
(47, 'Farol Dianteiro Fiat Palio G6', 'Farol lado esquerdo com pisca.', 349.00, '', 'Lataria', 16, '2025-11-23 17:39:47'),
(48, 'Lanterna Traseira Fiat Argo', 'Lanterna original com acabamento fumê.', 299.90, '', 'Lataria', 15, '2025-11-23 17:39:47'),
(49, 'Grade Dianteira Fiat Cronos', 'Grade frontal com acabamento black piano.', 399.90, '', 'Lataria', 9, '2025-11-23 17:39:47'),
(50, 'Maçaneta Externa Fiat Toro', 'Maçaneta dianteira cromada.', 129.90, '', 'Lataria', 34, '2025-11-23 17:39:47');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `metodo_pagamento` varchar(20) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'aguardando_pagamento',
  `payment_info` text DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pedidos`
--

INSERT INTO `pedidos` (`id`, `user_id`, `total`, `metodo_pagamento`, `status`, `payment_info`, `criado_em`) VALUES
(1, 1, 459.80, 'pix', 'recusado', 'PIX enviado (simulado) - código: 00020126330014BR.GOV.BCB.PIX0136SIMULACAO-TRABALHO-VELOCITY520400005303986540445980', '2025-11-23 18:17:06'),
(2, 1, 164.00, 'pix', 'pago', 'PIX enviado (simulado) - código: 00020126330014BR.GOV.BCB.PIX0136SIMULACAO-TRABALHO-VELOCITY520400005303986540416400', '2025-11-23 19:45:42');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedido_items`
--

CREATE TABLE `pedido_items` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) DEFAULT NULL,
  `peca_id` int(11) DEFAULT NULL,
  `quantidade` int(11) DEFAULT NULL,
  `preco_unit` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pedido_items`
--

INSERT INTO `pedido_items` (`id`, `pedido_id`, `peca_id`, `quantidade`, `preco_unit`) VALUES
(1, 1, 1, 2, 229.90),
(2, 2, 4, 1, 164.00);

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `nome`, `email`, `senha`, `role`, `created_at`) VALUES
(1, 'Vitor Carvalho', 'vscc78@gmail.com', '$2y$10$j3MQaxTxZi7mfMFHc2U3Zea3YJanJcpttq1F7RsDITWyjRd7PjoWG', 'admin', '2025-11-23 17:55:10');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `pecas`
--
ALTER TABLE `pecas`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `pedido_items`
--
ALTER TABLE `pedido_items`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `pecas`
--
ALTER TABLE `pecas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT de tabela `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `pedido_items`
--
ALTER TABLE `pedido_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
