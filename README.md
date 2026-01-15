# 📚 BIBLIOTECA 80 - SISTEMA DE GESTIÓN RETRO

```
╔══════════════════════════════════════════════════════════════╗
║                  ◆ SISTEMA DE BIBLIOTECA ◆                  ║
║                      ESCOLAR EDITION                         ║
║                   ESTILO AÑOS 80 - RETRO                     ║
╚══════════════════════════════════════════════════════════════╝
```

## DESCRIPCIÓN

Sistema completo de gestión de biblioteca escolar con interfaz estilo años 80. Incluye gestión de libros, estudiantes, préstamos y reportes de libros vencidos y más leídos.

---

##  CARACTERÍSTICAS PRINCIPALES

### INTERFAZ RETRO (AÑOS 80)
- Pantalla tipo terminal CRT clásica
- Color verde neón (#00ff00) sobre fondo negro
- Efecto de escaneo de líneas (scanlines)
- Bordes de caja ASCII estilo DOS
- Tipografía monoespaciada vintage
- Efectos de parpadeo y brillo retro

### MÓDULOS DE FUNCIONALIDAD

#### 1️⃣ **GESTIÓN DE LIBROS** (`libros.php`)
- Registrar nuevos libros
- Ver catálogo completo
- Editar información de libros
- Eliminar libros
- Contador de veces leído

#### 2️⃣ **GESTIÓN DE ESTUDIANTES** (`estudiante.php`)
- Registrar estudiantes
- Listar estudiantes activos
- Editar información
- Eliminar registros

#### 3️⃣ **GESTIÓN DE PRÉSTAMOS** (`prestamos.php`)
- Registrar nuevos préstamos
- Ver todos los préstamos activos
- Editar duración de préstamos
- Eliminar registros

#### 4️⃣ **PRÉSTAMOS VENCIDOS** (`vencidos.php`)
- Mostrar préstamos con más de 14 días
- Indicador de alerta visual
- Cálculo de días de vencimiento

#### 5️⃣ **LIBROS MÁS LEÍDOS** (`leidos.php`)
- Top 10 de libros populares
- Gráfico de barras ASCII
- Sistema de medallas (🥇🥈🥉)
- Porcentaje de popularidad

---

##  MEJORAS DE SEGURIDAD APLICADAS

###  SQL Injection Prevention
- Cambio de concatenación directa a **prepared statements**
- Uso de `bind_param()` para todos los datos de usuario
- Escape de caracteres especiales

###  Input Validation
- Validación de tipos de datos (int, string)
- Trim de espacios en blanco
- Validación de rango en números

###  XSS Prevention
- Uso de `htmlspecialchars()` en salidas
- Escape de datos en formularios

###  Error Handling
- Eliminación de debug info innecesaria
- Manejo seguro de errores de conexión
- Validación de ID antes de consultas

---

##  ESTRUCTURA DE ARCHIVOS

```
biblioteca80/
├── index.php                 # Página principal (menú)
├── libros.php               # Gestión de libros
├── estudiante.php           # Gestión de estudiantes
├── prestamos.php            # Gestión de préstamos
├── vencidos.php             # Préstamos vencidos
├── leidos.php               # Libros más leídos
├── editar_libro.php         # Editar libro
├── editar_estudiantes.php   # Editar estudiante
├── editar_prestamo.php      # Editar préstamo
├── eliminar.php             # Función eliminar (unificada)
├── db.php                   # Conexión a base de datos
├── style.css                # Estilos retro
└── README.md                # Este archivo
```

---

##  BASE DE DATOS REQUERIDA

### Tabla: `libros`
```sql
CREATE TABLE libros (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(255) NOT NULL,
    copias INT DEFAULT 1,
    veces_leido INT DEFAULT 0
);
```

### Tabla: `estudiantes`
```sql
CREATE TABLE estudiantes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255) NOT NULL UNIQUE
);
```

### Tabla: `prestamos`
```sql
CREATE TABLE prestamos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    estudiante_id INT NOT NULL,
    libro_id INT NOT NULL,
    dias INT DEFAULT 14,
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id) ON DELETE CASCADE,
    FOREIGN KEY (libro_id) REFERENCES libros(id) ON DELETE CASCADE
);
```

---

## 🚀 INSTALACIÓN Y USO

### 1. Requisitos
- PHP 7.4+
- MySQL 5.7+
- XAMPP o servidor web equivalente

### 2. Pasos de instalación

1. Colocar carpeta en `htdocs` (XAMPP)
2. Crear base de datos `biblioteca80`
3. Ejecutar scripts SQL de tablas
4. Acceder a `http://localhost/biblioteca80/`

### 3. Primeros pasos
- Registrar estudiantes
- Agregar libros al catálogo
- Crear préstamos
- Monitorear vencimientos

---

## 📝 NOTAS DE DESARROLLO

- Las consultas más complejas usan JOIN para relacionar tablas
- Los IDs se validan como INT para prevenir inyecciones
- Los string se escapan con prepared statements
- Las redirecciones usan `exit()` para detener ejecución
- Se utiliza `htmlspecialchars()` en salidas HTML

---



## SOPORTE

Este sistema fue diseñado para educación y demostración.
Para consultas o mejoras, revisar el código fuente.

---

```
╔════════════════════════════════════════════════════════════════╗
║  C64 BASIC v2.0 © 1987 BIBLIOTECA EDITION │ 64K RAM │ 1.023MHz ║
╚════════════════════════════════════════════════════════════════╝
```

**VERSIÓN:** 2.0 RETRO EDITION  
**ÚLTIMA ACTUALIZACIÓN:** Enero 2026  
**ESTADO:** ✓ OPERATIVO
