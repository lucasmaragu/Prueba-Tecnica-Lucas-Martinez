# Desarrollo de Módulos Frontend - Prueba Técnica

Este proyecto consiste en la implementación de dos módulos dinámicos y adaptables ("Marcas" y "Productos") desarrollados bajo estándares de diseño Pixel Perfect y accesibilidad.

## 🚀 Tecnologías utilizadas

- **PHP**: Gestión de los datos y renderizado dinámico mediante bucles.
- **CSS / SCSS**: Estilos modulares respetando pesos visuales, colores y espaciados del diseño.
- **JavaScript (ES6)**: Lógica de interacción y control de librerías externas.
- **Swiper.js**: Implementación del carrusel de marcas con navegación personalizada.
- **GSAP (GreenSock Animation Platform)**: Utilizada para añadir transiciones fluidas y efectos de revelación en la interfaz.
- **Google Fonts**: Integración de la fuente Roboto.

## 🛠️ Detalles de implementación

### Diseño Responsive y Adaptabilidad
El proyecto se ha construido con un enfoque fluido, limitando el ancho máximo a **1440px**. 
- Se ha resuelto la ambigüedad del diseño móvil implementando un cambio de layout en la sección de productos: las tarjetas pasan a un formato horizontal para optimizar la lectura en pantallas pequeñas.
- La imagen principal del banner se ha ajustado a las dimensiones exactas de 295x295px indicadas en el diseño.

### Interactividad y Animación (`assets/js/main.js`)
Toda la lógica de comportamiento está en el archivo `main.js`, donde se gestiona:
- La inicialización y configuración del componente **Swiper**.
- La implementación de una animación de entrada mediante **GSAP** para los productos, mejorando la experiencia visual al cargar la sección.

### Accesibilidad (WCAG 2.1 AA)
- Uso de etiquetas semánticas de HTML5.
- Atributos `aria-label` en botones de navegación y enlaces.
- Correcto contraste de color y jerarquía de encabezados.

## 📂 Estructura del proyecto

- `index.php`: Archivo principal.
- `data.php`: Archivo independiente para la gestión de datos.
- `assets/css/`: Hojas de estilo compiladas.
- `assets/scss/`: Código fuente de los estilos.
- `assets/js/main.js`: Script principal donde conviven Swiper y las animaciones GSAP.
- `assets/img/`: Recursos gráficos y logos.
