<?php
/**
 * Section: Intro
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default">
	<div class="uk-container">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center uk-text-secondary"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<div class="uk-text-center uk-width-2-3@m uk-align-center uk-text-secondary font8 lh8 w500">
			<?php the_sub_field( 'text' ); ?>
		</div>

		<br>
	</div>

	<div class="uk-container uk-container-large" style="overflow: hidden;" id="stories">

		<div class="uk-slider-container-offset" uk-slider="finite: true">
			<br>
			<div class="uk-position-relative uk-visible-toggle" tabindex="-1">

				<div class="uk-slider-items uk-child-width-1-4@l uk-child-width-1-3@m uk-child-width-1-2@s uk-grid" uk-height-match="target: .uk-card-body">
					<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div>
						<div class="uk-card card-shadow">
							<div class="uk-grid-collapse" uk-grid>
								<div class="uk-width-1-1">
									<div class="uk-cover-container">
										<canvas width="290" height="290"></canvas>
										<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
									</div>
								</div>
								<div class="<?php dd_attr( 'css_class' ); ?>">
									<div class="uk-card-body">
										<?php if ( get_sub_field( 'heading' ) ) : ?><h3 style="word-break:keep-all;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
										<?php if ( get_sub_field( 'text' ) ) : ?><p class="font8 lh5 w500"><?php dd_text( 'text' ); ?></p><?php endif; ?>
									</div>
									<div class="uk-card-footer">
										<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php endwhile; ?>
					<?php while ( have_rows( 'cards_2' ) ) : the_row(); ?>
<div>
						<div class="uk-card card-shadow">
							<div class="uk-grid-collapse" uk-grid>
								<div class="uk-width-1-1">
									<div class="uk-cover-container">
										<canvas width="290" height="290"></canvas>
										<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
									</div>
								</div>
								<div class="<?php dd_attr( 'css_class' ); ?>">
									<div class="uk-card-body">
										<?php if ( get_sub_field( 'heading' ) ) : ?><h3 style="word-break:keep-all;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
										<?php if ( get_sub_field( 'text' ) ) : ?><p class="font8 lh5 w500"><?php dd_text( 'text' ); ?></p><?php endif; ?>
									</div>
									<div class="uk-card-footer">
										<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php endwhile; ?>
					<?php while ( have_rows( 'cards_3' ) ) : the_row(); ?>
<div>
						<div class="uk-card card-shadow">
							<div class="uk-grid-collapse" uk-grid>
								<div class="uk-width-1-1">
									<div class="uk-cover-container">
										<canvas width="290" height="290"></canvas>
										<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
									</div>
								</div>
								<div class="<?php dd_attr( 'css_class' ); ?>">
									<div class="uk-card-body">
										<?php if ( get_sub_field( 'heading' ) ) : ?><h3 style="word-break:keep-all;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
										<?php if ( get_sub_field( 'text' ) ) : ?><p class="font8 lh5 w500"><?php dd_text( 'text' ); ?></p><?php endif; ?>
									</div>
									<div class="uk-card-footer">
										<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php endwhile; ?>
					<?php while ( have_rows( 'cards_4' ) ) : the_row(); ?>
<div>
						<div class="uk-card card-shadow">
							<div class="uk-grid-collapse" uk-grid>
								<div class="uk-width-1-1">
									<div class="uk-cover-container">
										<canvas width="290" height="290"></canvas>
										<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
									</div>
								</div>
								<div class="<?php dd_attr( 'css_class' ); ?>">
									<div class="uk-card-body">
										<?php if ( get_sub_field( 'heading' ) ) : ?><h3 style="word-break:keep-all;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
										<?php if ( get_sub_field( 'text' ) ) : ?><p class="font8 lh5 w500"><?php dd_text( 'text' ); ?></p><?php endif; ?>
									</div>
									<div class="uk-card-footer">
										<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php endwhile; ?>
					<?php while ( have_rows( 'cards_5' ) ) : the_row(); ?>
<div>
						<div class="uk-card card-shadow">
							<div class="uk-grid-collapse" uk-grid>
								<div class="uk-width-1-1">
									<div class="uk-cover-container">
										<canvas width="290" height="290"></canvas>
										<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
									</div>
								</div>
								<div class="<?php dd_attr( 'css_class' ); ?>">
									<div class="uk-card-body">
										<?php if ( get_sub_field( 'heading' ) ) : ?><h3 style="word-break:keep-all;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
										<?php if ( get_sub_field( 'text' ) ) : ?><p class="font8 lh5 w500"><?php dd_text( 'text' ); ?></p><?php endif; ?>
									</div>
									<div class="uk-card-footer">
										<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php endwhile; ?>
					<?php while ( have_rows( 'cards_6' ) ) : the_row(); ?>
<div>
						<div class="uk-card card-shadow">
							<div class="uk-grid-collapse" uk-grid>
								<div class="uk-width-1-1">
									<div class="uk-cover-container">
										<canvas width="290" height="290"></canvas>
										<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
									</div>
								</div>
								<div class="<?php dd_attr( 'css_class' ); ?>">
									<div class="uk-card-body">
										<?php if ( get_sub_field( 'heading' ) ) : ?><h3 style="word-break:keep-all;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
										<?php if ( get_sub_field( 'text' ) ) : ?><p class="font8 lh5 w500"><?php dd_text( 'text' ); ?></p><?php endif; ?>
									</div>
									<div class="uk-card-footer">
										<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php endwhile; ?>
					<div>
						<div class="uk-card card-shadow">
							<div class="uk-grid-collapse" uk-grid>
								<div class="uk-width-1-1">
									<div class="uk-cover-container">
										<canvas width="290" height="290"></canvas>
										<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
									</div>
								</div>
								<div class="uk-width-1-1 uk-flex-first@s">
									<div class="uk-card-body">
										<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 style="word-break:keep-all;"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
										<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="font8 lh5 w500"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
									</div>
									<div class="uk-card-footer">
										<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="story-nav">
					<a href="<?php dd_url( 'link_url' ); ?>" class="uk-icon-button" uk-icon="arrow-left" uk-slider-item="previous" aria-label="Previous stories"></a>
					<ul class="uk-slider-nav uk-dotnav uk-flex-center"></ul>
					<a href="<?php dd_url( 'link_url_2' ); ?>" class="uk-icon-button" uk-icon="arrow-right" uk-slider-item="next" aria-label="Next stories"></a>
				</div>

			</div>
		</div>
	</div>
</div>
