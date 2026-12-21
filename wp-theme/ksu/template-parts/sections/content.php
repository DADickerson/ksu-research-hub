<?php
/**
 * Section: Content
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-default uk-text-center">
	<div class="uk-container uk-container-small">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-secondary"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
		<?php the_sub_field( 'text' ); ?>
	</div>
</div>
