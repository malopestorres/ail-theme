<?php
/**
 * Template principal (index.php) - fallback para qualquer tipo de página
 */
get_header();
?>
<main id="main">
	<?php if (have_posts()): while (have_posts()): the_post(); ?>
		<article class="post-page" id="post-<?php the_ID(); ?>">
			<?php the_content(); ?>
		</article>
	<?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
