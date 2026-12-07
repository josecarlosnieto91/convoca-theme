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
 * Title: Upcoming activities
 * Slug: convoca/proximas-actividades
 * Categories: convoca, convoca-layout
 * Description: Grid of upcoming activities from the activity CPT with metadata.
 * Keywords: activities, agenda, events
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group"
	style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">

	<!-- wp:heading {"textAlign":"center","textColor":"naranja","fontFamily":"display","fontSize":"x-large","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
	<h2 class="wp-block-heading has-text-align-center has-naranja-color has-text-color has-display-font-family has-x-large-font-size"
		style="margin-bottom:var(--wp--preset--spacing--20)"><?php esc_html_e( 'Upcoming activities', 'convoca' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","className":"convoca-section-subtitle","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
	<p class="has-text-align-center convoca-section-subtitle" style="margin-bottom:var(--wp--preset--spacing--40)"><?php esc_html_e( 'Workshops, volunteering and outings to connect with nature.', 'convoca' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:query {"queryId":10,"query":{"perPage":6,"pages":1,"offset":0,"postType":"actividad","order":"asc","orderBy":"meta_value","metaKey":"_convoca_fecha_inicio","inherit":false}} -->
	<div class="wp-block-query">

		<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
		<!-- wp:group {"className":"is-style-card","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|20"}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group is-style-card" style="padding-bottom:var(--wp--preset--spacing--20)">
			<!-- wp:post-featured-image {"isLink":true,"style":{"border":{"radius":"8px"}},"height":"200px"} /-->
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","right":"var:preset|spacing|30","bottom":"var:preset|spacing|20","left":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|10"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group"
				style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:post-title {"level":3,"isLink":true,"style":{"typography":{"fontFamily":"var:preset|font-family-display","fontSize":"1.1rem"}}} /-->
				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.85rem","fontWeight":"500"},"color":{"text":"var:preset|color|naranja"}}} -->
					<p class="has-custom-font-size" style="color:var(--wp--preset--color--naranja);font-size:0.85rem;font-weight:500">
						<span class="dashicons dashicons-calendar-alt" style="vertical-align:middle"></span>
						<!-- wp:convoca-common/post-meta-field {"metaField":"_convoca_fecha_inicio","type":"date"} /-->
					</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.85rem","color":{"text":"var(--wp--preset--color--gris-texto)"}}}} -->
					<p class="has-custom-font-size convoca-card-meta" style="font-size:0.85rem">
						<span class="dashicons dashicons-location" style="vertical-align:middle"></span>
						<!-- wp:convoca-common/post-meta-field {"metaField":"_convoca_ubicacion"} /-->
					</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|10"}}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
				<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--10)">
					<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem","fontWeight":"700"}}} -->
					<p style="font-size:0.9rem;font-weight:700">
						<!-- wp:convoca-common/post-meta-field {"metaField":"_convoca_precio_general","type":"price"} /-->
					</p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.8rem","color":{"text":"var(--wp--preset--color--gris-texto)"}}}} -->
					<p class="convoca-card-meta" style="font-size:0.8rem">
						<!-- wp:convoca-common/post-meta-field {"metaField":"_convoca_plazas_disponibles"} /--> <?php esc_html_e( 'spots', 'convoca' ); ?>
					</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|10"}}}} -->
				<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--10)">
					<!-- wp:read-more {"content":"More information","className":"wp-block-button__link has-blanco-color has-naranja-background-color has-text-color has-background has-small-font-size"} /-->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<!-- /wp:post-template -->

		<!-- wp:query-no-results -->
		<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"1rem"},"color":{"text":"var(--wp--preset--color--gris-texto)"}}} -->
		<p class="has-text-align-center convoca-card-meta" style="font-size:1rem"><?php esc_html_e( 'No activities are scheduled right now. Check back soon!', 'convoca' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->

	</div>
	<!-- /wp:query -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)">
		<!-- wp:button {"backgroundColor":"naranja","textColor":"blanco"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-blanco-color has-naranja-background-color has-text-color has-background wp-element-button" href="{activities_url}"><?php esc_html_e( 'View all activities', 'convoca' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

</div>
<!-- /wp:group -->
