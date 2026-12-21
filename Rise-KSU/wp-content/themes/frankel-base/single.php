<?php get_header(); ?>


<!-- Hero
================================================== -->
<div class="uk-position-relative uk-visible-toggle" tabindex="-1" uk-slideshow="ratio: 1920:650; min-height:650px;">
	
	<div class="uk-slideshow-items">
		<div>
			<img src="<?php echo get_field('hero')['image']['url']; ?>" alt="<?php echo get_field('hero')['image']['alt']; ?>" uk-cover>
			
			<div class="uk-position-cover slide-overlay"></div>
			<div class="uk-position-center uk-text-contrast uk-text-center" style="width:100%; padding:75px 0;">
				<div class="uk-container uk-container-xsmall uk-position-relative">
					<h1 class="uk-text-primary font25 uk-margin-small"><?php the_title(); ?></h1>
					<div class="font15 lh3 uk-margin-small-top" style="font-weight:400;"><?php echo get_field('hero')['teaser']; ?></div>
				</div>
			</div>
		</div>
	</div>
</div>


<!-- Section - Default
================================================== -->
<div class="uk-section uk-section-default font8 lh8" style="padding-bottom:0;">
	<div class="uk-container uk-container-xsmall">

		<?php the_content(); // Dynamic Content ?>

		<?php edit_post_link(); ?>

	</div><!-- container -->
</div>


<?php
// Get the current post ID
$current_post_id = get_the_ID();

// Define your query arguments
$args = array(
	'post_type' => 'post',  // Assuming you're working with regular posts
	'posts_per_page' => 2,  // Number of related posts to show
	'post__not_in' => array($current_post_id),  // Exclude the current post
	'orderby' => 'rand',    // Random order (you can change this logic)
);

// The custom query for related posts
$related_posts = new WP_Query($args);

if ($related_posts->have_posts()) : ?>
	<!-- Section - Default -->
	<div class="uk-section uk-section-small uk-section-default">
		<div class="uk-container uk-container-xsmall">
			<div class="uk-child-width-1-2@m uk-grid-large" uk-grid>
				<?php while ($related_posts->have_posts()) : $related_posts->the_post(); ?>
					<div>
						<div class="uk-cover-container uk-margin">
							<canvas width="300" height="300"></canvas>
							<?php if (has_post_thumbnail()) : ?>
								<?php the_post_thumbnail('medium', array('uk-cover' => '')); ?>
							<?php endif; ?>
							<a href="<?php the_permalink(); ?>" class="uk-position-cover"></a>
						</div>

						<div class="uk-grid-small uk-flex-middle" uk-grid>
							<div class="uk-width-expand">
								<h3 class="w700">Related Topic</h3>
							</div>
							<div class="uk-width-auto">
								<a href="<?php the_permalink(); ?>" class="uk-text-link">
									<span class="uk-icon-button" uk-icon="arrow-right"></span> Read More
								</a>
							</div>
						</div>

						<p class="uk-width-3-4">
							<a href="<?php the_permalink(); ?>" class="uk-link-reset"><?php the_title(); ?></a>
						</p>
					</div>
				<?php endwhile; ?>
			</div>
		</div>
	</div>
<?php
endif;

// Reset post data
wp_reset_postdata();
?>

<?php get_footer(); ?>