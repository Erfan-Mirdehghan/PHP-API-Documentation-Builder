# 📚 Generador de Documentación API

<div align="center">

[English](../README.md) | [فارسی](README.fa.md) | [العربية](README.ar.md) | [Español](README.es.md)

</div>

---

# 📚 Generador de Documentación API

<div align="center">

[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Languages](https://img.shields.io/badge/Idiomas-4-brightgreen.svg)](#-idiomas-soportados)

</div>

## ✨ Características

- 🚀 **Instalación Fácil** - Solo sube y ejecuta setup.php
- 🌍 **Multi-idioma** - Español, Inglés, Persa y Árabe
- 🎨 **Tema Oscuro/Claro** - Con configuración persistente
- 📱 **Totalmente Responsivo** - Móvil, tablet y escritorio
- 🔒 **Altamente Seguro** - Contraseñas Bcrypt, nombres aleatorios
- 💾 **Múltiples Bases de Datos** - SQLite, MySQL y JSON
- 📝 **Documentación Completa** - Parámetros, ejemplos, notas y advertencias
- 💻 **Ejemplos de Código** - cURL, Python, PHP y JavaScript
- 🧪 **Pruebas en Vivo** - Prueba APIs en el navegador
- 📋 **Exportar Markdown** - Copia docs para IA
- 🔗 **Enlaces Sociales** - Mostrar en el pie de página
- 🖼️ **Favicon Personalizado** - Sube tu propio icono

## 🚀 Instalación Rápida

1. Sube todos los archivos a tu hosting
2. Navega a `setup.php`
3. Sigue los pasos de instalación:
   - Nombre del sitio e icono (opcional)
   - Elige tipo de base de datos
   - Establece credenciales de admin
   - Agrega enlaces sociales (opcional)
4. **Importante**: ¡Elimina `setup.php` después de instalar!

## 📁 Estructura de Archivos

/
├── index.php # Página principal de documentación
├── admin.php # Panel de administración
├── setup.php # Asistente de instalación
├── config.php # Configuración y funciones principales
├── .htaccess # Configuración de seguridad (opcional)
└── data/ # Carpeta de base de datos (auto-creada)
├── uploads/ # Archivos subidos
└── *.sqlite/json # Archivos de base de datos


## 🛠️ Requisitos

- PHP 7.4 o superior
- Extensión PDO
- Soporte SQLite3 (predeterminado)
- MySQL 5.7+ (opcional)
- Permiso de escritura en carpeta `data/` (755)

## 🌍 Idiomas Soportados

| Idioma | Código | Estado |
|--------|--------|--------|
| 🇪🇸 Español | es | ✅ Completo |
| 🇺🇸 English | en | ✅ Completo |
| 🇮🇷 Persa | fa | ✅ Completo |
| 🇸🇦 Árabe | ar | ✅ Completo |

## 🎯 Características del Panel Admin

- ✏️ **Gestión de APIs** - Agregar, editar y eliminar
- 🔗 **Gestión de Endpoints** - GET, POST, PUT, DELETE
- 📊 **Parámetros** - Obligatorios y opcionales
- 📌 **Notas y Avisos** - Cajas de información coloreadas
- 📤 **Respuestas de Ejemplo** - Ejemplos JSON
- 🎨 **Interfaz Hermosa** - Diseño moderno

## 🎨 Características de la Documentación

- 📱 **Totalmente Responsivo** - Perfecto en todos los dispositivos
- 🌓 **Cambio de Tema** - Oscuro/claro con un clic
- 💻 **Ejemplos de Código** - cURL, Python, PHP, JavaScript
- 🧪 **Pruebas en Vivo** - Envía solicitudes y ve respuestas
- 📋 **Copiar Markdown** - Exporta para herramientas de IA
- 📊 **Tabla de Parámetros** - Visualización clara y organizada
- ⚠️ **Notas Coloreadas** - Información, advertencia y consejo

## 🔒 Seguridad

- ✅ Hash de contraseñas Bcrypt
- ✅ Nombres de archivo de BD aleatorios
- ✅ Prevención de acceso directo a archivos DB
- ✅ Recordatorio de eliminación de setup
- ✅ Gestión de sesiones
- ✅ Protección contra inyección SQL

## 📝 Uso

### Agregar una Nueva API
1. Inicia sesión en el panel admin (`admin.php`)
2. Haz clic en "Agregar Nueva API"
3. Ingresa nombre y descripción
4. Agrega endpoints

### Agregar un Endpoint
1. Ingresa URL y método
2. Establece número de parámetros
3. Define los parámetros
4. Agrega respuesta de ejemplo y notas

## 🤝 Contribuir

¡Las contribuciones son bienvenidas! Por favor:

1. Haz Fork del proyecto
2. Realiza tus cambios
3. Envía un Pull Request

## 📄 Licencia

Este proyecto está licenciado bajo MIT - ver archivo [LICENSE](../LICENSE)

## 🌟 Apoyo

¡Si este proyecto te ayuda, por favor dale una ⭐!

## 🐛 Reporte de Errores

Por favor reporta errores a través de [Issues](https://github.com/yourusername/api-docs-builder/issues)

---

**⭐ ¡Si te gusta este proyecto, no olvides darle una estrella! ⭐**
