CREATE DATABASE IF NOT EXISTS db_usivent
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_usivent;



-- 1) USUARIOS (solo quienes crean cuenta)


CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,

  -- Cédula de la U / Costa Rica
  idUsuario VARCHAR(20) NULL,
  
  nombre VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,

  password_hash VARCHAR(255) NOT NULL,

  rol ENUM('admin','organizador','estudiante') DEFAULT 'estudiante',
  fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  estado TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=activo,0=inactivo',

  UNIQUE KEY uq_usuarios_idUsuario (idUsuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;




-- 2) CATEGORIAS DE EVENTOS


CREATE TABLE categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  descripcion VARCHAR(255),

  -- Contenido extendido en HTML (para WYSIWYG)
  contenido_html LONGTEXT NULL COMMENT 'Contenido enriquecido en HTML para la categoría',

  estado TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=activo,0=inactivo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;




-- 3) EVENTOS
--  (NO llevan categoria_id directo)


CREATE TABLE eventos (
  id INT AUTO_INCREMENT PRIMARY KEY,

  creado_por INT NULL, -- usuario que creó el evento

  titulo VARCHAR(200) NOT NULL,
  descripcion TEXT,

  -- Contenido extendido en HTML (para WYSIWYG)
  contenido_html LONGTEXT NULL COMMENT 'Contenido enriquecido en HTML para el evento',

  -- Modalidad del evento
  modalidad ENUM('presencial','virtual') NOT NULL DEFAULT 'presencial' COMMENT 'Tipo de evento',

  -- Fechas del evento
  fecha_hora_inicio DATETIME NOT NULL,
  fecha_hora_final DATETIME NULL,

  -- Lugar (solo aplica a presencial)
  lugar VARCHAR(200),

  -- Mensaje automático enviado por correo al inscribirse
  mensaje_bienvenida TEXT NULL COMMENT 'Mensaje enviado al inscribirse (instrucciones, aula, requisitos)',

  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  estado TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=activo,0=inactivo',

  FOREIGN KEY (creado_por) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;




-- 3.1) EVENTOS_CATEGORIAS (N a N)
-- Un evento puede pertenecer a varias categorías


CREATE TABLE eventos_categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,

  evento_id INT NOT NULL,
  categoria_id INT NOT NULL,

  -- Evita duplicados (un evento no puede repetir una categoría)
  UNIQUE KEY uq_evento_categoria (evento_id, categoria_id),

  FOREIGN KEY (evento_id) REFERENCES eventos(id),
  FOREIGN KEY (categoria_id) REFERENCES categorias(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;




-- 4) IMÁGENES DE EVENTOS


CREATE TABLE imagenes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  evento_id INT NOT NULL,

  nombre VARCHAR(150) NULL,
  descripcion VARCHAR(255) NULL,
  url_imagen VARCHAR(255) NOT NULL,
  enum_tipo ENUM('portada','galeria','banner') DEFAULT 'galeria',

  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  estado TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=visible,0=oculta',

  FOREIGN KEY (evento_id) REFERENCES eventos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;




-- 5) INSCRIPCIONES A EVENTOS


CREATE TABLE inscripciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  evento_id INT NOT NULL,

  usuario_id INT NULL, -- NULL si es invitado

  -- Snapshot de los datos que llenó el usuario invitado
  nombre VARCHAR(150) NOT NULL,
  email VARCHAR(150) NULL,
  idUsuario VARCHAR(20) NULL,

  fecha_inscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  estado TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=activa,0=cancelada',

  UNIQUE KEY uq_usuario_evento (evento_id, usuario_id),

  FOREIGN KEY (evento_id) REFERENCES eventos(id),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;




-- 6) SUSCRIPCIÓN DE USUARIOS A CATEGORÍAS


CREATE TABLE suscripciones_categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  categoria_id INT NOT NULL,

  fecha_suscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  estado TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=activa,0=cancelada',

  UNIQUE KEY uq_usuario_categoria (usuario_id, categoria_id),

  FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
  FOREIGN KEY (categoria_id) REFERENCES categorias(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- EJECUTAR ESTE SCRIPT PARA AGREGAR LAS TABLAS DE EXPOSITORES

USE db_usivent;

-- 7) EXPOSITORES


