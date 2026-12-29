<?php
/**
 * Template: Diretoria
 * 100% fiel ao diretoria.html do protótipo
 */
get_header();
?>
<section class="page-hero">
	<div class="container">
		<nav class="breadcrumb" aria-label="Você está aqui"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span class="sep">/</span><a href="<?php echo esc_url(home_url('/a-academia/')); ?>">A Academia</a><span class="sep">/</span><span>Diretoria</span></nav>
		<div class="page-hero-grid">
			<div class="diretoria-hero-copy">
				<p class="eyebrow">Diretoria</p>
				<h1>Quem conduz <em>a Academia.</em></h1>
				<p class="page-lede">A gestão 2026–2027 reúne seis acadêmicos à frente das decisões, dos encontros e da vida cotidiana da instituição.</p>
			</div>
		</div>
	</div>
</section>

<section class="section" id="diretoria">
	<div class="container">
		<div class="directors-head reveal">
			<div>
				<p class="eyebrow">Composição</p>
				<h2>A diretoria em exercício.</h2>
			</div>
			<span class="period-badge">Gestão 2026–2027</span>
		</div>
		<div class="directors-grid reveal">
			<?php
			$diretores = new WP_Query([
				'post_type'      => 'diretoria',
				'posts_per_page' => -1,
				'orderby'        => 'menu_order',
				'order'          => 'ASC',
			]);
			if ($diretores->have_posts()):
				while ($diretores->have_posts()): $diretores->the_post();
					$role     = get_post_meta(get_the_ID(), '_ail_role', true) ?: '';
					$thumb_id = get_post_thumbnail_id(get_the_ID());
					$thumb    = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'full') : '';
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
					<span class="director-role"><?php echo esc_html($role); ?></span>
					<h3 class="director-name"><?php the_title(); ?></h3>
				</div>
			</article>
			<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="statute-card reveal">
			<div>
				<p class="eyebrow eyebrow-light">Continue</p>
				<h2>Uma linhagem de presidentes.</h2>
				<p>Conheça quem presidiu a Academia desde a fundação e os marcos de cada gestão.</p>
			</div>
			<div class="statute-actions">
				<a class="btn btn-gold" href="<?php echo esc_url(home_url('/presidentes/')); ?>">Ver presidentes <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
				<a class="btn btn-ghost" href="<?php echo esc_url(home_url('/estatuto/')); ?>">Ler o estatuto <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
