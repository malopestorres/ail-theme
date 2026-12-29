<?php
/**
 * Template: Estatuto
 * 100% fiel ao estatuto.html do protótipo
 */
get_header();
?>
<section class="page-hero">
	<div class="container">
		<nav class="breadcrumb" aria-label="Você está aqui"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span class="sep">/</span><a href="<?php echo esc_url(home_url('/a-academia/')); ?>">A Academia</a><span class="sep">/</span><span>Estatuto</span></nav>
		<div class="page-hero-grid">
			<div>
				<p class="eyebrow">Estatuto</p>
				<h1>As regras <em>da casa.</em></h1>
			</div>
			<p class="page-lede">O documento que define os fins, a organização e o funcionamento da Academia Itapetinguense de Letras.</p>
		</div>
	</div>
</section>

<section class="section" id="estatuto">
	<div class="container">
		<div class="statute-card reveal">
			<div>
				<div class="statute-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 3h8l4 4v14H6V3Z" stroke="currentColor" stroke-width="1.5"/><path d="M14 3v5h5M9 12h6M9 16h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></div>
				<p class="eyebrow eyebrow-light">Documento institucional</p>
				<h2>Estatuto da Academia.</h2>
				<p>Consulte as normas que regem a AIL, sua organização, seus fins e o funcionamento das cadeiras acadêmicas.</p>
			</div>
			<div class="statute-actions">
				<a class="btn btn-gold" href="<?php echo esc_url(home_url('/contato/')); ?>">Solicitar o estatuto <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 19h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
				<a class="btn btn-ghost" href="<?php echo esc_url(home_url('/contato/')); ?>">Falar com a secretaria <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="statute-card reveal">
			<div>
				<p class="eyebrow eyebrow-light">Continue</p>
				<h2>As pessoas por trás do documento.</h2>
				<p>Conheça a diretoria em exercício e a trajetória dos presidentes da Academia.</p>
			</div>
			<div class="statute-actions">
				<a class="btn btn-gold" href="<?php echo esc_url(home_url('/diretoria/')); ?>">Ver diretoria <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
				<a class="btn btn-ghost" href="<?php echo esc_url(home_url('/presidentes/')); ?>">Ver presidentes <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
