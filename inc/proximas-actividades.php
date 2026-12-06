<?php
/**
 * Próximas actividades: el patrón no puede enseñar lo ya celebrado (theme#48).
 *
 * @package Convoca
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
Próximas actividades: el patrón no puede enseñar lo ya celebrado (theme#48)
==========================================================================

`orderBy: meta_value` sobre `_convoca_fecha_inicio` ordena, pero no filtra: el bloque `wp:query`
del patrón no tiene forma de pedir «de hoy en adelante», así que las actividades terminadas salían
las primeras bajo un título que promete las próximas. Se acota en el filtro, no en el patrón: el
patrón sigue siendo editable sin que se pierda la condición.
*/
add_filter(
	'query_loop_block_query_vars',
	function ( $query, $block ) {
		unset( $block );

		if ( 'actividad' !== ( $query['post_type'] ?? '' ) ) {
			return $query;
		}

		if ( '_convoca_fecha_inicio' !== ( $query['meta_key'] ?? '' ) ) {
			return $query;
		}

		// Si el patrón ya trae su propia condición de fecha, manda el patrón.
		if ( ! empty( $query['meta_query'] ) ) {
			return $query;
		}

		$query['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- filtro por fecha, no hay taxonomía equivalente.
			array(
				'key'     => '_convoca_fecha_inicio',
				'value'   => current_time( 'Y-m-d H:i' ),
				'compare' => '>=',
				'type'    => 'DATETIME',
			),
		);

		return $query;
	},
	10,
	2
);
