<?php
/**
 * Convoca Theme
 *
 * @package    Convoca\Theme
 * @subpackage Convoca-theme
 *
 * @copyright  Copyright (C) 2026 Jose Carlos Nieto Ramos
 * @license    GPL-2.0-or-later
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 */

/**
 * Convoca Theme — Functions v2
 *
 * Minimal functions.php for FSE Block Theme.
 * Handles: theme support, block patterns, block styles, performance, accessibility.
 *
 * @package Convoca
 * @since   2.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Borra las plantillas y partes guardadas en la base de datos para que el tema vuelva a leer sus
 * ficheros.
 *
 * Va por `admin_post` (POST con nonce), con la misma capacidad que el enlace que lo ofrece y un
 * cerrojo atómico: antes era un GET destructivo con nonce reutilizable, sin comprobar la página y
 * con una capacidad distinta de la del botón (theme#38). El sello se escribe con `add_option`, que
 * falla si ya existe: de dos peticiones simultáneas solo una borra (theme#39).
 */
function convoca_reset_templates_ejecuta(): string {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return 'forbidden';
	}

	check_admin_referer( 'convoca_reset_templates' );

	$lock_key = 'convoca_templates_reset_lock';

	if ( ! add_option( $lock_key, time(), '', false ) ) {
		$creado = (int) get_option( $lock_key, 0 );

		if ( time() - $creado < HOUR_IN_SECONDS ) {
			return 'busy';
		}

		update_option( $lock_key, time() );
	}

	$deleted = 0;

	foreach ( array( 'wp_template', 'wp_template_part' ) as $type ) {
		$posts = get_posts(
			array(
				'post_type'      => $type,
				'posts_per_page' => -1,
				'post_status'    => 'any',
				'fields'         => 'ids',
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- plantillas del tema actual.
					array(
						'taxonomy' => 'wp_theme',
						'field'    => 'slug',
						'terms'    => get_stylesheet(),
					),
				),
			)
		);

		foreach ( $posts as $id ) {
			if ( wp_delete_post( (int) $id, true ) ) {
				++$deleted;
			}
		}
	}

	return (string) $deleted;
}

/**
 * Ejecuta el restablecimiento y vuelve a la pantalla de ayuda con el resultado.
 */
function convoca_reset_templates_handler(): void {
	$resultado = convoca_reset_templates_ejecuta();
	$destino   = admin_url( 'themes.php?page=convoca-help' );

	wp_safe_redirect( add_query_arg( 'convoca-reset', $resultado, $destino ) );
	exit;
}
add_action( 'admin_post_convoca_reset_templates', 'convoca_reset_templates_handler' );

/**
 * 1. Theme Setup
 */
function convoca_setup(): void {
	// WordPress recibe la RAIZ del tema y añade el /languages el solo. Pasandole ya
	// /languages buscaba en .../languages/languages/ y no cargaba nunca la traduccion.
	load_theme_textdomain( 'convoca', get_template_directory() . '/languages' );

	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'custom-logo',
		[
			'height'      => 80,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		]
	);
	add_theme_support(
		'html5',
		[
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		]
	);
	add_theme_support( 'post-thumbnails' );

	// Load editor stylesheet.
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'convoca_setup' );

/**
 * 2. Register Block Pattern Categories
 */
function convoca_register_pattern_categories(): void {
	register_block_pattern_category(
		'convoca',
		[
			'label'       => __( 'Convoca', 'convoca' ),
			'description' => __( 'Convoca theme patterns.', 'convoca' ),
		]
	);
	register_block_pattern_category(
		'convoca-layout',
		[
			'label'       => __( 'Convoca — Layout', 'convoca' ),
			'description' => __( 'Full-page sections.', 'convoca' ),
		]
	);
}
add_action( 'init', 'convoca_register_pattern_categories' );

/**
 * 3. Register Custom Block Styles
 */
function convoca_register_block_styles(): void {
	// Paragraph: Lead style.
	register_block_style(
		'core/paragraph',
		[
			'name'  => 'lead',
			'label' => __( 'Lead', 'convoca' ),
		]
	);

	// Group: Card style.
	register_block_style(
		'core/group',
		[
			'name'  => 'card',
			'label' => __( 'Card', 'convoca' ),
		]
	);

	// Group: Coordinator box style.
	register_block_style(
		'core/group',
		[
			'name'  => 'coordinator',
			'label' => __( 'Coordinator box', 'convoca' ),
		]
	);

	// Group: Glass (frosted glass effect).
	register_block_style(
		'core/group',
		[
			'name'  => 'glass',
			'label' => __( 'Frosted glass', 'convoca' ),
		]
	);

	// Cover: Topographic overlay.
	register_block_style(
		'core/cover',
		[
			'name'  => 'topographic',
			'label' => __( 'Topographic overlay', 'convoca' ),
		]
	);

	// Table: Convoca styled table.
	register_block_style(
		'core/table',
		[
			'name'  => 'convoca',
			'label' => __( 'Convoca table', 'convoca' ),
		]
	);

	// Buttons: Secondary (outline on dark).
	register_block_style(
		'core/button',
		[
			'name'  => 'secondary',
			'label' => __( 'Secondary', 'convoca' ),
		]
	);

	// Image: Rounded + shadow.
	register_block_style(
		'core/image',
		[
			'name'  => 'elevated',
			'label' => __( 'Elevated', 'convoca' ),
		]
	);
}
add_action( 'init', 'convoca_register_block_styles' );

/**
 * 4. Resource Hints & Performance
 *
 * @param array  $urls     URLs de resource hints actuales.
 * @param string $relation Tipo de relación (preconnect, dns-prefetch...).
 * @return array URLs modificadas.
 */
