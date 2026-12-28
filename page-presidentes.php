<?php
/**
 * Template: Presidentes
 * Mesmo padrão de cards da Diretoria
 */
get_header();
?>
<section class="page-hero">
	<div class="container">
		<nav class="breadcrumb" aria-label="Você está aqui"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span class="sep">/</span><a href="<?php echo esc_url(home_url('/a-academia/')); ?>">A Academia</a><span class="sep">/</span><span>Presidentes</span></nav>
		<div class="page-hero-grid">
			<div class="presidentes-hero-copy">
				<p class="eyebrow">Presidentes</p>
				<h1>Uma linhagem <em>de dedicação.</em></h1>
				<p class="page-lede">Desde 2000, a presidência da Academia acompanha a cidade e sustenta uma casa feita de memória, palavra e encontros.</p>
			</div>
		</div>
	</div>
</section>

<section class="section" id="presidentes">
	<div class="container">
		<?php
		$presidentes = new WP_Query([
			'post_type'      => 'presidentes',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		]);
		?>
		<div class="directors-grid reveal">
			<?php if ($presidentes->have_posts()): while ($presidentes->have_posts()): $presidentes->the_post();
				$role    = get_post_meta(get_the_ID(), '_ail_role', true) ?: 'Presidente';
				$periods = get_post_meta(get_the_ID(), '_ail_periods', true) ?: '';
				$current = get_post_meta(get_the_ID(), '_ail_current', true);
				$thumb   = get_the_post_thumbnail_url(get_the_ID(), 'full') ?: '';
				$role    = str_replace(['PRESIDENTE', 'PRESIDENTA'], ['Presidente', 'Presidenta'], $role);
			?>
			<article class="director-card">
				<div class="director-photo" role="img" aria-label="Espaço reservado para foto de <?php echo esc_attr(get_the_title()); ?>">
					<?php if ($thumb): ?>
						<img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
					<?php else: ?>
						<svg class="person-silhouette director-silhouette" viewBox="0 0 120 120" fill="none" aria-hidden="true"><circle cx="60" cy="39" r="19" fill="currentColor"/><path d="M18 111c0-22.6 18.8-41 42-41s42 18.4 42 41v9H18v-9Z" fill="currentColor"/></svg>
					<?php endif; ?>
				</div>
				<div class="director-info">
					<span class="director-role"><?php echo esc_html($role); ?><?php echo $current ? ' · Em exercício' : ''; ?></span>
					<h3 class="director-name"><?php the_title(); ?></h3>
					<?php if ($periods): ?>
						<p class="director-periods"><?php echo nl2br(esc_html($periods)); ?></p>
					<?php endif; ?>
				</div>
			</article>
			<?php endwhile; wp_reset_postdata(); endif; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="statute-card reveal">
			<div>
				<p class="eyebrow eyebrow-light">Continue</p>
				<h2>Quem conduz hoje.</h2>
				<p>Conheça a diretoria em exercício e o estatuto que organiza a Academia.</p>
			</div>
			<div class="statute-actions">
				<a class="btn btn-gold" href="<?php echo esc_url(home_url('/diretoria/')); ?>">Ver diretoria <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
				<a class="btn btn-ghost" href="<?php echo esc_url(home_url('/estatuto/')); ?>">Ler o estatuto <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
