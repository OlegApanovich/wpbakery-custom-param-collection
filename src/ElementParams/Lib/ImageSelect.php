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
	 * Each option is an array with 'value', 'title' and 'image' keys.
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

			$options[] = [
				'value' => (string) $option['value'],
				'title' => isset( $option['title'] ) ? (string) $option['title'] : '',
				'image' => isset( $option['image'] ) ? (string) $option['image'] : '',
			];
		}

		return $options;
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