function convoca_resource_hints( array $urls, string $relation ): array {
	if ( 'preconnect' === $relation || 'dns-prefetch' === $relation ) {
		$urls[] = [
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		];
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'convoca_resource_hints', 10, 2 );

/**
 * 5. Preload Google Fonts Stylesheet
 *
 * @param string $tag    Etiqueta <link> generada por WordPress.
 * @param string $handle Identificador del estilo.
 * @return string Etiqueta modificada.
 */
function convoca_style_loader_tag( string $tag, string $handle ): string {
	if ( 'convoca-google-fonts' === $handle ) {
		return str_replace( "rel='stylesheet'", "rel='preload' as='style' onload=\"this.onload=null;this.rel='stylesheet'\"", $tag ) .
			// phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedStylesheet -- Fallback <noscript> del preload de fuentes; no se puede encolar con wp_enqueue_style().
			'<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Outfit:wght@400..900&display=swap"></noscript>';
	}
	return $tag;
}
add_filter( 'style_loader_tag', 'convoca_style_loader_tag', 10, 2 );

/**
 * 6. Inline Critical CSS (Header & Above the fold)
 */
function convoca_critical_css(): void {
	?>
	<style id="convoca-critical-css">
		:root { --wp--preset--color--naranja: #ff8700; --wp--preset--color--blanco: #ffffff; --wp--preset--color--antracita: #1a1a1a; --wp--preset--spacing--20: 1rem; --wp--custom--transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
		body { margin: 0; font-family: 'Lato', sans-serif; background: var(--wp--preset--color--blanco); color: var(--wp--preset--color--antracita); overflow-x: hidden; }
		.site-header { position: sticky; top: 0; z-index: 100; background: rgba(255, 255, 255, 0.92); backdrop-filter: blur(16px) saturate(180%); border-bottom: 1px solid rgba(0, 0, 0, 0.06); transition: box-shadow var(--wp--custom--transition); padding: var(--wp--preset--spacing--20) 0; }
		.wp-block-group { box-sizing: border-box; }
		/* Solo la fila DIRECTA de la cabecera es contenedor: si se aplica a todos
			los grupos anidados, con un menú largo el grupo interior se queda en
			1200px y desborda la página (scroll horizontal). */
		.site-header > .wp-block-group { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: var(--wp--preset--spacing--20); max-width: 1400px; margin: 0 auto; padding: 0 1.5rem; }
		.site-header .wp-block-navigation { min-width: 0; max-width: 100%; }
		.site-header .wp-block-buttons { flex-shrink: 0; }
		.wp-block-site-title { font-size: 1.6rem; font-weight: 700; margin: 0; font-family: 'Outfit', sans-serif; }
		.wp-block-site-title a { text-decoration: none; color: #2d2d3a; }
		.hero-topographic { min-height: 40vh; display: flex; align-items: center; justify-content: center; position: relative; background: #ff8700; color: #fff; text-align: center; }
	</style>
	<?php
}
add_action( 'wp_head', 'convoca_critical_css', 2 );

/**
 * 6.b Favicon del tema.
 *
 * Se emite SOLO si el sitio no tiene icono propio (Ajustes → Identidad del sitio): si lo
 * tiene, el suyo manda y aquí no se toca nada. Sin esto, un sitio sin icono no declara
 * ninguno, así que el navegador pide `/favicon.ico` en cada carga y recibe un 404 — medido
 * en la demo, que usa este tema, con 0 `rel="icon"` en el HTML.
 */
function convoca_theme_favicon(): void {
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}

	printf(
		'<link rel="icon" href="%s" sizes="512x512" />' . "\n",
		esc_url( get_theme_file_uri( 'favicon.png' ) )
	);
}
add_action( 'wp_head', 'convoca_theme_favicon', 4 );

/**
 * 7. Performance: remove jQuery migrate, defer scripts, lazy loading
 */
function convoca_performance_tweaks(): void {
	// Remove emoji scripts.
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'convoca_performance_tweaks' );

/**
 * Native Lazy Loading for all images.
 */
add_filter(
	'wp_get_attachment_image_attributes',
	function ( $attr, $attachment, $size ) {
		// Skip lazy loading for images with fetchpriority="high" (first image/LCP).
		if ( isset( $attr['fetchpriority'] ) && 'high' === $attr['fetchpriority'] ) {
			return $attr;
		}
		$attr['loading'] = 'lazy';
		return $attr;
	},
	10,
	3
);

/**
 * 8. Accessibility: skip link
 *
 * El tema ponía su propio enlace de salto apuntando a `#main-content`, y en la portada ese ancla no existía
 * —esa plantilla usaba la del core—, así que el salto no llevaba a ninguna parte (issue #6). Y WordPress ya
 * emite uno propio en los temas de bloques, apuntando a `#wp--skip-link--target`: había dos, y uno roto.
 *
 * Se retira el del tema (menos código, no más) y todas las plantillas usan el ancla del core, que es la que
 * el enlace del core espera encontrar.
 */

/**
 * 9. Custom image sizes for cards
 */
function convoca_image_sizes(): void {
	add_image_size( 'convoca-card', 600, 400, true );
	add_image_size( 'convoca-hero', 1600, 900, true );
}
add_action( 'after_setup_theme', 'convoca_image_sizes' );

/**
 * Enqueue scripts and styles.
 */
function convoca_theme_scripts() {
	// Google Fonts: Lato + Outfit.
	$version_theme = wp_get_theme()->get( 'Version' );
	$theme_version = $version_theme ? $version_theme : '1.0';
	wp_enqueue_style(
		'convoca-google-fonts',
		'https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Outfit:wght@400..900&display=swap',
		array(),
		$theme_version
	);

	// Versión = fecha de modificación del fichero. Con la versión del theme
	// (fija), el navegador cachea la hoja y los cambios de CSS no llegan: se
	// mide y se diagnostica sobre un estado viejo. Así cada edición invalida la
	// caché sola.
	$ruta_css    = get_stylesheet_directory() . '/style.css';
	$version_css = file_exists( $ruta_css ) ? (int) filemtime( $ruta_css ) : 0;
	wp_enqueue_style(
		'convoca-theme-style',
		get_stylesheet_uri(),
		array( 'convoca-google-fonts' ),
		$version_css ? (string) $version_css : $theme_version
	);
}
add_action( 'wp_enqueue_scripts', 'convoca_theme_scripts' );

/**
 * 11. Admin Help Page: Ayuda Convoca
 */
function convoca_admin_menu(): void {
	add_theme_page(
		__( 'Convoca Help', 'convoca' ),
		__( 'Convoca Help', 'convoca' ),
		'edit_theme_options',
		'convoca-help',
		'convoca_help_page_html'
	);
}
add_action( 'admin_menu', 'convoca_admin_menu' );

/**
 * Pinta la página de ayuda del theme en el escritorio de WordPress.
 */
function convoca_help_page_html(): void {
	$theme = wp_get_theme();

	// Resultado del restablecimiento (vuelve redirigido desde `admin-post.php`). Solo se lee para
	// pintar un aviso: no ejecuta nada.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- lectura informativa, sin efectos.
	$convoca_reset = isset( $_GET['convoca-reset'] ) ? sanitize_text_field( wp_unslash( $_GET['convoca-reset'] ) ) : '';

	if ( 'busy' === $convoca_reset ) {
		echo '<div class="notice notice-warning"><p><strong>Convoca:</strong> ' . esc_html__( 'Templates can only be reset once per hour. Please wait a few minutes.', 'convoca' ) . '</p></div>';
	} elseif ( 'forbidden' === $convoca_reset ) {
		echo '<div class="notice notice-error"><p><strong>Convoca:</strong> ' . esc_html__( 'You are not allowed to reset the templates.', 'convoca' ) . '</p></div>';
	} elseif ( '' !== $convoca_reset && ctype_digit( $convoca_reset ) ) {
		printf(
			'<div class="notice notice-success"><p><strong>Convoca:</strong> %s</p></div>',
			esc_html(
				sprintf(
					/* translators: %d: number of templates and template parts reset. */
					__( 'Reset %d templates and template parts. They will now be read directly from the theme files.', 'convoca' ),
					(int) $convoca_reset
				)
			)
		);
	}
	?>
	<div class="wrap convoca-admin-page">
		<h1><?php echo esc_html__( 'Settings & Help — Convoca Theme', 'convoca' ); ?></h1>

		<div class="welcome-panel" style="padding: 0; margin-top: 20px; overflow: hidden; border-radius: 8px; border: none; background: #000;">
			<div class="welcome-panel-content" style="padding: 60px 40px; background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/admin-banner.png' ); ?>'); background-size: cover; background-position: center; color: #fff;">
				<h2 style="color: #fff; font-size: 2.4em; margin: 0; font-family: 'Outfit', sans-serif; text-shadow: 0 2px 4px rgba(0,0,0,0.3);"><?php printf( /* translators: %s: version of the installed theme. */ esc_html__( 'Welcome to Convoca v%s', 'convoca' ), esc_html( (string) $theme->get( 'Version' ) ) ); ?></h2>
				<p class="about-description" style="color: rgba(255,255,255,0.9); font-size: 1.2em; max-width: 600px; margin-top: 10px; text-shadow: 0 1px 2px rgba(0,0,0,0.3);"><?php echo esc_html__( 'This is an FSE (Full Site Editing) theme for associations and community groups. Here you will find a quick start guide.', 'convoca' ); ?></p>
			</div>
		</div>

		<div id="dashboard-widgets-wrap">
			<div id="dashboard-widgets" class="metabox-holder">
				<div id="postbox-container-1" class="postbox-container">

					<!-- Theme Information -->
					<div class="postbox">
						<h2 class="hndle"><span><?php echo esc_html__( 'Theme information', 'convoca' ); ?></span></h2>
						<div class="inside">
							<ul>
								<li><strong><?php echo esc_html__( 'Version:', 'convoca' ); ?></strong> <?php echo esc_html( $theme->get( 'Version' ) ); ?></li>
								<li><strong><?php echo esc_html__( 'Author:', 'convoca' ); ?></strong> <a href="<?php echo esc_url( $theme->get( 'AuthorURI' ) ); ?>" target="_blank"><?php echo esc_html( $theme->get( 'Author' ) ); ?></a></li>
								<li><strong><?php echo esc_html__( 'Documentation:', 'convoca' ); ?></strong> <a href="https://github.com/josecarlosnieto91/convoca-theme/wiki" target="_blank"><?php echo esc_html__( 'View the GitHub wiki', 'convoca' ); ?></a></li>
							</ul>
							<hr>
							<a href="<?php echo esc_url( admin_url( 'site-editor.php' ) ); ?>" class="button button-primary"><?php echo esc_html__( 'Open Site Editor (FSE)', 'convoca' ); ?></a>
						</div>

					<!-- Templates & Pages Guide -->
					<div class="postbox">
						<h2 class="hndle"><span><?php echo esc_html__( 'Templates & Pages Guide', 'convoca' ); ?></span></h2>
						<div class="inside">
							<h4><?php echo esc_html__( 'Activity Page', 'convoca' ); ?></h4>
							<p><?php echo esc_html__( 'Use the "Activity Page" template for pages that describe a specific activity. It automatically includes the registration form.', 'convoca' ); ?></p>

							<h4><?php echo esc_html__( 'Project Page', 'convoca' ); ?></h4>
							<p><?php echo esc_html__( 'Use the "Project Page" template for long-running project sections. It includes project-specific metadata.', 'convoca' ); ?></p>

							<hr>
							<p><strong><?php echo esc_html__( 'Note:', 'convoca' ); ?></strong> <?php echo esc_html__( 'If the templates do not display correctly, you can try resetting them.', 'convoca' ); ?></p>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Are you sure? This will delete any customization you made in the Site Editor and revert to the theme files.', 'convoca' ) ); ?>');">
								<input type="hidden" name="action" value="convoca_reset_templates">
								<?php wp_nonce_field( 'convoca_reset_templates' ); ?>
								<button type="submit" class="button button-link-delete"><?php echo esc_html__( 'Reset templates to factory defaults', 'convoca' ); ?></button>
							</form>
						</div>
					</div>

					<!-- Recommended Patterns -->
					<div class="postbox">
						<h2 class="hndle"><span><?php echo esc_html__( 'Convoca patterns', 'convoca' ); ?></span></h2>
						<div class="inside">
							<p><?php echo esc_html__( 'You can insert these pre-designed blocks from the editor (+) > Patterns > Convoca:', 'convoca' ); ?></p>
							<ul style="list-style: disc; padding-left: 20px;">
								<li><code>convoca/hero</code>: <?php echo esc_html__( 'Main header with text.', 'convoca' ); ?></li>
								<li><code>convoca/cards-grid</code>: <?php echo esc_html__( 'Grid of activities or news.', 'convoca' ); ?></li>
								<li><code>convoca/stats-bar</code>: <?php echo esc_html__( 'Animated stats bar.', 'convoca' ); ?></li>
								<li><code>convoca/inscripcion-actividad</code>: <?php echo esc_html__( 'Built-in registration form.', 'convoca' ); ?></li>
							</ul>
						</div>
					</div>

				</div>
			</div>
			</div>
			</div>
	</div>

			<style>
		.convoca-admin-page h1 { font-family: 'Outfit', sans-serif; font-weight: 700; margin-bottom: 20px; }
		.convoca-admin-page .postbox .hndle { cursor: default; }
		.convoca-admin-page .inside ul { margin-top: 10px; }
		.convoca-admin-page .button-link-delete { color: #d63638; text-decoration: none; }
		.convoca-admin-page .button-link-delete:hover { color: #b32d2e; }
	</style>
	<?php
}

/**
 * Enqueue Google Fonts in the block editor too.
 */
function convoca_editor_fonts(): void {
	// $theme_version de mas arriba es local de otra funcion: aqui se recalcula.
	$version_tema = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'convoca-editor-google-fonts',
		'https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,300;0,400;0,700;1,400&family=Outfit:wght@400..700&display=swap',
		array(),
		$version_tema ? $version_tema : '1.0'
	);
}
add_action( 'enqueue_block_editor_assets', 'convoca_editor_fonts' );

// Shortcodes moved to plugins: convoca_mi_perfil → convoca-members, etc.

/**
 * 10. Enqueue theme JS (scroll-to-top, header shadow, animations)
 */
function convoca_enqueue_scripts(): void {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_script(
		'convoca',
		get_theme_file_uri( 'assets/js/convoca-theme.js' ),
		[],
		$version,
		[
			'strategy'  => 'defer',
			'in_footer' => true,
		]
	);

	wp_enqueue_script(
		'convoca-dark-mode',
		get_theme_file_uri( 'assets/js/dark-mode.js' ),
		[],
		$version,
		[
			'strategy'  => 'defer',
			'in_footer' => true,
		]
	);

	// Las etiquetas del boton las oye un lector de pantalla, asi que son texto de verdad y
	// viven en PHP, que es donde se traduce. El JavaScript solo las pinta.
	wp_localize_script(
		'convoca-dark-mode',
		'convocaModoOscuro',
		[
			'etiquetaOscuro' => __( 'Switch to dark mode', 'convoca' ),
			'etiquetaClaro'  => __( 'Switch to light mode', 'convoca' ),
		]
	);
}
add_action( 'wp_enqueue_scripts', 'convoca_enqueue_scripts' );

/**
 * 9. Dark Mode Inline Init (Prevents FOUC)
 */
function convoca_dark_mode_inline_init(): void {
	?>
	<script id="convoca-dark-mode-init">
		(function() {
			try {
				const mode = localStorage.getItem('convoca-theme-mode') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
				if (mode === 'dark') document.documentElement.classList.add('dark-mode'), document.body.classList.add('dark-mode');
			} catch (e) {
				// `localStorage` lanza cuando las cookies están bloqueadas o en navegación privada.
				// Si pasa, la página se queda en claro y ya está: no hay nada que reparar aquí, y
				// avisar por consola en cada visita es ruido que nadie lee (theme#45). El comentario
				// está para que el `catch` vacío no parezca un descuido.
			}
		})();
	</script>
	<?php
}
add_action( 'wp_head', 'convoca_dark_mode_inline_init', 1 );

/**
 * 10. SEO: JSON-LD Structured Data for Activities (Event Schema)
 */

// ─── Process shortcodes in rendered blocks (FSE compatibility) ───

/**
 * ¿Cambió el mapa de textos desde la última vez?
 *
 * El regex de traducción se construye una vez por petición (theme#42), y en producción el mapa no
 * cambia: lo arman filtros que ya están puestos. Pero en las pruebas cada caso cambia el catálogo, y
 * sin esta comprobación el segundo caso seguiría con el regex del primero. Comparar una huella es
 * más barato que reconstruir el regex en cada bloque.
 *
 * @return bool
 */
function convoca_theme_textos_cache_vieja(): bool {
	$huella = md5( (string) wp_json_encode( convoca_theme_textos_de_plantillas() ) );

	return ( $GLOBALS['convoca_theme_textos_cache_huella'] ?? '' ) !== $huella;
}

/**
 * Core/read-more appends the post title after content ("Más información : Título").
 * Keep only the explicit label on the activity cards.
 */
add_filter(
	'render_block_core/read-more',
	function ( $block_content, $block ) {
		if ( strpos( $block_content, 'wp-block-read-more' ) === false ) {
			return $block_content;
		}
		// Replace the whole inner text with the configured content label.
		$label = ! empty( $block['attrs']['content'] ) && is_string( $block['attrs']['content'] )
			? $block['attrs']['content']
			: __( 'More information', 'convoca' );

		// `preg_replace_callback`: un `$1` o un `\1` en la etiqueta se interpretaba como
		// retroreferencia y corrompía el marcado (theme#36).
		return (string) preg_replace_callback(
			'#(<a[^>]*wp-block-read-more[^>]*>).*?(</a>)#s',
			static function ( $m ) use ( $label ) {
				return $m[1] . esc_html( $label ) . $m[2];
			},
			$block_content,
			1
		);
	},
	10,
	2
);

// ─── Remove useless WordPress Events & News widget (fails without internet) ───
add_action(
	'wp_dashboard_setup',
	function () {
		remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
	},
	999
);

/**
 * Render Block Filter — Generic Placeholder Replacement
 *
 * Replaces placeholder tokens in rendered block content with dynamic values
 * from WordPress settings. This allows the theme to be generic and configurable
 * without hardcoding site-specific data.
 *
 * Supported tokens:
 *   {admin_email}      → WordPress admin email
 *   {volunteer_email}  → Filterable volunteer email (defaults to admin email)
 *   {contact_email}    → WordPress admin email
 *   {social_instagram} → Filterable Instagram handle
 *   {social_facebook}  → Filterable Facebook handle
 *   {social_youtube}   → Filterable YouTube URL
 *   {centro_url}      → Filterable center URL (defaults to home URL)
 *   {community_url}    → Filterable community/social URL (defaults to home URL)
 *   {year}             → Current year (legacy support from mu-plugin)
 *
 * @since 2.7.0
 * @param string $block_content Contenido HTML del bloque ya renderizado.
 * @param array  $block         Bloque completo (nombre, atributos...).
 * @return string Contenido con los tokens sustituidos.
 */
function convoca_theme_render_block( $block_content, $block ) {
	// Guard de recursión del bloque de más abajo (ver comentario allí).
	static $convoca_resolviendo_shortcodes = false;

	// Deprecated alias: {lugg_url} / convoca_theme_lugg_url (pre-3.0). // convoca-hygiene-ignore: alias de filtro publicado; quitarlo rompe la compatibilidad.
	$centro_url = apply_filters( 'convoca_theme_centro_url', home_url( '/' ) );
	if ( has_filter( 'convoca_theme_lugg_url' ) ) { // convoca-hygiene-ignore: alias de filtro publicado; quitarlo rompe la compatibilidad.
		$centro_url = apply_filters_deprecated( 'convoca_theme_lugg_url', [ $centro_url ], '2.7.0', 'convoca_theme_centro_url' ); // convoca-hygiene-ignore: alias de filtro publicado; quitarlo rompe la compatibilidad.
	}
	// Redes sociales: fuente única en `convoca_social_links` (Convoca Core), que
	// es la que usan el shortcode [convoca_socials] y estos tokens. Antes cada uno
	// leía su propio filtro (`convoca_theme_social_*`), de modo que había que
	// declarar las mismas URLs dos veces.
	$social_links = (array) apply_filters( 'convoca_social_links', array() );

	$replacements = apply_filters(
		'convoca_theme_footer_replacements',
		[
			'{admin_email}'         => get_bloginfo( 'admin_email' ),
			'{volunteer_email}'     => apply_filters( 'convoca_theme_volunteer_email', get_bloginfo( 'admin_email' ) ),
			'{social_instagram}'    => (string) ( $social_links['instagram'] ?? '' ),
			'{social_facebook}'     => (string) ( $social_links['facebook'] ?? '' ),
			'{social_youtube}'      => (string) ( $social_links['youtube'] ?? '' ),
			// Un handle va dentro de una URL (https://instagram.com/{social_handle}): se sanea como
			// slug y así no puede romper ni el JSON del bloque ni el href (theme#37).
			'{social_handle}'       => sanitize_title( (string) ( $social_links['handle'] ?? '' ) ),
			'{centro_url}'          => $centro_url,
			'{lugg_url}'            => $centro_url, // deprecated token, kept for templates existentes. // convoca-hygiene-ignore: alias de filtro publicado; quitarlo rompe la compatibilidad.
			'{community_url}'       => apply_filters( 'convoca_theme_community_url', home_url( '/' ) ),
			'{contact_email}'       => get_bloginfo( 'admin_email' ),
			'{year}'                => (string) gmdate( 'Y' ),
			'{site_name}'           => get_bloginfo( 'name' ),
			'{site_tagline}'        => get_bloginfo( 'description' ),
			// Descripción larga del sitio y datos de contacto: el tema trae un valor por
			// defecto razonable (la descripción del sitio) y vacío donde no puede saberlo,
			// y la instalación los rellena con su filtro. Un token sin valor no deja enlace.
			'{site_description}'    => get_bloginfo( 'description' ),
			'{phone_url}'           => '',
			'{phone_label}'         => '',
			'{cta_url}'             => convoca_theme_get_cta_url(),
			'{cta_label}'           => convoca_theme_get_cta_label(),
			'{copyright_extra}'     => apply_filters( 'convoca_theme_copyright_extra', '' ),
			// Texto de muestra del lateral: la instalación lo sustituye por el suyo con el
			// filtro de reemplazos, y quien no lo haga ve una presentación neutra.
			'{sidebar_description}' => __( 'A non-profit association dedicated to environmental education and citizen participation.', 'convoca' ),
			'{cta_heading}'         => (string) apply_filters( 'convoca_theme_cta_heading', __( 'Want to be part of the change?', 'convoca' ) ),
			'{cta_text}'            => (string) apply_filters( 'convoca_theme_cta_text', __( 'Join as a member, volunteer, or just come and meet us. Every action counts.', 'convoca' ) ),
			// Rótulos que viven en plantillas HTML (`templates/`, `parts/`): el HTML no pasa por gettext, así
			// que escrito a mano se servía en inglés aunque hubiera catálogo (theme#11). Con ficha, el tema
			// trae la cadena en inglés como fuente y el catálogo la traduce — el mismo camino que el resto.
			'{label_latest_posts}'  => __( 'Latest posts', 'convoca' ),
			'{label_write_us}'      => __( 'Write to us', 'convoca' ),
			'{label_explore}'       => __( 'Explore', 'convoca' ),
			'{label_involved}'      => __( 'Get involved', 'convoca' ),
			'{label_news}'          => __( 'News', 'convoca' ),
			'{label_community}'     => __( 'Community', 'convoca' ),
		]
	);

	foreach ( convoca_theme_get_site_links() as $link_key => $link_url ) {
		$replacements[ '{' . $link_key . '_url}' ] = $link_url;
	}
	foreach ( convoca_theme_get_link_labels() as $link_key => $link_label ) {
		$replacements[ '{' . $link_key . '_label}' ] = $link_label;
	}

	// ¿Traía este bloque tokens de enlace que pueden quedarse sin resolver?
	$had_link_tokens = (bool) preg_match( '/\{[a-z0-9_]+_(?:url|label)\}/', $block_content );

	// Los valores se escapan ANTES de entrar en el HTML, y segun para que sean: los que van
	// a un atributo de enlace, como URL; el resto, como texto. Sustituir a ciegas dejaba que
	// un valor con comillas rompiera el atributo donde cayera. Un token sin valor no se
	// sustituye: se queda para que la limpieza de abajo retire el enlace entero.
	$seguros = array();
	foreach ( $replacements as $convoca_token => $convoca_valor ) {
		$convoca_valor = (string) $convoca_valor;
		if ( '' === $convoca_valor ) {
			continue;
		}
		if ( '{copyright_extra}' === $convoca_token ) {
			$seguros[ $convoca_token ] = wp_kses_post( $convoca_valor );
		} elseif ( preg_match( '/_(?:url|instagram|facebook|youtube)$/', $convoca_token ) ) {
			$seguros[ $convoca_token ] = esc_url( $convoca_valor );
		} else {
			$seguros[ $convoca_token ] = esc_html( $convoca_valor );
		}
	}

	$block_content = str_replace( array_keys( $seguros ), array_values( $seguros ), $block_content );

	// Los tokens de texto sin valor no tienen un enlace que retirar: se sustituyen por vacío para
	// que no quede `{site_description}` a la vista (theme#31). Los de enlace se dejan para que la
	// limpieza de abajo retire el `<a>`/`<li>` completo.
	foreach ( $replacements as $convoca_token => $convoca_valor ) {
		if ( '' !== (string) $convoca_valor || preg_match( '/_(?:url|instagram|facebook|youtube)\}$/', $convoca_token ) ) {
			continue;
		}
		$block_content = str_replace( $convoca_token, '', $block_content );
	}

	if ( $had_link_tokens ) {
		// Un enlace sin URL configurada no se muestra (ni elementos vacíos).
		// Nota: delimitador `~` (los patrones contienen `#` para href="#...").
		$patterns = array(
			'~<li[^>]*>\s*<a[^>]*href="(?:\s*|#)"[^>]*>.*?</a>\s*</li>~is',
			'~<li[^>]*wp-social-link[^>]*>\s*<a[^>]*href="(?:\s*|#)"[^>]*>.*?</a>\s*</li>~is',
			'~<div class="wp-block-button(?:\s[^"]*)?">\s*<a[^>]*href="(?:\s*|#)"[^>]*>.*?</a>\s*</div>~is',
			'~<div class="wp-block-buttons[^"]*">\s*</div>~is',
			// Un enlace cuyo token no se ha podido resolver tampoco se muestra: nunca debe
			// quedar a la vista un href con llaves.
			'~<li[^>]*>\s*<a[^>]*href="[^"]*\{[a-z0-9_]+\}[^"]*"[^>]*>.*?</a>\s*</li>~is',
			'~<div class="wp-block-button(?:\s[^"]*)?">\s*<a[^>]*href="[^"]*\{[a-z0-9_]+\}[^"]*"[^>]*>.*?</a>\s*</div>~is',
			// …y un enlace SUELTO (ni <li> ni botón), que es como el pie pone el teléfono:
			// dentro de un <p>. Los patrones de arriba no lo cogían, así que el visitante
			// veía «{phone_label}» a la vista en todas las páginas.
			'~<a\b[^>]*href="[^"]*\{[a-z0-9_]+\}[^"]*"[^>]*>.*?</a>~is',
			'~<a\b[^>]*>\s*\{[a-z0-9_]+\}\s*</a>~is',
			// El <br> que separaba el enlace retirado no debe dejar una línea en blanco.
			'~<br\s*/?>\s*</p>~i',
		);
		foreach ( $patterns as $pattern ) {
			$cleaned = preg_replace( $pattern, '', $block_content );
			if ( null !== $cleaned ) {
				$block_content = $cleaned;
			}
		}
	}

	// Resolve shortcodes inside FSE patterns (do_blocks does not run them). Solo en los
	// bloques que pueden traerlos (patron sincronizado, patron y HTML): no se le da a todo
	// el HTML renderizado la capacidad de ejecutar shortcodes de cualquier plugin.
	$convoca_bloques_con_shortcodes = array( 'core/block', 'core/pattern', 'core/html' );
	if ( in_array( $block['blockName'] ?? '', $convoca_bloques_con_shortcodes, true )
		&& strpos( $block_content, '[' ) !== false
		&& ! $convoca_resolviendo_shortcodes ) {
		// Guard de recursión: un shortcode puede volver a renderizar bloques (un
		// patrón sincronizado que se contiene a sí mismo, HTML con el mismo
		// shortcode). Sin esto, esta reentrada giraba en CPU hasta agotar
		// `max_execution_time`: la petición acababa en 500 y dejaba un worker
		// ocupado dos minutos al 100 %, que con el pool lleno tumbaba el sitio.
		$convoca_resolviendo_shortcodes = true;
		try {
			$block_content = do_shortcode( $block_content );
		} finally {
			$convoca_resolviendo_shortcodes = false;
		}
	}
	return $block_content;
}
add_filter( 'render_block', 'convoca_theme_render_block', 10, 2 );

/**
 * Deja traducible la etiqueta del botón de modo oscuro (issue #7).
 *
 * El botón vive en `parts/header.html`, que es marcado de bloque y no ejecuta PHP, así que la etiqueta estaba
 * escrita a mano en inglés: en una web en castellano el lector de pantalla la anunciaba en otro idioma. Se
 * sustituye al vuelo por la cadena traducible, con el mismo mecanismo que usa el conmutador de idioma.
 *
 * @param string $block_content Marcado del bloque.
 * @return string
 */
function convoca_theme_etiqueta_modo_oscuro( $block_content ) {
	if ( false === strpos( $block_content, 'aria-label="Switch color mode"' ) ) {
		return $block_content;
	}

	return str_replace(
		'aria-label="Switch color mode"',
		'aria-label="' . esc_attr__( 'Switch color mode', 'convoca' ) . '"',
		$block_content
	);
}
add_filter( 'render_block', 'convoca_theme_etiqueta_modo_oscuro', 10, 1 );

/**
 * Los textos que las plantillas traen escritos a mano, con su traducción.
 *
 * Las plantillas y las partes son marcado de bloque: no ejecutan PHP, así que un rótulo escrito dentro no pasa
 * por ninguna traducción. El tema ya resolvía así la etiqueta del botón de modo oscuro (#7); esto es lo mismo
 * para el resto. Medido en la demo antes de arreglarlo: en una web en castellano se leían «Latest», «Error
 * 404», «Keep reading», «Privacy policy», «LOCATION», «SPOTS»…
 *
 * Cada texto va declarado con `__()` y su literal a la vista: es lo que necesitan las herramientas de
 * traducción para extraerlos, y así el día que el tema se traduzca a otro idioma vienen con los demás.
 *
 * @return array<string, string> Texto original => traducción.
 */
function convoca_theme_textos_de_plantillas(): array {
	return array(
		'Latest'                                     => __( 'Latest', 'convoca' ),
		'What we are publishing'                     => __( 'What we are publishing', 'convoca' ),
		'No posts have been published yet. When they are, they will appear here.' => __( 'No posts have been published yet. When they are, they will appear here.', 'convoca' ),
		'No content has been published here yet.'    => __( 'No content has been published here yet.', 'convoca' ),
		'Error 404'                                  => __( 'Error 404', 'convoca' ),
		'This page is not here (or it wandered off)' => __( 'This page is not here (or it wandered off)', 'convoca' ),
		'Go to the homepage'                         => __( 'Go to the homepage', 'convoca' ),
		'Keep reading'                               => __( 'Keep reading', 'convoca' ),
		'Related content'                            => __( 'Related content', 'convoca' ),
		'Nothing was found for those terms. Try another word.' => __( 'Nothing was found for those terms. Try another word.', 'convoca' ),
		'Looking for something?'                     => __( 'Looking for something?', 'convoca' ),
		'Resources'                                  => __( 'Resources', 'convoca' ),
		'Library'                                    => __( 'Library', 'convoca' ),
		'Alliances'                                  => __( 'Alliances', 'convoca' ),
		'Links of interest'                          => __( 'Links of interest', 'convoca' ),
		'Links'                                      => __( 'Links', 'convoca' ),
		'Transparency'                               => __( 'Transparency', 'convoca' ),
		'About us'                                   => __( 'About us', 'convoca' ),
		'View activities'                            => __( 'View activities', 'convoca' ),
		'Coordination'                               => __( 'Coordination', 'convoca' ),
		'DATE'                                       => __( 'DATE', 'convoca' ),
		'LOCATION'                                   => __( 'LOCATION', 'convoca' ),
		'SPOTS'                                      => __( 'SPOTS', 'convoca' ),
		'PRICE'                                      => __( 'PRICE', 'convoca' ),
		'Legal'                                      => __( 'Legal', 'convoca' ),
		'Legal notice'                               => __( 'Legal notice', 'convoca' ),
		'Privacy policy'                             => __( 'Privacy policy', 'convoca' ),
		'Cookie policy'                              => __( 'Cookie policy', 'convoca' ),
		'CC BY-NC 4.0'                               => __( 'CC BY-NC 4.0', 'convoca' ),
		// Los que quedaban fuera (theme#13): el texto del 404, el rótulo de «seguir leyendo» y la
		// paginación. Sin estar en el mapa, el filtro no los mira y salen en inglés tal cual.
		'The link may be misspelled or the content may have moved. Try searching for it or start here:' => __( 'The link may be misspelled or the content may have moved. Try searching for it or start here:', 'convoca' ),
		'View more'                                  => __( 'View more', 'convoca' ),
		'← Previous'                               => __( '← Previous', 'convoca' ),
		'Next →'                                   => __( 'Next →', 'convoca' ),
		'Type here'                                  => __( 'Type here', 'convoca' ),
		'Activities, volunteering, environmental education and local nature, told from the inside.' => __( 'Activities, volunteering, environmental education and local nature, told from the inside.', 'convoca' ),
		'Search the site'                            => __( 'Search the site', 'convoca' ),
		'Search…'                                  => __( 'Search…', 'convoca' ),
		'Search'                                     => __( 'Search', 'convoca' ),
	);
}

/**
 * Sustituye, al vuelo, los rótulos escritos a mano por su traducción.
 *
 * Se cambia **solo cuando el texto es todo el contenido de una etiqueta** (entre `>` y `<`), nunca dentro de un
 * atributo: cambiar un `class` o un `href` por una traducción rompería el diseño o los enlaces.
 *
 * @param string $block_content Marcado del bloque.
 * @return string
 */
function convoca_theme_traduce_textos_de_plantillas( $block_content ) {
	if ( false === strpos( $block_content, '>' ) ) {
		return $block_content;
	}

	// Un solo regex con todos los textos, construido una vez (theme#42).
	//
	// Antes era un `preg_replace` por cada par texto→traducción y por cada bloque: con ~100 textos en
	// el mapa y veinte bloques por página son dos mil pasadas de regex sobre el HTML ya construido, y
	// casi todas para no encontrar nada. Ahora es una pasada por bloque y el regex se construye una
	// vez por petición.
	static $regex = null;
	static $mapa  = null;

	if ( null === $regex || convoca_theme_textos_cache_vieja() ) {
		$mapa   = convoca_theme_textos_de_plantillas();
		$partes = array();

		foreach ( $mapa as $original => $traducido ) {
			// Los que no cambian y los que llevan ángulos (romperían el patrón y el marcado) no entran.
			if ( $traducido === $original || strpbrk( (string) $original, '<>' ) !== false ) {
				continue;
			}

			$partes[] = preg_quote( (string) $original, '/' );
		}

		// El texto va en un grupo **capturante** (el 2): es lo que el callback necesita para buscar su
		// traducción. Los dos `\s*` de los lados se comen el aire del marcado.
		$regex = array() === $partes ? '' : '/>(\s*)(' . implode( '|', $partes ) . ')(\s*)</';

		$GLOBALS['convoca_theme_textos_cache_huella'] = md5( (string) wp_json_encode( $mapa ) );
	}

	if ( '' === $regex ) {
		return $block_content;
	}

	return (string) preg_replace_callback(
		$regex,
		static function ( $coincidencia ) use ( $mapa ) {
			// Los espacios del marcado (`<p> Latest </p>`) se comen: el rótulo es el texto, no el aire.
			return '>' . $mapa[ $coincidencia[2] ] . '<';
		},
		$block_content
	);
}

add_filter( 'render_block', 'convoca_theme_traduce_textos_de_plantillas', 10, 1 );

/**
 * Traduce los textos que viven en **atributos** de bloque (label, placeholder, buttonText, content).
 *
 * El filtro de arriba sólo sustituye cuando el texto es todo el contenido de una etiqueta (`>texto<`), a
 * propósito: cambiar un `class` o un `href` rompería el diseño. Pero los rótulos de `core/search` y
 * `core/read-more` no se imprimen como contenido: se imprimen **dentro de atributos**, así que no los
 * tocaba nadie y salían en inglés en una web en castellano (theme#14: «Search the site», «View more»,
 * «← Previous», «Next →», «Search…»). Se resuelven aquí, con el **mismo mapa**: una sola fuente.
 *
 * @param array<string, mixed> $parsed_block Bloque ya interpretado, antes de renderizarse.
 * @return array<string, mixed>
 */
function convoca_theme_traduce_atributos_de_bloque( $parsed_block ) {
	if ( empty( $parsed_block['attrs'] ) || ! is_array( $parsed_block['attrs'] ) ) {
		return $parsed_block;
	}

	$mapa   = convoca_theme_textos_de_plantillas();
	$claves = array( 'label', 'placeholder', 'buttonText', 'content' );

	foreach ( $claves as $clave ) {
		if ( isset( $parsed_block['attrs'][ $clave ] ) && is_string( $parsed_block['attrs'][ $clave ] )
			&& isset( $mapa[ $parsed_block['attrs'][ $clave ] ] ) ) {
			$parsed_block['attrs'][ $clave ] = $mapa[ $parsed_block['attrs'][ $clave ] ];
		}
	}

	return $parsed_block;
}
add_filter( 'render_block_data', 'convoca_theme_traduce_atributos_de_bloque', 10, 1 );

/**
 * El título de una búsqueda sin resultados.
 *
 * WordPress marca esas búsquedas como 404 (no hay nada que enseñar, y es coherente), y el título del
 * documento salía «Página no encontrada» aunque la página fuese la de resultados con su buscador delante:
 * confunde a quien busca y a los buscadores. Se dice lo que de verdad es (theme#13).
 *
 * @param string $titulo Título calculado por WordPress.
 * @return string
 */
function convoca_theme_titulo_de_busqueda( $titulo ) {
	if ( ! is_search() ) {
		return $titulo;
	}

	// `get_search_query()` devuelve `false` cuando no hay búsqueda, y el texto que llega va crudo al
	// título del documento (theme#41): lo que escribe el visitante en el buscador acababa dentro de
	// un `<title>` sin escapar. `get_search_query( true )` escapa para el atributo; aquí va `esc_html`
	// porque el destino es contenido, no un atributo.
	$buscado = esc_html( (string) get_search_query() );

	if ( '' === trim( $buscado ) ) {
		return __( 'Buscar en la web', 'convoca' );
	}

	/* translators: %s: lo que se ha buscado. */
	return sprintf( __( 'Resultados para «%s»', 'convoca' ), $buscado );
}

add_filter( 'pre_get_document_title', 'convoca_theme_titulo_de_busqueda' );








add_filter( 'wp_nav_menu_items', 'convoca_theme_language_switcher', 20, 2 );

add_filter( 'render_block', 'convoca_theme_lang_switcher_block', 20, 2 );

add_action( 'wp_enqueue_scripts', 'convoca_theme_lang_switcher_styles' );

/**
 * Excluir páginas de traducción EN (slugs terminados en -2) del bloque
 * wp:page-list del header. WPML las registra como páginas publicadas y el
 * page-list las listaría duplicadas junto a la versión ES.
 */
add_filter(
	'wp_list_pages_excludes',
	function ( $excludes ) {
		// Una consulta acotada, una vez por petición y sin cargar los objetos completos: antes se
		// pedían TODAS las páginas con su `post_content` en cada render del page-list (theme#35).
		static $ids_traduccion = null;

		if ( null === $ids_traduccion ) {
			global $wpdb;
			$ids_traduccion = array_map(
				'intval',
				(array) $wpdb->get_col(
					$wpdb->prepare(
						"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_name LIKE %s",
						'%-2'
					)
				)
			);
		}

		return array_values( array_unique( array_merge( (array) $excludes, $ids_traduccion ) ) );
	}
);

/*
==========================================================================
 * Diseño y comportamiento del sitio (integrado desde el antiguo theme hijo)
 * ==========================================================================
 *
 * Capa de presentación que vivía en el theme hijo, ya renombrada a `convoca-*`
 * e integrada aquí para dejar un único theme. Aquí NO hay valores concretos de
 * una instalación: esos viven en el mu-plugin de sitio.
 */

/**
 * Clase de identidad en <body>.
 *
 * La hoja de estilos del theme (foco visible, tipografía, superficies) se
 * apoya en `.convoca-site` para no tocar el editor ni el escritorio.
 */
add_filter(
	'body_class',
	function ( array $clases ): array {
		$clases[] = 'convoca-site';
		return $clases;
	}
);

/**
 * Menús clásicos: se mantienen las mismas ubicaciones (Principal, Superior,
 * Sociales y Pie) para no perder la gestión de menús del escritorio y para
 * poder seguir usando los menús existentes desde FSE.
 */
add_action(
	'after_setup_theme',
	function (): void {
		register_nav_menus(
			array(
				'primary' => 'Primary navigation',
				'top'     => 'Top navigation (thin bar)',
				'socials' => 'Social networks',
				'footer'  => 'Footer navigation',
			)
		);
	},
	5
);

// El menú de las plantillas FSE lo pinta Convoca Core (shortcode [convoca_menu]).
/**
 * Crea un menú principal mínimo en instalaciones nuevas.
 *
 * Sin menú asignado, `wp:navigation` cae en el listado de páginas y genera un
 * `<ul>` dentro de otro `<ul>` (theme#32). Se crea una vez y se asigna a
 * `primary`; el filtro de abajo hace que el bloque use ese menú.
 *
 * @return void
 */
function convoca_theme_crear_menu_principal(): void {
	if ( get_option( 'convoca_theme_menu_principal_creado' ) ) {
		return;
	}

	$locations = (array) get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) ) {
		update_option( 'convoca_theme_menu_principal_creado', 1 );
		return;
	}

	if ( ! function_exists( 'wp_create_nav_menu' ) ) {
		return;
	}

	$menu_id = wp_create_nav_menu( 'Convoca — Principal' );
	if ( is_wp_error( $menu_id ) ) {
		return;
	}

	$paginas = array(
		'actividades'     => 'Actividades',
		'alta-de-socio'   => 'Alta de socio',
		'calendario'      => 'Calendario',
		'contacto'        => 'Contacto',
	);

	foreach ( $paginas as $slug => $titulo ) {
		$pagina = get_page_by_path( $slug );
		if ( ! $pagina instanceof \WP_Post ) {
			continue;
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => $titulo,
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $pagina->ID,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);
	}

	$locations['primary'] = (int) $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	update_option( 'convoca_theme_menu_principal_creado', 1 );
}
add_action( 'after_setup_theme', 'convoca_theme_crear_menu_principal', 20 );

/**
 * Hace que el bloque de navegación use el menú principal si no trae `ref`.
 *
 * @param array $parsed_block Bloque analizado.
 * @return array
 */
function convoca_theme_nav_ref( array $parsed_block ): array {
	if ( 'core/navigation' !== ( $parsed_block['blockName'] ?? '' ) || ! empty( $parsed_block['attrs']['ref'] ) ) {
		return $parsed_block;
	}

	$locations = (array) get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) ) {
		$parsed_block['attrs']['ref'] = (int) $locations['primary'];
	}

	return $parsed_block;
}
add_filter( 'render_block_data', 'convoca_theme_nav_ref', 5 );
/**
 * Meta de evento de una entrada.
 *
 * Los datos y su formulario viven en Convoca Core (`includes/event-meta.php`),
 * que es el plugin base del producto. Aquí sólo se delega para no duplicar la
 * lectura: el theme se limita a pintar lo que Core le da. Sin Core activo no hay
 * dato de evento (y por tanto tampoco schema ni fecha de evento).
 *
 * @param int    $post_id    ID de la entrada.
 * @param string $meta_key   Clave canónica (p. ej. '_convoca_event_start_date').
 * @return string Valor de la meta, o cadena vacía si no hay dato.
 */
