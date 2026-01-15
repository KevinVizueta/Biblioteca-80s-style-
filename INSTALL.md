# 🔧 GUÍA DE INSTALACIÓN - BIBLIOTECA 80

```
╔══════════════════════════════════════════════════════════════╗
║            ◆ GUÍA DE INSTALACIÓN RÁPIDA ◆                  ║
║              BIBLIOTECA 80 - RETRO EDITION                  ║
╚══════════════════════════════════════════════════════════════╝
```

---

## ⚙️ REQUISITOS PREVIOS

- **PHP**: 7.4 o superior
- **MySQL**: 5.7 o superior
- **Servidor Web**: Apache, Nginx o equivalente
- **XAMPP** recomendado (incluye todo)

---

## 📥 INSTALACIÓN PASO A PASO

### PASO 1: Descargar y colocar archivos

1. Descargar todos los archivos del proyecto
2. Colocar la carpeta `biblioteca80/` en:
   - **Windows (XAMPP)**: `C:\xampp\htdocs\biblioteca80\`
   - **Linux**: `/var/www/html/biblioteca80/`
   - **macOS**: `/Library/WebServer/Documents/biblioteca80/`

### PASO 2: Iniciar servicios

#### Con XAMPP:
1. Abrir XAMPP Control Panel
2. Hacer click en "Start" para Apache
3. Hacer click en "Start" para MySQL

#### Con terminal (Linux/macOS):
```bash
sudo systemctl start apache2
sudo systemctl start mysql
```

### PASO 3: Crear Base de Datos

#### Opción A: phpMyAdmin (más fácil)

1. Acceder a: `http://localhost/phpmyadmin`
2. Login con usuario `root` (sin contraseña por defecto)
3. Click en "Nueva base de datos"
4. Nombre: `biblioteca80`
5. Colación: `utf8mb4_unicode_ci`
6. Click en "Crear"
7. Seleccionar la base de datos creada
8. Ir a pestaña "SQL"
9. Copiar y pegar el contenido de `database.sql`
10. Ejecutar

#### Opción B: Línea de comandos

```bash
# Conectar a MySQL
mysql -u root

# En la terminal de MySQL:
CREATE DATABASE biblioteca80 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE biblioteca80;

# Cargar el script SQL
SOURCE /ruta/a/database.sql;
```

### PASO 4: Verificar instalación

1. Acceder a: `http://localhost/biblioteca80/`
2. Deberías ver la pantalla de inicio retro
3. Si ves un error de conexión, revisar credenciales en `db.php`

---

## 🐛 TROUBLESHOOTING

### Error: "ERROR DE CONEXIÓN A BASE DE DATOS"

**Solución:**
1. Verificar que MySQL está corriendo
2. Revisar credenciales en `db.php`:
   ```php
   $conn = new mysqli("localhost", "root", "", "biblioteca80");
   ```
3. Cambiar `root` por tu usuario de MySQL
4. Cambiar `""` por tu contraseña si la tienes

### Error: "Base de datos no existe"

**Solución:**
1. Abrir phpMyAdmin
2. Verificar que existe la base de datos `biblioteca80`
3. Si no existe, crearla siguiendo PASO 3

### Diseño distorsionado / Estilos no se ven

**Solución:**
1. Limpiar caché del navegador (Ctrl+Shift+Delete)
2. Recargar página (Ctrl+F5)
3. Verificar que `style.css` está en la carpeta raíz

### Tablas vacías

**Solución:**
1. Si nunca insertaste datos, ejecutar `database.sql` completo
2. Los datos de ejemplo se incluyen en el script

---

## 🗂️ ESTRUCTURA DE DIRECTORIOS CORRECTA

