-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-09-2025 a las 20:25:51
-- Versión del servidor: 10.4.24-MariaDB
-- Versión de PHP: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `asignacion_equipos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignacion_equipo`
--

CREATE TABLE `asignacion_equipo` (
  `id_asignacion` bigint(20) NOT NULL,
  `persona_id` bigint(20) NOT NULL,
  `clasificacion_id` bigint(20) NOT NULL,
  `serial` varchar(200) NOT NULL,
  `fecha_asignacion` datetime DEFAULT NULL,
  `fecha_devolucion` datetime DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `asignacion_equipo`
--

INSERT INTO `asignacion_equipo` (`id_asignacion`, `persona_id`, `clasificacion_id`, `serial`, `fecha_asignacion`, `fecha_devolucion`, `observaciones`) VALUES
(1, 100000048, 1, '111122323323', '2025-09-16 20:12:38', NULL, '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clasificacion`
--

CREATE TABLE `clasificacion` (
  `id` bigint(20) NOT NULL,
  `tipo_equipo_id` bigint(20) NOT NULL,
  `marca_id` bigint(20) NOT NULL,
  `modelo` varchar(150) NOT NULL,
  `codigo` varchar(50) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `stock_disponible` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `clasificacion`
--

INSERT INTO `clasificacion` (`id`, `tipo_equipo_id`, `marca_id`, `modelo`, `codigo`, `descripcion`, `stock_disponible`) VALUES
(1, 4, 9, 'L3210', NULL, '', 15),
(2, 1, 6, 'Mac 12', NULL, '', 14);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marca`
--

CREATE TABLE `marca` (
  `id` bigint(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `marca`
--

INSERT INTO `marca` (`id`, `nombre`, `descripcion`) VALUES
(1, 'HP', 'Hewlett-Packard'),
(2, 'Dell', 'Dell Technologies'),
(3, 'Lenovo', 'Lenovo Group'),
(4, 'Asus', 'AsusTek Computer Inc.'),
(5, 'Acer', 'Acer Inc.'),
(6, 'Apple', 'Apple Inc.'),
(7, 'Samsung', 'Samsung Electronics'),
(8, 'Brother', 'Brother Industries - impresoras'),
(9, 'Epson', 'Epson Corporation'),
(10, 'LG', 'LG Electronics');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `persona`
--

CREATE TABLE `persona` (
  `doc` bigint(11) NOT NULL,
  `primer_nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `otros_nombres` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primer_apellido` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `otros_apellidos` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(12) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `persona`
--

INSERT INTO `persona` (`doc`, `primer_nombre`, `otros_nombres`, `primer_apellido`, `otros_apellidos`, `email`, `telefono`, `created_at`, `updated_at`) VALUES
(100000001, 'Juan', 'Fernanda', 'Martínez', 'Pérez', 'carlos.gomez@example.com', '377304952', '2025-09-16 04:47:13', '2025-09-16 04:49:40'),
(100000002, 'María', 'Pablo', 'Gómez', 'García', 'maria.lopez@example.com', '329161234', '2025-09-16 04:47:14', '2025-09-16 04:49:41'),
(100000003, 'Pedro', 'Mateo', 'Hernández', 'García', 'juan.martinez@example.com', '348302176', '2025-09-16 04:47:14', '2025-09-16 04:49:41'),
(100000004, 'Camila', 'Andrés', 'Díaz', 'Pérez', 'ana.ramirez@example.com', '353637400', '2025-09-16 04:47:14', '2025-09-16 04:49:41'),
(100000005, 'Pedro', '', 'Díaz', '', 'luis.hernandez@example.com', '339870669', '2025-09-16 04:47:14', '2025-09-16 04:49:41'),
(100000006, 'María', 'Andrés', 'Hernández', 'Hernández', 'user6@example.com', '332393041', '2025-09-16 04:49:41', '2025-09-16 04:49:41'),
(100000007, 'Carlos', 'Andrés', 'Martínez', 'Luna', 'user7@example.com', '348446813', '2025-09-16 04:49:41', '2025-09-16 04:49:41'),
(100000008, 'Diego', 'Mateo', 'Rodríguez', 'Pérez', 'user8@example.com', '331398024', '2025-09-16 04:49:41', '2025-09-16 04:49:41'),
(100000009, 'Pedro', '', 'Sánchez', 'Luna', 'user9@example.com', '377964679', '2025-09-16 04:49:41', '2025-09-16 04:49:41'),
(100000010, 'Sofía', 'Felipe', 'Díaz', 'Pérez', 'user10@example.com', '386491209', '2025-09-16 04:49:41', '2025-09-16 04:49:41'),
(100000011, 'Juan', 'Isabella', 'Gómez', 'Morales', 'user11@example.com', '397827028', '2025-09-16 04:49:41', '2025-09-16 04:49:41'),
(100000012, 'Camila', 'Felipe', 'López', 'Rodríguez', 'user12@example.com', '396696144', '2025-09-16 04:49:41', '2025-09-16 04:49:41'),
(100000013, 'Diego', 'Fernanda', 'López', '', 'user13@example.com', '325668534', '2025-09-16 04:49:41', '2025-09-16 04:49:41'),
(100000014, 'Pedro', 'Fernanda', 'Díaz', 'García', 'user14@example.com', '343942072', '2025-09-16 04:49:41', '2025-09-16 04:49:41'),
(100000015, 'María', 'Andrés', 'Ramírez', '', 'user15@example.com', '379480099', '2025-09-16 04:49:41', '2025-09-16 04:49:41'),
(100000016, 'Pedro', 'Andrés', 'Gómez', 'Hernández', 'user16@example.com', '389083647', '2025-09-16 04:49:41', '2025-09-16 04:49:41'),
(100000017, 'Ana', '', 'Martínez', 'Rodríguez', 'user17@example.com', '364154332', '2025-09-16 04:49:41', '2025-09-16 04:49:41'),
(100000018, 'Juan', 'Valentina', 'Martínez', '', 'user18@example.com', '354041301', '2025-09-16 04:49:41', '2025-09-16 04:49:41'),
(100000019, 'Carlos', 'Fernanda', 'Gómez', 'Pérez', 'user19@example.com', '307282565', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000020, 'María', 'Fernanda', 'Torres', 'Torres', 'user20@example.com', '369590380', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000021, 'Diego', 'Isabella', 'Gómez', 'Rodríguez', 'user21@example.com', '309697413', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000022, 'Sofía', 'Pablo', 'Martínez', 'Torres', 'user22@example.com', '373372566', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000023, 'Luis', 'Valentina', 'Gómez', 'García', 'user23@example.com', '304525883', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000024, 'María', '', 'Hernández', 'Rodríguez', 'user24@example.com', '396338572', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000025, 'María', 'Valentina', 'Ramírez', 'García', 'user25@example.com', '372957810', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000026, 'María', 'Isabella', 'Rodríguez', 'Pérez', 'user26@example.com', '345647323', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000027, 'Luis', 'Pablo', 'Díaz', 'Pérez', 'user27@example.com', '371299983', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000028, 'Diego', 'Daniela', 'Ramírez', 'Torres', 'user28@example.com', '314133196', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000029, 'Luis', 'Isabella', 'Gómez', 'Luna', 'user29@example.com', '306992323', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000030, 'María', 'Pablo', 'Rodríguez', 'Luna', 'user30@example.com', '373246409', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000031, 'Ana', 'Mateo', 'Díaz', 'Morales', 'user31@example.com', '395183892', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000032, 'Juan', 'Mateo', 'Pérez', '', 'user32@example.com', '377134371', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000033, 'Luis', 'Felipe', 'López', 'Hernández', 'user33@example.com', '313043872', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000034, 'Juan', '', 'Gómez', 'Hernández', 'user34@example.com', '305847856', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000035, 'Sofía', 'Valentina', 'Sánchez', '', 'user35@example.com', '369728727', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000036, 'Pedro', 'Mateo', 'Rodríguez', 'García', 'user36@example.com', '336802575', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000037, 'Juan', 'Isabella', 'Sánchez', 'García', 'user37@example.com', '384740625', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000038, 'Lucía', 'Isabella', 'Díaz', 'Hernández', 'user38@example.com', '302448334', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000039, 'Pedro', 'Fernanda', 'Torres', 'Hernández', 'user39@example.com', '331299740', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000040, 'Lucía', '', 'Sánchez', 'García', 'user40@example.com', '326037519', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000041, 'Camila', '', 'Rodríguez', 'Morales', 'user41@example.com', '387066990', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000042, 'Pedro', 'Valentina', 'Gómez', 'Morales', 'user42@example.com', '322623394', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000043, 'Luis', 'Daniela', 'Pérez', 'Rodríguez', 'user43@example.com', '349303866', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000044, 'Juan', 'Andrés', 'Ramírez', 'Luna', 'user44@example.com', '391606184', '2025-09-16 04:49:42', '2025-09-16 04:49:42'),
(100000045, 'Luis', '', 'Gómez', 'Vega', 'user45@example.com', '307092772', '2025-09-16 04:49:43', '2025-09-16 04:49:43'),
(100000046, 'Sofía', 'Pablo', 'Martínez', 'Rodríguez', 'user46@example.com', '368041250', '2025-09-16 04:49:43', '2025-09-16 04:49:43'),
(100000047, 'Sofía', 'Felipe', 'Gómez', 'Morales', 'user47@example.com', '353184827', '2025-09-16 04:49:43', '2025-09-16 04:49:43'),
(100000048, 'Ana', '', 'Martínez', 'Luna', 'user48@example.com', '323581992', '2025-09-16 04:49:43', '2025-09-16 04:49:43'),
(100000049, 'Sofía', 'Felipe', 'Díaz', 'Vega', 'user49@example.com', '386888315', '2025-09-16 04:49:43', '2025-09-16 04:49:43'),
(100000050, 'Juan', '', 'López', '', 'user50@example.com', '382113223', '2025-09-16 04:49:43', '2025-09-16 04:49:43'),
(1070599004, 'Joan', 'Sebastian', 'Florian', 'Salazar', 'florezk546@gmail.com', '3182670119', '2025-09-15 17:15:02', '2025-09-15 17:15:02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_equipo`
--

CREATE TABLE `tipo_equipo` (
  `id` bigint(20) NOT NULL,
  `nombre_equipo` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tipo_equipo`
--

INSERT INTO `tipo_equipo` (`id`, `nombre_equipo`, `descripcion`) VALUES
(1, 'Laptop', 'Equipo portátil de cómputo'),
(2, 'Desktop', 'Computador de escritorio'),
(3, 'Servidor', 'Equipo para servicios de red o aplicaciones'),
(4, 'Impresora', 'Dispositivo de impresión'),
(5, 'Monitor', 'Pantalla para visualización');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asignacion_equipo`
--
ALTER TABLE `asignacion_equipo`
  ADD PRIMARY KEY (`id_asignacion`),
  ADD UNIQUE KEY `serial` (`serial`),
  ADD KEY `persona_id` (`persona_id`),
  ADD KEY `clasificacion_id` (`clasificacion_id`);

--
-- Indices de la tabla `clasificacion`
--
ALTER TABLE `clasificacion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `marca`
--
ALTER TABLE `marca`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `persona`
--
ALTER TABLE `persona`
  ADD PRIMARY KEY (`doc`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `tipo_equipo`
--
ALTER TABLE `tipo_equipo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre_equipo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asignacion_equipo`
--
ALTER TABLE `asignacion_equipo`
  MODIFY `id_asignacion` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `clasificacion`
--
ALTER TABLE `clasificacion`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `marca`
--
ALTER TABLE `marca`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `tipo_equipo`
--
ALTER TABLE `tipo_equipo`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asignacion_equipo`
--
ALTER TABLE `asignacion_equipo`
  ADD CONSTRAINT `asignacion_equipo_ibfk_1` FOREIGN KEY (`persona_id`) REFERENCES `persona` (`doc`),
  ADD CONSTRAINT `asignacion_equipo_ibfk_2` FOREIGN KEY (`clasificacion_id`) REFERENCES `clasificacion` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
