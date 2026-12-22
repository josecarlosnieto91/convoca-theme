<?php
/**
 * El filtro de `query-title` solo rellena cuando el bloque no pinta nada.
 *
 * En la búsqueda el bloque del core ya imprime «Resultados de la búsqueda para …»; el filtro lo
 * sustituía por el título del archivo («Archives»), así que cualquier búsqueda perdía su h1 real
 * y los demás tipos de `query-title` perdían nivel, clase y atributos.
 *
 * @package Convoca\Theme\Tests
 */

namespace Convoca\Theme\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Red de seguridad del bloque `query-title`.
 */
final class TituloDeConsultaTest extends TestCase {

	/**
	 * Carga el tema y deja el escenario en blanco.
	 */
	protected function setUp(): void {
		if ( ! function_exists( 'convoca_query_title_si_vacio' ) ) {
			require_once dirname( __DIR__, 2 ) . '/functions.php';
		}
		$GLOBALS['convoca_test_titulo_archivo'] = '';
		$GLOBALS['convoca_test_archivo_tipo']   = false;
	}

	/**
	 * Un bloque que ya pinta HTML se devuelve tal cual.
	 */
	public function test_el_html_del_bloque_no_se_sustituye(): void {
		$GLOBALS['convoca_test_titulo_archivo'] = 'Archives';
		$html                                   = '<h1 class="wp-block-query-title">Resultados de la búsqueda para «rutas»</h1>';

		$salida = convoca_query_title_si_vacio(
			$html,
			array( 'attrs' => array( 'type' => 'search' ) )
		);

		$this->assertSame( $html, $salida, 'El título real de la búsqueda no se pisa con el del archivo' );
	}

	/**
	 * Un bloque de búsqueda vacío no recibe el título de archivo.
	 */
	public function test_busqueda_vacia_no_recibe_titulo_de_archivo(): void {
		$GLOBALS['convoca_test_titulo_archivo'] = 'Archives';

		$this->assertSame(
			'',
			convoca_query_title_si_vacio( '', array( 'attrs' => array( 'type' => 'search' ) ) ),
			'Un query-title de búsqueda no debe mostrar el título de archivo'
		);
	}

	/**
	 * Un archivo sin HTML sí recibe el título sintetizado, con su nivel.
	 */
	public function test_archivo_vacio_sintetiza_el_titulo_con_su_nivel(): void {
		$GLOBALS['convoca_test_titulo_archivo'] = 'Actividades';

		$salida = convoca_query_title_si_vacio(
			'',
			array(
				'attrs' => array(
					'type'  => 'archive',
					'level' => 2,
				),
			)
		);

		$this->assertStringContainsString( '<h2', $salida );
		$this->assertStringContainsString( 'Actividades', $salida );
	}
}
