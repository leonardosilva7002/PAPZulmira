-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: gymmanager
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `gymmanager`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `gymmanager` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `gymmanager`;

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(80) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'Administrador','admin@gymmanager.pt','$2y$10$Zj7NmfN8/e0yovfpdl5vsO950XAV21cJf1zcQc7jD.DfO9R4FlC2a','2026-11-07 22:44:10');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categorias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(60) NOT NULL,
  `descricao` varchar(255) NOT NULL DEFAULT '',
  `ordem` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias`
--

LOCK TABLES `categorias` WRITE;
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` VALUES (1,'Treino livre','Musculação e cardio ao teu ritmo.',1),(2,'Aulas de grupo','Treinos orientados, com horário marcado.',2),(3,'Acompanhamento','Sessões individuais com um treinador.',3);
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clientes`
--

DROP TABLE IF EXISTS `clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `telefone` varchar(20) NOT NULL DEFAULT '',
  `data_nascimento` date DEFAULT NULL,
  `estado` enum('pendente','ativo','inativo') NOT NULL DEFAULT 'pendente',
  `notas` text DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `password_hash` varchar(255) DEFAULT NULL,
  `morada` varchar(160) NOT NULL DEFAULT '',
  `codigo_postal` varchar(8) NOT NULL DEFAULT '',
  `localidade` varchar(80) NOT NULL DEFAULT '',
  `nif` varchar(9) NOT NULL DEFAULT '',
  `reset_token` char(64) DEFAULT NULL,
  `reset_expira` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clientes`
--

LOCK TABLES `clientes` WRITE;
/*!40000 ALTER TABLE `clientes` DISABLE KEYS */;
INSERT INTO `clientes` VALUES (1,'Ana Ribeiro','ana.ribeiro@exemplo.pt','912 000 001','1994-03-12','ativo','','2026-11-07 22:44:10',NULL,'','','','',NULL,NULL),(2,'Bruno Carvalho','bruno.carvalho@exemplo.pt','912 000 002','1989-07-30','ativo','Lesão antiga no ombro direito.','2026-11-07 22:44:10',NULL,'','','','',NULL,NULL),(3,'Carla Mendes','carla.mendes@exemplo.pt','912 000 003','2001-11-05','ativo','','2026-11-07 22:44:10',NULL,'','','','',NULL,NULL),(4,'Daniel Sousa','daniel.sousa@exemplo.pt','912 000 004','1997-01-22','ativo','','2026-11-07 22:44:10',NULL,'','','','',NULL,NULL),(5,'Eva Martins','eva.martins@exemplo.pt','912 000 005','1985-09-14','ativo','Prefere aulas de manhã.','2026-11-07 22:44:10',NULL,'','','','',NULL,NULL),(6,'Filipe Costa','filipe.costa@exemplo.pt','912 000 006','1992-05-03','ativo','','2026-11-07 22:44:10',NULL,'','','','',NULL,NULL),(7,'Graça Pinto','graca.pinto@exemplo.pt','912 000 007','1978-12-18','ativo','','2026-11-07 22:44:10',NULL,'','','','',NULL,NULL),(8,'Hugo Almeida','hugo.almeida@exemplo.pt','912 000 008','2003-02-27','ativo','','2026-11-07 22:44:10',NULL,'','','','',NULL,NULL),(9,'Inês Teixeira','ines.teixeira@exemplo.pt','912 000 009','1999-08-09','inativo','Pedido feito pelo site.','2026-11-07 22:44:10',NULL,'','','','',NULL,NULL),(10,'João Fernandes','joao.fernandes@exemplo.pt','912 000 010','1990-04-16','inativo','Mudou de cidade.','2026-11-07 22:44:10',NULL,'','','','',NULL,NULL),(11,'Leonardo Pires','leonardopires@gmail.com','911 506 823','2007-12-01','ativo','Pedido feito pelo site.','2026-11-20 18:33:52',NULL,'','','','',NULL,NULL);
/*!40000 ALTER TABLE `clientes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cupoes`
--

DROP TABLE IF EXISTS `cupoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cupoes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `desconto` tinyint(3) unsigned NOT NULL,
  `meses` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `validade` date DEFAULT NULL,
  `publico` tinyint(1) NOT NULL DEFAULT 0,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cupoes`
--

LOCK TABLES `cupoes` WRITE;
/*!40000 ALTER TABLE `cupoes` DISABLE KEYS */;
INSERT INTO `cupoes` VALUES (1,'BEMVINDO10',10,3,NULL,1,1);
/*!40000 ALTER TABLE `cupoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `favoritos`
--

