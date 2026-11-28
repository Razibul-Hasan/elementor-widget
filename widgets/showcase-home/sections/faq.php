<?php
/**
 * Questions and answers.
 *
 * @package BWE\ElementorWidget
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Included inside render(), not global.

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- rich() returns safe output.
?>
<section class="sch-section sch-section--tint" id="faq">
	<div class="sch-wrap sch-faq">
		<div class="sch-faq__intro">
			<?php $this->head( $data ); ?>
			<?php $this->button( $data['button'], $data['button_url'], 'dark' ); ?>
		</div>
		<div class="sch-faq__list">
			<?php foreach ( array_values( $data['items'] ) as $n => $item ) : ?>
				<details<?php echo 0 === $n ? ' open' : ''; ?>>
					<summary><span><?php echo esc_html( $item['question'] ); ?></span><i aria-hidden="true"></i></summary>
					<div class="sch-prose"><?php echo $this->rich( $item['answer'] ); ?></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
