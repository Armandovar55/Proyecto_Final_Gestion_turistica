-- Nombre de base de datos "turismo"

-- 1. Crear la base de datos
CREATE DATABASE turismo
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

-- 2. Crear usuario administrador para la base de datos
CREATE USER 'admin_turismo'@'localhost' IDENTIFIED BY 'ClaveSegura123';
GRANT ALL PRIVILEGES ON turismo.* TO 'admin_turismo'@'localhost';
FLUSH PRIVILEGES;

-- 3. Usar la base de datos
USE turismo;

-- 4. Tabla de usuarios
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  rol ENUM('admin','cliente') DEFAULT 'cliente',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Tabla de destinos
CREATE TABLE destinos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  descripcion TEXT,
  lat DECIMAL(9,6),
  lon DECIMAL(9,6),
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Tabla de hoteles
CREATE TABLE hoteles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  destino_id INT NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  lat DECIMAL(9,6),
  lon DECIMAL(9,6),
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (destino_id) REFERENCES destinos(id) ON DELETE CASCADE
);

-- 7. Tabla de reservaciones
CREATE TABLE reservaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  hotel_id INT NOT NULL,
  check_in DATE NOT NULL,
  check_out DATE NOT NULL,
  estado ENUM('pendiente','confirmada','cancelada') DEFAULT 'pendiente',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  FOREIGN KEY (hotel_id) REFERENCES hoteles(id) ON DELETE CASCADE
);

CREATE TABLE password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    token VARCHAR(64) NOT NULL,
    expira DATETIME NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE password_resets (
	id INT AUTO_INCREMENT PRIMARY KEY,
	usuario_id INT NOT NULL,
	token VARCHAR(64) NOT NULL,
	expira DATETIME NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- 8 Datos iniciales de prueba

-- Insertar usuario administrador
INSERT INTO usuarios (nombre, email, password, rol) 
VALUES ('admin', 'admin2@turismo.com', 'admin123', 'admin');



INSERT INTO destinos (nombre, descripcion, lat, lon) 
VALUES ('Manuel Antonio', 'Parque Nacional en Puntarenas, Costa Rica', 9.3890, -84.1340);

INSERT INTO hoteles (nombre, destino_id, precio, lat, lon) 
VALUES 
('Hotel Naoz', 1, 100.00, 9.409774, -84.154351),
('Hotel Villas Lirio', 1, 120.00, 9.411256, -84.154909),
('Pura Natura Lodge', 1, 90.00, 9.413119, -84.156003);

-- Tabla de Comentarios 
CREATE TABLE comentarios (
	id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_id INT,
    usuario_id INT,
    comentario TEXT,
    estrellas INT,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hotel_id) REFERENCES hoteles(id)
);

-- Tabla de  Actividades
CREATE TABLE actividades (
	id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_id INT,
    nombre VARCHAR(255),
    descripcion TEXT,
    precio DECIMAL(10,2),
    FOREIGN KEY (hotel_id) REFERENCES hoteles(id)
);

-- Tabla de reseñas 
CREATE TABLE reseñas (
	id INT AUTO_INCREMENT PRIMARY KEY,
    hotel_id INT NOT NULL,
    usuario VARCHAR(100),
    estrellas INT CHECK (estrellas BETWEEN 1 AND 5),
    comentario TEXT,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hotel_id) REFERENCES hoteles(id) ON DELETE CASCADE
);

-- Agregar correo y telefono a los hoteles 
ALTER TABLE hoteles
ADD COLUMN telefono VARCHAR(20) AFTER precio,
ADD COLUMN correo VARCHAR(100) AFTER telefono;

-- Telefono y correo de Hotel Naoz
UPDATE hoteles
SET telefono = '+506 2777 6269',
	correo = 'recepcion@hotelnaoz.com'
WHERE id = 4;

-- Precio en Dolares de Actividades 
ALTER TABLE actividades ADD COLUMN precio_usd Decimal(10,2) AFTER precio;

-- Actividades Hotel Naoz
INSERT INTO actividades (hotel_id, nombre, descripcion, precio)
VALUES
(4, 'Tour al Parque Nacional', 'Recorrido guiado por senderos y miradores del parque.', 15000),
(4, 'Clases de surf', 'Lecciones prácticas de surf con instructores certificados.', 20000),
(4, 'Avistamiento de fauna', 'Excursión para observar aves y animales silvestres.', 12000);

-- Añadir  a la tabla de reservaciones
ALTER TABLE reservaciones
ADD COLUMN personas INT NOT NULL AFTER hotel_id,
ADD COLUMN precio_total DECIMAL(10,2) NOT NULL AFTER personas,
ADD COLUMN metodo_pago VARCHAR(50) NOT NULL AFTER precio_total;

