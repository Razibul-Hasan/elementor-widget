<?php
/**
 * Plugins.
 *
 * @package BWE\ElementorWidget
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Included inside render(), not global.

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- url() and icon() return safe output.
?>
<section class="sch-section sch-section--tint" id="work">
	<div class="sch-wrap">
		<?php $this->head( $data, 'sch-head--split' ); ?>
		<div class="sch-grid3">
			<?php foreach ( $data['items'] as $item ) : ?>
				<?php $art = in_array( $item['art'], array( 'reels', 'boxes', 'migrate' ), true ) ? $item['art'] : 'reels'; ?>
				<article class="sch-product" data-sch-reveal>
					<div class="sch-art sch-art--<?php echo esc_attr( $art ); ?>" aria-hidden="true">
						<?php if ( 'reels' === $art ) : ?>
							<i></i><i><?php echo $this->icon( 'play' ); ?></i><i></i>
						<?php elseif ( 'boxes' === $art ) : ?>
							<i></i><i></i><i></i><i></i><span>−15%</span>
						<?php else : ?>
							<em>old-host.com</em><u></u><em>new-host.com</em><span>✓ 0 downtime</span>
						<?php endif; ?>
					</div>
					<div class="sch-product__body">
						<span class="sch-tag"><?php echo esc_html( $item['badge'] ); ?></span>
						<h3><?php echo esc_html( $item['name'] ); ?></h3>
						<p><?php echo esc_html( $item['desc'] ); ?></p>
						<p class="sch-product__label"><?php echo esc_html( $item['demos_label'] ); ?></p>
						<ul class="sch-links">
							<?php foreach ( $this->lines( $item['demos'], 2 ) as list( $text, $url ) ) : ?>
								<li><a href="<?php echo $this->url( $url ); ?>"><?php echo esc_html( $text ); ?></a></li>
							<?php endforeach; ?>
						</ul>
						<?php $this->button( $item['button'], $item['url'], 'dark' ); ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="sch-note sch-note--center"><?php echo esc_html( $data['note'] ); ?> <a href="<?php echo $this->url( $data['link_url'] ); ?>"><?php echo esc_html( $data['link'] ); ?> →</a></p>
	</div>
</section>
