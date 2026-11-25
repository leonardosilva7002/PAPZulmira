-- ============================================================
--  GymManager - Base de dados
--  Importar no phpMyAdmin (separador "Importar") ou com:
--  mysql -u root < gymmanager.sql
-- ============================================================
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS gymmanager DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gymmanager;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS mensagens, mensalidades, inscricoes, clientes, horarios, servicos, planos, admins;
SET FOREIGN_KEY_CHECKS = 1;

-- Utilizadores do gestor (so o gestor os usa; o site nunca os le)
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE planos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(60) NOT NULL,
  descricao VARCHAR(255) NOT NULL DEFAULT '',
  preco DECIMAL(6,2) NOT NULL,
  beneficios TEXT,                       -- um beneficio por linha
  cor ENUM('verde','amarelo','azul','vermelho') NOT NULL DEFAULT 'verde',
  destaque TINYINT(1) NOT NULL DEFAULT 0,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  ordem INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE servicos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(80) NOT NULL,
  descricao TEXT,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  ordem INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE horarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  servico_id INT NULL,
  nome VARCHAR(80) NOT NULL,
  dia_semana TINYINT NOT NULL,           -- 1 = segunda ... 7 = domingo
  hora_inicio TIME NOT NULL,
  hora_fim TIME NOT NULL,
  instrutor VARCHAR(80) NOT NULL DEFAULT '',
  sala VARCHAR(40) NOT NULL DEFAULT '',
  vagas SMALLINT NOT NULL DEFAULT 0,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (servico_id) REFERENCES servicos(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  telefone VARCHAR(20) NOT NULL DEFAULT '',
  data_nascimento DATE NULL,
  estado ENUM('pendente','ativo','inativo') NOT NULL DEFAULT 'pendente',
  notas TEXT,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE inscricoes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  plano_id INT NOT NULL,
  data_inicio DATE NOT NULL,
  data_fim DATE NULL,
  estado ENUM('pendente','ativa','cancelada') NOT NULL DEFAULT 'pendente',
  origem ENUM('site','gestor') NOT NULL DEFAULT 'gestor',
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
  FOREIGN KEY (plano_id) REFERENCES planos(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE mensalidades (
  id INT AUTO_INCREMENT PRIMARY KEY,
  inscricao_id INT NOT NULL,
  cliente_id INT NOT NULL,
  referencia DATE NOT NULL,              -- primeiro dia do mes a que respeita
  valor DECIMAL(6,2) NOT NULL,
  data_vencimento DATE NOT NULL,
  data_pagamento DATE NULL,
  metodo ENUM('numerario','multibanco','mbway','transferencia') NULL,
  estado ENUM('pendente','paga','anulada') NOT NULL DEFAULT 'pendente',
  UNIQUE KEY uq_inscricao_mes (inscricao_id, referencia),
  FOREIGN KEY (inscricao_id) REFERENCES inscricoes(id) ON DELETE CASCADE,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE mensagens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL,
  assunto VARCHAR(120) NOT NULL,
  mensagem TEXT NOT NULL,
  lida TINYINT(1) NOT NULL DEFAULT 0,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
--  Dados de exemplo
-- ============================================================

-- Acesso ao gestor:  admin@gymmanager.pt  /  Admin123!   (mudar em Perfil)
INSERT INTO admins (nome, email, password_hash) VALUES
('Administrador', 'admin@gymmanager.pt', '$2y$10$Zj7NmfN8/e0yovfpdl5vsO950XAV21cJf1zcQc7jD.DfO9R4FlC2a');

INSERT INTO planos (nome, descricao, preco, beneficios, cor, destaque, ordem) VALUES
('Base', 'Sala de musculação e cardio, sem compromisso.', 24.90,
 'Sala de musculação e cardio\nBalneários e cacifos\nAvaliação física inicial', 'verde', 0, 1),
('Aulas', 'Tudo do Base, mais aulas de grupo à escolha.', 34.90,
 'Tudo do plano Base\nAulas de grupo ilimitadas\nReserva de vaga na receção', 'amarelo', 1, 2),
('Completo', 'Treino acompanhado com plano personalizado.', 44.90,
 'Tudo do plano Aulas\nPlano de treino personalizado\nReavaliação a cada 2 meses\nToalha incluída', 'azul', 0, 3),
('Duo', 'Dois membros, um só pagamento mensal.', 59.90,
 'Dois acessos ao plano Aulas\nPagamento único\nTrazer um amigo uma vez por mês', 'vermelho', 0, 4);

INSERT INTO servicos (nome, descricao, ordem) VALUES
('Musculação', 'Sala com máquinas guiadas, pesos livres e zona funcional. Há sempre um técnico de serviço para tirar dúvidas.', 1),
('Cardio', 'Passadeiras, bicicletas e elípticas numa zona com ar condicionado e vista para a rua.', 2),
('Spinning', 'Aulas de bicicleta em grupo com música, intervalos e controlo de intensidade.', 3),
('Yoga', 'Aulas de força, equilíbrio e mobilidade, adequadas a quem está a começar.', 4),
('Treino funcional', 'Circuitos de corpo inteiro com peso corporal, kettlebells e elásticos.', 5),
('Treino personalizado', 'Sessões individuais com um treinador, com objetivos e avaliação de progresso.', 6);

INSERT INTO horarios (servico_id, nome, dia_semana, hora_inicio, hora_fim, instrutor, sala, vagas) VALUES
(3,'Spinning',1,'07:30','08:15','Rui Matos','Sala 1',16),
(5,'Funcional',1,'18:30','19:15','Marta Lopes','Sala 2',14),
(4,'Yoga',1,'19:30','20:30','Inês Faria','Sala 2',12),
(3,'Spinning',2,'18:30','19:15','Rui Matos','Sala 1',16),
(5,'Funcional',2,'12:30','13:15','Marta Lopes','Sala 2',14),
(4,'Yoga',3,'07:30','08:30','Inês Faria','Sala 2',12),
(3,'Spinning',3,'19:00','19:45','Rui Matos','Sala 1',16),
(5,'Funcional',4,'18:30','19:15','Marta Lopes','Sala 2',14),
(4,'Yoga',4,'19:30','20:30','Inês Faria','Sala 2',12),
(3,'Spinning',5,'07:30','08:15','Rui Matos','Sala 1',16),
(5,'Funcional',5,'12:30','13:15','Marta Lopes','Sala 2',14),
(3,'Spinning',6,'10:00','10:45','Rui Matos','Sala 1',16),
(4,'Yoga',6,'11:00','12:00','Inês Faria','Sala 2',12),
(5,'Funcional',7,'10:00','10:45','Marta Lopes','Sala 2',14);

INSERT INTO clientes (nome, email, telefone, data_nascimento, estado, notas) VALUES
('Ana Ribeiro','ana.ribeiro@exemplo.pt','912 000 001','1994-03-12','ativo',''),
('Bruno Carvalho','bruno.carvalho@exemplo.pt','912 000 002','1989-07-30','ativo','Lesão antiga no ombro direito.'),
('Carla Mendes','carla.mendes@exemplo.pt','912 000 003','2001-11-05','ativo',''),
('Daniel Sousa','daniel.sousa@exemplo.pt','912 000 004','1997-01-22','ativo',''),
('Eva Martins','eva.martins@exemplo.pt','912 000 005','1985-09-14','ativo','Prefere aulas de manhã.'),
('Filipe Costa','filipe.costa@exemplo.pt','912 000 006','1992-05-03','ativo',''),
('Graça Pinto','graca.pinto@exemplo.pt','912 000 007','1978-12-18','ativo',''),
('Hugo Almeida','hugo.almeida@exemplo.pt','912 000 008','2003-02-27','ativo',''),
('Inês Teixeira','ines.teixeira@exemplo.pt','912 000 009','1999-08-09','pendente','Pedido feito pelo site.'),
('João Fernandes','joao.fernandes@exemplo.pt','912 000 010','1990-04-16','inativo','Mudou de cidade.');

INSERT INTO inscricoes (cliente_id, plano_id, data_inicio, data_fim, estado, origem) VALUES
(1,2,CURDATE() - INTERVAL 4 MONTH,NULL,'ativa','gestor'),
(2,3,CURDATE() - INTERVAL 4 MONTH,NULL,'ativa','gestor'),
(3,1,CURDATE() - INTERVAL 4 MONTH,NULL,'ativa','site'),
(4,2,CURDATE() - INTERVAL 4 MONTH,NULL,'ativa','gestor'),
(5,4,CURDATE() - INTERVAL 4 MONTH,NULL,'ativa','gestor'),
(6,1,CURDATE() - INTERVAL 4 MONTH,NULL,'ativa','site'),
(7,3,CURDATE() - INTERVAL 4 MONTH,NULL,'ativa','gestor'),
(8,2,CURDATE() - INTERVAL 4 MONTH,NULL,'ativa','site'),
(9,2,CURDATE(),NULL,'pendente','site'),
(10,1,CURDATE() - INTERVAL 8 MONTH,CURDATE() - INTERVAL 3 MONTH,'cancelada','gestor');

-- Mensalidades dos ultimos 3 meses para as inscricoes ativas
INSERT INTO mensalidades (inscricao_id, cliente_id, referencia, valor, data_vencimento, data_pagamento, metodo, estado)
SELECT i.id, i.cliente_id,
  CAST(DATE_FORMAT(CURDATE() - INTERVAL m.off MONTH, '%Y-%m-01') AS DATE),
  p.preco,
  CAST(DATE_FORMAT(CURDATE() - INTERVAL m.off MONTH, '%Y-%m-08') AS DATE),
  IF(m.off = 2 OR (m.off = 1 AND i.id NOT IN (3,6)) OR (m.off = 0 AND i.id IN (1,2,4)),
     CAST(DATE_FORMAT(CURDATE() - INTERVAL m.off MONTH, '%Y-%m-06') AS DATE), NULL),
  IF(m.off = 2 OR (m.off = 1 AND i.id NOT IN (3,6)) OR (m.off = 0 AND i.id IN (1,2,4)),
     ELT(1 + i.id MOD 4, 'numerario','multibanco','mbway','transferencia'), NULL),
  IF(m.off = 2 OR (m.off = 1 AND i.id NOT IN (3,6)) OR (m.off = 0 AND i.id IN (1,2,4)),
     'paga', 'pendente')
FROM inscricoes i
JOIN planos p ON p.id = i.plano_id
JOIN (SELECT 2 AS off UNION ALL SELECT 1 UNION ALL SELECT 0) m
WHERE i.estado = 'ativa';

INSERT INTO mensagens (nome, email, assunto, mensagem, lida) VALUES
('Miguel Araújo','miguel.araujo@exemplo.pt','Aula experimental','Boa tarde, gostava de saber se é possível fazer uma aula experimental de spinning antes de me inscrever.',0),
('Sofia Nunes','sofia.nunes@exemplo.pt','Horário de verão','O horário de funcionamento muda durante o mês de agosto?',0),
('Tiago Rocha','tiago.rocha@exemplo.pt','Plano Duo','Eu e a minha namorada queremos o plano Duo. Podemos ir aí tratar disso esta semana?',1);
