<?php
/**
 * 404 page.
 *
 * @package afa
 */

get_header();
?>
<main id="main" class="afa-main">
	<div class="afa-wrap">
		<?php echo afa_empty_state( 'lost', array( 'tag' => 'h1' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
</main>
<?php
get_footer();