-- Tabla de reservar actividades
CREATE TABLE reservas_actividades (
	id INT AUTO_INCREMENT PRIMARY KEY,
    reserva_id INT NOT NULL,
    actividad_id INT NOT NULL,
    FOREIGN KEY (reserva_id) REFERENCES reservaciones(id),
    FOREIGN KEY (actividad_id) REFERENCES actividades(id)
);

-- Agregar Hotel #2
INSERT INTO hoteles
(nombre, destino_id, precio, telefono, correo, descripcion, imagen, lat, lon, creado_en)
VALUES
('Pura Natura lodge', 2, 35000, '+506 8969 6680', 'info@naturalodge.com',
'Lodge ecológico con actividades de aventura y visistas al bosque, cuenta con 2 Habitaciones',
'/Proyecto_Final_PrograIV_Gestion_Turistica/public/images/hoteles/Pura_Natura_Lodge/pura-natura.jpeg',
9.413204, -84.155853, NOW());

-- Agregar Destino Volcán Arenal
INSERT INTO destinos (nombre, descripcion, lat, LON, creado_en)
VALUES
('Volcán Arenal', 'Volcán activo rodeado de aguas termiales y naturaleza',
10.4631, -84.7030, NOW());

-- Agregar Hotel 1 Volcán Arenal
INSERT INTO hoteles 
(nombre, destino_id, precio, telefono, correo, descripcion, imagen, lat, lon, creado_en)
VALUES 
('Arenal Observatory Lodge & Trails', 3, 95000, '+506 2479-1076', 'reservas@arenalobservatory.com',
 'Hotel ecológico con vistas directas al Volcán Arenal y acceso a senderos naturales',
 '/Proyecto_Final_PrograIV_Gestion_Turistica/public/images/hoteles/Arenal_Observatory/observatory.jpg',
 10.439061, -84.710240, NOW());

-- Actividad Hotel 1 Vocán Arenal 1
INSERT INTO actividades (hotel_id, nombre, descripcion, precio)
VALUES
(6, 'Caminata por senderos', 'Recorrido guiado por los senderos privados del hotel con vistas al volcán.', 12000),
(6, 'Tour de observación de aves', 'Excursión matutina para observar aves exóticas en el bosque nuboso.', 15000),
(6, 'Visita a aguas termales', 'Transporte y acceso a aguas termales cercanas al volcán.', 20000);

-- Actividades Hotel 1 Vocán Arenal 2
INSERT INTO hoteles 
(nombre, destino_id, precio, telefono, correo, descripcion, imagen, lat, lon, creado_en)
VALUES 
('Lomas del Volcán', 3, 85000, '+506 2479-1050', 'reservas@lomasdelvolcan.com',
 'Hotel de montaña con vistas espectaculares al Volcán Arenal, rodeado de naturaleza y tranquilidad.',
 '/Proyecto_Final_PrograIV_Gestion_Turistica/public/images/hoteles/LomasDelVolcan/lomas.jpg',
 10.461064, -84.673423, NOW());

-- Actividades Hotel 1 Vocán Arenal 2
INSERT INTO actividades (hotel_id, nombre, descripcion, precio)
VALUES
(7, 'Tour al Volcán Arenal', 'Excursión guiada con vistas panorámicas al volcán y explicación de su historia.', 18000),
(7, 'Cabalgata en la montaña', 'Recorrido a caballo por senderos naturales alrededor del hotel.', 22000),
(7, 'Visita a plantaciones de café', 'Tour cultural para conocer el proceso del café en la región de Arenal.', 15000);

-- Agregar Destino Monteverde
INSERT INTO destinos (nombre, descripcion, lat, lon, creado_en)
VALUES 
('Monteverde', 'Reserva biológica famosa por su bosque nuboso y biodiversidad',
 10.306148, -84.810477, NOW());

 --  Hotel 1 Monteverde
INSERT INTO hoteles 
(nombre, destino_id, precio, telefono, correo, descripcion, imagen, lat, lon, creado_en)
VALUES 
('Hospedaje Mariposa', 4, 60000, '+506 2645-1234', 'reservas@hospedajemariposa.com',
 'Acogedor hospedaje en Monteverde con vistas al bosque nuboso y ambiente familiar.',
 '/Proyecto_Final_PrograIV_Gestion_Turistica/public/images/hoteles/HospedajeMariposa/mariposa.jpg',
 10.301842, -84.805499, NOW());

