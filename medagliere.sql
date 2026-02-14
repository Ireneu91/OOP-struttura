-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Creato il: Feb 14, 2026 alle 16:48
-- Versione del server: 11.6.2-MariaDB
-- Versione PHP: 8.2.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `medagliere`
--

-- --------------------------------------------------------

--
-- Struttura della tabella `account`
--

CREATE TABLE `account` (
  `aid` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(128) NOT NULL,
  `email` varchar(50) NOT NULL,
  `active` tinyint(1) NOT NULL,
  `uid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `account`
--

INSERT INTO `account` (`aid`, `username`, `password`, `email`, `active`, `uid`) VALUES
(1, 'admin', 'a1b8b4b5ef346b08f0b6d4acd9c5ad8b', 'pippo@gmail.com', 1, 1);

-- --------------------------------------------------------

--
-- Struttura della tabella `classifica`
--

CREATE TABLE `classifica` (
  `idsquadra` int(11) NOT NULL,
  `punteggio` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `classifica`
--

INSERT INTO `classifica` (`idsquadra`, `punteggio`) VALUES
(1, 34),
(2, 13),
(3, 0),
(4, 0),
(5, 0),
(6, 0),
(7, 0),
(8, 0),
(9, 0);

-- --------------------------------------------------------

--
-- Struttura della tabella `medaglie`
--

CREATE TABLE `medaglie` (
  `idmedaglia` int(11) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `valore` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `medaglie`
--

INSERT INTO `medaglie` (`idmedaglia`, `tipo`, `valore`) VALUES
(1, 'oro', 6),
(2, 'argento', 3),
(3, 'bronzo', 1);

-- --------------------------------------------------------

--
-- Struttura della tabella `ruoli`
--

CREATE TABLE `ruoli` (
  `rid` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struttura della tabella `squadre`
--

CREATE TABLE `squadre` (
  `idsquadra` int(11) NOT NULL,
  `nomesquadra` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `squadre`
--

INSERT INTO `squadre` (`idsquadra`, `nomesquadra`) VALUES
(1, 'italia'),
(2, 'francia'),
(3, 'irlanda'),
(4, 'spagna'),
(5, 'cina'),
(6, 'marocco'),
(7, 'perù'),
(8, 'canada'),
(9, 'finlandia');

-- --------------------------------------------------------

--
-- Struttura della tabella `squadremedaglie`
--

CREATE TABLE `squadremedaglie` (
  `idsquadra` int(11) NOT NULL,
  `idmedaglia` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `squadremedaglie`
--

INSERT INTO `squadremedaglie` (`idsquadra`, `idmedaglia`) VALUES
(1, 1),
(1, 1),
(1, 1),
(2, 3),
(1, 3),
(1, 1),
(1, 1),
(1, 1),
(2, 1),
(6, 2),
(2, 1),
(8, 1),
(1, 2);

-- --------------------------------------------------------

--
-- Struttura della tabella `utenti`
--

CREATE TABLE `utenti` (
  `uid` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL,
  `cognome` varchar(50) NOT NULL,
  `data_nascita` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `utenti`
--

INSERT INTO `utenti` (`uid`, `nome`, `cognome`, `data_nascita`) VALUES
(1, 'pippo', 'pippino', '1999-12-02');

-- --------------------------------------------------------

--
-- Struttura della tabella `utenti_ruolo`
--

CREATE TABLE `utenti_ruolo` (
  `id` int(11) NOT NULL,
  `aid` int(11) NOT NULL,
  `rid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`aid`);

--
-- Indici per le tabelle `classifica`
--
ALTER TABLE `classifica`
  ADD PRIMARY KEY (`idsquadra`);

--
-- Indici per le tabelle `medaglie`
--
ALTER TABLE `medaglie`
  ADD PRIMARY KEY (`idmedaglia`);

--
-- Indici per le tabelle `ruoli`
--
ALTER TABLE `ruoli`
  ADD PRIMARY KEY (`rid`);

--
-- Indici per le tabelle `squadre`
--
ALTER TABLE `squadre`
  ADD PRIMARY KEY (`idsquadra`);

--
-- Indici per le tabelle `squadremedaglie`
--
ALTER TABLE `squadremedaglie`
  ADD KEY `id-medaglia` (`idmedaglia`),
  ADD KEY `id-squadra` (`idsquadra`);

--
-- Indici per le tabelle `utenti`
--
ALTER TABLE `utenti`
  ADD PRIMARY KEY (`uid`);

--
-- Indici per le tabelle `utenti_ruolo`
--
ALTER TABLE `utenti_ruolo`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT per le tabelle scaricate
--

--
-- AUTO_INCREMENT per la tabella `account`
--
ALTER TABLE `account`
  MODIFY `aid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT per la tabella `classifica`
--
ALTER TABLE `classifica`
  MODIFY `idsquadra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT per la tabella `medaglie`
--
ALTER TABLE `medaglie`
  MODIFY `idmedaglia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT per la tabella `ruoli`
--
ALTER TABLE `ruoli`
  MODIFY `rid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT per la tabella `squadre`
--
ALTER TABLE `squadre`
  MODIFY `idsquadra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT per la tabella `utenti`
--
ALTER TABLE `utenti`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT per la tabella `utenti_ruolo`
--
ALTER TABLE `utenti_ruolo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Limiti per le tabelle scaricate
--

--
-- Limiti per la tabella `classifica`
--
ALTER TABLE `classifica`
  ADD CONSTRAINT `classifica_ibfk_1` FOREIGN KEY (`idsquadra`) REFERENCES `squadre` (`idsquadra`) ON UPDATE CASCADE;

--
-- Limiti per la tabella `squadremedaglie`
--
ALTER TABLE `squadremedaglie`
  ADD CONSTRAINT `squadremedaglie_ibfk_1` FOREIGN KEY (`idmedaglia`) REFERENCES `medaglie` (`idmedaglia`),
  ADD CONSTRAINT `squadremedaglie_ibfk_2` FOREIGN KEY (`idsquadra`) REFERENCES `squadre` (`idsquadra`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