```
C:\xampp\htdocs\
├── biblioteca80/                ← Tu carpeta
    ├── index.php               ← Archivo principal
    ├── libros.php
    ├── estudiante.php
    ├── prestamos.php
    ├── vencidos.php
    ├── leidos.php
    ├── editar_libro.php
    ├── editar_estudiantes.php
    ├── editar_prestamo.php
    ├── eliminar.php
    ├── db.php                  ← Conexión a BD
    ├── config.php              ← Configuración
    ├── style.css               ← Estilos
    ├── database.sql            ← Script SQL
    ├── README.md               ← Documentación
    ├── CAMBIOS.md              ← Resumen de cambios
    └── INSTALL.md              ← Esta guía
```

---

## 🔐 CONFIGURACIÓN DE SEGURIDAD

### 1. Cambiar contraseña de MySQL (recomendado)

```bash
mysqladmin -u root password "tu_nueva_contraseña"
```

### 2. Actualizar db.php con nueva contraseña

```php
$conn = new mysqli("localhost", "root", "tu_nueva_contraseña", "biblioteca80");
```

### 3. Crear usuario específico para la aplicación

```sql
CREATE USER 'biblioteca'@'localhost' IDENTIFIED BY 'contraseña_fuerte';
GRANT ALL PRIVILEGES ON biblioteca80.* TO 'biblioteca'@'localhost';
FLUSH PRIVILEGES;
```

### 4. Actualizar db.php

```php
$conn = new mysqli("localhost", "biblioteca", "contraseña_fuerte", "biblioteca80");
```

---

## 🚀 PRIMER USO

### Acceso rápido:

1. **Página principal:**
   ```
   http://localhost/biblioteca80/
   ```

2. **Gestionar libros:**
   - Click en "► GESTIÓN LIBROS"
   - Añadir nuevo libro con el formulario

3. **Registrar estudiantes:**
   - Click en "► ESTUDIANTES"
   - Crear nuevo estudiante

4. **Hacer préstamos:**
   - Click en "► PRÉSTAMOS"
   - Seleccionar estudiante y libro

5. **Ver reportes:**
   - "► VENCIDOS" - Préstamos vencidos
   - "► TOP LEÍDOS" - Libros populares

---

## 📊 VERIFICACIÓN DE INSTALACIÓN

### Checklist:

- [ ] Carpeta colocada en htdocs
- [ ] Apache y MySQL corriendo
- [ ] Base de datos creada
- [ ] Tablas creadas con datos
- [ ] Acceso a index.php sin errores
- [ ] Formularios funcionan
- [ ] Datos se guardan en BD

---

## 💾 BACKUP Y MANTENIMIENTO

### Hacer backup de la BD:

```bash
mysqldump -u root -p biblioteca80 > biblioteca80_backup.sql
```

### Restaurar desde backup:

```bash
mysql -u root -p biblioteca80 < biblioteca80_backup.sql
```

---

## 🎨 PERSONALIZACIÓN

### Cambiar colores:

Editar `style.css`:
```css
:root {
    --color-primary: #00ff00;      /* Cambiar a otro color */
    --color-secondary: #ffff00;
}
```

### Cambiar título:

Editar `index.php`:
```html
<title>TU TÍTULO AQUÍ - BIBLIOTECA 80</title>
```

---

## 📞 AYUDA Y SOPORTE

Si encuentras problemas:

1. Revisar la sección TROUBLESHOOTING
2. Consultar README.md
3. Verificar archivo de errores de PHP
4. Revisar console.log del navegador (F12)

---

## 🎉 ¡INSTALACIÓN COMPLETADA!

Si llegaste hasta aquí sin errores, ¡felicidades! 

Tu sistema BIBLIOTECA 80 está completamente operativo y listo para usar.

```
╔════════════════════════════════════════════════════════════════╗
║               ✓ INSTALACIÓN EXITOSA                            ║
║          Accede a http://localhost/biblioteca80/               ║
║              ¡A disfrutar del retro! 🎮                        ║
╚════════════════════════════════════════════════════════════════╝
```

---

**Versión**: 2.0 RETRO EDITION  
**Última actualización**: Enero 2026
