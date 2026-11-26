-- Cria a tabela de ligação entre produtos e categorias
CREATE TABLE IF NOT EXISTS `product_categories` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  PRIMARY KEY (`product_id`, `category_id`),
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Adiciona uma coluna de vídeo na tabela de produtos (para o upload de vídeo)
ALTER TABLE `products` ADD COLUMN `video_url` VARCHAR(255) DEFAULT NULL;