function convoca_get_event_meta( int $post_id, string $meta_key ): string {
	if ( ! function_exists( '\Convoca\Core\event_meta' ) ) {
		return '';
	}

	return \Convoca\Core\event_meta( $post_id, $meta_key );
}

/**
 * Convierte una fecha escrita por quien edita a ISO 8601 en UTC, o null si no es válida.
 *
 * Acepta el formato del campo `datetime-local` (sin zona horaria) y otros habituales. Un
 * valor vacío o imposible de interpretar devuelve null, para que quien llama decida no
 * publicar nada en vez de publicar una fecha falsa.
 *
 * @param string $valor Fecha tal como se guardó en la meta.
 * @return string|null Fecha en ISO 8601 con zona UTC, o null.
 */
function convoca_theme_iso_datetime( string $valor ): ?string {
	$valor = trim( $valor );
	if ( '' === $valor ) {
		return null;
	}

	$zona  = wp_timezone();
	$fecha = false;

	foreach ( array( 'Y-m-d\TH:i', 'Y-m-d H:i', 'Y-m-d\TH:i:s', 'Y-m-d H:i:s' ) as $formato ) {
		$fecha = \DateTimeImmutable::createFromFormat( $formato, $valor, $zona );
		if ( false === $fecha ) {
			continue;
		}

		// `createFromFormat()` normaliza una fecha imposible (31 de febrero → 3 de marzo) y lo
		// avisa con un warning: si hay avisos o errores, el valor no es una fecha válida.
		$errores = \DateTimeImmutable::getLastErrors();
		if ( is_array( $errores ) && ( $errores['warning_count'] > 0 || $errores['error_count'] > 0 ) ) {
			return null;
		}

		break;
	}

	if ( false === $fecha ) {
		// Si venía con forma de fecha ISO, no se le da otra oportunidad a `strtotime()`, que
		// también normalizaría un 31 de febrero en vez de rechazarlo.
		if ( 1 === preg_match( '/^\d{4}-\d{1,2}-\d{1,2}/', $valor ) ) {
			return null;
		}

		$sello = strtotime( $valor );
		if ( false === $sello ) {
			return null;
		}
		$fecha = ( new \DateTimeImmutable( '@' . $sello ) )->setTimezone( $zona );
	}

	return $fecha->setTimezone( new \DateTimeZone( 'UTC' ) )->format( 'c' );
}

