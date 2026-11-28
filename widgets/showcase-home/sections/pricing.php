<?php
/**
 * Pricing.
 *
 * @package BWE\ElementorWidget
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Included inside render(), not global.

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- url() and icon() return safe output.
?>
<section class="sch-section sch-section--tint" id="pricing">
	<div class="sch-wrap">
		<?php $this->head( $data, 'sch-head--center' ); ?>
		<div class="sch-grid3 sch-plans">
			<?php foreach ( $data['items'] as $plan ) : ?>
				<?php $popular = '' !== trim( $plan['badge'] ); ?>
				<article class="sch-plan<?php echo $popular ? ' sch-plan--hot' : ''; ?>" data-sch-reveal>
					<?php if ( $popular ) : ?>
						<span class="sch-plan__badge"><?php echo esc_html( $plan['badge'] ); ?></span>
					<?php endif; ?>
					<h3><?php echo esc_html( $plan['name'] ); ?></h3>
					<p class="sch-plan__price"><strong><?php echo esc_html( $plan['price'] ); ?></strong> <?php echo esc_html( $plan['unit'] ); ?></p>
					<p><?php echo esc_html( $plan['desc'] ); ?></p>
					<ul class="sch-checks">
						<?php foreach ( $this->lines( $plan['features'] ) as list( $feature ) ) : ?>
							<li><?php echo $this->icon( 'check' ); ?><?php echo esc_html( $feature ); ?></li>
						<?php endforeach; ?>
					</ul>
					<?php $this->button( $plan['button'], $plan['url'], $popular ? 'lime' : 'dark' ); ?>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="sch-start" data-sch-reveal>
			<h3><?php echo esc_html( $data['starting_title'] ); ?></h3>
			<ul>
				<?php foreach ( $this->lines( $data['starting'], 3 ) as list( $name, $price, $url ) ) : ?>
					<li><a href="<?php echo $this->url( $url ); ?>"><span><?php echo esc_html( $name ); ?></span> <strong><?php echo esc_html( $price ); ?></strong></a></li>
				<?php endforeach; ?>
			</ul>
			<p><?php echo esc_html( $data['starting_note'] ); ?> <a href="<?php echo $this->url( $data['link_url'] ); ?>"><?php echo esc_html( $data['link'] ); ?> →</a></p>
		</div>
		<div class="sch-cost" data-sch-reveal>
			<h3><?php echo esc_html( $data['cost_title'] ); ?></h3>
			<div>
				<?php foreach ( $this->lines( $data['cost'], 2 ) as list( $name, $text ) ) : ?>
					<p><strong><?php echo esc_html( $name ); ?></strong> <?php echo esc_html( $text ); ?></p>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
