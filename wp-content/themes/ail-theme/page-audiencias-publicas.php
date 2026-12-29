<?php
/**
 * Template: Audiências públicas
 * Registros das audiências públicas da Academia
 */
get_header();
?>
<section class="page-hero">
	<div class="container">
		<nav class="breadcrumb" aria-label="Você está aqui"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span class="sep">/</span><a href="<?php echo esc_url(home_url('/a-academia/')); ?>">A Academia</a><span class="sep">/</span><span>Audiências públicas</span></nav>
		<div class="page-hero-grid">
			<div>
				<p class="eyebrow">A Academia</p>
				<h1>Audiências <em>públicas.</em></h1>
			</div>
			<p class="page-lede">Homenagens, parcerias e encontros que levam a literatura para além da sede.</p>
		</div>
	</div>
</section>

<section class="section" id="audiencias">
	<div class="container">
		<div class="section-head reveal">
			<div>
				<p class="eyebrow">Audiências públicas</p>
				<h2>A Academia na cidade.</h2>
			</div>
			<div class="head-aside">
				<a class="link-arrow" href="<?php echo esc_url(home_url('/contato/')); ?>">Propor uma parceria <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
			</div>
		</div>
		<div class="audiencias-grid">
			<a class="audiencia-card reveal" id="castro-alves" href="#audiencias" data-audiencia="castro-alves" data-audiencia-title="Castro Alves">
				<div class="audiencia-media"><img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/audiencias/castro-alves.jpg'); ?>" alt="Audiência pública em homenagem a Castro Alves" loading="lazy" width="1344" height="756"></div>
				<div class="audiencia-body">
					<p class="event-kicker">Audiência pública</p>
					<h3>Castro Alves</h3>
					<p>Uma homenagem ao poeta dos escravos e à sua força na literatura baiana.</p>
					<span class="link-arrow">Ver registro <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
				</div>
			</a>
			<a class="audiencia-card reveal" id="loja-maconica" href="#audiencias" data-audiencia="loja-maconica" data-audiencia-title="Loja Maçônica de Itapetinga" data-delay="1">
				<div class="audiencia-media"><img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/audiencias/loja-maconica.jpg'); ?>" alt="Audiência pública dos 50 anos da Loja Maçônica Amor e União Itapetinguense" loading="lazy" width="1344" height="756"></div>
				<div class="audiencia-body">
					<p class="event-kicker">Audiência pública</p>
					<h3>Loja Maçônica de Itapetinga</h3>
					<p>Os 50 anos da Loja Maçônica Amor e União Itapetinguense, em parceria com a Academia.</p>
					<span class="link-arrow">Ver registro <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
				</div>
			</a>
			<a class="audiencia-card reveal" id="camilo-jesus-lima" href="#audiencias" data-audiencia="camilo-jesus-lima" data-audiencia-title="Camilo de Jesus Lima">
				<div class="audiencia-media"><img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/audiencias/camilo-jesus-lima.jpg'); ?>" alt="Audiência pública em homenagem a Camilo de Jesus Lima" loading="lazy" width="1344" height="756"></div>
				<div class="audiencia-body">
					<p class="event-kicker">Audiência pública</p>
					<h3>Camilo de Jesus Lima</h3>
					<p>Uma noite dedicada ao poeta de Itapetinga, patrono da cadeira 8 da AIL.</p>
					<span class="link-arrow">Ver registro <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
				</div>
			</a>
			<a class="audiencia-card reveal" id="juvino-oliveira" href="#audiencias" data-audiencia="juvino-oliveira" data-audiencia-title="Juvino Oliveira" data-delay="1">
				<div class="audiencia-media"><img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/audiencias/juvino-oliveira.jpg'); ?>" alt="Audiência pública em homenagem a Juvino Oliveira" loading="lazy" width="1344" height="756"></div>
				<div class="audiencia-body">
					<p class="event-kicker">Audiência pública</p>
					<h3>Juvino Oliveira</h3>
					<p>O centenário de Juvino Oliveira e sua trajetória de serviço à cidade.</p>
					<span class="link-arrow">Ver registro <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
				</div>
			</a>
		</div>
	</div>
</section>

<div class="audiencia-transcripts" hidden>
	<div id="transcript-castro-alves"><?php get_template_part('inc/audiencias/castro-alves'); ?></div>
	<div id="transcript-loja-maconica"><?php get_template_part('inc/audiencias/loja-maconica'); ?></div>
	<div id="transcript-camilo-jesus-lima"><?php get_template_part('inc/audiencias/camilo-jesus-lima'); ?></div>
	<div id="transcript-juvino-oliveira"><?php get_template_part('inc/audiencias/juvino-oliveira'); ?></div>
</div>

<div class="audiencia-modal" data-audiencia-modal hidden>
	<div class="audiencia-modal-backdrop" data-audiencia-close></div>
	<div class="audiencia-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="audiencia-modal-title">
		<div class="audiencia-modal-head">
			<div>
				<p class="eyebrow">Audiência pública · Registro</p>
				<h3 id="audiencia-modal-title"></h3>
			</div>
			<button type="button" class="maps-modal-close" data-audiencia-close aria-label="Fechar registro">
				<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 3l10 10M13 3 3 13" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
			</button>
		</div>
		<div class="audiencia-modal-body" data-audiencia-body></div>
	</div>
</div>

<?php get_footer(); ?>
