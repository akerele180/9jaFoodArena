<?php
/**
 * Blog and fallback template.
 *
 * @package afa
 */

get_header();
?>
<main id="main" class="afa-main">
	<div class="afa-wrap afa-wrap--narrow">
		<header class="afa-pagehead">
			<h1><?php echo is_home() && ! is_front_page() ? esc_html( single_post_title( '', false ) ) : esc_html__( 'News', 'afa' ); ?></h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="afa-posts">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'afa-post' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="afa-post__img" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a>
						<?php endif; ?>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="afa-post__meta"><?php echo esc_html( get_the_date() ); ?></p>
						<div class="afa-content"><?php the_excerpt(); ?></div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing here yet. Check back soon.', 'afa' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