/**
 * JSON-LD de evento en la entrada (marcado manual o pertenencia a las
 * categorías de actividad).
 */
function convoca_event_schema(): void {
	if ( ! is_single() ) {
		return;
	}

	$post_id    = get_the_ID();
	$has_event  = convoca_get_event_meta( $post_id, '_convoca_has_event' );
	$start_date = convoca_get_event_meta( $post_id, '_convoca_event_start_date' );

	$in_event_cat = false;
	foreach ( array( 'actividades', 'local' ) as $cat_slug ) {
		if ( has_category( $cat_slug ) ) {
			$in_event_cat = true;
			break;
		}
	}

	if ( '1' !== $has_event && ! $in_event_cat ) {
		return;
	}

	$location_address = convoca_get_event_meta( $post_id, '_convoca_event_address' );

	// El precio, si el sitio lo declara (meta del núcleo o la clave heredada que mapee). Un
	// valor vacío o no numérico no se inventa: el schema sale como gratuito, que es lo que
	// venía haciendo el tema por defecto.
	$precio = convoca_get_event_meta( $post_id, '_convoca_event_price' );
	$precio = ( '' !== $precio && is_numeric( $precio ) ) ? (string) $precio : '0';

	// Las fechas se validan antes de publicar el schema: un valor mal escrito por quien edita
	// no puede acabar en datos estructurados. Y un valor de tipo `datetime-local` viene sin
	// zona horaria, asi que se interpreta en la del sitio y se convierte a UTC al serializar;
	// antes se interpretaba en la del servidor y se etiquetaba como UTC, con lo que la hora
	// del evento salia desplazada.
	$start_date = convoca_get_event_meta( $post_id, '_convoca_event_start_date' );
	$iso_start  = convoca_theme_iso_datetime( (string) $start_date );
	if ( null === $iso_start ) {
		return;
	}

	$end_date = convoca_get_event_meta( $post_id, '_convoca_event_end_date' );
	$iso_end  = convoca_theme_iso_datetime( (string) $end_date );

	// La region y el pais no se dan por sabidos: los declara el sitio con sus filtros. Si no
	// los declara, el schema no los lleva, en vez de inventarse unos.
	$region  = (string) apply_filters( 'convoca_theme_event_region', '' );
	$country = (string) apply_filters( 'convoca_theme_event_country', '' );

	$lugar     = array(
		'@type' => 'Place',
		'name'  => ( '' !== $location_address ) ? $location_address : get_bloginfo( 'name' ),
	);
	$direccion = array( '@type' => 'PostalAddress' );
	if ( '' !== $region ) {
		$direccion['addressRegion'] = $region;
	}
	if ( '' !== $country ) {
		$direccion['addressCountry'] = $country;
	}
	if ( count( $direccion ) > 1 ) {
		$lugar['address'] = $direccion;
	}

	$data = array(
		'@context'            => 'https://schema.org',
		'@type'               => 'Event',
		'name'                => get_the_title(),
		'description'         => wp_trim_words( wp_strip_all_tags( get_the_content() ), 35 ),
		'url'                 => get_permalink(),
		'startDate'           => $iso_start,
		'image'               => (string) get_the_post_thumbnail_url( get_post(), 'large' ),
		'location'            => $lugar,
		'organizer'           => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
		),
		'performer'           => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
		),
		'offers'              => array(
			'@type'         => 'Offer',
			'price'         => $precio,
			'priceCurrency' => 'EUR',
			'availability'  => 'https://schema.org/InStock',
			'validFrom'     => get_the_date( 'c' ),
		),
		'eventStatus'         => 'https://schema.org/EventScheduled',
		'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
	);

	if ( $iso_end ) {
		$data['endDate'] = $iso_end;
	}

	echo '<script type="application/ld+json">' . "\n";
	echo wp_json_encode(
		$data,
		JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
		| JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
	);
	echo "\n" . '</script>' . "\n";
}
add_action( 'wp_head', 'convoca_event_schema', 20 );

