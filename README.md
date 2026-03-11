Tienda Online con WordPress y WooCommerce
1. Título del proyecto: Clothing Store

Este proyecto consiste en el desarrollo de una tienda online de venta de ropa de mujer, hombre y accesorios creada con WordPress y WooCommerce.

La tienda está diseñada utilizando el tema GeneratePress y algunas páginas se han construido con Elementor para mejorar el diseño visual y el plugin de WooCommerce.

El objetivo del proyecto es crear una tienda funcional que permita mostrar productos, gestionar un carrito de compra y completar pedidos mediante el sistema de comercio electrónico de WooCommerce.

2. Descripción del proyecto

Este proyecto consiste en la creación de una tienda online completa de ropa utilizando WordPress como sistema de gestión de contenidos (CMS) y WooCommerce como sistema de comercio electrónico.

La tienda permite a los usuarios:

Visualizar productos disponibles (ropa de mujer, hombre y accesorios)

Consultar información detallada de cada producto

Añadir productos al carrito

Gestionar el carrito de compra

Finalizar pedidos mediante el sistema de checkout

Crear cuentas de usuario para gestionar sus pedidos

El sitio web incluye páginas informativas, páginas de productos y una estructura diseñada para facilitar la navegación del usuario.

│
├── README.md
│
└── docs
├── inicio.png
├── tienda.png
├── fichaproducto.png
├── carritocompra.png
└── elementor.png

![Página de inicio](docs/inicio.png)

3. Tecnologías utilizadas

Para el desarrollo de este proyecto se han utilizado las siguientes herramientas:

- WordPress como sistema de gestión de contenidos (CMS).

- WooCommerce como plugin para implementar la funcionalidad de comercio electrónico.

- GeneratePress como tema base del sitio web.

- Un tema hijo (Child Theme) para poder personalizar el diseño sin modificar el tema original.

- Elementor como constructor visual para diseñar páginas.

- CSS personalizado para adaptar el diseño y la apariencia de la tienda (del tema hijo).

Plugins utilizados:

- WooCommerce

- Elementor

- Smush (para optimización de imágenes)

- Essential Addons for Elementor

- Woo Payments

- Woo Commerce Stripe Gateway

- Child Theme Configurator (para la creación del tema hijo)


4. Instalación de WordPress

WordPress se instaló en un entorno de desarrollo utilizando una base de datos MySQL.

Durante el proceso de instalación se configuraron los siguientes elementos:

El idioma del sitio web

El usuario administrador

La base de datos del proyecto

La configuración inicial del sitio

El acceso al panel de administración se realiza a través de la siguiente ruta:

/wp-admin

Desde este panel se gestionan los productos, páginas, plugins y configuraciones del sitio web.

5. Creación del tema hijo

Antes de comenzar con la personalización del diseño se creó un tema hijo del tema GeneratePress.

Un tema hijo permite modificar estilos y funcionalidades sin alterar el tema original. Esto es importante porque evita perder los cambios cuando el tema se actualiza.

El tema hijo incluye principalmente los archivos:

style.css
functions.php

Desde estos archivos se cargan los estilos personalizados y se pueden añadir funcionalidades adicionales.

6. Instalación de WooCommerce

WooCommerce se instaló desde el repositorio oficial de plugins de WordPress.

Durante el asistente de configuración inicial se crearon automáticamente las páginas principales de la tienda:

Tienda (Shop)
![Página de Tienda](docs/tienda.png)

Carrito (Cart)
![Carrito de Compra](docs/carritocompra.png)

Finalizar compra (Checkout)

Mi cuenta (My Account)


Estas páginas permiten gestionar todo el proceso de compra dentro del sitio web.

7. Creación de productos

En la tienda se han creado diferentes tipos de productos utilizando WooCommerce.

Entre ellos se encuentran:

- Productos simples

- Productos variables

![Ficha del producto](docs/fichaproducto.png)

Los productos variables permiten ofrecer distintas opciones dentro de un mismo producto, como por ejemplo talla o color.

Cada variación puede tener su propio precio, imagen y stock.

8. Configuración de pagos y envíos

En la tienda se configuraron distintos métodos de pago disponibles en WooCommerce, como por ejemplo:

Transferencia bancaria

Otros métodos compatibles con WooCommerce como Stripe o Paypal.

También se configuraron diferentes opciones de envío para gestionar la entrega de los productos, como:

Envío estándar

Envío gratuito a partir de un importe mínimo

Estas configuraciones permiten gestionar el proceso completo de compra dentro de la tienda.

9. Diseño de páginas con Elementor

Elementor se utilizó para diseñar varias páginas del sitio web.

Entre las páginas diseñadas se encuentran:

Página de inicio

Página de Quiénes somos

Página de Contacto

![Página creada con Elementor](docs/elementor.png)

Gracias a Elementor es posible construir diseños visuales mediante bloques sin necesidad de escribir código, lo que permite crear estructuras complejas de forma rápida.

10. Uso de shortcodes de WooCommerce

WooCommerce permite mostrar productos dentro de cualquier página mediante shortcodes.

Un shortcode es un pequeño fragmento de código que permite insertar funcionalidades dentro de una página o entrada.

Estos shortcodes se utilizaron para:

- Mostrar listados de productos

- Crear secciones de productos destacados

- Integrar productos dentro de páginas diseñadas con Elementor

11. Personalización mediante CSS

El diseño de la tienda se personalizó mediante CSS añadido en el tema hijo.

Los estilos se añadieron en el archivo style.css.

Este archivo se carga desde el archivo functions.php utilizando la función wp_enqueue_style.

De esta forma es posible modificar colores, tamaños, tipografías y estilos del sitio web sin afectar al tema original.

12. Optimización de imágenes

Las imágenes del sitio web se optimizaron utilizando el plugin Smush.

La optimización de imágenes es importante porque:

Reduce el tamaño de los archivos

Mejora la velocidad de carga del sitio

Mejora el posicionamiento SEO

Smush comprime las imágenes automáticamente sin perder calidad visual.

13. Plugins adicionales

Además de WooCommerce se instalaron varios plugins adicionales para ampliar las funcionalidades del sitio web.

Entre ellos:

- Elementor para la construcción visual de páginas

- Smush para optimización de imágenes

- Otros plugins para mejorar el diseño y el rendimiento del sitio como Essential Addons for Elementor

Estos plugins permiten mejorar tanto la experiencia de usuario como el rendimiento del sitio web.

14. Conclusiones del proyecto

Este proyecto permitió comprender cómo crear una tienda online completa utilizando WordPress y WooCommerce.

Durante el desarrollo se trabajó en:

La configuración de productos

La creación de páginas

El diseño visual del sitio

La gestión del proceso de compra

Uno de los aspectos más interesantes fue la configuración de productos variables y la personalización del diseño mediante CSS.

En futuras versiones del proyecto sería interesante mejorar aspectos como:

La optimización SEO

El rendimiento del sitio

Añadir nuevas funcionalidades a la tienda

Mejorar el diseño y la experiencia de usuario.