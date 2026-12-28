<?php
/**
 * Template: Sede
 * 100% fiel ao sede.html do protótipo
 */
get_header();
?>
<section class="page-hero">
	<div class="container">
		<nav class="breadcrumb" aria-label="Você está aqui"><a href="<?php echo esc_url(home_url('/')); ?>">Início</a><span class="sep">/</span><span>A sede</span></nav>
		<div class="page-hero-grid">
			<div>
				<p class="eyebrow">A sede</p>
				<h1>A casa da palavra <em>em Itapetinga.</em></h1>
			</div>
			<p class="page-lede">Biblioteca, auditório e salas de encontro. Um espaço aberto à cidade, onde a literatura acontece durante todo o ano.</p>
		</div>
	</div>
</section>

<section class="section-tight">
	<div class="container">
		<div class="sede-page-gallery reveal">
			<div class="gallery-item"><img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/sede.jpg'); ?>" alt="Fachada e salão da sede da Academia" width="1032" height="774"><span class="gallery-caption">A sede</span></div>
			<div class="gallery-item"><img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/biblioteca.jpg'); ?>" alt="Biblioteca da Academia" loading="lazy" width="1599" height="1066"><span class="gallery-caption">Biblioteca</span></div>
			<div class="gallery-item"><img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/auditorio.jpg'); ?>" alt="Auditório da Academia" loading="lazy" width="1032" height="774"><span class="gallery-caption">Auditório</span></div>
			<div class="gallery-item"><img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/sala-reunioes.jpg'); ?>" alt="Sala de reuniões da Academia" loading="lazy" width="1032" height="774"><span class="gallery-caption">Sala de reuniões</span></div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head reveal">
			<div>
				<p class="eyebrow">Os espaços</p>
				<h2>Um lugar para ler, <em>ouvir e encontrar.</em></h2>
			</div>
			<div class="head-aside">
				<p>A sede da AIL reúne acervo, memória e lugares de convivência. Cada espaço foi pensado para receber a cidade.</p>
			</div>
		</div>
		<div class="space-list reveal">
			<div class="space-item">
				<span class="space-num">01</span>
				<h3>Biblioteca</h3>
				<p>Acervo de literatura baiana, obras de acadêmicos e doações da comunidade.</p>
			</div>
			<div class="space-item">
				<span class="space-num">02</span>
				<h3>Auditório</h3>
				<p>Sessões solenes, lançamentos e encontros abertos ao público.</p>
			</div>
			<div class="space-item">
				<span class="space-num">03</span>
				<h3>Sala de reuniões</h3>
				<p>As sessões da diretoria e os encontros de trabalho da Academia.</p>
			</div>
			<div class="space-item">
				<span class="space-num">04</span>
				<h3>Acervo</h3>
				<p>Documentos, revistas, fotografias e a memória institucional da AIL.</p>
			</div>
		</div>
	</div>
</section>

<section class="section section-paper">
	<div class="container">
		<div class="split">
			<figure class="reveal">
				<div class="figure-frame"><img src="<?php echo esc_url(AIL_THEME_URI . '/assets/img/biblioteca.jpg'); ?>" alt="Estantes da biblioteca da Academia" loading="lazy" width="1599" height="1066"></div>
				<figcaption class="figure-caption">Biblioteca · acervo aberto à consulta</figcaption>
			</figure>
			<div class="sede-info reveal" data-delay="3">
				<p class="eyebrow">Visite</p>
				<h2>A casa está aberta.</h2>
				<p>A sede recebe sessões, lançamentos, rodas de conversa e visitas. Venha conhecer o acervo, o auditório e os espaços da AIL.</p>
				<div class="info-list">
					<div class="info-row"><span>Entrada</span><strong>Gratuita</strong></div>
					<div class="info-row"><span>Localização</span><strong>Itapetinga · Bahia</strong></div>
				</div>
				<a class="btn btn-outline" href="<?php echo esc_url(home_url('/contato/')); ?>">Informações de visita <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="split">
			<div class="contact-copy reveal">
				<p class="eyebrow">Onde estamos</p>
				<h2>No coração de <em>Itapetinga.</em></h2>
				<p>A sede da Academia Itapetinguense de Letras fica em Itapetinga, no sudoeste da Bahia. O espaço recebe visitas de escolas, grupos de leitura e pesquisadores.</p>
				<div class="contact-rows">
					<div class="contact-row">
						<span class="contact-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5"/></svg></span>
						<div><h3>Endereço</h3><p>Sede da Academia · Itapetinga, Bahia</p></div>
					</div>
					<div class="contact-row">
						<span class="contact-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.5"/></svg></span>
						<div><h3>E-mail</h3><a href="mailto:contato@academiaita.com.br">contato@academiaita.com.br</a></div>
					</div>
				</div>
			</div>
			<a class="map-card reveal" data-delay="3" href="https://www.google.com/maps/search/Itapetinga+Bahia" target="_blank" rel="noopener">
				<div class="map-pin"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5"/></svg></div>
				<div>
					<h3>Itapetinga · Bahia</h3>
					<p>Sudoeste baiano · sede da Academia Itapetinguense de Letras</p>
					<span class="link-arrow">Abrir no mapa <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
				</div>
			</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
