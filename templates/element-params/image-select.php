<?php
/**
 * Custom element param template for an image select param.
 *
 * @see https://kb.wpbakery.com/docs/developers-how-tos/create-new-param-type
 *
 * @var mixed $value
 * @var array $settings
 * @var WpbCustomParamCollection\ElementParams\Lib\ImageSelect $_this
 */

defined( 'ABSPATH' ) || exit;

$current_value = $_this->get_value( $settings, $value );
$show_title    = filter_var( $settings['show_title'], FILTER_VALIDATE_BOOLEAN );
?>

<div class="wcp-image-select">
	<input
			type="hidden"
			class="wcp-image-select-input <?php echo esc_attr( $_this->get_param_classes( $settings ) ); ?>"
			name="<?php echo esc_attr( $settings['param_name'] ); ?>"
			value="<?php echo esc_attr( $current_value ); ?>"
	>
	<ul class="wcp-image-select-list">
		<?php foreach ( $_this->get_options( $settings ) as $option ) : ?>
			<li
					class="wcp-image-select-item<?php echo $option['value'] === $current_value ? ' wcp-active' : ''; ?><?php echo $show_title ? ' wcp-with-title' : ''; ?>"
					data-value="<?php echo esc_attr( $option['value'] ); ?>"
					<?php if ( $option['preview'] ) : ?>
						data-preview="<?php echo esc_url( $option['preview'] ); ?>"
					<?php else : ?>
						title="<?php echo esc_attr( $option['title'] ); ?>"
					<?php endif; ?>
			>
				<?php if ( $option['image'] ) : ?>
					<img src="<?php echo esc_url( $option['image'] ); ?>" alt="<?php echo esc_attr( $option['title'] ); ?>">
				<?php endif; ?>
				<?php if ( $show_title && $option['title'] ) : ?>
					<h4><?php echo esc_html( $option['title'] ); ?></h4>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
