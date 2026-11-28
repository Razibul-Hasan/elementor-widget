<?php
/**
 * Final call to action.
 *
 * @package BWE\ElementorWidget
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Included inside render(), not global.

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- url() returns safe output.
?>
<section class="sch-section sch-cta">
	<div class="sch-wrap">
		<div class="sch-cta__box" data-sch-reveal>
			<?php $this->head( $data, 'sch-head--center' ); ?>
			<div class="sch-actions">
				<?php $this->button( $data['button'], $data['button_url'], 'dark' ); ?>
				<?php $this->button( $data['button2'], $data['button2_url'], 'ghost' ); ?>
			</div>
			<p><?php echo esc_html( $data['note'] ); ?> <a href="<?php echo $this->url( $data['link_url'] ); ?>"><?php echo esc_html( $data['link'] ); ?> →</a></p>
			<small><?php echo esc_html( $data['fine'] ); ?></small>
		</div>
	</div>
</section>