DROP TABLE IF EXISTS `favoritos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `favoritos` (
  `cliente_id` int(11) NOT NULL,
  `horario_id` int(11) NOT NULL,
  PRIMARY KEY (`cliente_id`,`horario_id`),
  KEY `horario_id` (`horario_id`),
  CONSTRAINT `favoritos_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `favoritos_ibfk_2` FOREIGN KEY (`horario_id`) REFERENCES `horarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favoritos`
--

LOCK TABLES `favoritos` WRITE;
/*!40000 ALTER TABLE `favoritos` DISABLE KEYS */;
/*!40000 ALTER TABLE `favoritos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `horarios`
--

DROP TABLE IF EXISTS `horarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `horarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `servico_id` int(11) DEFAULT NULL,
  `nome` varchar(80) NOT NULL,
  `dia_semana` tinyint(4) NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fim` time NOT NULL,
  `instrutor` varchar(80) NOT NULL DEFAULT '',
  `sala` varchar(40) NOT NULL DEFAULT '',
  `vagas` smallint(6) NOT NULL DEFAULT 0,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `servico_id` (`servico_id`),
  CONSTRAINT `horarios_ibfk_1` FOREIGN KEY (`servico_id`) REFERENCES `servicos` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `horarios`
--

LOCK TABLES `horarios` WRITE;
/*!40000 ALTER TABLE `horarios` DISABLE KEYS */;
INSERT INTO `horarios` VALUES (1,3,'Spinning',1,'07:30:00','08:15:00','Rui Matos','Sala 1',16,1),(2,5,'Funcional',1,'18:30:00','19:15:00','Marta Lopes','Sala 2',14,1),(3,4,'Yoga',1,'19:30:00','20:30:00','Inês Faria','Sala 2',12,1),(4,3,'Spinning',2,'18:30:00','19:15:00','Rui Matos','Sala 1',16,1),(5,5,'Funcional',2,'12:30:00','13:15:00','Marta Lopes','Sala 2',14,1),(6,4,'Yoga',3,'07:30:00','08:30:00','Inês Faria','Sala 2',12,1),(7,3,'Spinning',3,'19:00:00','19:45:00','Rui Matos','Sala 1',16,1),(8,5,'Funcional',4,'18:30:00','19:15:00','Marta Lopes','Sala 2',14,1),(9,4,'Yoga',4,'19:30:00','20:30:00','Inês Faria','Sala 2',12,1),(10,3,'Spinning',5,'07:30:00','08:15:00','Rui Matos','Sala 1',16,1),(11,5,'Funcional',5,'12:30:00','13:15:00','Marta Lopes','Sala 2',14,1),(12,3,'Spinning',6,'10:00:00','10:45:00','Rui Matos','Sala 1',16,1),(13,4,'Yoga',6,'11:00:00','12:00:00','Inês Faria','Sala 2',12,1),(14,5,'Funcional',7,'10:00:00','10:45:00','Marta Lopes','Sala 2',14,1);
/*!40000 ALTER TABLE `horarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inscricoes`
--

DROP TABLE IF EXISTS `inscricoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inscricoes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `plano_id` int(11) NOT NULL,
  `data_inicio` date NOT NULL,
  `data_fim` date DEFAULT NULL,
  `estado` enum('pendente','ativa','cancelada') NOT NULL DEFAULT 'pendente',
  `origem` enum('site','gestor') NOT NULL DEFAULT 'gestor',
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `cupao_codigo` varchar(30) NOT NULL DEFAULT '',
  `desconto` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `desconto_meses` tinyint(3) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`),
  KEY `plano_id` (`plano_id`),
  CONSTRAINT `inscricoes_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inscricoes_ibfk_2` FOREIGN KEY (`plano_id`) REFERENCES `planos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inscricoes`
--

LOCK TABLES `inscricoes` WRITE;
/*!40000 ALTER TABLE `inscricoes` DISABLE KEYS */;
INSERT INTO `inscricoes` VALUES (1,1,2,'2026-07-07',NULL,'ativa','gestor','2026-11-07 22:44:10','',0,0),(2,2,3,'2026-07-07',NULL,'ativa','gestor','2026-11-07 22:44:10','',0,0),(3,3,1,'2026-07-07',NULL,'ativa','site','2026-11-07 22:44:10','',0,0),(4,4,2,'2026-07-07',NULL,'ativa','gestor','2026-11-07 22:44:10','',0,0),(5,5,4,'2026-07-07',NULL,'ativa','gestor','2026-11-07 22:44:10','',0,0),(6,6,1,'2026-07-07',NULL,'ativa','site','2026-11-07 22:44:10','',0,0),(7,7,3,'2026-07-07',NULL,'ativa','gestor','2026-11-07 22:44:10','',0,0),(8,8,2,'2026-07-07',NULL,'ativa','site','2026-11-07 22:44:10','',0,0),(9,9,2,'2026-11-07','2026-11-20','cancelada','site','2026-11-07 22:44:10','',0,0),(10,10,1,'2026-03-07','2026-08-07','cancelada','gestor','2026-11-07 22:44:10','',0,0),(11,11,4,'2026-11-20',NULL,'ativa','site','2026-11-20 18:33:52','',0,0);
/*!40000 ALTER TABLE `inscricoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mensagens`
--

DROP TABLE IF EXISTS `mensagens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mensagens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `assunto` varchar(120) NOT NULL,
  `mensagem` text NOT NULL,
  `lida` tinyint(1) NOT NULL DEFAULT 0,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mensagens`
--

LOCK TABLES `mensagens` WRITE;
/*!40000 ALTER TABLE `mensagens` DISABLE KEYS */;
INSERT INTO `mensagens` VALUES (1,'Miguel Araújo','miguel.araujo@exemplo.pt','Aula experimental','Boa tarde, gostava de saber se é possível fazer uma aula experimental de spinning antes de me inscrever.',1,'2026-11-07 22:44:10'),(2,'Sofia Nunes','sofia.nunes@exemplo.pt','Horário de verão','O horário de funcionamento muda durante o mês de agosto?',1,'2026-11-07 22:44:10'),(3,'Tiago Rocha','tiago.rocha@exemplo.pt','Plano Duo','Eu e a minha namorada queremos o plano Duo. Podemos ir aí tratar disso esta semana?',1,'2026-11-07 22:44:10');
/*!40000 ALTER TABLE `mensagens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mensalidades`
--

DROP TABLE IF EXISTS `mensalidades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mensalidades` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inscricao_id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `referencia` date NOT NULL,
  `valor` decimal(6,2) NOT NULL,
  `data_vencimento` date NOT NULL,
  `data_pagamento` date DEFAULT NULL,
  `metodo` enum('numerario','multibanco','mbway','transferencia') DEFAULT NULL,
  `estado` enum('pendente','paga','anulada') NOT NULL DEFAULT 'pendente',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_inscricao_mes` (`inscricao_id`,`referencia`),
  KEY `cliente_id` (`cliente_id`),
  CONSTRAINT `mensalidades_ibfk_1` FOREIGN KEY (`inscricao_id`) REFERENCES `inscricoes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `mensalidades_ibfk_2` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mensalidades`
--

LOCK TABLES `mensalidades` WRITE;
/*!40000 ALTER TABLE `mensalidades` DISABLE KEYS */;
INSERT INTO `mensalidades` VALUES (1,3,3,'2026-09-01',24.90,'2026-09-08','2026-09-06','transferencia','paga'),(2,6,6,'2026-09-01',24.90,'2026-09-08','2026-09-06','mbway','paga'),(3,1,1,'2026-09-01',34.90,'2026-09-08','2026-09-06','multibanco','paga'),(4,4,4,'2026-09-01',34.90,'2026-09-08','2026-09-06','numerario','paga'),(5,8,8,'2026-09-01',34.90,'2026-09-08','2026-09-06','numerario','paga'),(6,2,2,'2026-09-01',44.90,'2026-09-08','2026-09-06','mbway','paga'),(7,7,7,'2026-09-01',44.90,'2026-09-08','2026-09-06','transferencia','paga'),(8,5,5,'2026-09-01',59.90,'2026-09-08','2026-09-06','multibanco','paga'),(9,3,3,'2026-10-01',24.90,'2026-10-08',NULL,NULL,'pendente'),(10,6,6,'2026-10-01',24.90,'2026-10-08',NULL,NULL,'pendente'),(11,1,1,'2026-10-01',34.90,'2026-10-08','2026-10-06','multibanco','paga'),(12,4,4,'2026-10-01',34.90,'2026-10-08','2026-10-06','numerario','paga'),(13,8,8,'2026-10-01',34.90,'2026-10-08','2026-10-06','numerario','paga'),(14,2,2,'2026-10-01',44.90,'2026-10-08','2026-10-06','mbway','paga'),(15,7,7,'2026-10-01',44.90,'2026-10-08','2026-10-06','transferencia','paga'),(16,5,5,'2026-10-01',59.90,'2026-10-08','2026-10-06','multibanco','paga'),(17,3,3,'2026-11-01',24.90,'2026-11-08',NULL,NULL,'pendente'),(18,6,6,'2026-11-01',24.90,'2026-11-08',NULL,NULL,'pendente'),(19,1,1,'2026-11-01',34.90,'2026-11-08','2026-11-06','multibanco','paga'),(20,4,4,'2026-11-01',34.90,'2026-11-08','2026-11-06','numerario','paga'),(21,8,8,'2026-11-01',34.90,'2026-11-08',NULL,NULL,'pendente'),(22,2,2,'2026-11-01',44.90,'2026-11-08','2026-11-06','mbway','paga'),(23,7,7,'2026-11-01',44.90,'2026-11-08',NULL,NULL,'pendente'),(24,5,5,'2026-11-01',59.90,'2026-11-08',NULL,NULL,'pendente'),(25,11,11,'2026-11-01',59.90,'2026-11-20',NULL,NULL,'pendente');
/*!40000 ALTER TABLE `mensalidades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `noticias`
--

DROP TABLE IF EXISTS `noticias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `noticias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(120) NOT NULL,
  `resumo` varchar(255) NOT NULL DEFAULT '',
  `conteudo` text NOT NULL,
  `publicada` tinyint(1) NOT NULL DEFAULT 1,
  `publicada_em` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_noticia` (`titulo`,`publicada_em`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `noticias`
--

LOCK TABLES `noticias` WRITE;
/*!40000 ALTER TABLE `noticias` DISABLE KEYS */;
INSERT INTO `noticias` VALUES (1,'Área de cliente já disponível','Consulta as tuas mensalidades e guarda as aulas favoritas.','Já podes criar a tua conta no site.\n\nNa área de cliente consultas as mensalidades, imprimes comprovativos, atualizas os teus dados e guardas as aulas favoritas.',1,'2026-12-17');
/*!40000 ALTER TABLE `noticias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `planos`
--

DROP TABLE IF EXISTS `planos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `planos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(60) NOT NULL,
  `descricao` varchar(255) NOT NULL DEFAULT '',
  `preco` decimal(6,2) NOT NULL,
  `beneficios` text DEFAULT NULL,
  `cor` enum('verde','amarelo','azul','vermelho') NOT NULL DEFAULT 'verde',
  `destaque` tinyint(1) NOT NULL DEFAULT 0,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `ordem` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `planos`
--

LOCK TABLES `planos` WRITE;
/*!40000 ALTER TABLE `planos` DISABLE KEYS */;
INSERT INTO `planos` VALUES (1,'Base','Sala de musculação e cardio, sem compromisso.',24.90,'Sala de musculação e cardio\nBalneários e cacifos\nAvaliação física inicial','verde',0,1,1),(2,'Aulas','Tudo do Base, mais aulas de grupo à escolha.',34.90,'Tudo do plano Base\nAulas de grupo ilimitadas\nReserva de vaga na receção','amarelo',1,1,2),(3,'Completo','Treino acompanhado com plano personalizado.',44.90,'Tudo do plano Aulas\nPlano de treino personalizado\nReavaliação a cada 2 meses\nToalha incluída','azul',0,1,3),(4,'Duo','Dois membros, um só pagamento mensal.',59.90,'Dois acessos ao plano Aulas\nPagamento único\nTrazer um amigo uma vez por mês','vermelho',0,1,4);
/*!40000 ALTER TABLE `planos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `servicos`
--

DROP TABLE IF EXISTS `servicos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `servicos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(80) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `ordem` int(11) NOT NULL DEFAULT 0,
  `categoria_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_servico_categoria` (`categoria_id`),
  CONSTRAINT `fk_servico_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `servicos`
--

LOCK TABLES `servicos` WRITE;
/*!40000 ALTER TABLE `servicos` DISABLE KEYS */;
INSERT INTO `servicos` VALUES (1,'Musculação','Sala com máquinas guiadas, pesos livres e zona funcional. Há sempre um técnico de serviço para tirar dúvidas.',1,1,1),(2,'Cardio','Passadeiras, bicicletas e elípticas numa zona com ar condicionado e vista para a rua.',1,2,1),(3,'Spinning','Aulas de bicicleta em grupo com música, intervalos e controlo de intensidade.',1,3,2),(4,'Yoga','Aulas de força, equilíbrio e mobilidade, adequadas a quem está a começar.',1,4,2),(5,'Treino funcional','Circuitos de corpo inteiro com peso corporal, kettlebells e elásticos.',1,5,2),(6,'Treino personalizado','Sessões individuais com um treinador, com objetivos e avaliação de progresso.',1,6,3);
/*!40000 ALTER TABLE `servicos` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-17 20:52:06
