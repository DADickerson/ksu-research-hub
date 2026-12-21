<?php 
/* Template Name: Homepage */ 

get_header(); ?>

<?php if(have_rows('slideshow')): ?>
<!-- Hero
================================================== -->
<div class="uk-position-relative uk-visible-toggle" tabindex="-1" uk-slideshow="ratio: 1920:960; min-height:750px; animation:fade; autoplay:true">

	<div class="uk-slideshow-items">
		<?php while(have_rows('slideshow')): the_row(); ?>
		<div>
			<img src="<?php echo get_sub_field('image')['url']; ?>" alt="<?php echo get_sub_field('image')['alt']; ?>" uk-cover>

			<div class="uk-position-cover slide-overlay"></div>

			<div class="uk-position-center uk-text-center uk-text-contrast">
				<div class="uk-container">
					<div uk-slideshow-parallax="scale: 1,1,0.8">
						<?php if(get_sub_field('title')): ?><h1 class="uk-text-primary uk-margin-small" uk-slideshow-parallax="x: 75,0,0"><?php echo get_sub_field('title'); ?></h1><?php endif; ?>
						<?php if(get_sub_field('teaser')): ?><p class="uk-text-large uk-width-2-3@m uk-align-center uk-margin-small" uk-slideshow-parallax="x: 200,0,0;"><?php echo get_sub_field('teaser'); ?></p><?php endif; ?>
						<?php if(get_sub_field('link')): ?><p uk-slideshow-parallax="x: 250,0,0;"><a href="<?php echo get_sub_field('link')['url']; ?>" class="uk-button uk-button-secondary" <?php if(strpos(get_sub_field('link')['url'], 'http') === false): echo 'uk-scroll'; endif; ?>><?php echo get_sub_field('link')['title']; ?></a></p><?php endif; ?>
					</div>
				</div>
			</div>
		</div>
		<?php endwhile; ?>
	</div>

	<div class="uk-position-bottom">
		<div class="uk-container">

			<div class="slide-box">
				<div class="uk-child-width-expand uk-grid-divider uk-grid-small" uk-grid uk-height-match="target: > div > div > .spacer">
					<?php $i=0; while(have_rows('slideshow')): the_row(); if($i>0): ?>
					<div>
						<div class="details">
							<div class="spacer uk-margin-small-bottom">
								<?php if(get_sub_field('title')): ?><h3 class="uk-margin-small"><a href="#" class="uk-link-reset" uk-slideshow-item="<?php echo $i; ?>"><?php echo get_sub_field('title'); ?></a></h3><?php endif; ?>
								<?php if(get_sub_field('text')): ?><p class="font7 lh4 uk-margin-remove uk-visible@m"><?php echo get_sub_field('text'); ?></p><?php endif; ?>
							</div>
							<a href="<?php echo get_sub_field('link')['url']; ?>" class="uk-button uk-button-primary uk-visible@m">Explore the KSU Impact</a>
							<a href="<?php echo get_sub_field('link')['url']; ?>" class="uk-button uk-button-primary uk-hidden@m">Learn More</a>
						</div>
					</div>
					<?php endif; $i++; endwhile; ?>
				</div>
			</div>

		</div>
	</div>
</div>
<?php endif; ?>


<!-- Section - Default
================================================== -->
<div class="uk-section uk-section-default">
	<div class="uk-container">
	
		<h2 class="uk-text-center uk-text-secondary"><?php echo get_field('intro')['title']; ?></h2>
		<div class="uk-text-center uk-width-2-3@m uk-align-center uk-text-secondary font8 lh8 w500">
			<?php echo get_field('intro')['text']; ?>
		</div>
		
		<br />
	</div>

	<?php
	$posts = get_posts( array( 'showposts' => -1, 'category__not_in' => array(3) ) );
	
	if($posts):
	?>
	<div class="uk-container uk-container-large" style="overflow: hidden;" id="stories">

		<div class="uk-slider-container-offset" uk-slider="finite: true">
			<br />
			<div class="uk-position-relative uk-visible-toggle" tabindex="-1">

				<div class="uk-slider-items uk-child-width-1-4@l uk-child-width-1-3@m uk-child-width-1-2@s uk-grid">
					
					<?php $i=1; foreach($posts as $post): ?>
					<div>
						<div class="uk-card card-shadow">
							<div class="uk-grid-collapse" uk-grid>
								<div class="uk-width-1-1">
									<div class="uk-cover-container">
										<canvas width="290" height="290"></canvas>
										<img src="<?php echo get_the_post_thumbnail_url($post->ID,'full'); ?>" alt="" uk-cover />
									</div>
								</div>
								<div class="uk-width-1-1 <?php if($i%2!=0): echo 'uk-flex-first@s'; endif; ?>">
									<div class="uk-card-body">
										<h3 style="word-break:keep-all;"><?php echo get_the_title($post->ID); ?></h3>
										<p class="font8 lh5 w500"><?php echo get_the_excerpt($post->ID); ?></p>
									</div>
									<div class="uk-card-footer">
										<a href="<?php echo get_permalink($post->ID); ?>" class="uk-button uk-button-primary">Learn More</a>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php $i++; endforeach; ?>
				</div>

				<ul class="uk-slider-nav uk-dotnav uk-flex-center" style="margin-top:50px;"></ul>

			</div>
		</div>
	</div>
	<?php endif; ?>
</div>


<?php get_footer(); ?>