<?php
/**
 * Template padrão para páginas internas
 */
get_header();
?>
<section class="page-hero">
	<div class="container">
		<nav class="breadcrumb" aria-label="Você está aqui"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span class="sep">/</span><span><?php the_title(); ?></span></nav>
		<div class="page-hero-grid">
			<div>
				<p class="eyebrow"><?php the_title(); ?></p>
				<h1><?php the_title(); ?></h1>
			</div>
			<p class="page-lede"><?php the_field('page_lede') ?: get_the_excerpt(); ?></p>
		</div>
	</div>
</section>

<?php if (have_posts()): while (have_posts()): the_post(); ?>
	<?php the_content(); ?>
<?php endwhile; endif; ?>

<?php get_footer(); ?>
