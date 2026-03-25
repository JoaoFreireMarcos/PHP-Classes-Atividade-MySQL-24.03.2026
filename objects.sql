-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 24/03/2026 às 20:18
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `objects`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `instancias`
--

CREATE TABLE `instancias` (
  `nome` varchar(254) NOT NULL,
  `hino` varchar(254) NOT NULL,
  `popu` int(11) NOT NULL,
  `distsp` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `instancias`
--

INSERT INTO `instancias` (`nome`, `hino`, `popu`, `distsp`) VALUES
('Piracicaba', 'Numa saudade, que punge e mata...', 440837, 384),
('Sorocaba', 'Saudamos-te, querida Sorocaba. Com muito júbilo e acendrado amor...', 762172, 421);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `instancias`
--
ALTER TABLE `instancias`
  ADD PRIMARY KEY (`nome`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
