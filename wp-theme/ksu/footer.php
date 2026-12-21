<?php
/**
 * Site footer. Edit it under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! dd_hide( 'footer' ) ) :
	while ( have_rows( 'footer', 'option' ) ) :
		the_row();
		?>
<div class="footer uk-section uk-section-small uk-section-default">
	<div class="uk-container uk-container-large">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-auto@m uk-text-center">
				<a href="<?php dd_url( 'link_url' ); ?>" target="_blank" rel="noopener"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="200" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>
			</div>
			<div class="uk-width-expand@m uk-text-right@m uk-text-center">
				<ul class="uk-iconnav uk-flex-right@m uk-flex-center">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><a href="<?php dd_url( 'link_url' ); ?>" class="uk-icon-button" uk-icon="<?php dd_attr( 'uk_icon' ); ?>" target="_blank" rel="noopener" aria-label="<?php dd_attr( 'aria_label' ); ?>"></a></li>
					<?php endwhile; ?>
					<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<li><a href="<?php dd_url( 'link_url' ); ?>" class="uk-icon-button" uk-icon="<?php dd_attr( 'uk_icon' ); ?>" target="_blank" rel="noopener" aria-label="<?php dd_attr( 'aria_label' ); ?>"></a></li>
					<?php endwhile; ?>
					<?php while ( have_rows( 'items_3' ) ) : the_row(); ?><li><a href="<?php dd_url( 'link_url' ); ?>" class="uk-icon-button" uk-icon="icon: youtube" target="_blank" rel="noopener" aria-label="YouTube"></a></li><?php endwhile; ?>
				</ul>

				<p class="uk-margin-small">&copy; <span data-year><?php dd_text( 'text' ); ?></span> <?php dd_text( 'text_2' ); ?></p>

				<ul class="uk-subnav uk-subnav-divider uk-flex-right@m uk-flex-center uk-margin-small">
					<?php while ( have_rows( 'items_4' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" target="_blank" rel="noopener"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
				</ul>
			</div>
		</div>

	</div>
</div>


		<?php
	endwhile;
endif;
?>
<?php wp_footer(); ?>
</body>
</html>
