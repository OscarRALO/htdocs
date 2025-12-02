-- phpMyAdmin SQL Dump
-- version 2.10.3
-- http://www.phpmyadmin.net
-- 
-- Servidor: localhost
-- Tiempo de generación: 03-11-2025 a las 17:02:52
-- Versión del servidor: 5.0.51
-- Versión de PHP: 5.2.6

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";

-- 
-- Base de datos: `bd_optica`
-- 

-- --------------------------------------------------------

-- 
-- Estructura de tabla para la tabla `privilegios`
-- 

CREATE TABLE `privilegios` (
                               `idPrivilegio` int(11) NOT NULL auto_increment,
                               `labelPrivilegio` varchar(150) NOT NULL,
                               `pathPrivilegio` text NOT NULL,
                               `iconPrivilegio` varchar(50) NOT NULL,
                               PRIMARY KEY  (`idPrivilegio`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=9 ;

--
-- Volcar la base de datos para la tabla `privilegios`
--

-- MÓDULO DE VENTAS
INSERT INTO `privilegios` VALUES (1, 'Emitir Boleta', '../salesModule/boletas/getEmitirBoleta.php', 'boleta.png');
INSERT INTO `privilegios` VALUES (2, 'Emitir Proforma', '../salesModule/proformas/getEnlaceProforma.php', 'proforma.png');

-- MÓDULO DE CAJA / COMPROBANTES
INSERT INTO `privilegios` VALUES (3, 'Ver Comprobantes', '../salesModule/comprobantes/getEnlaceComprobante.php', 'factura.png');

-- MÓDULO DE INVENTARIO / LOGÍSTICA
INSERT INTO `privilegios` VALUES (4, 'Despacho', '../inventoryModule/despacho/getRegistrarDespacho.php', 'camion.png');
INSERT INTO `privilegios` VALUES (5, 'Productos', '../inventoryModule/productos/getProducto.php', 'lentes.png');
INSERT INTO `privilegios` VALUES (6, 'Clientes', '../salesModule/stock/getclientes.php', 'cliente.png');

-- MÓDULO DE REPORTES
INSERT INTO `privilegios` VALUES (7, 'Rep. Ingresos', '../reportsModule/ingresos/getReporteIngresos.php', 'grafico.png');
INSERT INTO `privilegios` VALUES (8, 'Rep. Stock', '../reportsModule/stock/getReporteStock.php', 'lista.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
                            `login` varchar(50) NOT NULL,
                            `password` varchar(50) NOT NULL,
                            `estado` int(11) NOT NULL,
                            PRIMARY KEY (`login`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Volcar la base de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` VALUES ('gato', '12345', 1);
INSERT INTO `usuarios` VALUES ('perro', '987654', 1);
INSERT INTO `usuarios` VALUES ('raton', '13579', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuariosprivilegios`
--

CREATE TABLE `usuariosprivilegios` (
                                       `login` varchar(50) NOT NULL,
                                       `idPrivilegio` int(11) NOT NULL,
                                       PRIMARY KEY (`login`, `idPrivilegio`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Volcar la base de datos para la tabla `usuariosprivilegios`
--

INSERT INTO `usuariosprivilegios` VALUES ('gato', 1);
INSERT INTO `usuariosprivilegios` VALUES ('gato', 2);
INSERT INTO `usuariosprivilegios` VALUES ('gato', 3);
INSERT INTO `usuariosprivilegios` VALUES ('gato', 4);
INSERT INTO `usuariosprivilegios` VALUES ('gato', 5);
INSERT INTO `usuariosprivilegios` VALUES ('gato', 6);
INSERT INTO `usuariosprivilegios` VALUES ('gato', 7);
INSERT INTO `usuariosprivilegios` VALUES ('gato', 8);

-- --------------------------------------------------------

-- TABLA DE CLIENTES
CREATE TABLE `clientes` (
                            `idCliente` INT AUTO_INCREMENT PRIMARY KEY,
                            `dni` VARCHAR(8) NOT NULL UNIQUE,
                            `nombres` VARCHAR(100) NOT NULL,
                            `direccion` VARCHAR(200),
                            `telefono` VARCHAR(15),
                            `estado` INT DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

-- TABLA DE PRODUCTOS
CREATE TABLE `productos` (
                             `idProducto` INT AUTO_INCREMENT PRIMARY KEY,
                             `nombre` VARCHAR(100) NOT NULL,
                             `precio` DECIMAL(10,2) NOT NULL,
                             `stock` INT NOT NULL,
                             `estado` INT DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

-- TABLA DE PROFORMAS (Cabecera)
CREATE TABLE `proformas` (
                             `idProforma` INT AUTO_INCREMENT PRIMARY KEY,
                             `idCliente` INT NOT NULL,
                             `fecha` DATE NOT NULL,
                             `total` DECIMAL(10,2) NOT NULL,
                             `estado` VARCHAR(20) DEFAULT 'EMITIDA'
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

-- TABLA DE DETALLES DE PROFORMA
CREATE TABLE `detalles_proforma` (
                                     `idDetalle` INT AUTO_INCREMENT PRIMARY KEY,
                                     `idProforma` INT NOT NULL,
                                     `idProducto` INT NOT NULL,
                                     `cantidad` INT NOT NULL,
                                     `precioUnitario` DECIMAL(10,2) NOT NULL,
                                     `subtotal` DECIMAL(10,2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

-- TABLA DE RECETAS (Para el caso de uso Receta Óptica)
CREATE TABLE `recetas` (
                           `idReceta` INT AUTO_INCREMENT PRIMARY KEY,
                           `idCliente` INT NOT NULL,
                           `esfera_od` VARCHAR(10),
                           `cilindro_od` VARCHAR(10),
                           `eje_od` VARCHAR(10),
                           `esfera_oi` VARCHAR(10),
                           `cilindro_oi` VARCHAR(10),
                           `eje_oi` VARCHAR(10),
                           `fechaReceta` DATE
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

-- TABLA DE MÉTODO DE PAGO
CREATE TABLE `metodo_pago` (
                               `id_metodo_pago` INT AUTO_INCREMENT PRIMARY KEY,
                               `nombre` VARCHAR(50) NOT NULL UNIQUE
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

-- TABLA DE TIPO DE COMPROBANTE
CREATE TABLE `tipo_comprobante` (
                                    `id_tipo_comprobante` INT AUTO_INCREMENT PRIMARY KEY,
                                    `nombre` VARCHAR(50) NOT NULL UNIQUE
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

-- TABLA DE PAGO
CREATE TABLE `pago` (
                        `id_pago` INT AUTO_INCREMENT PRIMARY KEY,
                        `id_metodo_pago` INT NOT NULL,
                        `monto_total` DECIMAL(10, 2) NOT NULL,
                        `fecha_pago` DATETIME NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

-- TABLA DE COMPROBANTES
CREATE TABLE `comprobantes` (
                                `id_comprobante` INT AUTO_INCREMENT PRIMARY KEY,
                                `id_tipo_comprobante` INT NOT NULL,
                                `id_proforma` INT,
                                `id_pago` INT,
                                `numero_comprobante` VARCHAR(20) NOT NULL UNIQUE,
                                `fecha_garantia` DATE,
                                `estado` CHAR(1) NOT NULL,
                                `fecha_emision` DATE NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------
-- DATOS DE PRUEBA
-- --------------------------------------------------------

-- INSERTAR CLIENTES
INSERT INTO `clientes` (`dni`, `nombres`, `direccion`, `telefono`, `estado`) VALUES
                                                                                 ('12345678', 'Juan Carlos Pérez García', 'Av. Principal 123, San Isidro', '987654321', 1),
                                                                                 ('87654321', 'María Elena Rodríguez López', 'Jr. Los Olivos 456, Miraflores', '965432187', 1),
                                                                                 ('11223344', 'Pedro Antonio Martínez Sánchez', 'Calle Las Flores 789, Surco', '912345678', 1),
                                                                                 ('99887766', 'Ana Sofía Torres Vega', 'Av. Larco 321, Miraflores', '998877665', 1),
                                                                                 ('55667788', 'Carlos Eduardo Ramírez Cruz', 'Jr. Unión 654, Lima', '955667788', 1);

-- INSERTAR PRODUCTOS
INSERT INTO `productos` (`nombre`, `precio`, `stock`, `estado`) VALUES
                                                                    ('Lentes Ray-Ban Aviator Clásico', 450.00, 10, 1),
                                                                    ('Lentes Oakley Deportivos', 520.00, 8, 1),
                                                                    ('Armazón Metálico Negro Premium', 120.00, 25, 1),
                                                                    ('Armazón Acetato Carey', 95.00, 30, 1),
                                                                    ('Resina Anti-UV Plus', 80.00, 50, 1),
                                                                    ('Resina Transitions Signature', 150.00, 35, 1),
                                                                    ('Lentes Transitions Gen 8', 350.00, 12, 1),
                                                                    ('Lentes Fotocromáticos Azul', 280.00, 15, 1),
                                                                    ('Estuche Premium Cuero', 25.00, 100, 1),
                                                                    ('Estuche Rígido Deportivo', 35.00, 75, 1),
                                                                    ('Paño Microfibra Alta Calidad', 8.00, 200, 1),
                                                                    ('Cordón Deportivo Ajustable', 12.00, 150, 1),
                                                                    ('Líquido Limpiador 60ml', 15.00, 80, 1),
                                                                    ('Kit de Limpieza Completo', 45.00, 40, 1),
                                                                    ('Lentes Polarizados Conducción', 380.00, 6, 1),
                                                                    ('Lentes Blue Light Oficina', 220.00, 18, 1),
                                                                    ('Armazón Titanio Ultra Ligero', 180.00, 12, 1),
                                                                    ('Armazón Infantil Flexible', 65.00, 20, 1),
                                                                    ('Gafas de Sol Deportivas UV400', 195.00, 22, 1),
                                                                    ('Gafas Lectura +1.50', 45.00, 30, 1);

-- INSERTAR MÉTODOS DE PAGO
INSERT INTO `metodo_pago` (`nombre`) VALUES
                                         ('Efectivo'),
                                         ('Tarjeta de Crédito'),
                                         ('Yape');

-- INSERTAR TIPOS DE COMPROBANTE
INSERT INTO `tipo_comprobante` (`nombre`) VALUES
                                              ('Boleta'),
                                              ('Factura');

-- INSERTAR PAGOS
INSERT INTO `pago` (`id_metodo_pago`, `monto_total`, `fecha_pago`) VALUES
                                                                       (1, 150.50, NOW()),
                                                                       (2, 499.90, NOW()),
                                                                       (1, 75.00, NOW());

-- INSERTAR PROFORMAS
INSERT INTO `proformas` (`idCliente`, `fecha`, `total`, `estado`) VALUES
    (1, '2025-11-26', 250.50, 'EMITIDA');

-- INSERTAR DETALLES DE PROFORMA
INSERT INTO `detalles_proforma` (`idProforma`, `idProducto`, `cantidad`, `precioUnitario`, `subtotal`) VALUES
    (1, 1, 1, 250.50, 250.50);

-- INSERTAR RECETAS
INSERT INTO `recetas` (`idCliente`, `esfera_od`, `cilindro_od`, `eje_od`, `esfera_oi`, `cilindro_oi`, `eje_oi`, `fechaReceta`) VALUES
                                                                                                                                   (1, '-1.50', '-0.50', '90', '-1.75', '-0.75', '85', '2024-01-15'),
                                                                                                                                   (2, '-2.00', '-0.75', '92', '-2.25', '-1.00', '88', '2024-06-20'),
                                                                                                                                   (3, '-2.50', '-1.00', '95', '-2.50', '-1.25', '90', '2025-11-30');

-- INSERTAR COMPROBANTES
INSERT INTO `comprobantes` (`id_tipo_comprobante`, `id_proforma`, `id_pago`, `numero_comprobante`, `fecha_garantia`, `estado`, `fecha_emision`) VALUES
                                                                                                                                                    (1, 1, 1, 'B001-0000001', '2026-11-26', 'P', '2025-11-26'),
                                                                                                                                                    (2, NULL, 2, 'F001-0000002', '2026-11-26', 'E', '2025-11-26'),
                                                                                                                                                    (1, NULL, 3, 'B001-0000003', '2026-11-26', 'P', '2025-11-26'),
                                                                                                                                                    (1, 1, 1, 'B001-0000100', '2026-11-26', 'P', '2025-11-26');