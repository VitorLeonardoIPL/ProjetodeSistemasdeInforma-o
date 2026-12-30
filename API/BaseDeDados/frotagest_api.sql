-- MySQL dump 10.13  Distrib 8.4.7, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: frotagest_api
-- ------------------------------------------------------
-- Server version	8.4.7

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `frotagest_api`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `frotagest_api` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `frotagest_api`;

--
-- Table structure for table `alerta`
--

DROP TABLE IF EXISTS `alerta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `alerta` (
  `id` int NOT NULL AUTO_INCREMENT,
  `viatura_id` int NOT NULL,
  `tipo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data_limite` date DEFAULT NULL,
  `data_geracao` datetime NOT NULL,
  `estado` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-alerta-viatura_id` (`viatura_id`),
  CONSTRAINT `fk-alerta-viatura_id` FOREIGN KEY (`viatura_id`) REFERENCES `viatura` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `alerta`
--

LOCK TABLES `alerta` WRITE;
/*!40000 ALTER TABLE `alerta` DISABLE KEYS */;
/*!40000 ALTER TABLE `alerta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `anexo`
--

DROP TABLE IF EXISTS `anexo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anexo` (
  `id` int NOT NULL AUTO_INCREMENT,
  `viatura_id` int NOT NULL,
  `checklist_id` int DEFAULT NULL,
  `categoria` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ficheiro` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_validade` date DEFAULT NULL,
  `data_registo` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-anexo-viatura_id` (`viatura_id`),
  KEY `idx-anexo-checklist_id` (`checklist_id`),
  CONSTRAINT `fk-anexo-checklist_id` FOREIGN KEY (`checklist_id`) REFERENCES `checklist` (`id`),
  CONSTRAINT `fk-anexo-viatura_id` FOREIGN KEY (`viatura_id`) REFERENCES `viatura` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anexo`
--

LOCK TABLES `anexo` WRITE;
/*!40000 ALTER TABLE `anexo` DISABLE KEYS */;
/*!40000 ALTER TABLE `anexo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `atribuicao`
--

DROP TABLE IF EXISTS `atribuicao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `atribuicao` (
  `id` int NOT NULL AUTO_INCREMENT,
  `requisicao_id` int NOT NULL,
  `viatura_id` int NOT NULL,
  `aprovada_por` int NOT NULL,
  `data_atribuicao` datetime NOT NULL,
  `evento_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-atribuicao-requisicao_id` (`requisicao_id`),
  KEY `idx-atribuicao-viatura_id` (`viatura_id`),
  KEY `idx-atribuicao-aprovada_por` (`aprovada_por`),
  CONSTRAINT `fk-atribuicao-aprovada_por` FOREIGN KEY (`aprovada_por`) REFERENCES `user` (`id`),
  CONSTRAINT `fk-atribuicao-requisicao_id` FOREIGN KEY (`requisicao_id`) REFERENCES `requisicao` (`id`),
  CONSTRAINT `fk-atribuicao-viatura_id` FOREIGN KEY (`viatura_id`) REFERENCES `viatura` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `atribuicao`
--

LOCK TABLES `atribuicao` WRITE;
/*!40000 ALTER TABLE `atribuicao` DISABLE KEYS */;
INSERT INTO `atribuicao` VALUES (1,1,9,18,'2026-12-07 21:10:07','35d3a403acc6264d09091bd1a4f9a22bb7fe7bcd17d53b2285674ad6f1f25746'),(6,7,9,19,'2026-12-17 20:29:37','84bdc28c37fce0d1b73a8d759c025078a6bf374c8f6bf3b2603814d858a81944');
/*!40000 ALTER TABLE `atribuicao` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auth_assignment`
--

DROP TABLE IF EXISTS `auth_assignment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_assignment` (
  `item_name` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `user_id` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` int DEFAULT NULL,
  PRIMARY KEY (`item_name`,`user_id`),
  KEY `idx-auth_assignment-user_id` (`user_id`),
  CONSTRAINT `auth_assignment_ibfk_1` FOREIGN KEY (`item_name`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_assignment`
--

LOCK TABLES `auth_assignment` WRITE;
/*!40000 ALTER TABLE `auth_assignment` DISABLE KEYS */;
INSERT INTO `auth_assignment` VALUES ('administrador','1',1796674701),('administrador','33',1796674701),('colaborador','21',1796674701),('colaborador','22',1796674701),('colaborador','23',1796674701),('colaborador','36',1796674701),('coordenador','18',1796674701),('coordenador','19',1797537709),('coordenador','34',1796674701),('tecnico','20',1796674701),('tecnico','35',1796674701);
/*!40000 ALTER TABLE `auth_assignment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auth_item`
--

DROP TABLE IF EXISTS `auth_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_item` (
  `name` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `type` smallint NOT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `rule_name` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `data` blob,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  PRIMARY KEY (`name`),
  KEY `rule_name` (`rule_name`),
  KEY `idx-auth_item-type` (`type`),
  CONSTRAINT `auth_item_ibfk_1` FOREIGN KEY (`rule_name`) REFERENCES `auth_rule` (`name`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_item`
--

LOCK TABLES `auth_item` WRITE;
/*!40000 ALTER TABLE `auth_item` DISABLE KEYS */;
INSERT INTO `auth_item` VALUES ('acederApp',2,'Entrar na app',NULL,NULL,1796674701,1796674701),('acederBackoffice',2,'Aceder ao back-office',NULL,NULL,1796674701,1796674701),('acederFrontoffice',2,'Aceder ao front-office',NULL,NULL,1796674701,1796674701),('administrador',1,NULL,NULL,NULL,1796674701,1796674701),('anexarFatura',2,'Anexar faturas de combustível','isRequisicaoOwner',NULL,1796674701,1796674701),('aprovarRequisicao',2,'Aprovar requisições',NULL,NULL,1796674701,1796674701),('atribuirViatura',2,'Atribuir viaturas',NULL,NULL,1796674701,1796674701),('cancelarRequisicao',2,'Cancelar um pedido próprio','isRequisicaoOwner',NULL,1796674701,1796674701),('colaborador',1,NULL,NULL,NULL,1796674701,1796674701),('concluirManutencao',2,'Concluir intervenções',NULL,NULL,1796674701,1796674701),('configurarAlertas',2,'Configurar alertas',NULL,NULL,1796674701,1796674701),('configurarParametros',2,'Configurar parâmetros',NULL,NULL,1796674701,1796674701),('coordenador',1,NULL,NULL,NULL,1796674701,1796674701),('criarCategoria',2,'Criar categorias',NULL,NULL,1796674701,1796674701),('criarCondutor',2,'Criar condutores',NULL,NULL,1796674701,1796674701),('criarRequisicao',2,'Submeter pedidos',NULL,NULL,1796674701,1796674701),('criarUtilizador',2,'Criar contas',NULL,NULL,1796674701,1796674701),('criarViatura',2,'Criar viaturas',NULL,NULL,1796674701,1796674701),('editarCategoria',2,'Editar categorias',NULL,NULL,1796674701,1796674701),('editarCondutor',2,'Editar condutores',NULL,NULL,1796674701,1796674701),('editarManutencao',2,'Escrever o trabalho feito',NULL,NULL,1796674701,1796674701),('editarUtilizador',2,'Editar contas',NULL,NULL,1796674701,1796674701),('editarViatura',2,'Editar viaturas',NULL,NULL,1796674701,1796674701),('eliminarCategoria',2,'Eliminar categorias',NULL,NULL,1796674701,1796674701),('eliminarCondutor',2,'Eliminar condutores',NULL,NULL,1796674701,1796674701),('eliminarUtilizador',2,'Remover contas',NULL,NULL,1796674701,1796674701),('eliminarViatura',2,'Eliminar viaturas',NULL,NULL,1796674701,1796674701),('gerirDocumentos',2,'Gerir documentos legais',NULL,NULL,1796674701,1796674701),('gerirPermissoes',2,'Gerir permissões',NULL,NULL,1796674701,1796674701),('gerirServicosExternos',2,'Gerir serviços externos',NULL,NULL,1796674701,1796674701),('recusarRequisicao',2,'Recusar requisições',NULL,NULL,1796674701,1796674701),('redefinirPassword',2,'Redefinir palavras-passe',NULL,NULL,1796674701,1796674701),('registarChecklist',2,'Registar checklists','isRequisicaoOwner',NULL,1796674701,1796674701),('registarManutencao',2,'Registar intervenções',NULL,NULL,1796674701,1796674701),('tecnico',1,NULL,NULL,NULL,1796674701,1796674701),('verCatalogo',2,'Ver o catálogo e a disponibilidade',NULL,NULL,1796674701,1796674701),('verCategoria',2,'Ver categorias',NULL,NULL,1796674701,1796674701),('verCondutor',2,'Ver condutores',NULL,NULL,1796674701,1796674701),('verDashboard',2,'Ver o dashboard de ocupação',NULL,NULL,1796674701,1796674701),('verEstadoSistema',2,'Ver o estado do sistema',NULL,NULL,1796674701,1796674701),('verFaturas',2,'Ver faturas de combustível',NULL,NULL,1796674701,1796674701),('verHistoricoManutencoes',2,'Ver o histórico de manutenções',NULL,NULL,1796674701,1796674701),('verLogs',2,'Ver logs',NULL,NULL,1796674701,1796674701),('verMapa',2,'Ver o mapa',NULL,NULL,1796674701,1796674701),('verNotificacoes',2,'Ver as próprias notificações',NULL,NULL,1796674701,1796674701),('verPropriaRequisicao',2,'Ver os próprios pedidos','isRequisicaoOwner',NULL,1796674701,1796674701),('verRequisicao',2,'Ver requisições',NULL,NULL,1796674701,1796674701),('verTrilhaAprovacoes',2,'Ver quem aprovou ou recusou',NULL,NULL,1796674701,1796674701),('verUtilizador',2,'Ver contas',NULL,NULL,1796674701,1796674701),('verViatura',2,'Ver viaturas',NULL,NULL,1796674701,1796674701);
/*!40000 ALTER TABLE `auth_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auth_item_child`
--

DROP TABLE IF EXISTS `auth_item_child`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_item_child` (
  `parent` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `child` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  PRIMARY KEY (`parent`,`child`),
  KEY `child` (`child`),
  CONSTRAINT `auth_item_child_ibfk_1` FOREIGN KEY (`parent`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `auth_item_child_ibfk_2` FOREIGN KEY (`child`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_item_child`
--

LOCK TABLES `auth_item_child` WRITE;
/*!40000 ALTER TABLE `auth_item_child` DISABLE KEYS */;
INSERT INTO `auth_item_child` VALUES ('administrador','acederApp'),('colaborador','acederApp'),('coordenador','acederApp'),('administrador','acederBackoffice'),('coordenador','acederBackoffice'),('tecnico','acederBackoffice'),('colaborador','acederFrontoffice'),('colaborador','anexarFatura'),('coordenador','aprovarRequisicao'),('coordenador','atribuirViatura'),('colaborador','cancelarRequisicao'),('tecnico','concluirManutencao'),('coordenador','configurarAlertas'),('administrador','configurarParametros'),('coordenador','criarCategoria'),('coordenador','criarCondutor'),('colaborador','criarRequisicao'),('administrador','criarUtilizador'),('coordenador','criarViatura'),('coordenador','editarCategoria'),('coordenador','editarCondutor'),('tecnico','editarManutencao'),('administrador','editarUtilizador'),('coordenador','editarViatura'),('tecnico','editarViatura'),('coordenador','eliminarCategoria'),('coordenador','eliminarCondutor'),('administrador','eliminarUtilizador'),('coordenador','eliminarViatura'),('coordenador','gerirDocumentos'),('administrador','gerirPermissoes'),('administrador','gerirServicosExternos'),('coordenador','recusarRequisicao'),('administrador','redefinirPassword'),('colaborador','registarChecklist'),('tecnico','registarManutencao'),('colaborador','verCatalogo'),('coordenador','verCategoria'),('coordenador','verCondutor'),('coordenador','verDashboard'),('administrador','verEstadoSistema'),('coordenador','verFaturas'),('tecnico','verHistoricoManutencoes'),('administrador','verLogs'),('coordenador','verMapa'),('administrador','verNotificacoes'),('colaborador','verNotificacoes'),('coordenador','verNotificacoes'),('tecnico','verNotificacoes'),('colaborador','verPropriaRequisicao'),('coordenador','verRequisicao'),('coordenador','verTrilhaAprovacoes'),('administrador','verUtilizador'),('coordenador','verViatura'),('tecnico','verViatura');
/*!40000 ALTER TABLE `auth_item_child` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auth_rule`
--

DROP TABLE IF EXISTS `auth_rule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_rule` (
  `name` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `data` blob,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_rule`
--

LOCK TABLES `auth_rule` WRITE;
/*!40000 ALTER TABLE `auth_rule` DISABLE KEYS */;
INSERT INTO `auth_rule` VALUES ('isRequisicaoOwner',_binary 'O:33:\"common\\rbac\\IsRequisicaoOwnerRule\":3:{s:4:\"name\";s:17:\"isRequisicaoOwner\";s:9:\"createdAt\";i:1796674701;s:9:\"updatedAt\";i:1796674701;}',1796674701,1796674701);
/*!40000 ALTER TABLE `auth_rule` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categoria`
--

DROP TABLE IF EXISTS `categoria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categoria` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categoria`
--

LOCK TABLES `categoria` WRITE;
/*!40000 ALTER TABLE `categoria` DISABLE KEYS */;
INSERT INTO `categoria` VALUES (6,'Ligeiro','3 e 5 Lugares'),(7,'Pesados','Ate 8000Kg a 10000 KG'),(8,'Ligeiro Mercadoria','Ligeiro Mercadoria'),(9,'Mercadorias',NULL);
/*!40000 ALTER TABLE `categoria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `checklist`
--

DROP TABLE IF EXISTS `checklist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `checklist` (
  `id` int NOT NULL AUTO_INCREMENT,
  `atribuicao_id` int NOT NULL,
  `tipo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `km` int NOT NULL,
  `data_hora` datetime NOT NULL,
  `estado_geral` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `docs_a_bordo` tinyint(1) NOT NULL DEFAULT '0',
  `observacoes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-checklist-atribuicao_id` (`atribuicao_id`),
  CONSTRAINT `fk-checklist-atribuicao_id` FOREIGN KEY (`atribuicao_id`) REFERENCES `atribuicao` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `checklist`
--

LOCK TABLES `checklist` WRITE;
/*!40000 ALTER TABLE `checklist` DISABLE KEYS */;
/*!40000 ALTER TABLE `checklist` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `condutor`
--

DROP TABLE IF EXISTS `condutor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `condutor` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT '1',
  `utilizador_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-condutor-utilizador_id` (`utilizador_id`),
  CONSTRAINT `fk-condutor-utilizador_id` FOREIGN KEY (`utilizador_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `condutor`
--

LOCK TABLES `condutor` WRITE;
/*!40000 ALTER TABLE `condutor` DISABLE KEYS */;
/*!40000 ALTER TABLE `condutor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fatura_combustivel`
--

DROP TABLE IF EXISTS `fatura_combustivel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fatura_combustivel` (
  `id` int NOT NULL AUTO_INCREMENT,
  `atribuicao_id` int NOT NULL,
  `fotografia` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `litros` float DEFAULT NULL,
  `valor` float DEFAULT NULL,
  `data_registo` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-fatura_combustivel-atribuicao_id` (`atribuicao_id`),
  CONSTRAINT `fk-fatura_combustivel-atribuicao_id` FOREIGN KEY (`atribuicao_id`) REFERENCES `atribuicao` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fatura_combustivel`
--

LOCK TABLES `fatura_combustivel` WRITE;
/*!40000 ALTER TABLE `fatura_combustivel` DISABLE KEYS */;
/*!40000 ALTER TABLE `fatura_combustivel` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `favorito`
--

DROP TABLE IF EXISTS `favorito`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `favorito` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilizador_id` int NOT NULL,
  `viatura_id` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx-favorito-utilizador-viatura` (`utilizador_id`,`viatura_id`),
  KEY `idx-favorito-viatura_id` (`viatura_id`),
  CONSTRAINT `fk-favorito-utilizador_id` FOREIGN KEY (`utilizador_id`) REFERENCES `user` (`id`),
  CONSTRAINT `fk-favorito-viatura_id` FOREIGN KEY (`viatura_id`) REFERENCES `viatura` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favorito`
--

LOCK TABLES `favorito` WRITE;
/*!40000 ALTER TABLE `favorito` DISABLE KEYS */;
/*!40000 ALTER TABLE `favorito` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `log_auditoria`
--

DROP TABLE IF EXISTS `log_auditoria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `log_auditoria` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilizador_id` int DEFAULT NULL,
  `canal` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nivel` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `acao` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tabela_afetada` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registo_id` int DEFAULT NULL,
  `detalhe` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data_hora` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-log_auditoria-utilizador_id` (`utilizador_id`),
  CONSTRAINT `fk-log_auditoria-utilizador_id` FOREIGN KEY (`utilizador_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `log_auditoria`
--

LOCK TABLES `log_auditoria` WRITE;
/*!40000 ALTER TABLE `log_auditoria` DISABLE KEYS */;
INSERT INTO `log_auditoria` VALUES (1,18,'backoffice','info','Aprovou o pedido','requisicao',1,'Viatura 07-SO-68','2026-12-07 21:10:07'),(2,1,'backoffice','info','Editou o utilizador','user',19,'coordenador (coordenador)','2026-12-17 20:01:49'),(3,19,'backoffice','info','Aprovou o pedido','requisicao',7,'Viatura 07-SO-68','2026-12-17 20:29:37'),(4,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 18:24:52'),(5,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 18:26:12'),(6,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 18:27:27'),(7,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 18:28:06'),(8,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 18:29:44'),(9,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 18:30:21'),(10,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 18:33:00'),(11,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 18:34:06'),(12,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 18:34:48'),(13,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 18:35:25'),(14,21,'app','info','Criou o pedido','requisicao',8,'Destino TesteCategoria','2026-12-27 18:36:53'),(15,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 18:57:47'),(16,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 18:58:26'),(17,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:08:57'),(18,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:09:34'),(19,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:11:02'),(20,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:11:38'),(21,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:12:49'),(22,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:13:25'),(23,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:14:56'),(24,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:15:33'),(25,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:17:08'),(26,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:17:44'),(27,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:19:29'),(28,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:20:09'),(29,21,'app','info','Fez a receção','requisicao',1,NULL,'2026-12-27 19:20:53'),(30,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:21:22'),(31,21,'app','info','Fez a entrega','requisicao',1,NULL,'2026-12-27 19:22:43'),(32,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:24:42'),(33,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:24:43'),(34,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:24:44'),(35,21,'app','info','Iniciou sessão na app','user',21,'colaborador','2026-12-27 19:25:24');
/*!40000 ALTER TABLE `log_auditoria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `manutencao`
--

DROP TABLE IF EXISTS `manutencao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `manutencao` (
  `id` int NOT NULL AUTO_INCREMENT,
  `viatura_id` int NOT NULL,
  `tecnico_id` int DEFAULT NULL,
  `data` date NOT NULL,
  `tipo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `km` int DEFAULT NULL,
  `horas_trabalho` float DEFAULT NULL,
  `descricao` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `trabalho_feito` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `idx-manutencao-viatura_id` (`viatura_id`),
  KEY `idx-manutencao-tecnico_id` (`tecnico_id`),
  CONSTRAINT `fk-manutencao-tecnico_id` FOREIGN KEY (`tecnico_id`) REFERENCES `user` (`id`),
  CONSTRAINT `fk-manutencao-viatura_id` FOREIGN KEY (`viatura_id`) REFERENCES `viatura` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manutencao`
--

LOCK TABLES `manutencao` WRITE;
/*!40000 ALTER TABLE `manutencao` DISABLE KEYS */;
/*!40000 ALTER TABLE `manutencao` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migration`
--

DROP TABLE IF EXISTS `migration`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migration` (
  `version` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `apply_time` int DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migration`
--

LOCK TABLES `migration` WRITE;
/*!40000 ALTER TABLE `migration` DISABLE KEYS */;
INSERT INTO `migration` VALUES ('m000000_000000_base',1792519570),('m130524_201442_init',1792519573),('m140506_102106_rbac_init',1792521608),('m170907_052038_rbac_add_index_on_auth_assignment_user_id',1792521608),('m180523_151638_rbac_updates_indexes_without_prefix',1792521608),('m190124_110200_add_verification_token_column_to_user_table',1792519573),('m200409_110543_rbac_update_mssql_trigger',1792521608),('m261020_194049_create_categoria_table',1792525489),('m261020_194339_create_viatura_table',1792525489),('m261020_194635_create_condutor_table',1792525660),('m261020_194711_create_ausencia_condutor_table',1792525661),('m261020_194759_create_requisicao_table',1792525724),('m261020_194816_create_atribuicao_table',1792525724),('m261020_195003_create_checklist_table',1792525879),('m261020_195019_create_anexo_table',1792525879),('m261020_195041_create_fatura_combustivel_table',1792525879),('m261020_195057_create_localizacao_table',1792525879),('m261020_195135_create_alerta_table',1792525928),('m261020_195150_create_notificacao_table',1792525928),('m261020_195320_create_orcamento_compra_table',1792526492),('m261020_195521_create_item_orcamento_table',1792526492),('m261020_195535_create_necessidade_manutencao_table',1792526492),('m261020_200055_create_manutencao_table',1792526492),('m261020_200111_create_peca_table',1792526492),('m261020_200624_create_perfil_table',1792526916),('m261020_200637_create_log_auditoria_table',1792526917),('m261020_200705_create_parametro_table',1792526917),('m261020_200817_create_servico_externo_table',1792526917),('m261020_200907_seed_parametro',1792527096),('m261029_190000_add_role_to_perfil_table',1793306533),('m261126_100000_drop_role_from_perfil_table',1795723159),('m261130_192229_add_link_trajeto_to_requisicao_table',1796066785),('m261130_192229_add_utilizador_id_to_condutor_table',1796066785),('m261130_192230_drop_condutor_id_from_atribuicao_table',1796066785),('m261130_192230_drop_tabelas_fora_do_ambito',1796066786),('m261130_194545_drop_carta_from_condutor_perfil',1796068131),('m261203_203958_dadosFicticios',1796331180),('m261207_185620_add_trabalho_feito_column_to_manutencao_table',1796670025),('m261207_185620_drop_peca_table',1796670025),('m261207_200000_add_google_calendar_columns',1796677701),('m261217_190000_delete_localizacao_intervalo_seg_from_parametro',1797534108),('m261217_191000_delete_logs_retencao_dias_from_parametro',1797534782),('m261227_200000_create_favorito_table',1798395889);
/*!40000 ALTER TABLE `migration` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notificacao`
--

DROP TABLE IF EXISTS `notificacao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notificacao` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilizador_id` int NOT NULL,
  `requisicao_id` int DEFAULT NULL,
  `alerta_id` int DEFAULT NULL,
  `tipo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `titulo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mensagem` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lida` tinyint(1) NOT NULL DEFAULT '0',
  `data_envio` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-notificacao-utilizador_id` (`utilizador_id`),
  KEY `idx-notificacao-requisicao_id` (`requisicao_id`),
  KEY `idx-notificacao-alerta_id` (`alerta_id`),
  CONSTRAINT `fk-notificacao-alerta_id` FOREIGN KEY (`alerta_id`) REFERENCES `alerta` (`id`),
  CONSTRAINT `fk-notificacao-requisicao_id` FOREIGN KEY (`requisicao_id`) REFERENCES `requisicao` (`id`),
  CONSTRAINT `fk-notificacao-utilizador_id` FOREIGN KEY (`utilizador_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notificacao`
--

LOCK TABLES `notificacao` WRITE;
/*!40000 ALTER TABLE `notificacao` DISABLE KEYS */;
INSERT INTO `notificacao` VALUES (1,18,7,NULL,'pedido','Novo pedido de viatura','utilizador.demo pediu uma viatura de 2026-12-23 a 2026-12-23.',0,'2026-12-17 20:27:48'),(2,19,7,NULL,'pedido','Novo pedido de viatura','utilizador.demo pediu uma viatura de 2026-12-23 a 2026-12-23.',0,'2026-12-17 20:27:48'),(3,34,7,NULL,'pedido','Novo pedido de viatura','utilizador.demo pediu uma viatura de 2026-12-23 a 2026-12-23.',0,'2026-12-17 20:27:48');
/*!40000 ALTER TABLE `notificacao` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parametro`
--

DROP TABLE IF EXISTS `parametro`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parametro` (
  `id` int NOT NULL AUTO_INCREMENT,
  `atualizado_por` int DEFAULT NULL,
  `chave` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `valor` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `atualizado_em` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chave` (`chave`),
  KEY `idx-parametro-atualizado_por` (`atualizado_por`),
  CONSTRAINT `fk-parametro-atualizado_por` FOREIGN KEY (`atualizado_por`) REFERENCES `user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parametro`
--

LOCK TABLES `parametro` WRITE;
/*!40000 ALTER TABLE `parametro` DISABLE KEYS */;
INSERT INTO `parametro` VALUES (1,NULL,'alerta_dias_seguro','30','2026-10-20 20:11:36'),(2,NULL,'alerta_dias_inspecao','30','2026-10-20 20:11:36'),(3,NULL,'alerta_dias_iuc','30','2026-10-20 20:11:36'),(4,NULL,'alerta_dias_revisao','30','2026-10-20 20:11:36'),(5,NULL,'requisicao_antecedencia_min_dias','1','2026-10-20 20:11:36'),(6,NULL,'requisicao_duracao_max_dias','15','2026-10-20 20:11:36'),(7,NULL,'viatura_parada_dias','30','2026-10-20 20:11:36'),(9,NULL,'sessao_expiracao_min','60','2026-10-20 20:11:36');
/*!40000 ALTER TABLE `parametro` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `perfil`
--

DROP TABLE IF EXISTS `perfil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `perfil` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `nome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `telemovel` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `departamento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `idx-perfil-user_id` (`user_id`),
  CONSTRAINT `fk-perfil-user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `perfil`
--

LOCK TABLES `perfil` WRITE;
/*!40000 ALTER TABLE `perfil` DISABLE KEYS */;
INSERT INTO `perfil` VALUES (1,1,'Admin',NULL,NULL),(10,18,'vitor.leonardo',NULL,NULL),(11,19,'coordenador',NULL,NULL),(12,20,'tecnico',NULL,NULL),(13,21,'colaborador',NULL,NULL),(14,22,'Teste',NULL,NULL),(15,23,'Joana',NULL,NULL);
/*!40000 ALTER TABLE `perfil` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `requisicao`
--

DROP TABLE IF EXISTS `requisicao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `requisicao` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilizador_id` int NOT NULL,
  `categoria_id` int NOT NULL,
  `data_inicio` date NOT NULL,
  `data_fim` date NOT NULL,
  `destino` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `motivo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendente',
  `motivo_recusa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data_pedido` datetime NOT NULL,
  `link_trajeto` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `idx-requisicao-utilizador_id` (`utilizador_id`),
  KEY `idx-requisicao-categoria_id` (`categoria_id`),
  CONSTRAINT `fk-requisicao-categoria_id` FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`id`),
  CONSTRAINT `fk-requisicao-utilizador_id` FOREIGN KEY (`utilizador_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `requisicao`
--

LOCK TABLES `requisicao` WRITE;
/*!40000 ALTER TABLE `requisicao` DISABLE KEYS */;
INSERT INTO `requisicao` VALUES (1,21,6,'2026-12-07','2026-12-08','Porto','Visita a um cliente','aprovada',NULL,'2026-11-30 19:40:59',NULL),(2,21,6,'2026-12-14','2026-12-16','Coimbra','Formacao','pendente',NULL,'2026-11-30 19:40:59',NULL),(7,36,6,'2026-12-23','2026-12-23','Leiria','Trabalho','aprovada',NULL,'2026-12-17 20:27:48','https://maps.app.goo.gl/zUFagZaXxb7qAxQE9');
/*!40000 ALTER TABLE `requisicao` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `servico_externo`
--

DROP TABLE IF EXISTS `servico_externo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `servico_externo` (
  `id` int NOT NULL AUTO_INCREMENT,
  `atualizado_por` int DEFAULT NULL,
  `nome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `credenciais` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT '0',
  `atualizado_em` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-servico_externo-atualizado_por` (`atualizado_por`),
  CONSTRAINT `fk-servico_externo-atualizado_por` FOREIGN KEY (`atualizado_por`) REFERENCES `user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `servico_externo`
--

LOCK TABLES `servico_externo` WRITE;
/*!40000 ALTER TABLE `servico_externo` DISABLE KEYS */;
INSERT INTO `servico_externo` VALUES (1,1,'Google Calendar',NULL,0,'2026-12-17 20:07:31');
/*!40000 ALTER TABLE `servico_externo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `auth_key` varchar(32) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `password_reset_token` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `status` smallint NOT NULL DEFAULT '10',
  `created_at` int NOT NULL,
  `updated_at` int NOT NULL,
  `verification_token` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `password_reset_token` (`password_reset_token`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'Admin','8a56332066cf750a6510ab34e4af2778','$2y$13$3SxxqaKVA2sN5RKt0Jmk6.ehLKr5lsyHcxUMjFxqZ.JMhGPOH3n1m',NULL,'admin@frotagest.test',10,1792528128,1797537502,NULL),(18,'vitor.leonardo','2a4a510b59028fc1abd1e13e9a605f86','$2y$13$3SxxqaKVA2sN5RKt0Jmk6.ehLKr5lsyHcxUMjFxqZ.JMhGPOH3n1m',NULL,'vitor.leonardo@frotagest.test',10,1793307167,1793307167,NULL),(19,'coordenador','a1a2da7101ae20942cf7a5de63f144a0','$2y$13$3SxxqaKVA2sN5RKt0Jmk6.ehLKr5lsyHcxUMjFxqZ.JMhGPOH3n1m',NULL,'coordenador@frotagest.test',10,1793308727,1797537709,NULL),(20,'tecnico','54fcbef65b7e738be10c5ed41093a2aa','$2y$13$3SxxqaKVA2sN5RKt0Jmk6.ehLKr5lsyHcxUMjFxqZ.JMhGPOH3n1m',NULL,'tecnico@frotagest.test',10,1793308728,1794738585,NULL),(21,'colaborador','ded534bdcf5f95e7ab6be71ef9333a0f','$2y$13$3SxxqaKVA2sN5RKt0Jmk6.ehLKr5lsyHcxUMjFxqZ.JMhGPOH3n1m',NULL,'colaborador@frotagest.test',10,1793308728,1794738625,NULL),(22,'Teste','46d61fef72a4847d4f7b55dd3531dad4','$2y$13$3SxxqaKVA2sN5RKt0Jmk6.ehLKr5lsyHcxUMjFxqZ.JMhGPOH3n1m',NULL,'teste@frotagest.test',10,1794739821,1794739899,NULL),(23,'Joana','404661ccf66c49ef42f9d5ff444ef2f4','$2y$13$3SxxqaKVA2sN5RKt0Jmk6.ehLKr5lsyHcxUMjFxqZ.JMhGPOH3n1m',NULL,'joana@frotagest.test',0,1795115832,1795117383,NULL),(33,'admin.demo','2ea299b9a7aa23660aed754228659a74','$2y$13$3SxxqaKVA2sN5RKt0Jmk6.ehLKr5lsyHcxUMjFxqZ.JMhGPOH3n1m',NULL,'admin.demo@frotagest.test',10,1796331179,1796331179,NULL),(34,'gestor.demo','9ba5a83af38275691bee96320a4e5e96','$2y$13$3SxxqaKVA2sN5RKt0Jmk6.ehLKr5lsyHcxUMjFxqZ.JMhGPOH3n1m',NULL,'gestor.demo@frotagest.test',10,1796331179,1796331179,NULL),(35,'condutor.demo','8e48cb9471a769ea21e062fb783100ef','$2y$13$3SxxqaKVA2sN5RKt0Jmk6.ehLKr5lsyHcxUMjFxqZ.JMhGPOH3n1m',NULL,'condutor.demo@frotagest.test',10,1796331179,1796331179,NULL),(36,'utilizador.demo','124770a568e69f652e9b0ff2c88548ff','$2y$13$3SxxqaKVA2sN5RKt0Jmk6.ehLKr5lsyHcxUMjFxqZ.JMhGPOH3n1m',NULL,'utilizador.demo@frotagest.test',10,1796331179,1796331179,NULL);
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `viatura`
--

DROP TABLE IF EXISTS `viatura`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `viatura` (
  `id` int NOT NULL AUTO_INCREMENT,
  `categoria_id` int NOT NULL,
  `matricula` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `marca` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `modelo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `combustivel` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `caracteristicas` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qr_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'disponivel',
  `km_atual` int NOT NULL DEFAULT '0',
  `calendar_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `matricula` (`matricula`),
  KEY `idx-viatura-categoria_id` (`categoria_id`),
  CONSTRAINT `fk-viatura-categoria_id` FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `viatura`
--

LOCK TABLES `viatura` WRITE;
/*!40000 ALTER TABLE `viatura` DISABLE KEYS */;
INSERT INTO `viatura` VALUES (9,6,'07-SO-68','Citroen','Cangu','Diesel','5 Portas\r\nAC\r\nGPS',NULL,NULL,'disponivel',100,NULL),(10,6,'78-DE-68','Opel','Corsa','Diesel','5 Portas\r\nGPS\r\nAC',NULL,NULL,'disponivel',2334,NULL),(11,6,'10-GV-74','Peugeot','208','Diesel','5 lugares, ar condicionado',NULL,NULL,'disponivel',0,NULL),(12,6,'19-30-VV','Toyota','Yaris','Híbrido','5 lugares, ar condicionado',NULL,NULL,'disponivel',0,NULL),(13,9,'80-DE-87','Ford','Transit','Diesel','Carrinha de carga, 3 lugares',NULL,NULL,'disponivel',0,NULL);
/*!40000 ALTER TABLE `viatura` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-30 19:13:50
