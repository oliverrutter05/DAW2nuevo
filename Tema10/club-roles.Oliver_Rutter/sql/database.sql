-- Base de datos para la aplicación del Club
CREATE DATABASE IF NOT EXISTS club_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE club_db;

-- Tabla clientes (socios)
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dni VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(120) DEFAULT '',
    usuario VARCHAR(60) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(30) DEFAULT '',
    email VARCHAR(120) DEFAULT '',
    fecha_nacimiento DATE DEFAULT NULL,
    direccion VARCHAR(200) DEFAULT '',
    foto VARCHAR(255) DEFAULT 'default-avatar.svg',
    fecha_alta DATETIME DEFAULT CURRENT_TIMESTAMP,
    activo TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

-- Administrador con id = 0, nombre = Administrador, usuario = admin, password = admin (hasheada)
-- En MySQL, insertar id=0 requiere SQL_MODE con NO_AUTO_VALUE_ON_ZERO
SET SESSION sql_mode = CONCAT(@@sql_mode, ',NO_AUTO_VALUE_ON_ZERO');

INSERT INTO clientes (id, dni, nombre, apellidos, usuario, password, telefono, email, fecha_nacimiento, direccion, foto, activo)
VALUES (
    0,
    '',
    'Administrador',
    '',
    'admin',
    '$2y$10$T/iIHDGTK5VD8iJxIJPyROfc2d75Av47swRvCTeIvLtnKfIeC/KQG', -- contraseña: admin
    '',
    '',
    NULL,
    '',
    '',
    1
) ON DUPLICATE KEY UPDATE
    nombre = VALUES(nombre),
    usuario = VALUES(usuario),
    password = VALUES(password);

-- Tabla servicios
CREATE TABLE IF NOT EXISTS servicios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    descripcion TEXT,
    duracion_min INT DEFAULT 60,
    precio DECIMAL(10,2) DEFAULT 0.00,
    categoria VARCHAR(60) DEFAULT 'General'
) ENGINE=InnoDB;

-- Tabla citas
CREATE TABLE IF NOT EXISTS citas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    servicio_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    estado ENUM('Programada', 'Completada', 'Cancelada') DEFAULT 'Programada',
    notas VARCHAR(255) DEFAULT '',
    CONSTRAINT fk_citas_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
    CONSTRAINT fk_citas_servicio FOREIGN KEY (servicio_id) REFERENCES servicios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabla noticias
CREATE TABLE IF NOT EXISTS noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(160) NOT NULL,
    resumen VARCHAR(255) DEFAULT '',
    contenido TEXT NOT NULL,
    imagen VARCHAR(255) DEFAULT '',
    fecha_publicacion DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabla testimonios
CREATE TABLE IF NOT EXISTS testimonios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    usuario VARCHAR(60) NOT NULL,
    nombre_cliente VARCHAR(100) NOT NULL,
    mensaje TEXT NOT NULL,
    valoracion TINYINT DEFAULT 5,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_testimonios_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabla productos
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock INT NOT NULL DEFAULT 0,
    categoria VARCHAR(60) DEFAULT 'Merchandising',
    imagen VARCHAR(255) DEFAULT ''
) ENGINE=InnoDB;

-- Datos de ejemplo: servicios
INSERT INTO servicios (nombre, descripcion, duracion_min, precio, categoria) VALUES
('Entrenamiento Personalizado', 'Sesión individual adaptada a tus objetivos físicos con seguimiento continuo.', 60, 45.00, 'Fitness'),
('Pádel Indoor', 'Reserva de pista cubierta con iluminación LED y equipamiento opcional.', 90, 28.00, 'Raqueta'),
('Fisioterapia Deportiva', 'Descarga muscular, rehabilitación y prevención de lesiones.', 45, 50.00, 'Salud'),
('Spa & Hidroterapia', 'Circuito termal, sauna finlandesa y zona de relax.', 75, 35.00, 'Bienestar');

