<?php
/**
 * Video testimonials.
 *
 * @package BWE\ElementorWidget
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Included inside render(), not global.

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- icon() returns safe output.
?>
<section class="sch-section">
	<div class="sch-wrap sch-voices">
		<div class="sch-voices__intro">
			<?php $this->head( $data ); ?>
			<p class="sch-note">
				<?php echo esc_html( $data['note'] ); ?> <a href="<?php echo esc_url( $data['link_url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $data['link'] ); ?> ↗</a>
				<?php echo esc_html( $data['note2'] ); ?> <a href="<?php echo esc_url( $data['link2_url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $data['link2'] ); ?> ↗</a>
			</p>
		</div>
		<?php list( $slider_class, $slider_style, $slider_nav ) = $this->video_slider( $settings, count( $data['items'] ) ); ?>
		<?php if ( $slider_class ) : // One wrapper keeps the dots and arrows in the videos' column. ?>
		<div class="sch-voices__media">
		<?php endif; ?>
		<div class="sch-voices__list<?php echo $slider_class ? ' ' . esc_attr( $slider_class ) : ''; ?>"<?php echo $slider_style ? ' style="' . esc_attr( $slider_style ) . '"' : ''; ?>>
			<?php foreach ( $data['items'] as $item ) : ?>
				<?php $video = preg_replace( '/[^\w-]/', '', $item['video'] ); ?>
				<figure class="sch-video" data-sch-reveal>
					<a class="sch-video__play" href="https://www.youtube.com/shorts/<?php echo esc_attr( $video ); ?>" data-sch-video="<?php echo esc_attr( $video ); ?>" target="_blank" rel="noopener">
						<img src="https://i.ytimg.com/vi/<?php echo esc_attr( $video ); ?>/oar2.jpg" alt="<?php echo esc_attr( 'Client video testimonial: ' . $item['name'] ); ?>" loading="lazy">
						<span><?php echo $this->icon( 'play' ); ?></span>
					</a>
					<figcaption>
						<strong><?php echo esc_html( $item['name'] ); ?></strong>
						<span><a href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $item['company'] ); ?></a> · <?php echo esc_html( $item['project'] ); ?></span>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
		<?php if ( $slider_class ) : ?>
			<?php echo $slider_nav; ?>
		</div>
		<?php endif; ?>
	</div>
</section>
