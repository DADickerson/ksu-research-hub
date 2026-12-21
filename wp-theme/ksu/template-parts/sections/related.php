<?php
/**
 * Section: Related
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-small uk-section-default">
	<div class="uk-container uk-container-xsmall">
		<div class="uk-child-width-1-2@m uk-grid-large" uk-grid>
				<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
					<div class="uk-cover-container uk-margin">
						<canvas width="300" height="300"></canvas>
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
						<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="<?php dd_attr( 'aria_label' ); ?>"></a>
					</div>

					<div class="uk-grid-small uk-flex-middle" uk-grid>
						<div class="uk-width-expand">
							<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="w700"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
						</div>
						<div class="uk-width-auto">
							<a href="<?php dd_url( 'link_url_2' ); ?>" class="uk-text-link">
								<span class="uk-icon-button" uk-icon="arrow-right"></span> <?php dd_text( 'text' ); ?>
							</a>
						</div>
					</div>

					<p class="uk-width-3-4@s">
						<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
					</p>
				</div>
				<?php endwhile; ?>
		</div>
	</div>
</div>
