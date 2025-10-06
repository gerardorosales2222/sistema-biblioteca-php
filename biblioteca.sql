-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-11-2024 a las 20:39:35
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `biblioteca`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autor`
--

CREATE TABLE `autor` (
  `id_autor` int(2) NOT NULL,
  `nombres` varchar(50) NOT NULL,
  `apellidos` varchar(50) NOT NULL,
  `baja_logica` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `autor`
--

INSERT INTO `autor` (`id_autor`, `nombres`, `apellidos`, `baja_logica`) VALUES
(1, 'José', 'Lopez', 0),
(2, 'Mario', 'Suarez', 1),
(4, 'Mercedez', 'Lopes', 0),
(5, 'J K', 'Rowling', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `género`
--

CREATE TABLE `género` (
  `id_género` int(2) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `baja_logica` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `género`
--

INSERT INTO `género` (`id_género`, `nombre`, `baja_logica`) VALUES
(1, 'Aventura', 0),
(2, 'Ciencia Ficción', 0),
(3, 'Romántico', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libro`
--

CREATE TABLE `libro` (
  `id_libro` int(4) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripción` varchar(2500) NOT NULL,
  `género` int(2) NOT NULL,
  `autor` int(2) NOT NULL,
  `baja_logica` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `libro`
--

INSERT INTO `libro` (`id_libro`, `nombre`, `descripción`, `género`, `autor`, `baja_logica`) VALUES
(1, 'Harry Potter y la Piedra Filosofal', 'Es la primera aventura del joven mago que descubre su verdadero origen y es enviado al Colegio Hogwarts de Magia y Hechicería. Allí, junto a sus nuevos amigos Ron Weasley y Hermione Granger, se enfrentará a misteriosos desafíos y a un oscuro peligro que amenaza a la escuela. La historia combina magia, amistad y un toque de misterio, llevando a los lectores a un mundo fascinante donde nada es lo que parece.', 1, 1, 0),
(2, 'Sobre héroes y tumbas', 'Aunque no es estrictamente una novela romántica, esta obra explora temas de amor, pérdida y la condición humana.', 3, 5, 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `autor`
--
ALTER TABLE `autor`
  ADD PRIMARY KEY (`id_autor`);

--
-- Indices de la tabla `género`
--
ALTER TABLE `género`
  ADD PRIMARY KEY (`id_género`);

--
-- Indices de la tabla `libro`
--
ALTER TABLE `libro`
  ADD PRIMARY KEY (`id_libro`),
  ADD UNIQUE KEY `autor` (`autor`),
  ADD UNIQUE KEY `autor_2` (`autor`),
  ADD KEY `FK_genero` (`género`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `autor`
--
ALTER TABLE `autor`
  MODIFY `id_autor` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `género`
--
ALTER TABLE `género`
  MODIFY `id_género` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `libro`
--
ALTER TABLE `libro`
  MODIFY `id_libro` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `libro`
--
ALTER TABLE `libro`
  ADD CONSTRAINT `FK_genero` FOREIGN KEY (`género`) REFERENCES `género` (`id_género`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
