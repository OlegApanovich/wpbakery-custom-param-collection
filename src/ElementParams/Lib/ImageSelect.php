<?php
/**
 * Custom param 'Image Select' for wpbakery element.
 *
 * @see https://github.com/OlegApanovich/wpbakery-custom-param-collection?tab=readme-ov-file#7-image-select
 */

namespace WpbCustomParamCollection\ElementParams\Lib;

use WpbCustomParamCollection\ElementParams\ElementParamsAbstract;

/**
 * ImageSelect class.
 */
class ImageSelect extends ElementParamsAbstract {
	/**
	 * Get normalized list of options.
	 * Each option is an array with 'value', 'title', 'image' and 'preview' keys.
	 *
	 * @param array $settings
	 * @return array
	 */
	public function get_options( array $settings ): array {
		if ( ! is_array( $settings['options'] ) ) {
			return [];
		}

		$options = [];
		foreach ( $settings['options'] as $option ) {
			if ( ! is_array( $option ) || ! isset( $option['value'] ) ) {
				continue;
			}

			$options[] = $this->normalize_option( $option );
		}

		return $options;
	}

	/**
	 * Normalize single option.
	 * Its 'preview' key is URL of image (e.g. animated) shown on hover, empty for no preview.
	 *
	 * @param array $option
	 * @return array
	 */
	public function normalize_option( array $option ): array {
		return [
			'value'   => (string) $option['value'],
			'title'   => (string) ( $option['title'] ?? '' ),
			'image'   => (string) ( $option['image'] ?? '' ),
			'preview' => is_string( $option['preview'] ?? null ) ? $option['preview'] : '',
		];
	}

	/**
	 * Get current param value, fallback to 'default' when value is empty.
	 *
	 * @param array $settings
	 * @param mixed $value
	 * @return string
	 */
	public function get_value( array $settings, $value ): string {
		if ( null !== $value && '' !== $value ) {
			return (string) $value;
		}

		return (string) $settings['default'];
	}
}
