<?php
/**
 * Section: Hero
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="home-hero uk-position-relative uk-visible-toggle" tabindex="-1" uk-slideshow="ratio: 1920:960; min-height: 750; animation: fade; autoplay: true; autoplay-interval: 7000">

	<div class="uk-slideshow-items">
		<div>
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
			<div class="uk-position-cover slide-overlay"></div>
			<div class="uk-position-center uk-text-center uk-text-contrast slide-content">
				<div class="uk-container">
					<div uk-slideshow-parallax="scale: 1,1,0.8">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-primary uk-margin-small" uk-slideshow-parallax="x: 75,0,0"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
						<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large uk-width-2-3@m uk-align-center uk-margin-small" uk-slideshow-parallax="x: 200,0,0;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
						<p uk-slideshow-parallax="x: 250,0,0;"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary" uk-scroll><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
					</div>
				</div>
			</div>
		</div>
		<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
			<div class="uk-position-cover slide-overlay"></div>
			<div class="uk-position-center uk-text-center uk-text-contrast slide-content">
				<div class="uk-container">
					<div uk-slideshow-parallax="scale: 1,1,0.8">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-primary uk-margin-small" uk-slideshow-parallax="x: 75,0,0"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
						<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large uk-width-2-3@m uk-align-center uk-margin-small" uk-slideshow-parallax="x: 200,0,0;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
						<p uk-slideshow-parallax="x: 250,0,0;"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
					</div>
				</div>
			</div>
		</div>
		<?php endwhile; ?>
	</div>

	<div class="uk-position-bottom slide-box-wrap">
		<div class="uk-container">
			<div class="slide-box">
				<div class="uk-child-width-expand uk-grid-divider uk-grid-small" uk-grid uk-height-match="target: > div > div > .spacer">
					<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div>
						<div class="details">
							<div class="spacer uk-margin-small-bottom">
								<h3 class="uk-margin-small"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-link-reset" uk-slideshow-item="<?php dd_attr( 'uk_slideshow_item' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h3>
								<?php if ( get_sub_field( 'text' ) ) : ?><p class="font7 lh4 uk-margin-remove uk-visible@m"><?php dd_text( 'text' ); ?></p><?php endif; ?>
							</div>
							<?php while ( have_rows( 'sub_buttons' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="<?php dd_attr( 'css_class' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
							<?php endwhile; ?>
						</div>
					</div>
					<?php endwhile; ?>
					<div>
						<div class="details">
							<div class="spacer uk-margin-small-bottom">
								<h3 class="uk-margin-small"><?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-link-reset" uk-slideshow-item="3"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></h3>
								<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="font7 lh4 uk-margin-remove uk-visible@m"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
							</div>
							<?php while ( have_rows( 'buttons' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="<?php dd_attr( 'css_class' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
							<?php endwhile; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
