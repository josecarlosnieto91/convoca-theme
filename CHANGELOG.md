## [2.9.65] — 2026-12-22

### Corregido

- **La cabecera del tema apunta al producto**: Author URI pasa de un dominio personal a https://getconvoca.app, que es lo que exige el guardián de higiene al no poder leer la lista privada en el CI.

## [2.9.64] — 2026-12-22

### Corregido

- **H-150** — El filtro de query-title ignora $html y sustituye el título de la búsqueda por el de archivo
- **H-151** — convoca_theme_iso_datetime acepta fechas imposibles y publica una fecha normalizada falsa
- **H-152** — El selector de idioma admite Polylang en el HTML pero nunca encola sus assets para Polylang
- **H-153** — Tres plantillas no tienen el ancla wp--skip-link--target que espera el enlace de salto del core
- **H-157** — El JSON-LD de evento se imprime sin escapar `<` y puede cerrar el script con un título o meta que contenga </script>

## [2.9.63] — 2026-12-17

### Corregido

- **El `main` de las plantillas a sangre en escritorio** (theme#56). A 1440 el `main` iba de
  borde a borde (1425 px, sin padding) y las secciones de 85rem quedaban a 40 px del borde.
  Ahora el `main` comparte eje con la cabecera: `min(100% - 2*gutter, 85rem)` centrado (1360 px
  de 1440, `left` 40) y los contenedores propios (`.convoca-wrap`, `.convoca-contenido`,
  `.convoca-single__cuerpo`, `.convoca-single__imagen`) dejan de sumar un segundo gutter.
  Las plantillas con bloque `alignfull` (portadas con hero a sangre) quedan fuera. En 390 se
  mantiene el padding de 16 px y no hay scroll horizontal (`scrollWidth = innerWidth = 390`).

## [2.9.62] — 2026-12-11

### Corregido

- **El catálogo de traducción va con la versión del tema.** El `.pot` se quedó en la cabecera 2.9.59 mientras
  `style.css` ya iba por 2.9.61, así que el vigilante diario de higiene lo marcaba como desfasado. Regenerado
  con el dominio real (`convoca`): **256 msgid**, los mismos que antes —solo cambia la cabecera—, y
  `es_ES.po` sigue compilando limpio.

## [2.9.61] — 2026-12-11

### Corregido

- **El contenedor del formulario conversacional seguía blanco en modo oscuro** (theme#55). La 2.9.60 pintó
  campos, preguntas y botones, pero el contenedor externo `.ff_conv_app` conservaba el blanco por defecto y
  dejaba el contraste en **1,08:1**: peor que el 1,87:1 de partida. Ahora entra en la paleta nocturna y el
  formulario de `/contacto/` mide **17,57:1** en el contenedor y **15,58:1** en los campos, con el modo claro
  intacto (`rgb(22,24,27)`).

## [2.9.61] — 2026-12-11

### Corregido

- **El contenedor externo del formulario conversacional** (`.ff_conv_app`, `.ffc_conv_form`) seguía pintando
  blanco con el texto claro heredado: 1,08:1 medido en `/contacto/` aunque las tarjetas de dentro ya fueran
  oscuras. Ahora es transparente y toma el texto del tema.

## [2.9.60] — 2026-12-11

### Corregido

- **El skin conversacional moderno de Fluent Forms también se lee en modo oscuro** (theme#55). No usa las
  clases de `.ff_conversational_form` sino `.vff-animate.q-form` y `.ff_conv_*`, así que las reglas de
  `#54` no lo tocaban: mantenía su `answer_color` azul (`rgb(4,69,175)`) sobre el fondo oscuro del tema,
  **1,87:1** medido en `/contacto/`. Ahora contenedor, preguntas, respuestas, campos, placeholders,
  opciones y botones toman la paleta nocturna; en claro no cambia nada.

## [2.9.59] — 2026-12-11

### Corregido

- **Los formularios de Fluent Forms se leen en modo oscuro** (theme#54). El formulario conversacional
  mantiene su paleta clara por defecto: en `/contacto/` y `/buzon-de-sugerencias/` era un bloque blanco
  con texto azul dentro de la página oscura. Se añaden reglas bajo `.dark-mode` para los contenedores
  del conversacional (`.ff_conversational_form`, `.f-content`, `.f-tagline`, `.f-answer`, barra
  inferior), sus textos, el campo de entrada y los botones (ámbar del tema sobre texto oscuro), más la
  variante embebida `.fluentform`. En claro no se aplica ninguna.

### Pruebas

- `FluentFormsModoOscuroTest`: contenedores del conversacional, variante embebida y que en claro no hay
  reglas sueltas.

## [2.9.58] — 2026-12-07

### Traducciones

- **Catálogo gettext al día.** El `.pot` se regenera con `wp i18n make-pot` contra la versión
  actual: las cadenas nuevas existen para quien traduce y las referencias apuntan a ficheros que
  están en el repositorio.

## [2.9.57] — 2026-12-07

### Rendimiento

- **Una sola pasada para traducir los textos de las plantillas (#42).** Era un `preg_replace` por
  cada par texto→traducción y por cada bloque: con ~100 textos y veinte bloques son dos mil pasadas
  de regex sobre el HTML ya construido, casi todas para no encontrar nada. Ahora un único regex con
  todos los textos, construido una vez por petición, y un callback que sustituye.
- **El CSS y el JS del selector de idioma salen de `wp_head` (#46).** Iban inline en **todas** las
  páginas —unas cincuenta líneas por respuesta, también en las que no tienen selector— y sin poder
  cachearse. Ahora son `assets/css/lang-switcher.css` y `assets/js/lang-switcher.js`, encolados solo
  si WPML tiene más de un idioma.

### Textos

- **Los msgids de los patrones, en inglés (#52).** `inscripcion-anuncio.php` tenía las cadenas en
  español y el resto de patrones en inglés: no se traducían a otros idiomas ni coincidían con el
  `.pot`. Traducidas y añadidas al `es_ES.po`.
- **«spots», «Date:», «Spots:» y «Price:» se traducen (#49, #51).** Estaban en español/inglés suelto
  dentro de patrones con el resto traducido.
- **Los emojis salen de las cadenas traducibles (#51).** 📅 👥 💰 iban dentro del `msgid`: el
  traductor los ve como texto y los mueve, los duplica o los borra. Ahora van en un `<span>` con
  `aria-hidden`, fuera de la cadena.

### Estilos

- **Los grises fijos de los patrones pasan a la paleta (#53).** `#555555`, `#666666`, `#888888` y
  `#777777` en `style` inline ignoraban `theme.json`: en modo oscuro el texto quedaba con un
  contraste que nadie eligió. Ahora `has-gris-texto-color`, que es un slug de la paleta y se puede
  redefinir por variación de estilo.
- **El distintivo «Popular» es contenido, no un `data-*` (#50).** `data-distintivo` no figuraba en el
  comentario JSON del bloque `wp:group`, así que el editor podía verlo como «contenido inesperado» y
  descartarlo al reabrir la plantilla. Ahora es un `<p>` dentro de la tarjeta.

### Búsqueda

- **El título de búsqueda escapa lo que escribe el visitante (#41).** `get_search_query()` iba crudo
  al `<title>`.
- **El `catch` vacío del modo oscuro explica por qué está vacío (#45).** `localStorage` lanza en
  navegación privada y no hay nada que reparar; sin comentario, parecía un descuido.

### Pruebas

196 pruebas, 521 aserciones. Dos tests de `TextosDePlantillasTest` se reescribieron de
comportamiento: verificaban el **texto del fuente** (`preg_quote( $original, '/' )`) y se rompían con
cualquier refactor legítimo, incluso cuando nada había dejado de funcionar.

## [2.9.56] — 2026-12-06

### Corregido

- **Las «próximas actividades» ya no enseñan las pasadas (#48).** El patrón ordena por
  `_convoca_fecha_inicio` pero no podía filtrar por fecha: ahora el tema añade la condición «de hoy
  en adelante» con `query_loop_block_query_vars`, y si el patrón trae la suya, manda el patrón.
- **Un menú con el marcado cortado se devuelve intacto (#43).** `strpos(...) + 1` sobre un `false`
  daba 1 y el bucle recorría el bloque desde el principio.
- **La fecha del evento se pinta en ISO 8601 (#44).** `datetime` se compone del timestamp validado
  con `wp_date( 'Y-m-d\TH:i' )`, no del texto del meta.

## [2.9.55] — 2026-12-06

### Corregido

- **La etiqueta del «leer más» ya no rompe el marcado (#36).** Sustitución con `preg_replace_callback`:
  un `$1` o un `\1` en el texto se interpretaba como retroreferencia. Si el atributo no es cadena, cae
  a la etiqueta traducida por defecto.
- **El handle de las redes se sanea como slug (#37).** Va dentro de una URL
  (`https://instagram.com/{social_handle}`): con comillas rompía el JSON del bloque y el `href`.
- **El restablecimiento de plantillas va por POST con nonce y la misma capacidad que el botón (#38).**
  Antes era un GET destructivo con nonce reutilizable, sin comprobar la página y con `manage_options`
  frente a `edit_theme_options` del enlace. Ahora vive en `admin_post_convoca_reset_templates`.
- **El cerrojo del restablecimiento es atómico (#39).** `add_option` falla si la marca ya existe: de
  dos peticiones simultáneas solo una borra. El sello se lee casteado a entero.
- **La tarjeta de acción comunitaria se traduce (#40).** La única cadena del patrón que se servía en
  inglés pasa por `esc_html_e( ..., 'convoca' )`.
- **Los tokens de enlace no se quedan a la vista (#47).** Verificado por prueba: si el enlace no está
  configurado, el bloque desaparece en vez de dejar `href="{membership_url}"`.

## [2.9.54] — 2026-12-06

### Corregido

- **El page-list del header ya no carga todas las páginas en cada render (#35).** El filtro
  `wp_list_pages_excludes` hace una consulta acotada (`post_name LIKE %-2`), sin objetos completos, y la
  cachea por petición. Prueba: una sola consulta, los ids previos se conservan.


## [2.9.53] — 2026-11-11

### Corregido

- **Menú principal por defecto para el bloque FSE**: se crea «Convoca — Principal» una vez y se asigna a `primary`; `render_block_data` fuerza el `ref` cuando el bloque no lo trae. Se acaba el `<ul>` anidado.
- **Tokens de pie sin valor**: los tokens de texto vacíos se sustituyen por cadena vacía; los de enlace se dejan para que la limpieza retire el `<a>`.

## [2.9.52] — 2026-11-08

### Añadido

- **puente de tokens del producto**: los plugins de Convoca ya no leen los presets del tema, usan los
  tokens `--conv-*` con valor neutro. Este tema los rellena con **su** paleta (naranja, uva, gris) y sus
  tipografías, así que el aspecto del sitio no cambia y un tema ajeno se queda con los valores neutros.

## [2.9.51] — 2026-11-04

### Corregido

- **El tema ya no esconde el primer encabezado del contenido.** Había dos reglas
  (`... .wp-block-heading:first-child { display:none }`) para esquivar un título duplicado, y se comían
  el titular de cualquier página que empezara con uno: contenido invisible en cinco páginas y saltos de
  nivel en axe (`heading-order`). Un título duplicado se corrige en el contenido, no ocultándolo.
- Prueba nueva: ninguna regla puede ocultar el primer `.wp-block-heading` del contenido.

## [2.9.50] — 2026-11-04

### Corregido (auditoría axe en un sitio real, 28 páginas)

- **La cabecera de una entrada no recorta los carteles verticales.** Con `width:100%` +
  `max-height:40rem` + `object-fit:cover` se veía el 34 % central del cartel y desaparecían el título y
  el pie (68 entradas afectadas). Ahora la destacada vertical se muestra entera, centrada y a 34 rem, y
  la decisión se puede forzar por entrada en el editor («Automático / Entera / A sangre»), con el mismo
  meta `_convoca_cabecera_imagen` que usaba el mu-plugin del sitio.
- **Contenido fuera de landmarks (`region`).** La cabecera de archivo iba antes de `<main>` y el CTA
  después de `</main>`. La cabecera entra en el `<main>` (el grupo constrained se traslada dentro para
  conservar el fondo a sangre) y el CTA pasa a `<aside>`; los héroes de las plantillas de página entran
  en `<main>` con `align:full`.
- **Las dos navegaciones tienen nombre accesible (`landmark-unique`).** `ariaLabel` en
  `wp:navigation` y `label="Enlaces rápidos"` en el shortcode de la barra superior.
- **Las tablas anchas ya no arrastran la página en móvil.** La figura de la tabla se desplaza dentro de
  su contenedor (`overflow-x:auto`) en pantallas de hasta 48 rem.

### Corregido (herramientas)

- **`make check` reproduce el CI.** El Makefile no tenía PHPStan y el análisis, con el límite de
  memoria por defecto, reventaba con un falso error del código. Ahora `lint`, `analyse` y `test` usan
  los mismos comandos y la misma memoria que el CI (`--memory-limit=2G`), y `composer.json` expone los
  mismos scripts.

### Pruebas

- 13 nuevas: `CabeceraDeEntradaTest` (orientación, modo guardado, alcance del filtro, caja y nonce) y
  `AccesibilidadDePlantillasTest` (landmarks, un solo `<main>`, nombres de las navegaciones, reglas de
  tabla y de cabecera vertical).

## [2.9.49] — 2026-11-02

### Cambiado

- **el selector de idioma sale a `inc/idioma.php`**: nueve funciones (260 líneas) que solo se llamaban
  entre ellas. `functions.php` pasa de **2.127 a 1.824 líneas**. Sin cambios de comportamiento: la
  batería del tema (169 pruebas) sigue verde.

### Corregido (informe)

- El informe de refactor decía que el tema «no tiene batería de pruebas». **Es falso**: tiene 20
  ficheros y 169 pruebas con 435 aserciones, y corren en el CI. Se corrige allí.

## [2.9.48] — 2026-11-01

### Corregido

- **Los términos de las tarjetas, a 44 px en móvil.** La medición real de los 100×33 no eran ítems del menú sino los enlaces de categoría de cada tarjeta (`.convoca-card__meta`).

## [2.9.47] — 2026-11-01

### Corregido

- **Los ítems del menú, a 44 px en móvil.** Medían 100×33 y quedaban 16 de 132 controles por debajo del mínimo táctil (theme#24).

## [2.9.46] — 2026-10-31

### Corregido

- **El título del archivo imprimía el `<span>` del core**: en categorías y etiquetas, WordPress envuelve
  el nombre en un `<span>`; al escaparse salía como texto («Categoría: <span>Actividades</span>») y su
  ancho empujaba la página **43 px** en un móvil de 390. Ahora el título llega sin etiquetas y sin el
  prefijo «Categoría:», y el `h1` puede partir palabras largas (theme#18).

## [2.9.45] — 2026-10-31

### Corregido

- **El titular de la ficha no arrancaba donde el texto**: la cabecera vive en `.convoca-wrap` (más
  ancho) y el cuerpo en `.convoca-single__cuerpo` (ancho de contenido), así que el `h1` quedaba 40 px
  a la izquierda y 79 px más ancho que el primer párrafo. La cabecera se limita al ancho de contenido
  y recibe el mismo relleno lateral: medido, `h1` y primer párrafo en x=101 con 720 px de ancho
  (theme#17).

## [2.9.44] — 2026-10-31

### Corregido

- **Rótulo «Error 404» pegado al borde**: `.convoca-eyebrow` era `inline-flex` y dentro de un grupo
  `constrained` de WordPress los elementos en línea no reciben el margen automático, así que el
  rótulo quedaba en x=11 mientras el `h1` empezaba en x=101. Ahora es `flex` de bloque y ambos
  arrancan en la misma vertical (theme#16).

## [2.9.43] — 2026-10-31

### Corregido

- **Modo oscuro legible**: la clase `dark-mode` se aplicaba al `<html>` pero el fondo y el color del
  `body` seguían en claro, así que los textos que usan `--dark-text` (#F4F6F8) quedaban casi invisibles
  sobre blanco (2,8:1). Ahora el `body` hereda el fondo y el texto del tema oscuro.
- **Metadatos sociales**: `og:image` no existía en ninguna página (imagen social por defecto de Yoast
  sin configurar) y las páginas y archivos salían sin `meta description`. Se configura la imagen por
  defecto y se rellena la descripción con el extracto, el contenido o la descripción del sitio cuando
  el SEO no la trae.
- **Objetivos táctiles en móvil**: los botones «Ver y apuntarme», la paginación y los iconos sociales
  medían 25-36 px de alto; ahora llegan a 44 px en pantallas de menos de 782 px.

## [2.9.42] — 2026-10-26

### Corregido

- **El doble de Core se carga en el `setUp` de quien lo necesita**, no dentro del cuerpo de un test: la suite
  depende del orden y en orden aleatorio fallaban 8 de 8 semillas.

## [2.9.41] — 2026-10-16

### Arreglado
- **El inglés que quedaba salía de los ATRIBUTOS de bloque (issue #14).** El filtro del tema sustituye
  rótulos sólo cuando el texto es todo el contenido de una etiqueta (a propósito: cambiar un `class` o un
  `href` rompería el diseño), así que los textos de `core/search` y `core/read-more` —que se imprimen
  dentro de atributos— no los tocaba nadie: «Search the site», «Search…», «Search», en el 404 y en el
  buscador. Nuevo filtro `render_block_data` que los traduce con **el mismo mapa** del tema (una sola
  fuente), y las tres entradas que faltaban en el catálogo.
- **El `.mo` iba por detrás del `.po`.** La etiqueta del conmutador de modo oscuro («Switch color
  mode») estaba traducida en el `.po` y seguía saliendo en inglés porque el binario compilado era viejo.
  Recompilado.
- **Contrato nuevo**: cada texto de atributo que *parece inglés* (y por tanto no lo traduce WordPress
  solo) tiene que estar en el mapa del tema y traducido en el catálogo. Es la comprobación que faltaba:
  «View more» estaba en el `.po` y aun así salía en inglés.

## [2.9.40] — 2026-10-16

### Arreglado
- **El contrato de textos tenía un bloque muerto.** El bloque que revisa los textos que viven en los
  **atributos** de bloque (contenido, etiqueta, marcador…) había quedado detrás de un `continue;`, así que
  no se ejecutaba nunca: el contrato parecía vigilando y no vigilaba. Lo cazó el PHPCS del CI, no el propio
  contrato. Movido delante de la guarda y comprobado sembrando un infractor.
- Con el bloque vivo, los hallazgos son casi todos falsos positivos (un mismo nombre de atributo lleva
  colores, medidas y `var:preset|…`), ahora saltados; y uno real: la barra lateral decía `Type here` sin
  traducir.

## [2.9.39] — 2026-10-16

### Arreglado
- **Lo que quedaba en inglés** (theme#13):
  - La frase del enlace en el 404 («The link may be misspelled or the content may have moved…») y el subtítulo de
    la portada. No estaban traducidos **ni declarados**: el contrato que vigila los rótulos solo miraba textos de
    hasta 70 caracteres, así que una frase de 95 se le colaba.
  - «View more», «← Previous» y «Next →» vivían en **atributos** de bloque (`content`), no entre etiquetas, y el
    contrato solo miraba `>texto<`: el contrato tiene ahora los dos ojos, y por eso encontró también el subtítulo.
- **El título de una búsqueda sin resultados** decía «Página no encontrada». WordPress marca esas búsquedas como
  404 —no hay nada que enseñar, y es coherente—, pero el título de la página es el de los resultados con su
  buscador delante: ahora dice «Resultados para «X»», que es lo que de verdad es.
