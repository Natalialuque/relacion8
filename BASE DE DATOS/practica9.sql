-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: BD
-- Tiempo de generación: 15-12-2026 a las 20:53:27
-- Versión del servidor: 26.10.0
-- Versión de PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `practica9`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `acl_roles`
--

CREATE TABLE `acl_roles` (
  `cod_acl_role` int NOT NULL,
  `nombre` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `perm1` tinyint(1) NOT NULL DEFAULT '0',
  `perm2` tinyint(1) NOT NULL DEFAULT '0',
  `perm3` tinyint(1) NOT NULL DEFAULT '0',
  `perm4` tinyint(1) NOT NULL DEFAULT '0',
  `perm5` tinyint(1) NOT NULL DEFAULT '0',
  `perm6` tinyint(1) NOT NULL DEFAULT '0',
  `perm7` tinyint(1) NOT NULL DEFAULT '0',
  `perm8` tinyint(1) NOT NULL DEFAULT '0',
  `perm9` tinyint(1) NOT NULL DEFAULT '0',
  `perm10` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `acl_roles`
--

INSERT INTO `acl_roles` (`cod_acl_role`, `nombre`, `perm1`, `perm2`, `perm3`, `perm4`, `perm5`, `perm6`, `perm7`, `perm8`, `perm9`, `perm10`) VALUES
(1, 'normales', 1, 0, 0, 0, 0, 0, 0, 0, 0, 0),
(2, 'administradores', 1, 1, 1, 0, 0, 0, 0, 0, 0, 0),
(3, 'consultores', 1, 1, 0, 0, 0, 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `acl_usuarios`
--

CREATE TABLE `acl_usuarios` (
  `cod_acl_usuario` int NOT NULL,
  `nick` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `nombre` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL DEFAULT '',
  `contrasenia` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `cod_acl_role` int NOT NULL,
  `borrado` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `acl_usuarios`
--

INSERT INTO `acl_usuarios` (`cod_acl_usuario`, `nick`, `nombre`, `contrasenia`, `cod_acl_role`, `borrado`) VALUES
(1, 'alumno', 'Alumno', '$2y$12$dESae7mgHsHApiTuYTu.8./uytmuzqtVLhWDqC6L3qq0vCg7SbdRW', 1, 0),
(2, 'profesor', 'Profesor', '$2y$12$Q1lNJY2N/jJsHH/HupHpueYJlIt46QQdOXa5sWFIJrsmXDAOt1ea.', 2, 0),
(3, 'nata', 'natalia', '$2y$12$a.QkpeWFjKMETtEPd2LcqObVCHKzDOYrr4HHMATF6Nr5x35/Ud.lK', 2, 0),
(4, 'powerr', 'poweritos', '$2y$12$u.XhjzaaPxgwPRJsPtqIvuW18xx.rs10Opml6s7dGQCVRwpK8cGqy', 2, 0),
(6, 'sergio', 'sergio', '$2y$12$Dxxbxcxbly7CtnF7Zzp.we4J.xjYVRAlTwIiRvT4LVwcZmZ./4gx6', 1, 0),
(7, 'admin', 'NATALIA', '$2y$12$BK7xs1P2hUHeKiBjOo0H1eP5UMbwu71liP5A2kMoBExMczcFSL9rW', 1, 1),
(8, 'consultor', 'Consultor', '$2y$12$fc5d4cCC8QXDt2dLC/Bv.eVQ55nOrIQ3.YxqbMo.nyFzMLNoDM6Va', 3, 0),
(9, 'gabri', 'gabriel', '$2y$12$jHWaJJXrZmXCl8vWpL.Tbuzr.aISoxZJJBHNPJm0Kd3sxi5id4N0K', 3, 0),
(10, 'desire', 'desiree', '$2y$12$bJ1IhSVZKq8OyBo7pgdvXuXCz/3kmH1J0N8zLzvABw/z0jDsla8fu', 3, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `cod_usuario` int NOT NULL,
  `nick` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `nif` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `direccion` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `poblacion` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `provincia` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '',
  `cp` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT '00000',
  `fecha_nacimiento` date DEFAULT NULL,
  `borrado` tinyint(1) NOT NULL DEFAULT '0',
  `foto` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`cod_usuario`, `nick`, `nombre`, `nif`, `direccion`, `poblacion`, `provincia`, `cp`, `fecha_nacimiento`, `borrado`, `foto`) VALUES
(1, 'crisT', 'cristian', '25621007L', 'c/bobadilla', 'Antequera', 'malaga', '29200', '2005-12-16', 0, ''),
(2, 'natA', 'natalia', '25351878J', 'c/Codo', 'Mollina', 'Málaga', '29532', '2004-04-04', 0, 'vq9gs8hfn6h6wtb1v5ja.jpeg'),
(9, 'powerr', 'poweritos', '74908486J', 'c/mercado', 'Mollina', 'bizcochitoLimnon', '29200', '2001-06-15', 0, '6ati986siu5bk70ano6d.jpeg'),
(10, 'sergio', 'sergio', '74908486J', 'c/merecillas', 'Malaga', 'Malaga', '29532', '2026-12-02', 0, 'f4bb98557035mknohv64.jpeg'),
(11, 'admin', 'NATALIA', '74908486J', 'c/merecillas', 'Malaga', 'Malaga', '29532', '2026-12-03', 1, ''),
(12, 'gabri', 'gabriel', '78945612M', 'c/merecillas', 'Malaga', 'Malaga', '29532', '2026-12-04', 0, '2honsl6dxqgpt75zi8kd.jpeg'),
(13, 'desire', 'desiree', '74904538R', 'c/merecillas', 'Malaga', 'Malaga', '29532', '2026-12-01', 1, 'qb1uh8wlnkfz9hbjeizr.jpeg');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `acl_roles`
--
ALTER TABLE `acl_roles`
  ADD PRIMARY KEY (`cod_acl_role`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `acl_usuarios`
--
ALTER TABLE `acl_usuarios`
  ADD PRIMARY KEY (`cod_acl_usuario`),
  ADD UNIQUE KEY `uq_acl_roles_1` (`nick`),
  ADD KEY `cod_acl_role` (`cod_acl_role`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`cod_usuario`),
  ADD UNIQUE KEY `nick` (`nick`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `acl_roles`
--
ALTER TABLE `acl_roles`
  MODIFY `cod_acl_role` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `acl_usuarios`
--
ALTER TABLE `acl_usuarios`
  MODIFY `cod_acl_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `cod_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `acl_usuarios`
--
ALTER TABLE `acl_usuarios`
  ADD CONSTRAINT `fk_acl_roles_1` FOREIGN KEY (`cod_acl_role`) REFERENCES `acl_roles` (`cod_acl_role`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
