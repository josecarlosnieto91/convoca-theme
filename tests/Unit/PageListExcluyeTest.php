<?php
/**
 * El page-list del header no lista las páginas de traducción EN (theme#35).
 *
 * Antes el filtro pedía TODAS las páginas con su contenido en cada render del bloque. Aquí se fija
 * que la consulta está acotada (`post_name LIKE '%-2'`), que solo se hace una vez por petición y que
 * los ids que ya venían en la lista no se pierden.
 *
 * @package Convoca\Theme\Tests
 */

namespace Convoca\Theme\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Filtro `wp_list_pages_excludes`.
 */
final class PageListExcluyeTest extends TestCase {

	/**
	 * Doble de `$wpdb` previo.
	 *
	 * @var mixed
	 */
	private $wpdb_previo;

	/**
	 * Prepara el doble.
	 */
	protected function setUp(): void {
		$this->wpdb_previo               = $GLOBALS['wpdb'] ?? null;
		$GLOBALS['theme_test_consultas'] = 0;

		// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- doble de $wpdb para la prueba.
		$GLOBALS['wpdb'] = new class() {
			/**
			 * Nombre de la tabla de posts, como en `$wpdb` de verdad.
			 *
			 * @var string
			 */
			public $posts = 'wp_posts';

			/**
			 * Prefijo del sitio.
			 *
			 * @var string
			 */
			public $prefix = 'wp_';

			/**
			 * Devuelve el SQL con el valor, sin base de datos.
			 *
			 * @param string $sql    Consulta.
			 * @param mixed  $valor  Valor.
			 * @return string
			 */
			public function prepare( $sql, $valor ) {
				return $sql . '|' . $valor;
			}

			/**
			 * Ids de las páginas de traducción.
			 *
			 * @param string $sql Consulta.
			 * @return array
			 */
			public function get_col( $sql ) {
				++$GLOBALS['theme_test_consultas'];
				$GLOBALS['theme_test_ultimo_sql'] = $sql;
				return array( '7', '9' );
			}
		};
	}

	/**
	 * Restaura el global.
	 */
	protected function tearDown(): void {
		// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- se restaura el global.
		$GLOBALS['wpdb'] = $this->wpdb_previo;
		unset( $GLOBALS['theme_test_consultas'], $GLOBALS['theme_test_ultimo_sql'] );
	}

	/**
	 * Excluye las páginas -2, respeta las que ya venían y consulta una sola vez.
	 */
	public function test_excluye_las_traducciones_y_consulta_una_vez(): void {
		$filtros = $GLOBALS['convoca_test_filtros']['wp_list_pages_excludes'] ?? array();

		$this->assertNotEmpty( $filtros, 'el filtro está registrado' );

		$callback = $filtros[0];
		$primera  = array_map( 'intval', $callback( array( 3 ) ) );
		$segunda  = array_map( 'intval', $callback( array() ) );

		$this->assertSame( array( 3, 7, 9 ), $primera, 'los ids previos se conservan y se suman las traducciones' );
		$this->assertSame( array( 7, 9 ), $segunda );
		$this->assertSame( 1, $GLOBALS['theme_test_consultas'], 'una sola consulta por petición' );
		$this->assertStringContainsString( 'post_name LIKE', $GLOBALS['theme_test_ultimo_sql'] ?? '' );
		$this->assertStringContainsString( '%-2', $GLOBALS['theme_test_ultimo_sql'] ?? '' );
	}
}
