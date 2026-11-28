<?php
/**
 * Services grid.
 *
 * @package BWE\ElementorWidget
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Included inside render(), not global.

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- url() and icon() return safe output.
?>
<section class="sch-section" id="services">
	<div class="sch-wrap">
		<?php $this->head( $data, 'sch-head--split' ); ?>
		<div class="sch-bento">
			<?php foreach ( $data['items'] as $item ) : ?>
				<a class="sch-card sch-service" href="<?php echo $this->url( $item['url'] ); ?>" data-sch-reveal data-sch-glow>
					<span class="sch-badge-icon"><?php echo $this->icon( $item['icon'] ); ?></span>
					<span class="sch-tag"><?php echo esc_html( $item['tag'] ); ?></span>
					<h3><?php echo esc_html( $item['name'] ); ?></h3>
					<p><?php echo esc_html( $item['desc'] ); ?></p>
					<span class="sch-go"><?php echo $this->icon( 'arrow' ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
		<p class="sch-note"><?php echo esc_html( $data['note'] ); ?> <a href="<?php echo $this->url( $data['link_url'] ); ?>"><?php echo esc_html( $data['link'] ); ?> →</a></p>
	</div>
</section>
