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
	 * Option 'preview' falls back to the param level 'preview' attribute.
	 *
	 * @param array $settings
	 * @return array
	 */
	public function get_options( array $settings ): array {
		if ( ! is_array( $settings['options'] ) ) {
			return [];
		}

		$preview_default = filter_var( $settings['preview'], FILTER_VALIDATE_BOOLEAN );

		$options = [];
		foreach ( $settings['options'] as $option ) {
			if ( ! is_array( $option ) || ! isset( $option['value'] ) ) {
				continue;
			}

			$options[] = $this->normalize_option( $option, $preview_default );
		}

		return $options;
	}

	/**
	 * Normalize single option.
	 *
	 * @param array $option
	 * @param bool  $preview_default Param level 'preview' value, used when option doesn't set own one.
	 * @return array
	 */
	public function normalize_option( array $option, bool $preview_default ): array {
		return [
			'value'   => (string) $option['value'],
			'title'   => (string) ( $option['title'] ?? '' ),
			'image'   => (string) ( $option['image'] ?? '' ),
			'preview' => isset( $option['preview'] ) ? filter_var( $option['preview'], FILTER_VALIDATE_BOOLEAN ) : $preview_default,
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
