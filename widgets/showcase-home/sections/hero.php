<?php
/**
 * Hero.
 *
 * @package BWE\ElementorWidget
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Included inside render(), not global.

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- url() and icon() return safe output.
?>
<section class="sch-hero">
	<div class="sch-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
	<div class="sch-wrap sch-hero__grid">
		<div class="sch-hero__copy">
			<p class="sch-pill"><span></span><?php echo esc_html( $data['badge'] ); ?></p>
			<h1 class="sch-h1"><?php echo esc_html( $data['title'] ); ?> <em><?php echo esc_html( $data['highlight'] ); ?></em></h1>
			<p class="sch-hero__text"><?php echo esc_html( $data['text'] ); ?></p>
			<div class="sch-actions">
				<?php $this->button( $data['button'], $data['button_url'] ); ?>
				<?php $this->button( $data['button2'], $data['button2_url'], 'ghost' ); ?>
			</div>
		</div>
		<div class="sch-hero__stage" data-sch-tilt>
			<figure class="sch-shot sch-shot--a"><img src="<?php echo $this->url( $data['image'] ); ?>" alt="<?php echo esc_attr( $data['image_alt'] ); ?>" width="1024" height="768" fetchpriority="high"></figure>
			<figure class="sch-shot sch-shot--b"><img src="<?php echo $this->url( $data['image2'] ); ?>" alt="<?php echo esc_attr( $data['image2_alt'] ); ?>" width="1024" height="768"></figure>
			<?php foreach ( array( 'chip', 'chip2', 'chip3' ) as $n => $chip ) : ?>
				<span class="sch-chip sch-chip--<?php echo (int) $n; ?>"><i><?php echo $this->icon( 'check' ); ?></i><?php echo esc_html( $data[ $chip ] ); ?></span>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="sch-ticker" aria-hidden="true">
		<div class="sch-ticker__track">
			<?php for ( $copy = 0; $copy < 2; $copy++ ) : ?>
				<ul>
					<?php foreach ( $this->lines( $data['ticker'] ) as list( $word ) ) : ?>
						<li><?php echo esc_html( $word ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endfor; ?>
		</div>
	</div>
</section>
