<?php
/**
 * Section: Hero 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="story-hero uk-position-relative uk-visible-toggle" tabindex="-1" uk-slideshow="ratio: 1920:650; min-height: 650;">
	<div class="uk-slideshow-items">
		<div>
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
			<div class="uk-position-cover slide-overlay"></div>
			<div class="uk-position-center uk-text-contrast uk-text-center" style="width:100%; padding:75px 0;">
				<div class="uk-container uk-container-xsmall uk-position-relative">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-primary font25 uk-margin-small"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
					<div class="font15 lh3 uk-margin-small-top" style="font-weight:400;"><?php dd_text( 'text' ); ?></div>
				</div>
			</div>
		</div>
	</div>
</div>
