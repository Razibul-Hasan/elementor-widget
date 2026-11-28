<?php
/**
 * About.
 *
 * @package BWE\ElementorWidget
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Included inside render(), not global.

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- rich() and icon() return safe output.
?>
<section class="sch-section">
	<div class="sch-wrap sch-about">
		<div>
			<?php $this->head( $data ); ?>
			<div class="sch-prose" data-sch-reveal><?php echo $this->rich( $data['body'] ); ?></div>
		</div>
		<aside class="sch-about__card" data-sch-reveal>
			<h3><?php echo esc_html( $data['list_title'] ); ?></h3>
			<ul class="sch-checks">
				<?php foreach ( $this->lines( $data['list'] ) as list( $line ) ) : ?>
					<li><?php echo $this->icon( 'check' ); ?><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul>
			<?php $this->button( $data['button'], $data['button_url'], 'dark' ); ?>
		</aside>
	</div>
</section>