-- Actividades Hotel 1 Monteverde
INSERT INTO actividades (hotel_id, nombre, descripcion, precio)
VALUES
(8, 'Tour del bosque nuboso', 'Recorrido guiado por los senderos de Monteverde para observar flora y fauna únicas.', 18000),
(8, 'Visita al jardín de mariposas', 'Experiencia educativa para conocer especies de mariposas y su ciclo de vida.', 12000);

--  Hotel 2 Monteverde
INSERT INTO hoteles 
(nombre, destino_id, precio, telefono, correo, descripcion, imagen, lat, lon, creado_en)
VALUES 
('Casa Alquimia Guest House', 4, 70000, '+506 2645-5678', 'reservas@casaalquimia.com',
 'Hospedaje boutique en Monteverde con ambiente artístico y vistas al bosque nuboso.',
 '/Proyecto_Final_PrograIV_Gestion_Turistica/public/images/hoteles/CasaAlquimia/alquimia.jpg',
 10.309948, -84.812108, NOW());

-- Actividades Hotel 2 Monteverde
INSERT INTO actividades (hotel_id, nombre, descripcion, precio)
VALUES
(9, 'Taller de arte local', 'Sesión creativa con artistas de Monteverde para aprender técnicas de pintura y escultura.', 20000),
(9, 'Caminata nocturna en el bosque', 'Recorrido guiado para observar la fauna nocturna del bosque nuboso.', 17000);

-- Agregar Destino Puerto viejo
INSERT INTO destinos (nombre, descripcion, lat, lon, creado_en)
VALUES 
('Puerto Viejo', 'Destino caribeño famoso por sus playas, cultura afrocaribeña y ambiente relajado.',
 9.652009, -82.748626, NOW());

--  Hotel 1 Puerto Viejo
INSERT INTO hoteles 
(nombre, destino_id, precio, telefono, correo, descripcion, imagen, lat, lon, creado_en)
VALUES 
('Umami Hotel', 5, 95000, '+506 2750-1234', 'reservas@umamihotel.com',
 'Hotel boutique en Puerto Viejo con diseño moderno, ambiente relajado y cercanía a las playas caribeñas.',
 '/Proyecto_Final_PrograIV_Gestion_Turistica/public/images/hoteles/UmamiHotel/umami.jpg',
 9.656239, -82.751051, NOW());

-- Actividades Hotel 1 Puerto Viejo
INSERT INTO actividades (hotel_id, nombre, descripcion, precio)
VALUES
(10, 'Tour de playa caribeña', 'Recorrido guiado por las playas de Puerto Viejo con tiempo libre para nadar y relajarse.', 15000),
(10, 'Clase de cocina caribeña', 'Aprende a preparar platillos típicos afrocaribeños con ingredientes locales.', 18000);

--  Hotel 2 Puerto Viejo
INSERT INTO hoteles 
(nombre, destino_id, precio, telefono, correo, descripcion, imagen, lat, lon, creado_en)
VALUES 
('Olinca Boutique Hotel', 5, 88000, '+506 2750-5670', 'reservas@olincaboutique.com',
 'Hotel boutique en Puerto Viejo con estilo moderno, ambiente relajado y cercanía a las playas caribeñas.',
 '/Proyecto_Final_PrograIV_Gestion_Turistica/public/images/hoteles/OlincaBoutique/olinca.jpg',
 9.657784, -82.750171, NOW());

-- Actividades Hotel 2 Puerto Viejo
INSERT INTO actividades (hotel_id, nombre, descripcion, precio)
VALUES
(11, 'Kayak en la costa caribeña', 'Recorrido en kayak por las aguas cristalinas de Puerto Viejo con guía local.', 20000),
(11, 'Tour cultural afrocaribeño', 'Experiencia inmersiva para conocer la historia, música y gastronomía afrocaribeña.', 18000),
(11, 'Excursión al Parque Cahuita', 'Visita guiada al parque nacional con caminata y snorkel en arrecifes de coral.', 2200);

-- Agregar Destino Rincon De la Vieja
INSERT INTO destinos (nombre, descripcion, lat, lon, creado_en)
VALUES 
('Rincón de la Vieja', 'Parque nacional con volcanes, aguas termales y senderos naturales.',
 10.833904, -85.338104, NOW());

-- Hotel 1 Rincon de la Vieja
INSERT INTO hoteles 
(nombre, destino_id, precio, telefono, correo, descripcion, imagen, lat, lon, creado_en)
VALUES 
('Buena Vista Del Rincón Eco Adventure Park, Hotel & Spa', 6, 110000, '+506 2690-1234', 'reservas@buenavistadelrincon.com',
 'Eco resort en Rincón de la Vieja con spa, parque de aventuras y aguas termales naturales.',
 '/Proyecto_Final_PrograIV_Gestion_Turistica/public/images/hoteles/BuenaVistaDelRincon/buenavista.jpg',
 10.802424, -85.405879, NOW());

