# MECSISTEL - Sistema de Control y Monitoreo

[![PHP Version](https://img.shields.io/badge/php-7.4%2B-blue.svg)](https://php.net/)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

Sistema web para el control y monitoreo de dispositivos IoT y gestión de cursos.

## Características Principales

- **Control de Dispositivos**: Gestión de dispositivos IoT y actuadores
- **Gestión de Cursos**: Administración de cursos y contenido educativo
- **Publicaciones**: Sistema de blog/noticias
- **Panel de Administración**: Interfaz para gestión del sistema
- **Diseño Responsive**: Compatible con dispositivos móviles y de escritorio

## Requisitos del Sistema

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web Apache con mod_rewrite habilitado
- Extensión PDO de PHP
- Extensión MySQLi de PHP

## Instalación

1. **Clonar el repositorio**
   ```bash
   git clone [URL_DEL_REPOSITORIO]
   cd mecsistel
   ```

2. **Configuración de la base de datos**
   - Crear una base de datos MySQL
   - Importar el archivo SQL (ubicado en `application/database/mecsistel.sql`)
   - Configurar las credenciales en `application/conf/dbconfig.php`:
     ```php
     define("DBTYPE", "MYSQL");
     define("DBHOST", "localhost");
     define("DBPORT", "3606");
     define("DBBASE", "mecsiste_mecsistel");
     define("DBUSER", "usuario");
     define("DBPASS", "contraseña");
     ```

3. **Configuración del servidor web**
   - Asegurarse de que el DocumentRoot apunte a la carpeta `public/`
   - Habilitar `mod_rewrite` en Apache
   - Configurar las reglas de reescritura (ver sección de configuración de Apache)

4. **Permisos de archivos**
   ```bash
   chmod -R 755 /ruta/a/mecsistel
   chmod -R 777 /ruta/a/mecsistel/public/img
   ```

## Configuración de Apache

Asegúrate de que tu configuración de Apache incluya lo siguiente:

```apache
<VirtualHost *:80>
    ServerName mecsistel.local
    DocumentRoot "/ruta/a/mecsistel/public"
    
    <Directory "/ruta/a/mecsistel/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

## Estructura del Proyecto

```
mecsistel/
├── application/          # Código fuente de la aplicación
│   ├── conf/            # Archivos de configuración
│   ├── controllers/      # Controladores
│   ├── core/            # Núcleo del framework
│   ├── entities/        # Entidades del sistema
│   ├── models/          # Modelos de datos
│   ├── python/          # Scripts de Python
│   └── views/           # Vistas
├── public/              # Archivos públicos
│   ├── css/             # Hojas de estilo
│   ├── img/             # Imágenes
│   └── js/              # JavaScript
└── .htaccess           # Configuración de Apache
```

## Configuración de Correo Electrónico

Para habilitar el envío de correos electrónicos, configura los siguientes parámetros en `application/conf/general.php`:

```php
define("EMAIL_HOST", "smtp.ejemplo.com");
define("EMAIL_USER", "tu@email.com");
define("EMAIL_PASS", "tu_contraseña");
define("EMAIL_PORT", 587);
define("EMAIL_FROM", "no-reply@mecsistel.com");
```

## Uso

1. Accede al sistema a través de tu navegador:
   ```
   http://localhost/mecsistel
   ```

2. Inicia sesión con tus credenciales (por defecto admin/admin)

## Desarrollo

### Convenciones de Código

- Seguir el estándar PSR-4 para el autoloading
- Usar nombres descriptivos para variables y funciones
- Comentar el código siguiendo PHPDoc

### Contribuciones

Las contribuciones son bienvenidas. Por favor, lee nuestras pautas de contribución antes de enviar un pull request.

## Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo [LICENSE](LICENSE) para más detalles.

## Soporte

Para soporte, por favor contacta a [soporte@mecsistel.com](mailto:soporte@mecsistel.com) o abre un issue en el repositorio.
