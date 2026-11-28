<?php
/**
 * WordPress and Shopify panels.
 *
 * @package BWE\ElementorWidget
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Included inside render(), not global.

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- url() returns safe output.
?>
<section class="sch-section sch-section--tint">
	<div class="sch-wrap">
		<?php $this->head( $data, 'sch-head--center' ); ?>
		<?php foreach ( array_values( $data['items'] ) as $n => $item ) : ?>
			<article class="sch-expert sch-expert--<?php echo (int) ( $n % 2 ); ?>" data-sch-reveal>
				<figure class="sch-expert__media"><img src="<?php echo $this->url( $item['image'] ); ?>" alt="<?php echo esc_attr( $item['image_alt'] ); ?>" width="1024" height="768" loading="lazy"></figure>
				<div class="sch-expert__body">
					<span class="sch-tag"><?php echo esc_html( $item['tag'] ); ?></span>
					<h3><a href="<?php echo $this->url( $item['url'] ); ?>"><?php echo esc_html( $item['name'] ); ?></a></h3>
					<p><?php echo esc_html( $item['desc'] ); ?></p>
					<ul class="sch-links">
						<?php foreach ( $this->lines( $item['links'], 2 ) as list( $text, $url ) ) : ?>
							<li><a href="<?php echo $this->url( $url ); ?>"><?php echo esc_html( $text ); ?></a></li>
						<?php endforeach; ?>
					</ul>
					<div class="sch-expert__foot">
						<p class="sch-from"><?php echo esc_html( $item['price_label'] ); ?> <strong><?php echo esc_html( $item['price'] ); ?></strong></p>
						<?php $this->button( $item['button'], $item['button_url'], 0 === $n % 2 ? 'dark' : 'lime' ); ?>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