-- Datos de ejemplo: socios (contraseña de prueba: 1234)
INSERT INTO clientes (dni, nombre, apellidos, usuario, password, telefono, email, fecha_nacimiento, direccion, foto) VALUES
('12345678A', 'Lucía', 'Martínez Ruiz', 'lucia', '$2y$10$ppbVsvlo1Aw1iSY7WBkFCeXmK7TXMw.HN9ViumUtth213AtefTpHy', '600111222', 'lucia@ejemplo.com', '1994-05-12', 'Calle Mayor 15, Granada', 'default-avatar.svg'),
('87654321B', 'Carlos', 'Gómez López', 'carlos', '$2y$10$ppbVsvlo1Aw1iSY7WBkFCeXmK7TXMw.HN9ViumUtth213AtefTpHy', '600333444', 'carlos@ejemplo.com', '1989-11-23', 'Av. de la Constitución 42, Granada', 'default-avatar.svg');

-- Datos de ejemplo: noticias (7 noticias para probar paginación de 4 en 4)
INSERT INTO noticias (titulo, resumen, contenido, fecha_publicacion) VALUES
('Torneo de Pádel de Invierno', 'Inscripciones abiertas hasta el próximo viernes.', 'Ya puedes inscribirte en nuestro torneo anual de pádel con categorías masculina, femenina y mixta. Premios para finalistas.', '2026-12-10 10:00:00'),
('Nueva zona de recuperación térmica', 'Ampliamos nuestras instalaciones de bienestar.', 'Hemos estrenado una nueva sauna seca y baño de contraste frío para acelerar la recuperación tras los entrenamientos.', '2026-12-05 14:30:00'),
('Horarios especiales en fiestas', 'Consulta la apertura durante diciembre.', 'Durante las fechas navideñas mantendremos nuestras puertas abiertas con horarios adaptados en pistas y gimnasio.', '2026-12-01 09:15:00'),
('Taller de nutrición deportiva', 'Aprende a planificar tus comidas pre y post entreno.', 'Nuestro equipo de nutrición impartirá un taller práctico gratuito para socios este sábado a las 11:00.', '2026-11-24 17:00:00'),
('Renovación de maquinaria cardio', 'Nuevas cintas y bicicletas conectadas.', 'Incorporamos equipos de última generación con métricas en tiempo real y sincronización con apps deportivas.', '2026-11-15 11:20:00'),
('Escuela infantil de tenis y pádel', 'Grupos reducidos por edades.', 'Abrimos plaza en la escuela base para niños y jóvenes con monitores titulados.', '2026-11-04 16:45:00'),
('Descuento en bonos de fisioterapia', 'Cuida tu musculatura este trimestre.', 'Aprovecha un 15% de descuento en bonos de 5 sesiones de fisioterapia deportiva hasta fin de mes.', '2026-10-28 12:00:00');

-- Datos de ejemplo: testimonios
INSERT INTO testimonios (cliente_id, usuario, nombre_cliente, mensaje, valoracion, fecha) VALUES
(1, 'lucia', 'Lucía Martínez', 'El ambiente del club es increíble y los entrenadores están siempre pendientes de la técnica.', 5, '2026-12-08 18:20:00'),
(2, 'carlos', 'Carlos Gómez', 'Las pistas de pádel están impecables y reservar o consultar mis citas es muy cómodo.', 5, '2026-12-02 20:10:00');

-- Datos de ejemplo: citas
INSERT INTO citas (cliente_id, servicio_id, fecha, hora, estado, notas) VALUES
(1, 1, '2026-12-16', '10:00:00', 'Programada', 'Evaluación inicial de fuerza'),
(1, 3, '2026-11-20', '17:30:00', 'Completada', 'Descarga gemelos'),
(2, 2, '2026-12-18', '19:00:00', 'Programada', 'Pista central');

-- Datos de ejemplo: productos
INSERT INTO productos (nombre, descripcion, precio, stock, categoria) VALUES
('Camiseta Técnica Club', 'Tejido transpirable de secado rápido con logo bordado.', 24.95, 30, 'Ropa'),
('Bote Pelotas Pádel (3 uds.)', 'Pelotas de alta durabilidad para competición y entrenamiento.', 6.50, 50, 'Material'),
('Botella Térmica Acero 750ml', 'Mantiene las bebidas frías hasta 24 horas.', 16.00, 25, 'Accesorios'),
('Toalla Microfibra Deportiva', 'Compacta, ligera y de alta absorción.', 12.00, 40, 'Accesorios');