/**
 * Descripción automática cuando el SEO no la tiene.
 *
 * Yoast solo emite `meta description` si el editor la escribió o si hay extracto; las
 * páginas y los archivos se quedaban sin ninguna (theme#22). Aquí se rellena con el
 * extracto, el contenido recortado o la descripción del sitio, sin pisar lo que ya haya.
 *
 * @param string $descripcion Descripción que trae el plugin de SEO.
 * @return string
 */
function convoca_descripcion_automatica( $descripcion ) {
	if ( '' !== trim( (string) $descripcion ) ) {
		return $descripcion;
	}

	$texto = '';

	if ( is_singular() ) {
		$objeto = get_queried_object();

		if ( is_object( $objeto ) && isset( $objeto->post_content ) ) {
			$texto = has_excerpt( $objeto ) ? (string) $objeto->post_excerpt : (string) $objeto->post_content;
			$texto = wp_strip_all_tags( strip_shortcodes( $texto ) );
		}
	} elseif ( is_post_type_archive() || is_tax() || is_category() || is_tag() ) {
		$texto = wp_strip_all_tags( (string) get_the_archive_description() );
	}

	if ( '' === trim( $texto ) ) {
		$texto = (string) get_bloginfo( 'description' );
	}

	$texto = trim( preg_replace( '/\s+/u', ' ', $texto ) );

	return '' !== $texto ? wp_html_excerpt( $texto, 155, '…' ) : $descripcion;
}
add_filter( 'wpseo_metadesc', 'convoca_descripcion_automatica' );

