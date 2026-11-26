-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 26/11/2026 às 20:45
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `surge_db`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `addresses`
--

CREATE TABLE `addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `zipcode` varchar(9) NOT NULL,
  `street` varchar(150) NOT NULL,
  `number` varchar(20) NOT NULL,
  `complement` varchar(100) DEFAULT NULL,
  `neighborhood` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` char(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `is_active`) VALUES
(1, 'Kimonos', 'kimonos', 1),
(2, 'Rash Guards', 'rash-guards', 1),
(3, 'No-Gi', 'no-gi', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(100) NOT NULL,
  `shipping_zipcode` varchar(9) NOT NULL,
  `shipping_street` varchar(150) NOT NULL,
  `shipping_number` varchar(20) NOT NULL,
  `shipping_complement` varchar(100) DEFAULT NULL,
  `shipping_neighborhood` varchar(100) NOT NULL,
  `shipping_city` varchar(100) NOT NULL,
  `shipping_state` char(2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `shipping_cost` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variant_id` int(11) DEFAULT NULL,
  `product_name` varchar(150) NOT NULL,
  `variant_label` varchar(100) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `promotional_price` decimal(10,2) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `model_3d_url` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `promotional_price`, `is_featured`, `is_active`, `created_at`, `model_3d_url`, `video_url`) VALUES
(1, 1, 'Gi Core Black', NULL, 899.90, NULL, 1, 1, '2026-11-26 14:47:33', NULL, NULL),
(2, 1, 'Gi Core Navy', NULL, 899.90, NULL, 1, 1, '2026-11-26 14:47:33', NULL, NULL),
(3, 1, 'Gi Core White', NULL, 899.90, NULL, 1, 1, '2026-11-26 14:47:33', NULL, NULL),
(4, 1, 'Gi Flow Black', NULL, 899.90, NULL, 1, 1, '2026-11-26 14:47:33', NULL, NULL),
(5, 1, 'Gi Flow Navy', NULL, 899.90, NULL, 1, 1, '2026-11-26 14:47:33', NULL, NULL),
(6, 1, 'Gi Flow White', NULL, 899.90, NULL, 1, 1, '2026-11-26 14:47:33', NULL, NULL),
(7, 1, 'Gi Heritage Sand', NULL, 899.90, NULL, 1, 1, '2026-11-26 14:47:33', NULL, NULL),
(8, 1, 'Gi Tech Grey', NULL, 899.90, NULL, 1, 1, '2026-11-26 14:47:33', NULL, NULL),
(9, 1, 'Gi Ultralight Black', NULL, 899.90, NULL, 1, 1, '2026-11-26 14:47:33', NULL, NULL),
(10, 2, 'Rash Contrast', NULL, 249.90, NULL, 1, 1, '2026-11-26 14:47:33', NULL, NULL),
(11, 2, 'Rash Essential Black', NULL, 249.90, NULL, 1, 1, '2026-11-26 14:47:33', NULL, NULL),
(12, 2, 'Rash Flow Navy', NULL, 249.90, NULL, 1, 1, '2026-11-26 14:47:33', NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `product_categories`
--

CREATE TABLE `product_categories` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_url`, `sort_order`) VALUES
(1, 1, 'assets/images/products/01_KIMONOS/GI-CORE-BLACK/01_frente.png', 0),
(2, 1, 'assets/images/products/01_KIMONOS/GI-CORE-BLACK/02_costas.png', 0),
(3, 1, 'assets/images/products/01_KIMONOS/GI-CORE-BLACK/03_colar---logo.png', 0),
(4, 1, 'assets/images/products/01_KIMONOS/GI-CORE-BLACK/04_detalhes.png', 0),
(5, 2, 'assets/images/products/01_KIMONOS/GI-CORE-NAVY/01_frente.png', 0),
(6, 2, 'assets/images/products/01_KIMONOS/GI-CORE-NAVY/02_costas.png', 0),
(7, 2, 'assets/images/products/01_KIMONOS/GI-CORE-NAVY/03_colar---logo.png', 0),
(8, 2, 'assets/images/products/01_KIMONOS/GI-CORE-NAVY/04_detalhes.png', 0),
(9, 3, 'assets/images/products/01_KIMONOS/GI-CORE-WHITE/01_frente.png', 0),
(10, 3, 'assets/images/products/01_KIMONOS/GI-CORE-WHITE/02_costas.png', 0),
(11, 3, 'assets/images/products/01_KIMONOS/GI-CORE-WHITE/03_colar---logo.png', 0),
(12, 3, 'assets/images/products/01_KIMONOS/GI-CORE-WHITE/04_detalhes.png', 0),
(13, 4, 'assets/images/products/01_KIMONOS/GI-FLOW-BLACK/01_frente.png', 0),
(14, 4, 'assets/images/products/01_KIMONOS/GI-FLOW-BLACK/02_costas.png', 0),
(15, 4, 'assets/images/products/01_KIMONOS/GI-FLOW-BLACK/03_colar---peito.png', 0),
(16, 4, 'assets/images/products/01_KIMONOS/GI-FLOW-BLACK/04_logo-bordado.png', 0),
(17, 4, 'assets/images/products/01_KIMONOS/GI-FLOW-BLACK/05_nuca---costas.png', 0),
(18, 4, 'assets/images/products/01_KIMONOS/GI-FLOW-BLACK/06_barra---costura.png', 0),
(19, 4, 'assets/images/products/01_KIMONOS/GI-FLOW-BLACK/07_etiqueta---acabamento.png', 0),
(20, 5, 'assets/images/products/01_KIMONOS/GI-FLOW-NAVY/01_frente.png', 0),
(21, 5, 'assets/images/products/01_KIMONOS/GI-FLOW-NAVY/02_costas.png', 0),
(22, 5, 'assets/images/products/01_KIMONOS/GI-FLOW-NAVY/03_colar---peito.png', 0),
(23, 5, 'assets/images/products/01_KIMONOS/GI-FLOW-NAVY/04_logo-bordado.png', 0),
(24, 5, 'assets/images/products/01_KIMONOS/GI-FLOW-NAVY/05_nuca---costas.png', 0),
(25, 5, 'assets/images/products/01_KIMONOS/GI-FLOW-NAVY/06_barra---costura.png', 0),
(26, 5, 'assets/images/products/01_KIMONOS/GI-FLOW-NAVY/07_etiqueta---acabamento.png', 0),
(27, 6, 'assets/images/products/01_KIMONOS/GI-FLOW-WHITE/01_frente.png', 0),
(28, 6, 'assets/images/products/01_KIMONOS/GI-FLOW-WHITE/02_costas.png', 0),
(29, 6, 'assets/images/products/01_KIMONOS/GI-FLOW-WHITE/03_colar---peito.png', 0),
(30, 6, 'assets/images/products/01_KIMONOS/GI-FLOW-WHITE/04_logo-bordado.png', 0),
(31, 6, 'assets/images/products/01_KIMONOS/GI-FLOW-WHITE/05_nuca---costas.png', 0),
(32, 6, 'assets/images/products/01_KIMONOS/GI-FLOW-WHITE/06_barra---costura.png', 0),
(33, 6, 'assets/images/products/01_KIMONOS/GI-FLOW-WHITE/07_etiqueta---acabamento.png', 0),
(34, 7, 'assets/images/products/01_KIMONOS/GI-HERITAGE-SAND/01_frente.png', 0),
(35, 7, 'assets/images/products/01_KIMONOS/GI-HERITAGE-SAND/02_costas.png', 0),
(36, 7, 'assets/images/products/01_KIMONOS/GI-HERITAGE-SAND/03_colar---peito.png', 0),
(37, 7, 'assets/images/products/01_KIMONOS/GI-HERITAGE-SAND/04_logo-bordado.png', 0),
(38, 7, 'assets/images/products/01_KIMONOS/GI-HERITAGE-SAND/05_nuca---costas.png', 0),
(39, 7, 'assets/images/products/01_KIMONOS/GI-HERITAGE-SAND/06_barra---costura.png', 0),
(40, 7, 'assets/images/products/01_KIMONOS/GI-HERITAGE-SAND/07_etiqueta---acabamento.png', 0),
(41, 8, 'assets/images/products/01_KIMONOS/GI-TECH-GREY/01_frente.png', 0),
(42, 8, 'assets/images/products/01_KIMONOS/GI-TECH-GREY/02_costas.png', 0),
(43, 8, 'assets/images/products/01_KIMONOS/GI-TECH-GREY/03_colar---logo.png', 0),
(44, 8, 'assets/images/products/01_KIMONOS/GI-TECH-GREY/04_detalhes.png', 0),
(45, 9, 'assets/images/products/01_KIMONOS/GI-ULTRALIGHT-BLACK/01_frente.png', 0),
(46, 9, 'assets/images/products/01_KIMONOS/GI-ULTRALIGHT-BLACK/02_costas.png', 0),
(47, 9, 'assets/images/products/01_KIMONOS/GI-ULTRALIGHT-BLACK/03_colar---peito.png', 0),
(48, 9, 'assets/images/products/01_KIMONOS/GI-ULTRALIGHT-BLACK/04_logo-bordado.png', 0),
(49, 9, 'assets/images/products/01_KIMONOS/GI-ULTRALIGHT-BLACK/05_nuca---costas.png', 0),
(50, 9, 'assets/images/products/01_KIMONOS/GI-ULTRALIGHT-BLACK/06_barra---costura.png', 0),
(51, 9, 'assets/images/products/01_KIMONOS/GI-ULTRALIGHT-BLACK/07_etiqueta---acabamento.png', 0),
(52, 10, 'assets/images/products/02_RASH_GUARDS/RASH-CONTRAST/01_frente.png', 0),
(53, 10, 'assets/images/products/02_RASH_GUARDS/RASH-CONTRAST/02_logo-e-tecido.png', 0),
(54, 10, 'assets/images/products/02_RASH_GUARDS/RASH-CONTRAST/03_modelagem-e-costuras.png', 0),
(55, 11, 'assets/images/products/02_RASH_GUARDS/RASH-ESSENTIAL-BLACK/01_frente.png', 0),
(56, 11, 'assets/images/products/02_RASH_GUARDS/RASH-ESSENTIAL-BLACK/03_modelagem-e-costuras.png', 0),
(57, 12, 'assets/images/products/02_RASH_GUARDS/RASH-FLOW-NAVY/01_frente.png', 0),
(58, 12, 'assets/images/products/02_RASH_GUARDS/RASH-FLOW-NAVY/02_logo-e-tecido.png', 0),
(59, 12, 'assets/images/products/02_RASH_GUARDS/RASH-FLOW-NAVY/03_modelagem-e-costuras.png', 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `size` varchar(20) NOT NULL,
  `color` varchar(50) NOT NULL,
  `sku` varchar(50) NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `size`, `color`, `sku`, `stock_quantity`) VALUES
(1, 1, 'A1', 'Padrão', 'GI-CORE-BLACK-A1', 10),
(2, 2, 'A1', 'Padrão', 'GI-CORE-NAVY-A1', 10),
(3, 3, 'A1', 'Padrão', 'GI-CORE-WHITE-A1', 10),
(4, 4, 'A1', 'Padrão', 'GI-FLOW-BLACK-A1', 10),
(5, 5, 'A1', 'Padrão', 'GI-FLOW-NAVY-A1', 10),
(6, 6, 'A1', 'Padrão', 'GI-FLOW-WHITE-A1', 10),
(7, 7, 'A1', 'Padrão', 'GI-HERITAGE-SAND-A1', 10),
(8, 8, 'A1', 'Padrão', 'GI-TECH-GREY-A1', 10),
(9, 9, 'A1', 'Padrão', 'GI-ULTRALIGHT-BLACK-A1', 10),
(10, 10, 'A1', 'Padrão', 'RASH-CONTRAST-A1', 10),
(11, 11, 'A1', 'Padrão', 'RASH-ESSENTIAL-BLACK-A1', 10),
(12, 12, 'A1', 'Padrão', 'RASH-FLOW-NAVY-A1', 10);

-- --------------------------------------------------------

--
-- Estrutura para tabela `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `roles`
--

INSERT INTO `roles` (`id`, `name`) VALUES
(1, 'superadmin'),
(2, 'admin'),
(3, 'customer');

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL DEFAULT 3,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role_id`, `is_active`, `created_at`) VALUES
(5, 'henrique Gustavo de souza', 'henriquerenan.gustavo@gmail.com', '$2y$10$j6UZ34vbK0mdoWR4NOa.GeUYCsv1fBJJdPaTmP16SBXnTM0CxcaW6', 3, 1, '2026-11-23 01:28:45'),
(7, 'Administrador SURGE', 'admin@surge.com', '$2y$10$3P0YWOKVb68QQIO.M7E9OegihJ1hw45ZgbqvU7NQFT2koTBeN1zZa', 1, 1, '2026-11-26 17:44:15');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Índices de tabela `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Índices de tabela `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id` (`user_id`);

--
-- Índices de tabela `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id` (`order_id`),
  ADD KEY `order_items_product_id` (`product_id`),
  ADD KEY `fk_order_items_variant` (`variant_id`);

--
-- Índices de tabela `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Índices de tabela `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`product_id`,`category_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Índices de tabela `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Índices de tabela `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `product_id` (`product_id`);

--
-- Índices de tabela `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT de tabela `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Restrições para tabelas `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `fk_order_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Restrições para tabelas `product_categories`
--
ALTER TABLE `product_categories`
  ADD CONSTRAINT `product_categories_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_categories_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
