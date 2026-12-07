<?php
/**
 * Convoca Theme
 *
 * @package    Convoca\Theme
 * @subpackage Patterns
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
 * Title: Activity registration section
 * Slug: convoca/inscripcion-actividad
 * Categories: convoca
 * Description: Section with a registration form (uses the dynamic shortcode to detect the current activity).
 * Keywords: registration, activity, form, plugin
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"backgroundColor":"gris-piedra","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-gris-piedra-background-color has-background"
	style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">

	<!-- wp:columns -->
	<div class="wp-block-columns">

		<!-- wp:column {"width":"55%"} -->
		<div class="wp-block-column" style="flex-basis:55%">
			<!-- wp:heading {"fontSize":"x-large","textColor":"violeta"} -->
			<h2 class="wp-block-heading has-x-large-font-size has-violeta-color has-text-color"><?php esc_html_e( 'Activity information', 'convoca' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--gris-texto)"}}} -->
			<p class="has-gris-texto-color has-text-color"><?php esc_html_e( 'Fill in the form to sign up for this activity. If you are a member, the discount is applied automatically.', 'convoca' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:list {"style":{"color":{"text":"var(--wp--preset--color--gris-texto)"}}} -->
			<ul class="has-gris-texto-color has-text-color">
				<?php
				// El emoji va **fuera** de la cadena traducible (theme#51): dentro, el traductor lo ve
				// como parte del texto y lo mueve, lo duplica o lo borra, y la misma cadena cambia de
				// significado en cada idioma. Separado, se traduce solo la palabra.
				?>
				<li><strong><span aria-hidden="true">📅</span> <?php esc_html_e( 'Date:', 'convoca' ); ?></strong> [convoca_actividad_meta field="fecha_inicio"]</li>
				<li><strong><?php esc_html_e( '📍 Location:', 'convoca' ); ?></strong> [convoca_actividad_meta field="ubicacion"]</li>
				<li><strong><span aria-hidden="true">👥</span> <?php esc_html_e( 'Spots:', 'convoca' ); ?></strong> <?php /* translators: 1: plazas disponibles, 2: plazas totales. */ printf( esc_html__( '%1$s available out of %2$s', 'convoca' ), '[convoca_actividad_meta field="plazas_disponibles"]', '[convoca_actividad_meta field="plazas_totales"]' ); ?></li>
				<li><strong><span aria-hidden="true">💰</span> <?php esc_html_e( 'Price:', 'convoca' ); ?></strong> <?php /* translators: 1: precio general, 2: precio para socios. */ printf( esc_html__( '%1$s€ (member: %2$s€)', 'convoca' ), '[convoca_actividad_meta field="precio_general"]', '[convoca_actividad_meta field="precio_socio"]' ); ?></li>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"45%"} -->
		<div class="wp-block-column" style="flex-basis:45%">
			<!-- wp:group {"className":"convoca-form","style":{"border":{"radius":"12px","width":"2px","color":"var:preset|color|naranja"},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"blanco","layout":{"type":"constrained"}} -->
			<div class="wp-block-group convoca-form has-blanco-background-color has-background has-border-color has-naranja-border-color"
				style="border-color:var(--wp--preset--color--naranja);border-width:2px;border-radius:12px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:heading {"level":3,"textColor":"naranja","fontFamily":"display"} -->
				<h3 class="wp-block-heading has-naranja-color has-text-color has-display-font-family"><?php esc_html_e( 'Registration', 'convoca' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:shortcode -->
				[convoca_inscripcion_actual]
				<!-- /wp:shortcode -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
