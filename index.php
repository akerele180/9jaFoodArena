<?php get_header(); ?>
<section class="afa-section">
	<div class="afa-container">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				the_title( '<h2>', '</h2>' );
				the_content();
			endwhile;
		endif;
		?>
	</div>
</section>
<?php get_footer(); ?>