<?php
/**
 * Fluent Forms se lee en modo oscuro (theme#54).
 *
 * El formulario conversacional mantiene su paleta clara por defecto: en `/contacto/` y
 * `/buzon-de-sugerencias/` era un bloque blanco con texto azul dentro de la página oscura.
 *
 * @package Convoca\Theme
 */

namespace Convoca\Theme\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Modo oscuro de los formularios de Fluent Forms.
 */
final class FluentFormsModoOscuroTest extends TestCase {

	/**
	 * Hoja del tema.
	 *
	 * @return string
	 */
	private function css(): string {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichero local del repo.
		return (string) file_get_contents( dirname( __DIR__, 2 ) . '/style.css' );
	}

	/**
	 * Los contenedores del formulario conversacional tienen variante oscura.
	 */
	public function test_el_conversacional_tiene_variante_oscura(): void {
		$css = $this->css();

		foreach ( array( '.ff_conversational_form', '.f-content', '.f-tagline', '.f-answer', '.f-footer' ) as $selector ) {
			$this->assertMatchesRegularExpression(
				'/\.dark-mode [^{]*' . preg_quote( $selector, '/' ) . '/',
				$css,
				"falta la variante oscura de {$selector}"
			);
		}
	}

	/**
	 * El skin conversacional MODERNO (`.vff-animate.q-form` + `.ff_conv_*`) también.
	 *
	 * Es otra familia de clases: sus reglas de `#54` no lo tocaban y el texto se quedaba con el
	 * `answer_color` azul del diseño sobre el fondo oscuro del tema (theme#55).
	 */
	public function test_el_skin_conversacional_moderno_tambien(): void {
		$css = $this->css();

		foreach ( array( '.vff-animate.q-form', '.ff_conv_content', '.ff_conv_question', '.ff_conv_answer', '.ff_conv_next', '.ff_conv_app' ) as $selector ) {
			$this->assertMatchesRegularExpression(
				'/\.dark-mode [^{]*' . preg_quote( $selector, '/' ) . '/',
				$css,
				"falta la variante oscura de {$selector}"
			);
		}

		// Los campos y las preguntas toman el texto del tema, no el color en línea del diseño.
		$this->assertMatchesRegularExpression(
			'/\.dark-mode \.vff-animate\.q-form input[^{]*\{[^}]*color: var\(--dark-text\)/s',
			$css,
			'los campos del skin conversacional no fuerzan el texto del tema'
		);
		$this->assertMatchesRegularExpression(
			'/\.dark-mode \.vff-animate\.q-form \.ff_conv_question[^{]*\{[^}]*color: var\(--dark-text\)/s',
			$css,
			'las preguntas del skin conversacional no fuerzan el texto del tema'
		);
	}

	/**
	 * Y la variante embebida clásica del plugin.
	 */
	public function test_la_variante_embebida_tambien(): void {
		$css = $this->css();

		$this->assertStringContainsString( '.dark-mode .fluentform', $css );
		$this->assertStringContainsString( '.dark-mode .fluentform .ff-el-form-control', $css );
	}

	/**
	 * Todo cuelga de `.dark-mode`: en claro no cambia nada.
	 */
	public function test_en_claro_no_cambia_nada(): void {
		$css    = $this->css();
		$bloque = substr( $css, (int) strpos( $css, 'FLUENT FORMS EN MODO OSCURO' ) );

		$this->assertNotSame( '', $bloque );
		$this->assertStringNotContainsString( "\n.ff_conversational_form {", $bloque, 'sin regla suelta en claro' );
		$this->assertStringNotContainsString( "\n.fluentform {", $bloque );
	}
}
