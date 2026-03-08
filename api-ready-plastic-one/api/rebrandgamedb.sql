-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 03-02-2026 a las 16:37:53
-- Versión del servidor: 8.0.44-0ubuntu0.24.04.1
-- Versión de PHP: 8.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `rebrandgamedb`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `game_settings`
--

CREATE TABLE `game_settings` (
  `id` int NOT NULL,
  `active_day` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `juegos_scoresV3`
--

CREATE TABLE `juegos_scoresV3` (
  `id` int NOT NULL,
  `user_id` bigint NOT NULL,
  `played_day` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `serie` varchar(255) NOT NULL,
  `game_name` varchar(255) NOT NULL,
  `user_name` varchar(30) NOT NULL,
  `user_score` float NOT NULL DEFAULT '0',
  `user_mail` varchar(255) NOT NULL,
  `pais` varchar(255) DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `avatarconvai_logs`
--
ALTER TABLE `avatarconvai_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `game_settings`
--
ALTER TABLE `game_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `juegos_scoresV3`
--
ALTER TABLE `juegos_scoresV3`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `avatarconvai_logs`
--
ALTER TABLE `avatarconvai_logs`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=168;

--
-- AUTO_INCREMENT de la tabla `game_settings`
--
ALTER TABLE `game_settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `juegos_scoresV3`
--
ALTER TABLE `juegos_scoresV3`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
INSERT INTO game_settings (active_day) VALUES (1);
