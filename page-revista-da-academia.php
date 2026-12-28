<?php
/**
 * Template: Revista da Academia
 * Página própria (slug separado) dentro de Produções Literárias.
 */
get_header();
?>
<section class="page-hero">
	<div class="container">
		<nav class="breadcrumb" aria-label="Você está aqui"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span class="sep">/</span><span>Revista da Academia</span></nav>
		<div class="page-hero-grid">
			<div>
				<p class="eyebrow">Revista da Academia</p>
				<h1>Palavras que ganham <em>o mundo.</em></h1>
			</div>
			<p class="page-lede">A Revista da Academia reúne discursos de posse, ensaios, poesias e registros das sessões solenes, devolvendo à cidade a sua própria voz.</p>
		</div>
	</div>
</section>

<section class="section" id="revista">
	<div class="container">
		<div class="revista-feature">
			<div class="revista-visual reveal">
				<figure class="revista-photo">
					<img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/stock/books-1.jpg'); ?>" alt="Livros e papéis sobre uma mesa de leitura" loading="lazy" width="1400" height="1294">
				</figure>
				<button type="button" class="revista-cover" data-revista-open aria-label="Abrir a Revista da Academia — Edição 01">
					<img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/revista-da-academia-capa.jpg'); ?>" alt="Capa da Revista da Academia — Edição 01" width="848" height="1200">
				</button>
			</div>
			<div class="revista-copy reveal" data-delay="3">
				<p class="eyebrow">Revista da Academia</p>
				<h2>A memória também <em>se publica.</em></h2>
				<p>A Revista da Academia reúne discursos de posse, ensaios, poesias e registros das sessões solenes. É o retrato editorial de uma instituição que lê a cidade e o sertão baiano.</p>
				<p>Nas páginas da revista, a palavra dos acadêmicos encontra a de pesquisadores, estudantes e convidados — sempre em torno da literatura e da memória de Itapetinga.</p>
				<div class="btn-row">
					<button type="button" class="btn btn-gold" data-revista-open>Ler a edição atual <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section section-tight">
	<div class="container">
		<div class="statute-card reveal">
			<div>
				<p class="eyebrow eyebrow-light">Publicar</p>
				<h2>A sua palavra na Revista.</h2>
				<p>A Revista da Academia recebe contribuições de acadêmicos e convidados. Fale com a secretaria para conhecer as chamadas e enviar o seu texto.</p>
			</div>
			<div class="statute-actions">
				<a class="btn btn-gold" href="<?php echo esc_url(home_url('/contato/')); ?>">Fale com a secretaria <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
				<a class="btn btn-ghost" href="<?php echo esc_url(home_url('/livraria/')); ?>">Conheça a livraria <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
			</div>
		</div>
	</div>
</section>

<div class="revista-modal" data-revista-modal role="dialog" aria-modal="true" aria-label="Revista da Academia — Edição 01" hidden>
	<div class="revista-modal-backdrop" data-revista-close></div>
	<div class="revista-modal-dialog">
		<div class="revista-modal-head">
			<div>
				<p class="eyebrow">Revista da Academia</p>
				<h3>Edição 01</h3>
			</div>
			<button type="button" class="maps-modal-close" data-revista-close aria-label="Fechar">
				<svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 3l10 10M13 3 3 13" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
			</button>
		</div>
		<iframe class="revista-modal-frame" data-revista-iframe data-src="<?php echo esc_url(AIL_THEME_URI . '/assets/pdf/revista-ail-01.pdf'); ?>#toolbar=1&navpanes=0" title="Revista da Academia — Edição 01"></iframe>
	</div>
</div>

<?php get_footer(); ?>