/**
 * Seguimiento de clics en formularios externos (GA4). Si no hay GA cargado, el
 * script no hace nada.
 */
add_action(
	'wp_head',
	function (): void {
		?>
	<script>
	(function() {
		if (typeof gtag === "undefined") return;
		document.addEventListener("DOMContentLoaded", function() {
			var fp = /forms\.gle|docs\.google\.com\/forms|google\.com\/forms/i;
			document.querySelectorAll("a").forEach(function(el) {
				if (fp.test(el.href)) {
					el.addEventListener("click", function() {
						gtag("event", "form_click", {
							form_url: el.href,
							page_location: window.location.href
						});
					});
				}
			});
		});
	})();
	</script>
		<?php
	},
	99
);

/**
 * Ocultar la versión de WordPress (endurecimiento heredado del theme clásico).
 */
add_filter( 'the_generator', '__return_empty_string' );
add_filter( 'style_loader_src', 'convoca_fse_remove_version', 9999 );
add_filter( 'script_loader_src', 'convoca_fse_remove_version', 9999 );

/**
 * Sella los assets del TEMA con su fecha y oculta la versión del núcleo y de los plugins ajenos.
 *
 * El reparto está decidido y razonado en `docs/sello-de-assets.md` (`convoca-core#19`, 16/10/2026):
 *   - ficheros del TEMA  -> fecha de modificación del fichero (su versión cambia poco);
 *   - plugins del ECOSISTEMA (`/plugins/convoca-`) -> se dejan con su `?ver=`, que es la versión del
 *     plugin y se sube en cada release;
 *   - núcleo de WordPress y plugins ajenos -> sin versión (endurecimiento heredado).
 *
 * @param mixed $src URL del recurso; la traen los filtros de WordPress y no siempre
 *                    es una cadena (puede llegar vacío o como arreglo).
 * @return mixed URL con la versión sellada.
 */
function convoca_fse_remove_version( $src ) {
	if ( ! is_string( $src ) || '' === $src ) {
		return $src;
	}

	// 1) Las hojas del PROPIO theme se sellan con la FECHA DEL FICHERO, sin importar
	// quién las encole. Sin esto la URL del CSS no cambia nunca, el navegador
	// sirve una copia vieja y se acaba midiendo y diagnosticando sobre un estado
	// que no es el del fichero.
	if ( false !== strpos( $src, '/themes/' ) ) {
		$sin_version = strtok( $src, '?' );
		$en_disco    = str_replace(
			array( get_template_directory_uri(), get_stylesheet_directory_uri() ),
			array( get_template_directory(), get_stylesheet_directory() ),
			$sin_version
		);

		if ( is_readable( $en_disco ) ) {
			return add_query_arg( 'ver', (string) filemtime( $en_disco ), $sin_version );
		}

		return $sin_version;
	}

	// 2) Los assets de los PLUGINS del ecosistema se dejan COMO ESTÁN: su `?ver=` es la versión
	// del plugin, que se sube en cada release y en cada despliegue, así que ya cumple la función
	// de sello. Sellar por fecha (lo que se hacía aquí) tapaba esa versión y hacía que la medida
	// dijera «fecha» donde se espera `2.3.35`, `2.5.24` o `0.2.17` (decisión del 16/10, core#19).
	if ( false !== strpos( $src, '/plugins/convoca-' ) ) {
		return $src;
	}

	// 3) Núcleo de WordPress y plugins ajenos: se sigue ocultando la versión, que era el objetivo.
	if ( false !== strpos( $src, '?ver=' ) ) {
		$src = remove_query_arg( 'ver', $src );
	}

	return $src;
}

/**
 * Una sola fecha por entrada: la que informa.
 *
 * En una actividad, la fecha de publicación es ruido al lado de la fecha de la
 * actividad. Si el contenido tiene fecha de evento, se retira el bloque de
 * fecha de publicación y queda el dato del evento, que sale por [convoca_cuando].
 */
add_filter(
	'render_block_core/post-date',
	function ( $block_content ) {
		if ( ! is_singular() ) {
			return $block_content;
		}
		$cuando = convoca_get_event_meta( get_the_ID(), '_convoca_event_start_date' );
		return $cuando ? '' : $block_content;
	}
);

/**
 * Etiquetas del menú sin emojis.
 *
 * Los emojis de los elementos de menú son contenido (los puso quien editó el
 * menú), así que NO se tocan: se limpian al pintarlos. Por eso funciona igual
 * el día que se migre, y si algún día se quieren recuperar, siguen estando en
 * el menú.
 *
 * @param string $texto Texto de entrada.
 * @return string Texto sin emojis.
 */
function convoca_fse_sin_emojis( string $texto ): string {
	// Emojis + modificadores + caracteres invisibles que se cuelan con ellos
	// (espacio de ancho cero, espacios finos, marca de dirección...).
	$emoji = '/[\x{1F000}-\x{1FAFF}\x{1F1E6}-\x{1F1FF}\x{2190}-\x{21FF}\x{2300}-\x{27BF}'
		. '\x{2B00}-\x{2BFF}\x{FE0E}\x{FE0F}\x{200B}-\x{200F}\x{2000}-\x{200A}'
		. '\x{2060}\x{200D}\x{E0000}-\x{E007F}]+/u';

	$limpio = preg_replace( $emoji, '', $texto );
	if ( null === $limpio ) {
		return $texto;
	}

	return trim( preg_replace( '/\s{2,}/', ' ', $limpio ) );
}

/**
 * El bloque de navegación NO pasa por los filtros del menú clásico: pinta cada
 * elemento con su propio bloque, así que la etiqueta hay que limpiarla aquí.
 * Se limpia el texto de cada enlace (y de los submenús, que van anidados).
 *
 * @param string $html Texto de entrada.
 * @return string Texto sin emojis.
 */
function convoca_fse_limpiar_emojis_enlaces( string $html ): string {
	$limpio = preg_replace_callback(
		'/(<a\b[^>]*>)(.*?)(<\/a>)/s',
		function ( $m ) {
			return $m[1] . convoca_fse_sin_emojis( $m[2] ) . $m[3];
		},
		$html
	);

	return null === $limpio ? $html : $limpio;
}

add_filter(
	'render_block_core/navigation-link',
	function ( $block_content ) {
		return convoca_fse_limpiar_emojis_enlaces( (string) $block_content );
	}
);

add_filter(
	'render_block_core/navigation-submenu',
	function ( $block_content ) {
		return convoca_fse_limpiar_emojis_enlaces( (string) $block_content );
	}
);

// Cubre las dos vías: el menú clásico por wp_nav_menu y el bloque de navegación
// cuando lee el menú clásico (los dos pasan por wp_setup_nav_menu_item).
add_filter(
	'wp_setup_nav_menu_item',
	function ( $item ) {
		if ( isset( $item->title ) ) {
			$item->title = convoca_fse_sin_emojis( (string) $item->title );
		}
		return $item;
	}
);

