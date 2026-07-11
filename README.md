# Wupaq - Landing Page & Plataforma Logística 🚀

¡Bienvenido al repositorio de la página de aterrizaje oficial de **Wupaq**! 

Wupaq es una plataforma logística inteligente diseñada para simplificar y optimizar la gestión de envíos de empresas mexicanas. Desde un solo lugar, los usuarios pueden cotizar tarifas, generar guías de múltiples paqueterías y realizar el rastreo de envíos en tiempo real sin contratos forzosos ni volúmenes mínimos.

---

## 🌟 Características Clave de la Plataforma

*   **Cotización Instantánea Multi-Carrier:** Compara en segundos precios y tiempos de entrega de más de 9 paqueterías líderes (DHL, FedEx, Estafeta, UPS, J&T Express, Paquetexpress, 99 Minutos, etc.) para ahorrar hasta un 35% por guía.
*   **Generación de Guías al Instante:** Creación y descarga de etiquetas en PDF listas para imprimir.
*   **Rastreo Unificado en Tiempo Real:** Panel de control centralizado para supervisar el estado actual, transportista y ruta de todos tus paquetes.
*   **Alertas Proactivas:** Notificaciones automáticas de actualización de estado tanto para el remitente como para el destinatario.
*   **Mapa Interactivo de Cobertura:** Visualización de cobertura nacional en los 32 estados de México impulsada por mapas interactivos.
*   **Soporte Humano Dedicado:** Equipo de asistencia real para resolver cualquier duda o inconveniente en la operación diaria.

---

## 🛠️ Tecnologías y Librerías Utilizadas

El proyecto está construido utilizando tecnologías modernas, ligeras y de alta velocidad:

*   **Backend:** [CodeIgniter 4](https://codeigniter.com) (PHP 8.2+). Framework MVC rápido, seguro y con baja huella de carbono.
*   **Base de datos / API:** Integración con endpoints y servicios internos de cotización (`POST /api/quote`).
*   **Frontend:** HTML5 semántico, CSS3 Vanilla (con efectos interactivos avanzados y diseño responsivo) y JavaScript moderno.
*   **Mapas:** [Leaflet.js](https://leafletjs.com/) para el renderizado del mapa de cobertura nacional de envíos en México.

---

## 📁 Estructura del Proyecto

La arquitectura del proyecto sigue el patrón MVC de CodeIgniter 4:

```text
├── app/
│   ├── Config/          # Archivos de configuración (Rutas, Base de Datos, etc.)
│   ├── Controllers/     # Controladores (Home.php, Quote.php, etc.)
│   ├── Models/          # Modelos de datos
│   └── Views/           # Vistas estructuradas por secciones
│       └── landing/     # Vistas de la Landing Page (index, cookies, rastreo, empresa, etc.)
├── public/              # Directorio raíz del servidor Web (Archivos accesibles públicamente)
│   ├── assets/          # Imágenes, logos de carriers y recursos multimedia
│   ├── styles.css       # Estilos visuales globales de la Landing Page
│   ├── script.js        # Lógica interactiva del menú, cotizador y mapas
│   └── index.php        # Punto de entrada frontal del framework
├── composer.json        # Dependencias de PHP y librerías externas
├── env                  # Plantilla de configuración de variables de entorno
└── spark                # Utilidad de línea de comandos de CodeIgniter 4
```

---

## 💻 Requisitos del Sistema

*   **PHP:** Versión 8.2 o superior.
*   **Extensiones de PHP requeridas:**
    *   `intl` (Requerido por CodeIgniter para traducciones y formateo)
    *   `mbstring` (Manipulación de strings multibyte)
    *   `json` (Habilitado por defecto)
    *   `curl` o `libcurl` (Para las peticiones externas al API de cotizaciones)
    *   `mysqlnd` (Si se requiere conexión directa a base de datos MySQL)

---

## ⚙️ Instalación y Configuración Local

Sigue estos pasos para levantar el entorno de desarrollo localmente:

1.  **Clona el repositorio:**
    ```bash
    git clone git@github.com:wupaq/landingpage.git
    cd landingpage
    ```

2.  **Instala las dependencias mediante Composer:**
    ```bash
    composer install
    ```

3.  **Configura las variables de entorno:**
    Copia la plantilla `env` a un archivo `.env` en la raíz del proyecto:
    ```bash
    cp env .env
    ```
    Abre `.env` y configura el entorno de desarrollo y la URL base:
    ```env
    CI_ENVIRONMENT = development
    app.baseURL = 'http://localhost:8080/'
    ```

4.  **Inicia el servidor local de desarrollo:**
    ```bash
    php spark serve
    ```
    La aplicación estará disponible en tu navegador en: [http://localhost:8080](http://localhost:8080).

---

## 🔒 Buenas Prácticas de Seguridad y Producción

> [!IMPORTANT]
> El archivo `index.php` de entrada se encuentra dentro de la carpeta `/public`. 
>
> Para despliegues en producción, **configura tu servidor web (Apache, Nginx, etc.) para que apunte directamente al directorio `/public`** y no a la raíz del proyecto. Esto protege el núcleo de la aplicación (`/app` y `/system`) previniendo accesos directos no autorizados a archivos del framework.

---

## 📄 Licencia

Este proyecto está bajo la licencia correspondiente detallada en el archivo [LICENSE](file:///Users/jeanpauldelaye/Desktop/PROYECTOS%202026/WUPAQ/WEB/LICENSE).
