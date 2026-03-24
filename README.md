# Prototipo de Soporte IT: Nivel 0 y Nivel 1
## Caso de Estudio: Reporte de Correos Sospechosos

Este proyecto implementa una infraestructura digital diseñada para actuar como la **primera línea de defensa institucional**, optimizando la continuidad del negocio mediante la deflexión de incidentes y el empoderamiento del usuario final.

### 🎯 Objetivo del Proyecto
Diseñar e implementar estructuras de soporte técnico de **Nivel 0 (L0)** y **Nivel 1 (L1)** para la gestión eficiente de reportes de seguridad, minimizando la carga operativa de los analistas de logs (L2).

---

### 🛠️ Escenarios Técnicos de Aplicación

#### 1. Soporte Nivel 0 (Deflexión de Incidentes)
* **Enfoque:** Cero interacción humana.
* **Implementación:** Artículos de Base de Conocimientos (KEDB) alojados en el portal.
* **Funcionalidad:** Guía de prevención visual que permite al usuario identificar vectores de ataque (Phishing) de forma autónoma antes de escalar el reporte.

#### 2. Soporte Nivel 1 (Triage y Escalamiento)
* **Enfoque:** Clasificación y registro sistemático.
* **Implementación:** Formulario dinámico con validación de identidad (Carnet Universitario).
* **Funcionalidad:** Generación de un `Case ID` único y registro en una base de datos plana (`tickets.txt`) para su posterior revisión por el Nivel 2.

---

### 🚀 Tecnologías Utilizadas
Para garantizar una interfaz ligera, accesible y "above the fold" (sin necesidad de scroll), se utilizaron las siguientes tecnologías:

* **Frontend:** HTML5, Tailwind CSS (Diseño Responsivo) y AlpineJS (Lógica de estados).
* **Backend:** PHP (Gestión de sesiones, validación de archivos y persistencia de datos).
* **Seguridad:** Implementación de bloqueos de inspección (F12, ContextMenu) y panel de administración protegido por contraseña.

---

### 📂 Estructura del Prototipo
* `index.php`: Portal principal que aloja el KEDB y el flujo de triage.
* `manager.php`: Dashboard de administración para gestionar, escalar (L2/L4) o resolver tickets.
* `tickets.txt`: Base de datos plana para el almacenamiento de registros.
* `logo_uma.png`: Identidad institucional.

---

### 📋 Instrucciones de Ejecución
1. Alojar la carpeta en un servidor local (Laravel Herd, XAMPP o Laragon).
2. Acceder a `index.php` para el flujo de usuario.
3. Acceder a `manager.php` con la clave `admin123` para la gestión de incidentes.

**Desarrollado para la materia: Gestión de Tecnologías de la Información - Universidad Modular Abierta Santa Ana**