add_filter(
	'nav_menu_item_title',
	function ( $titulo ) {
		return convoca_fse_sin_emojis( (string) $titulo );
	}
);

/**
 * En móvil, el menú «Superior» viaja dentro del menú principal.
 *
 * En una pantalla de móvil la franja oscura es un apretón de enlaces: se
 * esconden y se añaden dentro del desplegable del menú principal, en un grupo
 * propio y separado. En escritorio no cambia nada, porque el bloque inyectado
 * sólo se muestra dentro del desplegable.
 */
add_filter(
	'render_block_core/navigation',
	function ( $block_content, $block ) {
		if ( ! is_string( $block_content ) || false === strpos( $block_content, 'wp-block-navigation__responsive-container-content' ) ) {
			return $block_content;
		}

		$enlaces = do_shortcode( '[convoca_menu location="top" class="convoca-topnav"]' );
		if ( '' === $enlaces ) {
			return $block_content;
		}

		$grupo = '<div class="convoca-topnav-en-menu">' . $enlaces . '</div>';

		// Se inserta al FINAL del contenido del desplegable, no al principio: el
		// bloque de navegación lleva el foco al primer enlace, y si el grupo va
		// primero el menú abre desplazado hasta él y parece cortado.
		$apertura = 'wp-block-navigation__responsive-container-content';
		$pos      = strpos( $block_content, $apertura );
		if ( false === $pos ) {
			return $block_content;
		}

		// Sin `>` tras la clase el marcado está roto: con `false + 1` el bucle arrancaba en 1 y
		// recorría el bloque entero desde el principio (theme#43).
		$cierre_apertura = strpos( $block_content, '>', $pos );
		if ( false === $cierre_apertura ) {
			return $block_content;
		}

		$desde = $cierre_apertura + 1;
		$nivel = 1;
		$i     = $desde;
		$largo = strlen( $block_content );

		while ( $i < $largo && $nivel > 0 ) {
			$abre   = strpos( $block_content, '<div', $i );
			$cierra = strpos( $block_content, '</div>', $i );

			if ( false === $cierra ) {
				break;
			}

			if ( false !== $abre && $abre < $cierra ) {
				++$nivel;
				$i = $abre + 4;
			} else {
				--$nivel;
				$i = $cierra + 6;
			}
		}

		if ( 0 !== $nivel ) {
			return $block_content;
		}

		$cierre_contenedor = $i - 6;

		return substr( $block_content, 0, $cierre_contenedor ) . $grupo . substr( $block_content, $cierre_contenedor );
	},
	10,
	2
);

/**
 * En la entrada, fuera la imagen destacada.
 *
 * La destacada se usa recortada en las rejillas (4/5), y en una entrada a ancho
 * completo se ve pequeña y borrosa. El contenido ya trae su imagen a tamaño
 * completo, así que en la vista individual sobra: se retira SOLO si el contenido
 * tiene alguna imagen, para no dejar sin ilustración a una entrada que no la
 * lleve dentro.
 */
add_filter(
	'render_block_core/post-featured-image',
	function ( $block_content, $block ) {
		if ( ! is_singular( 'post' ) ) {
			return $block_content;
		}
		$id           = get_the_ID();
		$contenido    = $id ? (string) get_post_field( 'post_content', $id ) : '';
		$tiene_imagen = ( false !== strpos( $contenido, 'wp:image' ) ) || ( false !== strpos( $contenido, '<img' ) );

		return $tiene_imagen ? '' : $block_content;
	},
	10,
	2
);

/**
 * ¿La imagen destacada es vertical?
 *
 * Una foto apaisada se puede recortar sin perder nada; un cartel vertical, no:
 * al llevarlo a sangre desaparecen el título y el pie.
 *
 * @param int $attachment_id Adjunto.
 * @return bool
 */
function convoca_es_imagen_vertical( $attachment_id ): bool {
	$meta = wp_get_attachment_metadata( (int) $attachment_id );
	if ( empty( $meta['width'] ) || empty( $meta['height'] ) ) {
		return false;
	}

	return (int) $meta['height'] > (int) $meta['width'];
}

/**
 * Modo de la cabecera de una entrada: «entera» (sin recortar) o «sangre».
 *
 * El meta de la entrada manda; si no hay decisión guardada, decide la
 * orientación de la destacada: un cartel vertical se muestra entero.
 *
 * @param int $post_id Entrada.
 * @return string `entera` o `sangre`.
 */
function convoca_cabecera_modo( $post_id ): string {
	$modo = (string) get_post_meta( (int) $post_id, '_convoca_cabecera_imagen', true );
	if ( in_array( $modo, array( 'entera', 'sangre' ), true ) ) {
		return $modo;
	}

	return convoca_es_imagen_vertical( get_post_thumbnail_id( (int) $post_id ) ) ? 'entera' : 'sangre';
}

/**
 * La clase que muestra entera la cabecera de la entrada, y solo esa imagen.
 *
 * La guarda por `get_queried_object_id()` es la que evita que la clase se cuele
 * en la misma imagen pintada dentro de otra tarjeta o en el cuerpo: solo la
 * destacada de la entrada que se está viendo cuenta.
 */
add_filter(
	'wp_get_attachment_image_attributes',
	function ( $attr, $attachment ) {
		if ( ! is_singular( 'post' ) ) {
			return $attr;
		}

		$id = (int) get_queried_object_id();
		if ( ! $id || (int) get_post_thumbnail_id( $id ) !== (int) $attachment->ID ) {
			return $attr;
		}

		if ( 'entera' === convoca_cabecera_modo( $id ) ) {
			$attr['class'] = trim( ( $attr['class'] ?? '' ) . ' convoca-cabecera-vertical' );
		}

		return $attr;
	},
	10,
	2
);

/**
 * Caja lateral de la entrada para forzar la cabecera entera o a sangre.
 */
add_action(
	'add_meta_boxes_post',
	function () {
		add_meta_box(
			'convoca_cabecera_imagen',
			__( 'Imagen de cabecera', 'convoca' ),
			'convoca_cabecera_metabox',
			'post',
			'side',
			'default'
		);
	}
);

/**
 * Contenido de la caja: orientación de la destacada y modo elegido.
 *
 * @param WP_Post $post Entrada.
 */
function convoca_cabecera_metabox( $post ): void {
	wp_nonce_field( 'convoca_cabecera', 'convoca_cabecera_nonce' );

	$modo = (string) get_post_meta( (int) $post->ID, '_convoca_cabecera_imagen', true );
	$meta = wp_get_attachment_metadata( get_post_thumbnail_id( (int) $post->ID ) );
	$info = ( ! empty( $meta['width'] ) && ! empty( $meta['height'] ) )
		? sprintf(
			/* translators: 1: ancho en píxeles, 2: alto en píxeles, 3: orientación. */
			__( '%1$d×%2$d px, %3$s', 'convoca' ),
			(int) $meta['width'],
			(int) $meta['height'],
			(int) $meta['height'] > (int) $meta['width'] ? __( 'vertical', 'convoca' ) : __( 'apaisada', 'convoca' )
		)
		: __( 'sin imagen destacada', 'convoca' );
	?>
	<p style="margin-top:0"><?php echo esc_html( $info ); ?></p>
	<select name="convoca_cabecera_imagen" id="convoca_cabecera_imagen" style="width:100%">
		<option value="" <?php selected( $modo, '' ); ?>><?php esc_html_e( 'Automático (según la orientación)', 'convoca' ); ?></option>
		<option value="entera" <?php selected( $modo, 'entera' ); ?>><?php esc_html_e( 'Entera (carteles)', 'convoca' ); ?></option>
		<option value="sangre" <?php selected( $modo, 'sangre' ); ?>><?php esc_html_e( 'A sangre (fotos)', 'convoca' ); ?></option>
	</select>
	<p class="description" style="margin-bottom:0"><?php esc_html_e( 'Los carteles verticales se recortarían en la cabecera; «entera» los muestra completos, centrados y a 34 rem de ancho.', 'convoca' ); ?></p>
	<?php
}

/**
 * Guarda la elección de la cabecera.
 *
 * @param int $post_id Entrada.
 */
add_action(
	'save_post_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['convoca_cabecera_nonce'] ) ) {
			return;
		}

		$nonce = sanitize_key( wp_unslash( $_POST['convoca_cabecera_nonce'] ) );
		if ( ! wp_verify_nonce( $nonce, 'convoca_cabecera' ) ) {
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$valor = isset( $_POST['convoca_cabecera_imagen'] ) ? sanitize_key( wp_unslash( $_POST['convoca_cabecera_imagen'] ) ) : '';
		if ( in_array( $valor, array( 'entera', 'sangre' ), true ) ) {
			update_post_meta( $post_id, '_convoca_cabecera_imagen', $valor );
		} else {
			delete_post_meta( $post_id, '_convoca_cabecera_imagen' );
		}
	}
);

/**
 * Ninguna fecha de publicación: sólo fechas de actividad.
 *
 * Una fecha de publicación junto a la fecha del evento se lee como duplicada, y
 * la de publicación no le sirve a nadie en una actividad. Regla:
 *   - en la entrada y las páginas, no se pinta;
 *   - en las rejillas, se pinta la fecha DEL EVENTO si el contenido la tiene, y
 *     si no la tiene, no se pinta nada (nada de caer a la de publicación).
 */
add_filter(
	'render_block_core/post-date',
	function ( $block_content, $block ) {
		// Dentro de una rejilla, get_the_ID() NO devuelve la entrada de la tarjeta:
		// el dato fiable es el contexto del bloque.
		$id = isset( $block['context']['postId'] ) ? (int) $block['context']['postId'] : (int) get_the_ID();

		if ( is_singular() ) {
			return '';
		}

		$inicio = $id ? (string) convoca_get_event_meta( $id, '_convoca_event_start_date' ) : '';
		if ( '' === $inicio ) {
			return '';
		}

		$ts = strtotime( $inicio );
		if ( ! $ts ) {
			return '';
		}

		$clase = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		return sprintf(
			'<div class="wp-block-post-date convoca-fecha-evento %1$s"><span class="convoca-dato-evento convoca-dato-evento--cuando"><time datetime="%2$s">%3$s</time></span></div>',
			esc_attr( $clase ),
			// `datetime` es ISO 8601: se compone del timestamp ya validado, no del texto del meta,
			// que puede traer cualquier cosa (theme#44).
			esc_attr( wp_date( 'Y-m-d\TH:i', $ts ) ),
			esc_html( date_i18n( 'j \\d\\e F', $ts ) )
		);
	},
	10,
	2
);

// La fecha del evento la formatea Convoca Core (event_when()); el shortcode de la
// plantilla es el de Core.