-- Actividades Hotel 1 Rincon de la vieja
INSERT INTO actividades (hotel_id, nombre, descripcion, precio)
VALUES
(12, 'Canopy en el bosque', 'Aventura en tirolesa sobre el dosel del bosque tropical.', 25000),
(12, 'Aguas termales naturales', 'Relajación en piscinas de aguas termales rodeadas de naturaleza.', 20000),
(12, 'Caminata al volcán Rincón de la Vieja', 'Excursión guiada por senderos hasta fumarolas y paisajes volcánicos.', 30000);

-- Hotel 2 Rincon de la Vieja
INSERT INTO hoteles 
(nombre, destino_id, precio, telefono, correo, descripcion, imagen, lat, lon, creado_en)
VALUES 
('Rinconcito Lodge', 6, 75000, '+506 2690-4567', 'reservas@rinconcitolodge.com',
 'Lodge acogedor en Rincón de la Vieja con ambiente familiar, rodeado de naturaleza y vistas al volcán.',
 '/Proyecto_Final_PrograIV_Gestion_Turistica/public/images/hoteles/RinconcitoLodge/rinconcito.jpg',
 10.736444, -85.299521, NOW());

-- Actividades Hotel 2 Rincon de la Vieja
INSERT INTO actividades (hotel_id, nombre, descripcion, precio)
VALUES
(14, 'Cabalgata en la montaña', 'Recorrido a caballo por senderos naturales con vistas al volcán.', 22000),
(14, 'Visita a cataratas', 'Excursión guiada a las cataratas cercanas con tiempo para nadar.', 18000),
(14, 'Tour de aguas termales', 'Relajación en piscinas de aguas termales naturales rodeadas de bosque.', 20000);


-- Agregar Destino Playa Conchal
INSERT INTO destinos (nombre, descripcion, lat, lon, creado_en)
VALUES 
('Playa Conchal', 'Playa de arena blanca y aguas cristalinas, famosa por sus conchas trituradas y ambiente exclusivo.',
 10.4403794, -85.803419, NOW());

-- Hotel 1 Playa conchal
INSERT INTO hoteles 
(nombre, destino_id, precio, telefono, correo, descripcion, imagen, lat, lon, creado_en)
VALUES 
('W Costa Rica - Reserva Conchal', 7, 180000, '+506 2654-3000', 'reservas@wcostarica.com',
 'Resort de lujo en Playa Conchal con diseño moderno, acceso directo a la playa y servicios exclusivos.',
 '/Proyecto_Final_PrograIV_Gestion_Turistica/public/images/hoteles/WCostaRica/wcostarica.jpg',
 10.398432, -85.810457, NOW());

-- Actividades Hotel 1 Playa conchal
INSERT INTO actividades (hotel_id, nombre, descripcion, precio)
VALUES
(15, 'Snorkel en Playa Conchal', 'Explora la vida marina en aguas cristalinas con guía especializado.', 25000),
(15, 'Tour en catamarán', 'Paseo en catamarán por la costa con bebidas y música a bordo.', 30000),
(15, 'Spa de lujo', 'Sesión de relajación en el spa del resort con tratamientos exclusivos.', 40000);

-- Hotel 2 Playa conchal
INSERT INTO hoteles 
(nombre, destino_id, precio, telefono, correo, descripcion, imagen, lat, lon, creado_en)
VALUES 
('Conchal Hotel & Papaya Restaurant', 7, 95000, '+506 2654-1234', 'reservas@conchalhotel.com',
 'Hotel boutique en Playa Conchal con restaurante Papaya, ambiente acogedor y cercanía a la playa.',
 '/Proyecto_Final_PrograIV_Gestion_Turistica/public/images/hoteles/ConchalHotel/conchal.jpg',
 10.404448, -85.796189, NOW());

-- Actividades Hotel 2 Playa conchal
INSERT INTO actividades (hotel_id, nombre, descripcion, precio)
VALUES
(16, 'Cena temática caribeña', 'Disfruta de una cena especial en el Papaya Restaurant con música en vivo y platillos caribeños.', 22000),
(16, 'Tour de playa privada', 'Acceso exclusivo a una playa cercana con guía y actividades acuáticas.', 25000),
(16, 'Clase de yoga al amanecer', 'Sesión de yoga frente al mar para comenzar el día con energía y relajación.', 18000);






