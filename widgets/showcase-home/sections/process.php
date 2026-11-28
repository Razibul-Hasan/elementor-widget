<?php
/**
 * How it works.
 *
 * @package BWE\ElementorWidget
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Included inside render(), not global.
?>
<section class="sch-section sch-section--dark">
	<div class="sch-wrap">
		<?php $this->head( $data, 'sch-head--center' ); ?>
		<ol class="sch-steps">
			<?php foreach ( array_values( $data['items'] ) as $n => $step ) : ?>
				<li data-sch-reveal>
					<span><?php echo esc_html( sprintf( '%02d', $n + 1 ) ); ?></span>
					<h3><?php echo esc_html( $step['name'] ); ?></h3>
					<p><?php echo esc_html( $step['desc'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
