-- ═══════════════════════════════════════════════════════════════
-- SCRIPT SQL PARA CREAR BIBLIOTECA80
-- COMPATIBLE CON MySQL 5.7+
-- ═══════════════════════════════════════════════════════════════

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS biblioteca80 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE biblioteca80;

-- ═══════════════════════════════════════════════════════════════
-- TABLA: LIBROS
-- ═══════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL UNIQUE,
    copias INT NOT NULL DEFAULT 1,
    veces_leido INT DEFAULT 0,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_titulo (titulo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ═══════════════════════════════════════════════════════════════
-- TABLA: ESTUDIANTES
-- ═══════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL UNIQUE,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ═══════════════════════════════════════════════════════════════
-- TABLA: PRESTAMOS
-- ═══════════════════════════════════════════════════════════════

CREATE TABLE IF NOT EXISTS prestamos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    libro_id INT NOT NULL,
    dias INT NOT NULL DEFAULT 14,
    fecha_prestamo TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id) ON DELETE CASCADE,
    FOREIGN KEY (libro_id) REFERENCES libros(id) ON DELETE CASCADE,
    INDEX idx_estudiante (estudiante_id),
    INDEX idx_libro (libro_id),
    INDEX idx_dias (dias)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ═══════════════════════════════════════════════════════════════
-- DATOS DE EJEMPLO
-- ═══════════════════════════════════════════════════════════════

-- Insertar libros de ejemplo
INSERT INTO libros (titulo, copias, veces_leido) VALUES
('Don Quijote de la Mancha', 5, 12),
('El Quijote - Parte II', 3, 8),
('Cien años de Soledad', 4, 15),
('La Metamorfosis', 2, 6),
('Moby Dick', 3, 9),
('El Viejo y el Mar', 4, 10),
('Orgullo y Prejuicio', 3, 11),
('Jane Eyre', 2, 7),
('Drácula', 3, 8),
('El Conde de Montecristo', 4, 14),
('Los Tres Mosqueteros', 3, 9),
('Veinte Mil Leguas de Viaje Submarino', 2, 5);

-- Insertar estudiantes de ejemplo
INSERT INTO estudiantes (nombre) VALUES
('Juan Pérez García'),
('María López Martínez'),
('Carlos Rodríguez López'),
('Ana Fernández García'),
('Pedro González Rodríguez'),
('Laura Martínez García'),
('Diego Sánchez López'),
('Isabel Ruiz García'),
('Miguel Torres Martínez'),
('Sofía Jiménez García');

-- Insertar préstamos de ejemplo
INSERT INTO prestamos (estudiante_id, libro_id, dias) VALUES
(1, 1, 5),
(2, 3, 12),
(3, 5, 8),
(4, 7, 3),
(5, 2, 16),
(6, 10, 11),
(7, 4, 21),
(8, 6, 6),
(9, 8, 18),
(10, 9, 4);

-- ═══════════════════════════════════════════════════════════════
-- VISTAS ÚTILES
-- ═══════════════════════════════════════════════════════════════

-- Vista: Préstamos vencidos (más de 14 días)
CREATE OR REPLACE VIEW prestamos_vencidos AS
SELECT 
    p.id,
    e.nombre as estudiante,
    l.titulo as libro,
    p.dias,
    (p.dias - 14) as dias_vencidos
FROM prestamos p
JOIN estudiantes e ON p.estudiante_id = e.id
JOIN libros l ON p.libro_id = l.id
WHERE p.dias > 14
ORDER BY p.dias DESC;

-- Vista: Top 10 libros más leídos
CREATE OR REPLACE VIEW libros_populares AS
SELECT 
    id,
    titulo,
    copias,
    veces_leido,
    ROUND((veces_leido / (SELECT MAX(veces_leido) FROM libros)) * 100) as porcentaje_popularidad
FROM libros
ORDER BY veces_leido DESC
LIMIT 10;

-- Vista: Estadísticas generales
CREATE OR REPLACE VIEW estadisticas AS
SELECT 
    (SELECT COUNT(*) FROM libros) as total_libros,
    (SELECT COUNT(*) FROM estudiantes) as total_estudiantes,
    (SELECT COUNT(*) FROM prestamos) as total_prestamos,
    (SELECT COUNT(*) FROM prestamos WHERE dias > 14) as prestamos_vencidos,
    (SELECT COUNT(DISTINCT libro_id) FROM prestamos) as libros_en_circulacion;

-- ═══════════════════════════════════════════════════════════════
-- PROCEDIMIENTOS ALMACENADOS
-- ═══════════════════════════════════════════════════════════════

-- Procedure: Incrementar contador de libros leídos
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS IncrementarLibroLeido(IN libro_id INT)
BEGIN
    UPDATE libros SET veces_leido = veces_leido + 1 WHERE id = libro_id;
END //
DELIMITER ;

-- Procedure: Registrar préstamo con validación
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS RegistrarPrestamo(
    IN p_estudiante_id INT,
    IN p_libro_id INT,
    IN p_dias INT
)
BEGIN
    DECLARE copias_disponibles INT;
    
    SELECT copias INTO copias_disponibles FROM libros WHERE id = p_libro_id;
    
    IF copias_disponibles > 0 THEN
        INSERT INTO prestamos (estudiante_id, libro_id, dias) VALUES (p_estudiante_id, p_libro_id, p_dias);
        UPDATE libros SET veces_leido = veces_leido + 1 WHERE id = p_libro_id;
    ELSE
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No hay copias disponibles';
    END IF;
END //
DELIMITER ;

-- ═══════════════════════════════════════════════════════════════
-- TRIGGERS
-- ═══════════════════════════════════════════════════════════════

-- Trigger: Validar copias antes de insertar préstamo
DELIMITER //
CREATE TRIGGER IF NOT EXISTS validar_copias_disponibles
BEFORE INSERT ON prestamos
FOR EACH ROW
BEGIN
    DECLARE copias INT;
    SELECT copias INTO copias FROM libros WHERE id = NEW.libro_id;
    IF copias <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Libro no disponible';
    END IF;
END //
DELIMITER ;

-- ═══════════════════════════════════════════════════════════════
-- ÍNDICES PARA OPTIMIZACIÓN
-- ═══════════════════════════════════════════════════════════════

CREATE INDEX idx_prestamos_dias ON prestamos(dias);
CREATE INDEX idx_libros_veces ON libros(veces_leido);
CREATE INDEX idx_estudiantes_nombre ON estudiantes(nombre);

-- ═══════════════════════════════════════════════════════════════
-- VERIFICACIÓN FINAL
-- ═══════════════════════════════════════════════════════════════

SELECT '✓ Base de datos BIBLIOTECA80 creada exitosamente' as Estado;
SELECT '✓ Tablas creadas: libros, estudiantes, prestamos' as Tablas;
SELECT '✓ Datos de ejemplo insertados' as Datos;
SELECT '✓ Listo para usar' as Status;
