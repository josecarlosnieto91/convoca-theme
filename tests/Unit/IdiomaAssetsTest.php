<?php
/**
 * Los assets del selector de idioma se encolan con cualquiera de los dos plugins.
 *
 * El selector admite WPML y Polylang, pero los assets solo se encolaban si existía
 * `icl_get_languages()`: en una instalación con Polylang el botón salía sin estilos y sin JS.
 * Además se enganchaban en `wp_head` en vez de en `wp_enqueue_scripts`.
 *
 * @package Convoca\Theme\Tests
 */

namespace Convoca\Theme\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Encolado de los assets del selector de idioma.
 */
final class IdiomaAssetsTest extends TestCase {

	/**
	 * Carga el tema y limpia el escenario.
	 */
	protected function setUp(): void {
		if ( ! function_exists( 'convoca_theme_lang_switcher_styles' ) ) {
			require_once dirname( __DIR__, 2 ) . '/functions.php';
		}
		unset( $GLOBALS['convoca_test_idiomas'], $GLOBALS['convoca_test_pll_idiomas'] );
		$GLOBALS['convoca_test_estilos_encolados'] = array();
		$GLOBALS['convoca_test_scripts_encolados'] = array();
	}

	/**
	 * Limpia los idiomas simulados y lo encolado.
	 */
	protected function tearDown(): void {
		unset( $GLOBALS['convoca_test_idiomas'], $GLOBALS['convoca_test_pll_idiomas'] );
		$GLOBALS['convoca_test_estilos_encolados'] = array();
		$GLOBALS['convoca_test_scripts_encolados'] = array();
	}

	/**
	 * ¿Está el callback enganchado a ese gancho?
	 *
	 * @param string $gancho   Nombre del gancho.
	 * @param string $callback Callback registrado.
	 * @return bool
	 */
	private function enganchado( string $gancho, string $callback ): bool {
		foreach ( $GLOBALS['convoca_test_acciones'][ $gancho ] ?? array() as $callbacks ) {
			if ( in_array( $callback, $callbacks, true ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Los assets se encolan en `wp_enqueue_scripts`, no en `wp_head`.
	 */
	public function test_los_assets_se_encolan_en_wp_enqueue_scripts(): void {
		$this->assertTrue(
			$this->enganchado( 'wp_enqueue_scripts', 'convoca_theme_lang_switcher_styles' ),
			'Los assets del selector deben encolarse en wp_enqueue_scripts'
		);
		$this->assertFalse(
			$this->enganchado( 'wp_head', 'convoca_theme_lang_switcher_styles' ),
			'No deben encolarse tarde, en wp_head'
		);
	}

	/**
	 * Con Polylang y dos idiomas, se encolan CSS y JS.
	 */
	public function test_polylang_encola_los_assets_del_selector(): void {
		$GLOBALS['convoca_test_idiomas']      = array();
		$GLOBALS['convoca_test_pll_idiomas'] = array(
			array(
				'slug'         => 'es',
				'name'         => 'Español',
				'url'          => 'https://example.com/',
				'current_lang' => true,
			),
			array(
				'slug'         => 'en',
				'name'         => 'English',
				'url'          => 'https://example.com/en/',
				'current_lang' => false,
			),
		);

		convoca_theme_lang_switcher_styles();

		$this->assertArrayHasKey( 'convoca-lang-switcher', $GLOBALS['convoca_test_estilos_encolados'], 'Falta el CSS del selector con Polylang' );
		$this->assertArrayHasKey( 'convoca-lang-switcher', $GLOBALS['convoca_test_scripts_encolados'], 'Falta el JS del selector con Polylang' );
	}

	/**
	 * Con WPML y dos idiomas, se siguen encolando.
	 */
	public function test_wpml_sigue_encolando_los_assets_del_selector(): void {
		convoca_theme_lang_switcher_styles();

		$this->assertArrayHasKey( 'convoca-lang-switcher', $GLOBALS['convoca_test_estilos_encolados'] );
		$this->assertArrayHasKey( 'convoca-lang-switcher', $GLOBALS['convoca_test_scripts_encolados'] );
	}
}
