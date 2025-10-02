-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-10-2025 a las 18:54:21
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `reto_softparty`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `info_dueno`
--

CREATE TABLE `info_dueno` (
  `nombre_apellido` varchar(100) NOT NULL,
  `documento` int(11) NOT NULL,
  `telefono` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `info_dueno`
--

INSERT INTO `info_dueno` (`nombre_apellido`, `documento`, `telefono`) VALUES
('dhsklslcj', 53453453, 235353);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `info_vehiculo`
--

CREATE TABLE `info_vehiculo` (
  `placa` varchar(20) NOT NULL,
  `documento_dueño` int(11) DEFAULT NULL,
  `tipo_vehículo` text NOT NULL,
  `hora_entrada` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `info_vehiculo`
--

INSERT INTO `info_vehiculo` (`placa`, `documento_dueño`, `tipo_vehículo`, `hora_entrada`) VALUES
('ofjoiewfhesf', 53453453, 'camioneta', '11:44:00');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `info_dueno`
--
ALTER TABLE `info_dueno`
  ADD PRIMARY KEY (`documento`);

--
-- Indices de la tabla `info_vehiculo`
--
ALTER TABLE `info_vehiculo`
  ADD PRIMARY KEY (`placa`),
  ADD KEY `fk_documento_dueño` (`documento_dueño`);

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `info_vehiculo`
--
ALTER TABLE `info_vehiculo`
  ADD CONSTRAINT `fk_documento_dueño` FOREIGN KEY (`documento_dueño`) REFERENCES `info_dueno` (`documento`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
