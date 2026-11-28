<?php
/**
 * Why us.
 *
 * @package BWE\ElementorWidget
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Included inside render(), not global.

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- icon() returns safe output.
?>
<section class="sch-section sch-section--dark">
	<div class="sch-wrap">
		<?php $this->head( $data, 'sch-head--split' ); ?>
		<div class="sch-grid3">
			<?php foreach ( $data['items'] as $item ) : ?>
				<article class="sch-why" data-sch-reveal data-sch-glow>
					<span class="sch-badge-icon"><?php echo $this->icon( $item['icon'] ); ?></span>
					<h3><?php echo esc_html( $item['name'] ); ?></h3>
					<p><?php echo esc_html( $item['desc'] ); ?></p>
					<strong><?php echo esc_html( $item['stat'] ); ?></strong>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="sch-bar" data-sch-reveal>
			<p><?php echo esc_html( $data['note'] ); ?></p>
			<?php $this->button( $data['link'], $data['link_url'] ); ?>
		</div>
	</div>
</section>