// Las relacionadas las sirve Convoca Core (shortcode [convoca_relacionadas]).
/**
 * Estilos de bloque propios del diseño del sitio.
 *
 * Lo que en un theme clásico pedía un plugin o CSS a mano, en FSE se ofrece como
 * estilo de bloque: quien edita elige «Banda naranja» o «Marco editorial» en el
 * panel de estilos y no tiene que escribir una clase.
 */
function convoca_register_site_block_styles(): void {
	$estilos = array(
		array( 'core/group', 'convoca-banda-naranja', __( 'Orange band', 'convoca' ) ),
		array( 'core/group', 'convoca-bloque-carbon', __( 'Charcoal block', 'convoca' ) ),
		array( 'core/image', 'convoca-marco', __( 'Editorial frame', 'convoca' ) ),
		array( 'core/button', 'convoca-fantasma', __( 'Ghost button', 'convoca' ) ),
		array( 'core/quote', 'convoca-cita', __( 'Featured quote', 'convoca' ) ),
		array( 'core/heading', 'convoca-regla', __( 'Heading with rule', 'convoca' ) ),
	);

	foreach ( $estilos as $estilo ) {
		register_block_style(
			$estilo[0],
			array(
				'name'  => $estilo[1],
				'label' => $estilo[2],
			)
		);
	}
}
add_action( 'init', 'convoca_register_site_block_styles' );

/**
 * Acordeón de los submenús del desplegable móvil.
 *
 * WordPress no marca estado en los submenús dentro del desplegable (comprobado
 * en el DOM: sin atributos data-wp-class y con display:flex por una regla suya),
 * así que se pliegan por CSS y se abren aquí, al tocar la flecha. En escritorio
 * no se toca nada: el desplegable de ratón sigue siendo el del bloque.
 */
add_action(
	'wp_footer',
	function () {
		if ( is_admin() ) {
			return;
		}
		?>
	<script>
	document.addEventListener( 'click', function ( evento ) {
		var flecha = evento.target.closest( '.wp-block-navigation__submenu-icon, .wp-block-navigation-submenu__toggle' );
		if ( ! flecha ) {
			return;
		}

		var item = flecha.closest( '.has-child' );
		var desplegable = item ? item.closest( '.wp-block-navigation__responsive-container.is-menu-open' ) : null;
		if ( ! item || ! desplegable ) {
			return;
		}

		evento.preventDefault();
		item.classList.toggle( 'convoca-sub-abierto' );

		var control = item.querySelector( 'button[aria-expanded]' );
		if ( control ) {
			control.setAttribute( 'aria-expanded', item.classList.contains( 'convoca-sub-abierto' ) ? 'true' : 'false' );
		}
	} );
	</script>
		<?php
	},
	20
);

/**
 * Una sola categoría en las tarjetas.
 *
 * Con varias categorías asignadas, la línea de metadatos se estiraba hasta
 * ocupar varios renglones (en la portada hay una tarjeta con seis). En las
 * tarjetas se queda la primera y el resto se ve al entrar en la entrada, que
 * sigue pintando el bloque completo. Se filtra el HTML ya renderizado del
 * bloque, nunca el contenido: no se toca ninguna entrada ni sus categorías.
 */
add_filter(
	'render_block_core/post-terms',
	function ( $html, $block ) {
		if ( 'category' !== ( $block['attrs']['term'] ?? '' ) || is_singular() ) {
			return $html;
		}

		// La etiqueta es la CATEGORÍA PRINCIPAL elegida en la entrada (Yoast), no
		// la primera que devuelva WordPress: es la que el equipo marca a mano para
		// cada contenido. Si no hay principal, se cae a la primera asignada.
		$term    = null;
		$post_id = function_exists( 'get_the_ID' ) ? get_the_ID() : 0;
		if ( $post_id ) {
			$principal = (int) get_post_meta( $post_id, '_yoast_wpseo_primary_category', true );
			if ( $principal ) {
				$term = get_term( $principal, 'category' );
			}
		}
		if ( ! $term || is_wp_error( $term ) ) {
			if ( ! preg_match( '~<a\b[^>]*href="([^"]+)"~', $html, $m ) ) {
				return $html;
			}
			$term = get_term_by( 'slug', basename( (string) wp_parse_url( $m[1], PHP_URL_PATH ) ), 'category' );
		}
		if ( ! $term ) {
			return $html;
		}

		// Se conserva el contenedor tal cual y dentro va un único enlace.
		if ( ! preg_match( '~^(<div\b[^>]*>).*(</div>)$~s', $html, $caja ) ) {
			return $html;
		}

		return $caja[1] . sprintf(
			'<a href="%s" rel="tag">%s</a>',
			esc_url( (string) get_term_link( $term ) ),
			esc_html( $term->name )
		) . $caja[2];
	},
	10,
	2
);

/**
 * 27. Paginación de la búsqueda: la búsqueda tiene que sobrevivir al cambio de página
 *
 * Al paginar los resultados, WordPress construía direcciones del tipo `/page/2/?s=Setas`.
 * Esa URL NO es la página 2 de la búsqueda: el core la resuelve como la portada paginada
 * (medido: servía «ASOCIACION - Página 2 de 71»), así que el visitante salía de los resultados
 * y acababa en el blog. El origen está en `paginate_links()` y en `get_pagenum_link()`, que
 * arman la dirección desde la URL actual y pierden la búsqueda por el camino.
 *
 * Aquí se reescribe `get_pagenum_link()` —que es por donde pasan los tres bloques de la
 * paginación— y se reconstruye a partir de la URL de búsqueda real:
 *
 *   - Sitio con base de búsqueda («/search/Setas/»): se pagina pegando la base de paginación
 *     → `/search/Setas/page/2/` (comprobado que sirve la página 2).
 *   - Sitio sin ella («/?s=Setas»): con parámetro → `/?s=Setas&paged=2` (también comprobado).
 *
 * Solo toca las búsquedas; el resto de paginaciones (portada, archivos, categorías) siguen
 * con `/page/N/`, que en ellas es lo correcto.
 */
add_filter(
	'get_pagenum_link',
	function ( string $link, int $pagenum ): string {
		if ( ! is_search() ) {
			return $link;
		}

		$base = get_search_link( get_search_query( false ) );

		if ( $pagenum <= 1 ) {
			return $base;
		}

		// Con base de búsqueda la URL es "bonita" y la paginación va pegada; sin ella
		// hay que conservar la búsqueda como parámetro, porque la ruta sola la pierde.
		if ( ! str_contains( $base, '?' ) ) {
			return user_trailingslashit(
				trailingslashit( $base ) . $GLOBALS['wp_rewrite']->pagination_base . '/' . $pagenum,
				'paged'
			);
		}

		return add_query_arg( 'paged', $pagenum, $base );
	},
	10,
	2
);

/**
 * ── Título de los archivos de tipo de contenido (h1 y <title> honestos) ─────────────
 *
 * Medido en la demo el 13/10/2026: https://demo.getconvoca.app/actividades/ (el archivo del CPT
 * `actividad`) respondía 200 con la plantilla correcta, pero:
 *   - el bloque `query-title` no pintaba nada (el título del archivo llegaba vacío cuando no hay
 *     entradas), así que la página pública se quedaba SIN h1; y
 *   - WordPress ponía en el <title> «Página no encontrada», que es el del 404: al usuario y al
 *     buscador se les decía que la página no existe.
 *
 * El título del archivo se resuelve aquí para que no dependa de que la consulta tenga entradas.
 */
/**
 * Devuelve el nombre del tipo de contenido como título de su archivo.
 *
 * @param string $titulo Título que propone WordPress.
 * @return string
 */
function convoca_titulo_de_archivo( $titulo ) {
	// En categorías y etiquetas, el core envuelve el nombre en un `<span>`; al imprimirse escapado
	// sale como texto («Categoría: <span>Actividades</span>») y su ancho empuja la página 43 px
	// (theme#18). Se quitan las etiquetas siempre.
	$titulo = wp_strip_all_tags( (string) $titulo );

	if ( ! is_post_type_archive() ) {
		return $titulo;
	}

	$tipo = get_query_var( 'post_type' );
	if ( is_array( $tipo ) ) {
		$tipo = reset( $tipo );
	}
	$objeto = $tipo ? get_post_type_object( $tipo ) : null;

	return ( $objeto && ! empty( $objeto->labels->name ) ) ? $objeto->labels->name : $titulo;
}
add_filter( 'get_the_archive_title', 'convoca_titulo_de_archivo', 10, 1 );

/**
 * Quita el prefijo «Categoría:» / «Etiqueta:» del título del archivo.
 *
 * El nombre a secas es el título; el prefijo sobra en un h1.
 *
 * @return string
 */
function convoca_sin_prefijo_de_archivo() {
	return '';
}
add_filter( 'get_the_archive_title_prefix', 'convoca_sin_prefijo_de_archivo' );

/**
 * Título del documento para los archivos de tipo de contenido.
 *
 * @param string $titulo Título que propone WordPress.
 * @return string
 */
function convoca_titulo_documento( $titulo ) {
	if ( ! is_post_type_archive() ) {
		return $titulo;
	}
	$propio = convoca_titulo_de_archivo( '' );
	if ( '' === $propio ) {
		return $titulo;
	}
	return $propio . " \u{2013} " . get_bloginfo( 'name' );
}
add_filter( 'pre_get_document_title', 'convoca_titulo_documento', 10, 1 );

/**
 * Si el bloque `query-title` no pinta nada en un archivo, pinta el título del archivo como h1.
 *
 * En una búsqueda el bloque del core ya imprime su propio título; sustituirlo por el del archivo
 * (que suele caer a «Archives») rompía el h1 y los atributos de cualquier otro tipo de título.
 *
 * @param string $html  HTML que ha producido el bloque.
 * @param array  $block El bloque, con sus atributos.
 * @return string
 */
function convoca_query_title_si_vacio( $html, $block ) {
	if ( '' !== trim( (string) $html ) ) {
		return $html;
	}

	$attrs = isset( $block['attrs'] ) ? $block['attrs'] : array();
	$tipo  = isset( $attrs['type'] ) ? (string) $attrs['type'] : 'archive';

	if ( 'archive' !== $tipo ) {
		return $html;
	}

	$nivel = isset( $attrs['level'] ) ? (int) $attrs['level'] : 1;
	$nivel = max( 1, min( 6, $nivel ) );

	$titulo = get_the_archive_title();
	if ( '' === trim( (string) $titulo ) ) {
		$titulo = convoca_titulo_de_archivo( '' );
	}
	if ( '' === trim( (string) $titulo ) ) {
		return $html;
	}

	return sprintf(
		'<h%1$d class="wp-block-query-title convoca-archivo__titulo">%2$s</h%1$d>',
		$nivel,
		esc_html( $titulo )
	);
}
add_filter( 'render_block_core/query-title', 'convoca_query_title_si_vacio', 10, 2 );

require_once __DIR__ . '/inc/proximas-actividades.php';

require_once __DIR__ . '/inc/idioma.php';
