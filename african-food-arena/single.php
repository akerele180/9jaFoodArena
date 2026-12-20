<?php
/**
 * Single post.
 *
 * @package afa
 */

get_header();
?>
<main id="main" class="afa-main">
	<div class="afa-wrap afa-wrap--narrow">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<header class="afa-pagehead">
					<h1><?php the_title(); ?></h1>
					<p class="afa-post__meta"><?php echo esc_html( get_the_date() ); ?></p>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="afa-post__hero"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>
				<div class="afa-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
