-- =============================================================================
-- DUMP SQL - Banco de Dados: biblioteca (Collation: utf8mb4_general_ci)
-- =============================================================================
-- Este arquivo é fornecido como referência complementar às Migrations do Laravel
-- para demonstrar a modelagem física exata em MySQL 8.0.

CREATE DATABASE IF NOT EXISTS `biblioteca`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `biblioteca`;

-- 1. Tabela editora
CREATE TABLE IF NOT EXISTS `editora` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(255) NOT NULL,
  `descricao` TEXT NULL,
  `criado_em` TIMESTAMP NULL DEFAULT NULL,
  `atualizado_em` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. Tabela autor
CREATE TABLE IF NOT EXISTS `autor` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(255) NOT NULL,
  `data_nascimento` DATE NULL,
  `biografia` TEXT NULL,
  `criado_em` TIMESTAMP NULL DEFAULT NULL,
  `atualizado_em` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. Tabela usuario
CREATE TABLE IF NOT EXISTS `usuario` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `senha` VARCHAR(20) NOT NULL,
  `criado_em` TIMESTAMP NULL DEFAULT NULL,
  `atualizado_em` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. Tabela livro
CREATE TABLE IF NOT EXISTS `livro` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `editora_id` BIGINT UNSIGNED NOT NULL,
  `titulo` VARCHAR(255) NOT NULL,
  `data_publicacao` DATE NOT NULL,
  `sinopse` TEXT NULL,
  `criado_em` TIMESTAMP NULL DEFAULT NULL,
  `atualizado_em` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `livro_editora_id_foreign`
    FOREIGN KEY (`editora_id`) REFERENCES `editora` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 5. Tabela pivô livro_autor
CREATE TABLE IF NOT EXISTS `livro_autor` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `livro_id` BIGINT UNSIGNED NOT NULL,
  `autor_id` BIGINT UNSIGNED NOT NULL,
  `criado_em` TIMESTAMP NULL DEFAULT NULL,
  `atualizado_em` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `livro_autor_livro_id_autor_id_unique` (`livro_id`, `autor_id`),
  CONSTRAINT `livro_autor_livro_id_foreign`
    FOREIGN KEY (`livro_id`) REFERENCES `livro` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `livro_autor_autor_id_foreign`
    FOREIGN KEY (`autor_id`) REFERENCES `autor` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 6. Tabela avaliacao
CREATE TABLE IF NOT EXISTS `avaliacao` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` BIGINT UNSIGNED NOT NULL,
  `livro_id` BIGINT UNSIGNED NOT NULL,
  `nota` TINYINT UNSIGNED NOT NULL,
  `descricao` TEXT NULL,
  `criado_em` TIMESTAMP NULL DEFAULT NULL,
  `atualizado_em` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `avaliacao_usuario_id_foreign`
    FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `avaliacao_livro_id_foreign`
    FOREIGN KEY (`livro_id`) REFERENCES `livro` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
