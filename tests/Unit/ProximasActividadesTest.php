<?php
/**
 * Próximas actividades: el patrón no enseña lo ya celebrado (theme#48).
 *
 * @package Convoca\Theme\Tests
 */

namespace Convoca\Theme\Tests;

use PHPUnit\Framework\TestCase;

/**
 * El bloque `wp:query` del patrón ordena por `_convoca_fecha_inicio`, pero no puede filtrar por
 * fecha: sin la condición, las actividades terminadas salían las primeras.
 */
final class ProximasActividadesTest extends TestCase {

	/**
	 * Registro de ganchos antes de esta prueba.
	 *
	 * @var array<string,array<int,callable>>
	 */
	private array $filtros_previos = array();

	/**
	 * Carga el tema con el registro de ganchos vacío.
	 */
	protected function setUp(): void {
		// Se guarda el registro para devolverlo: otras suites dependen de lo que ya estaba enganchado.
		$this->filtros_previos = $GLOBALS['convoca_test_filtros'] ?? array();

		$GLOBALS['convoca_test_filtros'] = array();

		// `include` y no `require_once`: el fichero solo registra un gancho y cada prueba necesita
		// el suyo, porque el registro se vacía entre pruebas.
		include dirname( __DIR__, 2 ) . '/inc/proximas-actividades.php';
	}

	/**
	 * Aplica el filtro registrado por el tema, si lo hay.
	 *
	 * @param array<string,mixed> $query Variables de la consulta.
	 * @return array<string,mixed>
	 */
	private function filtrar( array $query ): array {
		$callbacks = $GLOBALS['convoca_test_filtros']['query_loop_block_query_vars'] ?? array();

		$this->assertNotEmpty( $callbacks, 'el tema engancha el filtro del bloque de consulta' );

		foreach ( $callbacks as $cb ) {
			$query = $cb( $query, array() );
		}

		return $query;
	}

	protected function tearDown(): void {
		$GLOBALS['convoca_test_filtros'] = $this->filtros_previos;
		unset( $GLOBALS['convoca_test_ahora'] );
	}

	public function test_una_consulta_de_actividades_solo_trae_las_que_vienen(): void {
		$GLOBALS['convoca_test_ahora'] = '2026-06-01 12:00:00';

		$query = $this->filtrar(
			array(
				'post_type' => 'actividad',
				'meta_key'  => '_convoca_fecha_inicio',
			)
		);

		$this->assertArrayHasKey( 'meta_query', $query, 'añade la condición de fecha' );
		$this->assertSame( '_convoca_fecha_inicio', $query['meta_query'][0]['key'] );
		$this->assertSame( '>=', $query['meta_query'][0]['compare'] );
		$this->assertSame( '2026-06-01 12:00', $query['meta_query'][0]['value'], 'desde ahora mismo' );
		$this->assertSame( 'DATETIME', $query['meta_query'][0]['type'] );
	}

	public function test_otro_tipo_de_contenido_no_se_toca(): void {
		$entrada = array( 'post_type' => 'post' );

		$this->assertSame( $entrada, $this->filtrar( $entrada ), 'las entradas del blog no se filtran' );
	}

	public function test_si_el_patron_ya_filtra_manda_el_patron(): void {
		$propia = array(
			array(
				'key'     => '_convoca_fecha_inicio',
				'value'   => '2027-01-01 00:00',
				'compare' => '>=',
			),
		);

		$query = $this->filtrar(
			array(
				'post_type'  => 'actividad',
				'meta_key'   => '_convoca_fecha_inicio',
				'meta_query' => $propia,
			)
		);

		$this->assertSame( $propia, $query['meta_query'], 'no se pisa lo que ya pidió el patrón' );
	}
}