CREATE TABLE expositores (
  id INT AUTO_INCREMENT PRIMARY KEY,

  nombre VARCHAR(150) NOT NULL,
  -- Ej: "MSc. Juan Pérez", "Ing. Ana Rodríguez"
  cargo VARCHAR(150) NULL COMMENT 'Rol o título del expositor (Profesor, Invitado, etc.)',
  organizacion VARCHAR(150) NULL COMMENT 'Universidad, empresa o institución del expositor',

  bio TEXT NULL COMMENT 'Breve biografía o descripción del expositor',
  email VARCHAR(150) NULL,
  foto_url VARCHAR(255) NULL COMMENT 'Ruta/URL de la foto del expositor',

  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  estado TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=activo,0=inactivo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- 7.1) EVENTOS_EXPÓSITORES (N a N)
-- Un evento puede tener varios expositores
-- Un expositor puede participar en varios eventos

CREATE TABLE eventos_expositores (
  id INT AUTO_INCREMENT PRIMARY KEY,

  evento_id INT NOT NULL,
  expositor_id INT NOT NULL,

  orden SMALLINT NULL COMMENT 'Orden de aparición en la ficha del evento (1,2,3,...)',

  UNIQUE KEY uq_evento_expositor (evento_id, expositor_id),

  FOREIGN KEY (evento_id) REFERENCES eventos(id),
  FOREIGN KEY (expositor_id) REFERENCES expositores(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- FIN DEL SCRIPT PARA AGREGAR LAS TABLAS DE EXPOSITORES

-- Inicio script para agregar datos de prueba

USE db_usivent;


-- USUARIOS

INSERT INTO usuarios (idUsuario, nombre, email, password_hash, rol)
VALUES
('10101010', 'Admin USIVENT', 'admin@usivent.com', NULL, 'hash1', 'admin'),
('20202020', 'Carlos Organizador', 'organizador@usivent.com', NULL, 'hash2', 'organizador'),
('30303030', 'Ana Estudiante', 'ana@ucr.ac.cr', NULL, 'hash3', 'estudiante'),
('40404040', 'Luis Estudiante', 'luis@ucrea.ac.cr', NULL, 'hash4', 'estudiante');


-- CATEGORÍAS

INSERT INTO categorias (nombre, descripcion)
VALUES
('Tecnología', 'Eventos de programación, IA y sistemas'),
('Bienestar', 'Talleres de salud física y mental'),
('Academia', 'Charlas y cursos formativos'),
('Cultura', 'Eventos culturales y artísticos');


-- EXPOSITORES

INSERT INTO expositores (nombre, cargo, organizacion, bio, email, foto_url)
VALUES
('MSc. Juan Pérez', 'Profesor', 'UCR', 'Especialista en ciberseguridad', 'juan@ucr.ac.cr', 'img/juan.jpg'),
('Ing. Ana Rodríguez', 'Ingeniera de Software', 'Gorilla Logic', 'Desarrolladora senior', 'ana@gorilla.com', 'img/ana.jpg'),
('Dr. Roberto Solís', 'Investigador', 'TEC', 'Investigador en IA', 'roberto@tec.ac.cr', 'img/roberto.jpg'),
('María Gómez', 'Coach de Bienestar', 'Independiente', 'Consultora en mindfulness', 'maria@gmail.com', 'img/maria.jpg');


-- EVENTOS (6 eventos)

INSERT INTO eventos (
  creado_por, titulo, descripcion, modalidad,
  fecha_hora_inicio, fecha_hora_final, lugar, mensaje_bienvenida
)
VALUES
-- 1
(2,'Introducción a la Inteligencia Artificial',
 'Un taller básico sobre IA.',
 'presencial','2025-02-15 10:00','2025-02-15 12:00','Auditorio A',
 'Gracias por inscribirte al taller de IA'),
-- 2
(2,'Jornada de Bienestar Universitario',
 'Actividades de mindfulness y respiración.',
 'presencial','2025-03-01 09:00','2025-03-01 11:00','Sala Multiusos',
 'Recuerda llegar 10 minutos antes'),
-- 3
(2,'Curso Rápido de Ciberseguridad',
 'Buenas prácticas de seguridad digital.',
 'virtual','2025-04-10 18:00','2025-04-10 20:00',NULL,
 'En el correo recibirás el enlace de Zoom'),
-- 4
(1,'Charla: Futuro de la Robótica',
 'Análisis del avance de la robótica moderna.',
 'presencial','2025-05-20 14:00','2025-05-20 16:00','Auditorio Principal',
 'Bienvenido a la charla de robótica'),
-- 5
(2,'Festival Cultural Universitario',
 'Presentaciones de música, danza y arte.',
 'presencial','2025-06-10 16:00','2025-06-10 20:00','Plaza Central',
 'Disfruta el festival'),
-- 6
(1,'Taller de Redacción Académica',
 'Aprende técnicas para redactar ensayos.',
 'virtual','2025-07-05 10:00','2025-07-05 12:00',NULL,
 'Pronto recibirás el enlace de acceso');


-- EVENTOS_CATEGORÍAS

INSERT INTO eventos_categorias (evento_id, categoria_id)
VALUES
(1,1), -- IA → Tecnología
(2,2), -- Bienestar
(3,1), -- Ciberseguridad → Tecnología
(4,1), (4,3), -- Robótica → Tecnología + Academia
(5,4), -- Festival → Cultura
(6,3); -- Redacción → Academia


-- IMÁGENES DE EVENTOS

INSERT INTO imagenes (evento_id, nombre, descripcion, url_imagen, enum_tipo)
VALUES
(1,'IA portada','Imagen principal','img/evento1_portada.jpg','portada'),
(1,'IA galería','Foto 2','img/evento1_g1.jpg','galeria'),
(2,'Bienestar portada','Yoga','img/evento2_portada.jpg','portada'),
(3,'Ciberseguridad banner','Banner','img/evento3_banner.jpg','banner'),
(4,'Robótica portada','Robots','img/evento4_portada.jpg','portada'),
(5,'Festival portada','Arte cultural','img/evento5_portada.jpg','portada'),
(6,'Redacción portada','Libros','img/evento6_portada.jpg','portada');


-- EVENTOS_EXPÓSITORES

INSERT INTO eventos_expositores (evento_id, expositor_id, orden)
VALUES
(1,3,1), -- Roberto (IA)
(2,4,1), -- María (bienestar)
(3,1,1), -- Juan Pérez
(3,2,2), -- Ana Rodríguez
(4,3,1), -- Roberto (robótica)
(6,1,1); -- Juan Pérez (redacción)


-- INSCRIPCIONES
-- (Estudiantes y algunos invitados)

INSERT INTO inscripciones (evento_id, usuario_id, nombre, email, idUsuario)
VALUES
(1,3,'Ana Estudiante','ana@ucr.ac.cr','30303030'),
(1,4,'Luis Estudiante','luis@ucrea.ac.cr','40404040'),
(2,NULL,'Invitado José','jose@gmail.com','99999999'),
(3,3,'Ana Estudiante','ana@ucr.ac.cr','30303030'),
(4,NULL,'Invitado Marta','marta@gmail.com','88888888'),
(6,4,'Luis Estudiante','luis@ucrea.ac.cr','40404040');


-- SUSCRIPCIONES A CATEGORÍAS

INSERT INTO suscripciones_categorias (usuario_id, categoria_id)
VALUES
(3,1), -- Ana se suscribe a Tecnología
(3,3), -- Ana se suscribe a Academia
(4,4); -- Luis se suscribe a Cultura


-- Foto de perfil del usuario (nombre de archivo o ruta relativa)

ALTER TABLE usuarios
ADD COLUMN foto_perfil VARCHAR(255) NULL COMMENT 'Ruta o nombre de archivo de la foto de perfil';

-- banderas para notificaciones por email --

USE db_usivent;

ALTER TABLE inscripciones
  ADD COLUMN recordatorio_24h_enviado TINYINT(1) NOT NULL DEFAULT 0,
  ADD COLUMN recordatorio_1h_enviado  TINYINT(1) NOT NULL DEFAULT 0;
-- fin --
