<?php
/**
 * Who we build for.
 *
 * @package BWE\ElementorWidget
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Included inside render(), not global.

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- url() and icon() return safe output.
?>
<section class="sch-section">
	<div class="sch-wrap">
		<?php $this->head( $data, 'sch-head--split' ); ?>
		<div class="sch-grid3">
			<?php foreach ( $data['items'] as $item ) : ?>
				<a class="sch-who" href="<?php echo $this->url( $item['url'] ); ?>" data-sch-reveal>
					<span class="sch-badge-icon"><?php echo $this->icon( $item['icon'] ); ?></span>
					<h3><?php echo esc_html( $item['name'] ); ?></h3>
					<p><?php echo esc_html( $item['desc'] ); ?></p>
					<span class="sch-who__tag"><?php echo esc_html( $item['tag'] ); ?> →</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
