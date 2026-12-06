<?php
/**
 * Los tres filtros del tema que tocan el HTML ya renderizado.
 *
 * El más serio: `convoca_theme_render_block` resuelve shortcodes dentro de bloques y lleva una guarda de reentrada. Sin
 * ella, un patrón que se contiene a sí mismo giraba hasta agotar `max_execution_time`: 500 y un worker ocupado dos
 * minutos al 100 %, que con el pool lleno tumbaba el sitio. Eso se prueba por efecto: la segunda entrada no vuelve a
 * resolver.
 *
 * @package Convoca\Theme\Tests
 */

namespace Convoca\Theme\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Filtros de renderizado.
 */
final class FiltrosRenderTest extends TestCase {

	/**
	 * Previos.
	 *
	 * @var array
	 */
	private array $previo = array();

	/**
	 * Prepara el caso.
	 */
	protected function setUp(): void {
		$this->previo = array(
			'shortcode' => $GLOBALS['convoca_test_shortcodes'] ?? null,
			'filtros'   => $GLOBALS['convoca_test_filtros'] ?? null,
		);

		// El tema registra sus filtros al cargarse: sin esto, la prueba no tiene nada que invocar. `require_once`
		// garantiza que se registran una sola vez en el proceso.
		if ( ! function_exists( 'convoca_theme_render_block' ) ) {
			require_once dirname( __DIR__, 2 ) . '/functions.php';
		}
	}

	/**
	 * Limpia.
	 */
	protected function tearDown(): void {
		unset( $GLOBALS['convoca_test_resoluciones'], $GLOBALS['convoca_test_reentrar'] );
		if ( null === $this->previo['shortcode'] ) {
			unset( $GLOBALS['convoca_test_shortcodes'] );
		} else {
			$GLOBALS['convoca_test_shortcodes'] = $this->previo['shortcode'];
		}
	}

	/**
	 * El filtro del enlace «leer más», que WordPress rellena con el título.
	 *
	 * @return callable
	 */
	private function filtro_leer_mas(): callable {
		foreach ( $GLOBALS['convoca_test_filtros']['render_block_core/read-more'] as $callback ) {
			return $callback;
		}
		$this->fail( 'el tema no registra el filtro de read-more' );
	}

	/**
	 * Un menú con la clase de apertura pero sin `>` detrás no se recorre desde el principio
	 * (theme#43: `strpos(...) + 1` con `false` daba 1).
	 */
	public function test_el_menu_cortado_se_devuelve_intacto(): void {
		$roto = '<nav class="wp-block-navigation__responsive-container-content';

		$salida = ( $GLOBALS['convoca_test_filtros']['render_block_core/navigation'][0] )( $roto, array() );

		$this->assertSame( $roto, $salida, 'sin cerrar la etiqueta no se toca nada' );
	}

	/**
	 * La fecha del evento se pinta en `datetime` como ISO 8601, no con el texto del meta (theme#44).
	 */
	public function test_la_fecha_del_evento_va_en_iso(): void {
		require_once dirname( __DIR__ ) . '/StubCoreEventMeta.php';

		$GLOBALS['convoca_test_event_meta'] = array(
			7 => array( '_convoca_event_start_date' => '2026-09-14 19:30' ),
		);
		$GLOBALS['convoca_test_singular']   = false;

		// Todos los callbacks, como hace WordPress, y el último que toque el bloque manda.
		$html = '<div class="wp-block-post-date">14 de septiembre</div>';
		foreach ( $GLOBALS['convoca_test_filtros']['render_block_core/post-date'] as $cb ) {
			$html = $cb( $html, array( 'context' => array( 'postId' => 7 ) ) );
		}

		$this->assertMatchesRegularExpression( '/datetime="\d{4}-\d{2}-\d{2}T\d{2}:\d{2}"/', $html, 'ISO 8601' );
	}

	/**
	 * Sin el enlace del tema, el contenido pasa intacto.
	 */
	public function test_leer_mas_ajeno_pasa_intacto(): void {
		$html = '<p>Hola</p>';

		$this->assertSame( $html, ( $this->filtro_leer_mas() )( $html, array() ) );
	}

	/**
	 * Con el enlace del tema, el texto es **solo** la etiqueta: WordPress añadía el título detrás.
	 */
	public function test_leer_mas_quita_el_titulo(): void {
		$bloque = '<a class="wp-block-read-more" href="/x">Más información : Excursión</a>';

		$salida = ( $this->filtro_leer_mas() )( $bloque, array( 'attrs' => array( 'content' => 'Ver la actividad' ) ) );

		$this->assertStringContainsString( 'Ver la actividad', $salida );
		$this->assertStringNotContainsString( 'Excursión', $salida, 'el título pegado detrás no pinta nada' );
	}

	/**
	 * Sin etiqueta configurada, una por defecto; y el HTML de la etiqueta no se cuela.
	 */
	public function test_leer_mas_etiqueta_por_defecto_y_escapada(): void {
		$bloque = '<a class="wp-block-read-more" href="/x">Lo que sea</a>';
		$sin    = ( $this->filtro_leer_mas() )( $bloque, array() );
		$malo   = ( $this->filtro_leer_mas() )( $bloque, array( 'attrs' => array( 'content' => '<script>x</script>' ) ) );

		$this->assertStringContainsString( 'More information', $sin );
		$this->assertStringNotContainsString( '<script>', $malo, 'la etiqueta se escapa' );
	}

