-- --------------------------------------------------------
-- Servidor:                     127.0.0.1
-- Versão do servidor:           8.4.3 - MySQL Community Server - GPL
-- OS do Servidor:               Win64
-- HeidiSQL Versão:              12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Copiando estrutura do banco de dados para w5i_challenge
CREATE DATABASE IF NOT EXISTS `w5i_challenge` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `w5i_challenge`;

-- Copiando estrutura para tabela w5i_challenge.chamados
CREATE TABLE IF NOT EXISTS `chamados` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setor_id` int DEFAULT NULL,
  `prioridade_id` int DEFAULT NULL,
  `descricao` varchar(255) NOT NULL,
  `status` enum('Aberto','Em Atendimento','Finalizado','Cancelado') DEFAULT 'Aberto',
  `data_abertura` datetime DEFAULT CURRENT_TIMESTAMP,
  `data_inicio` datetime DEFAULT NULL,
  `data_fim` datetime DEFAULT NULL,
  `solucao` text,
  PRIMARY KEY (`id`),
  KEY `setor_id` (`setor_id`),
  KEY `prioridade_id` (`prioridade_id`),
  CONSTRAINT `chamados_ibfk_1` FOREIGN KEY (`setor_id`) REFERENCES `setores` (`id`),
  CONSTRAINT `chamados_ibfk_2` FOREIGN KEY (`prioridade_id`) REFERENCES `prioridades` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Copiando dados para a tabela w5i_challenge.chamados: ~8 rows (aproximadamente)
INSERT INTO `chamados` (`id`, `setor_id`, `prioridade_id`, `descricao`, `status`, `data_abertura`, `data_inicio`, `data_fim`, `solucao`) VALUES
	(10, 1, 1, 'Desenvolvimento de um site em PHP', 'Finalizado', '2026-05-03 22:50:26', '2026-05-03 22:54:15', '2026-05-03 22:54:23', 'feito');

-- Copiando estrutura para tabela w5i_challenge.prioridades
CREATE TABLE IF NOT EXISTS `prioridades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(50) NOT NULL,
  `tempo_estimado_horas` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Copiando dados para a tabela w5i_challenge.prioridades: ~6 rows (aproximadamente)
INSERT INTO `prioridades` (`id`, `nome`, `tempo_estimado_horas`) VALUES
	(1, 'Baixa', 24),
	(2, 'Média', 12),
	(3, 'Alta', 4);

-- Copiando estrutura para tabela w5i_challenge.setores
CREATE TABLE IF NOT EXISTS `setores` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Copiando dados para a tabela w5i_challenge.setores: ~6 rows (aproximadamente)
INSERT INTO `setores` (`id`, `nome`) VALUES
	(2, 'RH'),
	(3, 'Suporte'),
	(1, 'TI');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
