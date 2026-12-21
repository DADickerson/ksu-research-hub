<?php
/**
 * Section: Content 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default font8 lh8 story-body" style="padding-bottom:0;">
	<div class="uk-container uk-container-xsmall">

		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-lead"><?php dd_text( 'text' ); ?></p><?php endif; ?>

		<?php the_sub_field( 'text_2' ); ?>

		<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="uk-width-1-1 uk-margin"><?php endif; ?>

		<?php the_sub_field( 'text_3' ); ?>

		<blockquote>
			<?php the_sub_field( 'text_4' ); ?>
			<cite><?php dd_text( 'name' ); ?></cite>
		</blockquote>

		<?php the_sub_field( 'text_5' ); ?>
		<p><a href="<?php dd_url( 'link_url' ); ?>" class="uk-text-link"><span class="uk-icon-button" uk-icon="arrow-left"></span> <?php dd_text( 'text_6' ); ?></a></p>
	</div>
</div>