	/**
	 * Una etiqueta con `$2` o `\1` no se interpreta como retroreferencia (theme#36).
	 */
	public function test_leer_mas_con_retroreferencia_no_corrompe(): void {
		$bloque = '<a class="wp-block-read-more" href="/x">Lo que sea</a>';

		$salida = ( $this->filtro_leer_mas() )( $bloque, array( 'attrs' => array( 'content' => 'Precio $2 y \\1' ) ) );

		$this->assertStringContainsString( 'Precio $2 y \\1', $salida );
		$this->assertSame( 1, substr_count( $salida, '</a>' ), 'un solo cierre de enlace' );
	}

	/**
	 * Un `content` que no es cadena no revienta: cae a la etiqueta por defecto.
	 */
	public function test_leer_mas_con_contenido_no_es_cadena(): void {
		$bloque = '<a class="wp-block-read-more" href="/x">Lo que sea</a>';

		$salida = ( $this->filtro_leer_mas() )( $bloque, array( 'attrs' => array( 'content' => array( 'x' ) ) ) );

		$this->assertStringContainsString( 'More information', $salida );
	}

	/**
	 * El handle de las redes se sanea: no puede romper el JSON del bloque ni el href (theme#37).
	 */
	public function test_el_handle_social_se_sanea(): void {
		add_filter(
			'convoca_social_links',
			static function () {
				return array( 'handle' => 'ana" onmouseover="x' );
			}
		);

		$html = convoca_theme_render_block(
			'<a href="https://www.instagram.com/{social_handle}">Instagram</a>',
			array( 'blockName' => 'core/paragraph' )
		);

		preg_match( '/href="([^"]*)"/', $html, $m );

		$this->assertSame( 'https://www.instagram.com/ana-onmouseover-x', $m[1] ?? '', 'el href no se rompe' );
		$this->assertStringNotContainsString( 'onmouseover=', $html, 'ni atributos inyectados' );
	}

	/**
	 * Los tokens de enlace no se quedan a la vista: o se sustituyen, o se retira el enlace (theme#47).
	 */
	public function test_los_tokens_de_enlace_no_quedan_a_la_vista(): void {
		$html = convoca_theme_render_block(
			'<div class="wp-block-button"><a class="wp-block-button__link" href="{membership_url}">Hazte socio</a></div>',
			array( 'blockName' => 'core/button' )
		);

		$this->assertStringNotContainsString( '{membership_url}', $html );
		$this->assertStringNotContainsString( 'href=""', $html );
	}

	/**
	 * Un bloque que no está en la lista pasa intacto, aunque lleve corchetes.
	 */
	public function test_bloque_ajeno_no_se_toca(): void {
		$html = '<p>[convoca_algo]</p>';

		$this->assertSame(
			$html,
			convoca_theme_render_block( $html, array( 'blockName' => 'core/paragraph' ) )
		);
	}

	/**
	 * Un bloque listado **sin** corchetes tampoco: no hay shortcode que resolver.
	 */
	public function test_bloque_listado_sin_shortcode(): void {
		$html = '<div>sin corchetes</div>';

		$this->assertSame(
			$html,
			convoca_theme_render_block( $html, array( 'blockName' => 'core/html' ) )
		);
	}

	/**
	 * Un bloque listado con corchetes resuelve sus shortcodes.
	 */
	public function test_bloque_listado_con_shortcode(): void {
		$GLOBALS['convoca_test_shortcodes'] = true;

		$salida = convoca_theme_render_block( '[convoca_algo]', array( 'blockName' => 'core/html' ) );

		$this->assertSame( 'RESUELTO', $salida );
	}

	/**
	 * La guarda de reentrada: si el shortcode vuelve a renderizar el mismo bloque, **no** se resuelve otra vez.
	 *
	 * Sin esta guarda la petición se quedaba girando hasta el 500.
	 */
	public function test_la_guarda_corta_la_reentrada(): void {
		$GLOBALS['convoca_test_shortcodes']   = true;
		$GLOBALS['convoca_test_reentrar']     = true;
		$GLOBALS['convoca_test_resoluciones'] = 0;

		$salida = convoca_theme_render_block( '[convoca_algo]', array( 'blockName' => 'core/block' ) );

		$this->assertSame( 'RESUELTO', $salida, 'la primera entrada resuelve' );
		$this->assertSame( 1, $GLOBALS['convoca_test_resoluciones'] ?? 0, 'la segunda entrada NO vuelve a resolver: la guarda aguanta' );
		unset( $GLOBALS['convoca_test_reentrar'], $GLOBALS['convoca_test_resoluciones'] );
	}

	/**
	 * La etiqueta del botón de modo oscuro se traduce.
	 */
	public function test_etiqueta_modo_oscuro(): void {
		$sin = '<button>Modo</button>';
		$con = '<button aria-label="Switch color mode">Modo</button>';

		$this->assertSame( $sin, convoca_theme_etiqueta_modo_oscuro( $sin ), 'sin la etiqueta no se toca nada' );
		$salida = convoca_theme_etiqueta_modo_oscuro( $con );

		$this->assertStringContainsString( 'aria-label="', $salida, 'la etiqueta sigue ahí' );
		// El arnés no traduce (`esc_attr__` devuelve la misma cadena), así que lo que se fija es el camino: la marca se
		// sustituye por la cadena **traducible**, no que el texto cambie hoy.
		$this->assertSame( $salida, convoca_theme_etiqueta_modo_oscuro( $salida ), 'pasar dos veces no estropea nada' );
	}
}
